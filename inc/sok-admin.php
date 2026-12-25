<?php
/**
 * Verktøy → Temasøk: legger inn temaer, søkeord og merking fra temaer-data.php.
 * Legger bare til. Endrer ikke tekst, stikkord, kategorier eller søkeord du har skrevet selv.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'admin_menu', function () {
    add_management_page( 'Temasøk', 'Temasøk', 'manage_options', 'laererliv-temasok', 'laererliv_temasok_side' );
} );

/**
 * Går gjennom startdataene. Med $lagre = false skrives ingenting.
 */
function laererliv_temasok_innlesing( $lagre ) {
    $data = require get_template_directory() . '/inc/temaer-data.php';
    $sum  = array( 'nye' => 0, 'merkinger' => 0, 'mangler' => array(), 'feil' => array(), 'rader' => array() );
    $id_for = array();

    foreach ( $data as $slug => $tema ) {
        $term    = get_term_by( 'slug', $slug, 'tema' );
        $term_id = $term ? (int) $term->term_id : 0;
        if ( ! $term_id ) {
            $sum['nye']++;
            if ( $lagre ) {
                $ny = wp_insert_term( $tema['navn'], 'tema', array( 'slug' => $slug ) );
                if ( is_wp_error( $ny ) ) {
                    $sum['feil'][] = $tema['navn'] . ': ' . $ny->get_error_message();
                    continue;
                }
                $term_id = (int) $ny['term_id'];
            }
        }
        if ( $lagre && get_term_meta( $term_id, LAERERLIV_SOKEORD, true ) === '' ) {
            update_term_meta( $term_id, LAERERLIV_SOKEORD, $tema['sokeord'] );
        }

        $nye = 0;
        foreach ( $tema['innlegg'] as $innlegg ) {
            if ( ! isset( $id_for[ $innlegg ] ) ) {
                $post = get_page_by_path( $innlegg, OBJECT, 'post' );
                $id_for[ $innlegg ] = $post ? (int) $post->ID : 0;
            }
            $post_id = $id_for[ $innlegg ];
            if ( ! $post_id ) {
                $sum['mangler'][ $innlegg ] = true;
                continue;
            }
            if ( $term_id && has_term( $term_id, 'tema', $post_id ) ) continue;
            if ( $lagre ) {
                $svar = wp_set_object_terms( $post_id, $term_id, 'tema', true );
                if ( is_wp_error( $svar ) ) {
                    $sum['feil'][] = $innlegg . ': ' . $svar->get_error_message();
                    continue;
                }
            }
            $nye++;
        }
        $sum['merkinger'] += $nye;
        $sum['rader'][] = array( $tema['navn'], $term ? 'finnes' : 'nytt', count( $tema['innlegg'] ), $nye );
    }
    return $sum;
}

function laererliv_temasok_side() {
    if ( ! current_user_can( 'manage_options' ) ) return;

    $lagre = isset( $_POST['laererliv_temasok'] );
    if ( $lagre ) check_admin_referer( 'laererliv_temasok' );
    $sum = laererliv_temasok_innlesing( $lagre );
    ?>
    <div class="wrap">
      <h1>Temasøk</h1>
      <?php if ( $sum['feil'] ) : ?>
        <div class="notice notice-error"><p><?php echo implode( '<br>', array_map( 'esc_html', $sum['feil'] ) ); ?></p></div>
      <?php endif; ?>
      <?php if ( $lagre ) : ?>
        <div class="notice notice-success"><p><?php printf( 'Ferdig: %d nye temaer og %d nye merkinger.', (int) $sum['nye'], (int) $sum['merkinger'] ); ?></p></div>
        <p><a href="<?php echo esc_url( admin_url( 'edit-tags.php?taxonomy=tema' ) ); ?>">Rediger temaer og søkeord</a></p>
      <?php else : ?>
        <p>Forhåndsvisning. Ingenting er lagret ennå. Innlesingen legger bare til, og endrer ikke artiklene, stikkordene eller kategoriene.</p>
        <p><strong><?php printf( '%d nye temaer og %d nye merkinger.', (int) $sum['nye'], (int) $sum['merkinger'] ); ?></strong></p>
        <?php if ( $sum['nye'] || $sum['merkinger'] ) : ?>
        <p>Har du fjernet et foreslått tema fra en artikkel, blir det lagt til igjen.</p>
        <form method="post">
          <?php wp_nonce_field( 'laererliv_temasok' ); ?>
          <?php submit_button( 'Legg inn temaene', 'primary', 'laererliv_temasok' ); ?>
        </form>
        <?php endif; ?>
      <?php endif; ?>
      <?php if ( $sum['mangler'] ) : ?>
        <h2>Fant ikke disse innleggene</h2>
        <ul><?php foreach ( array_keys( $sum['mangler'] ) as $slug ) echo '<li>' . esc_html( $slug ) . '</li>'; ?></ul>
      <?php endif; ?>
      <table class="widefat striped" style="max-width:700px">
        <thead><tr><th>Tema</th><th>Status</th><th>Artikler i forslaget</th><th><?php echo $lagre ? 'Lagt til nå' : 'Blir lagt til'; ?></th></tr></thead>
        <tbody>
        <?php foreach ( $sum['rader'] as $rad ) : ?>
          <tr><?php foreach ( $rad as $celle ) echo '<td>' . esc_html( $celle ) . '</td>'; ?></tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php
}

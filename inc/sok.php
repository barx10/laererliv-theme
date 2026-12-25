<?php
/**
 * Temasøk: innlegg merkes med temaer, og hvert tema har søkeord.
 * Et søk på temaet eller et av søkeordene finner alle innleggene i temaet,
 * også når ordet ikke står i teksten.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

const LAERERLIV_SOKEORD = 'laererliv_sokeord';

// ========================================
// TEMAER
// ========================================
function laererliv_register_tema() {
    register_taxonomy( 'tema', 'post', array(
        'labels' => array(
            'name'          => 'Temaer',
            'singular_name' => 'Tema',
            'all_items'     => 'Alle temaer',
            'edit_item'     => 'Rediger tema',
            'add_new_item'  => 'Legg til tema',
            'search_items'  => 'Søk i temaer',
            'not_found'     => 'Ingen temaer',
        ),
        'hierarchical'      => true, // gir avkryssingsbokser i redigeringen
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'rewrite'           => array( 'slug' => 'tema' ),
    ) );
}
add_action( 'init', 'laererliv_register_tema' );

// Temaet lastes opp med SFTP, så ingen aktivering oppdaterer adressene. Gjør det én gang her.
add_action( 'init', function () {
    if ( get_option( 'laererliv_tema_adresser' ) !== '1' ) {
        flush_rewrite_rules( false );
        update_option( 'laererliv_tema_adresser', '1' );
    }
}, 99 );

add_filter( 'get_the_archive_title_prefix', function ( $prefix ) {
    return is_tax( 'tema' ) ? '' : $prefix;
} );

// ========================================
// SØKEORD PÅ TEMAET (Innlegg → Temaer)
// ========================================
function laererliv_sokeord_felt( $verdi ) {
    wp_nonce_field( 'laererliv_sokeord', 'laererliv_sokeord_nonce' );
    ?>
    <textarea name="laererliv_sokeord" id="laererliv_sokeord" rows="3"><?php echo esc_textarea( $verdi ); ?></textarea>
    <p class="description">Andre ord leserne kan søke på, skilt med komma. Bøyninger som «karakter» og «karakterer» finnes av seg selv.</p>
    <?php
}

add_action( 'tema_add_form_fields', function () {
    echo '<div class="form-field"><label for="laererliv_sokeord">Søkeord</label>';
    laererliv_sokeord_felt( '' );
    echo '</div>';
} );

add_action( 'tema_edit_form_fields', function ( $term ) {
    echo '<tr class="form-field"><th scope="row"><label for="laererliv_sokeord">Søkeord</label></th><td>';
    laererliv_sokeord_felt( (string) get_term_meta( $term->term_id, LAERERLIV_SOKEORD, true ) );
    echo '</td></tr>';
} );

function laererliv_lagre_sokeord( $term_id ) {
    if ( ! isset( $_POST['laererliv_sokeord'], $_POST['laererliv_sokeord_nonce'] ) ) return;
    if ( ! wp_verify_nonce( sanitize_key( $_POST['laererliv_sokeord_nonce'] ), 'laererliv_sokeord' ) ) return;
    if ( ! current_user_can( 'edit_term', $term_id ) ) return;
    update_term_meta( $term_id, LAERERLIV_SOKEORD, sanitize_textarea_field( wp_unslash( $_POST['laererliv_sokeord'] ) ) );
}
add_action( 'created_tema', 'laererliv_lagre_sokeord' );
add_action( 'edited_tema', 'laererliv_lagre_sokeord' );

// ========================================
// FINNE TEMAER SOM PASSER TIL SØKET
// ========================================
// Små bokstaver, og alt som ikke er bokstav eller tall blir mellomrom.
function laererliv_sok_normaliser( $tekst ) {
    $tekst = preg_replace( '/[^\p{L}\p{N}]+/u', ' ', mb_strtolower( (string) $tekst, 'UTF-8' ) );
    return trim( (string) $tekst );
}

// Likt ord, eller samme ord med vanlig norsk bøyning. Korte ord må være helt like.
function laererliv_sok_samme_ord( $a, $b ) {
    if ( $a === $b ) return true;
    if ( mb_strlen( $a, 'UTF-8' ) > mb_strlen( $b, 'UTF-8' ) ) {
        list( $a, $b ) = array( $b, $a );
    }
    if ( mb_strlen( $a, 'UTF-8' ) < 4 || strpos( $b, $a ) !== 0 ) return false;
    return (bool) preg_match( '/^(e|en|et|a|r|er|n|ne|ene|s|ens|ets|enes)$/', substr( $b, strlen( $a ) ) );
}

/**
 * Temaene et søk treffer, delt i treff på temanavnet og treff på et søkeord.
 *
 * @return array{navn: int[], sokeord: int[]}
 */
function laererliv_tema_treff( $sok ) {
    $treff = array( 'navn' => array(), 'sokeord' => array() );
    $ord   = array_slice( array_filter( explode( ' ', laererliv_sok_normaliser( $sok ) ), 'strlen' ), 0, 12 );
    if ( ! $ord ) return $treff;

    // Alle ord og ordgrupper på opptil fire ord, så «snakke i forsamlinger» også finnes i en setning.
    $grupper = array();
    foreach ( array_keys( $ord ) as $i ) {
        for ( $n = 1; $n <= 4 && $i + $n <= count( $ord ); $n++ ) {
            $grupper[] = implode( ' ', array_slice( $ord, $i, $n ) );
        }
    }

    $temaer = get_terms( array( 'taxonomy' => 'tema', 'hide_empty' => true ) );
    if ( is_wp_error( $temaer ) ) return $treff;

    foreach ( $temaer as $tema ) {
        $navn  = array_merge( array( $tema->name ), preg_split( '/,| og /u', $tema->name ) );
        $lister = array(
            'navn'    => $navn,
            'sokeord' => preg_split( '/[,\n]/', (string) get_term_meta( $tema->term_id, LAERERLIV_SOKEORD, true ) ),
        );
        foreach ( $lister as $type => $liste ) {
            foreach ( array_filter( array_map( 'laererliv_sok_normaliser', $liste ), 'strlen' ) as $kandidat ) {
                foreach ( $grupper as $gruppe ) {
                    if ( laererliv_sok_samme_ord( $gruppe, $kandidat ) ) {
                        $treff[ $type ][] = (int) $tema->term_id;
                        continue 4; // neste tema
                    }
                }
            }
        }
    }
    return $treff;
}

// ========================================
// SELVE SØKET
// ========================================
function laererliv_sok_forbered( $query ) {
    if ( is_admin() || ! $query->is_main_query() || ! $query->is_search() ) return;

    $sok = $query->get( 's' );
    $sok = is_string( $sok ) ? mb_substr( $sok, 0, 200, 'UTF-8' ) : '';
    $query->set( 's', $sok );

    $innlegg = array();
    foreach ( laererliv_tema_treff( $sok ) as $type => $temaer ) {
        $id = $temaer ? get_objects_in_term( $temaer, 'tema' ) : array();
        $innlegg[ $type ] = is_wp_error( $id ) ? array() : array_map( 'intval', $id );
    }
    $query->set( 'laererliv_innlegg', $innlegg );
}
add_action( 'pre_get_posts', 'laererliv_sok_forbered' );

// Flere treff per side enn på forsiden, så leseren slipper å bla så mye.
add_action( 'pre_get_posts', function ( $query ) {
    if ( ! is_admin() && $query->is_main_query() && ( $query->is_search() || $query->is_tax( 'tema' ) ) ) {
        $query->set( 'posts_per_page', 12 );
    }
} );

// Innlegg-ID-ene som passer til søket, som trygg liste til SQL. 0 finnes aldri.
function laererliv_sok_id_liste( $id ) {
    return implode( ',', array_map( 'intval', $id ? $id : array( 0 ) ) );
}

add_filter( 'posts_search', function ( $sql, $query ) {
    global $wpdb;
    $innlegg = $query->get( 'laererliv_innlegg' );
    if ( ! is_array( $innlegg ) || ! array_filter( $innlegg ) || $sql === '' ) return $sql;

    $liste   = laererliv_sok_id_liste( array_merge( $innlegg['navn'], $innlegg['sokeord'] ) );
    $passord = is_user_logged_in() ? '' : " AND {$wpdb->posts}.post_password = ''";

    // Korte ord som «ki» og «tid» finnes inni mange andre ord. Krev da mellomrom på begge sider.
    $sok = trim( $query->get( 's' ) );
    if ( mb_strlen( $sok, 'UTF-8' ) < 4 ) {
        $like = '% ' . $wpdb->esc_like( $sok ) . ' %';
        $sql  = $wpdb->prepare(
            " AND ( CONCAT(' ', {$wpdb->posts}.post_title, ' ') LIKE %s OR {$wpdb->posts}.post_content LIKE %s ){$passord}",
            $like, $like
        );
    }
    return " AND ( ( 1=1 {$sql} ) OR ( {$wpdb->posts}.ID IN ({$liste}){$passord} ) ) ";
}, 10, 2 );

/**
 * Rekkefølge: temaet noen søkte på ved navn, så innlegg der ordet står,
 * så resten av temaet når det var et søkeord som traff. Nyeste først i hver gruppe.
 */
add_filter( 'posts_search_orderby', function ( $sql, $query ) {
    global $wpdb;
    $innlegg = $query->get( 'laererliv_innlegg' );
    if ( ! is_array( $innlegg ) || ! array_filter( $innlegg ) ) return $sql;

    $p       = $wpdb->posts;
    $navn    = laererliv_sok_id_liste( $innlegg['navn'] );
    $sokeord = laererliv_sok_id_liste( $innlegg['sokeord'] );
    $like    = '%' . $wpdb->esc_like( trim( $query->get( 's' ) ) ) . '%';

    return $wpdb->prepare(
        "CASE
            WHEN {$p}.ID IN ({$navn}) AND {$p}.post_title LIKE %s THEN 0
            WHEN {$p}.ID IN ({$navn}) THEN 1
            WHEN {$p}.post_title LIKE %s THEN 2
            WHEN {$p}.ID IN ({$sokeord}) AND {$p}.post_content LIKE %s THEN 3
            WHEN {$p}.post_content LIKE %s THEN 4
            WHEN {$p}.ID IN ({$sokeord}) THEN 5
            ELSE 6
        END ASC",
        $like, $like, $like, $like
    ) . ", {$p}.post_date DESC";
}, 10, 2 );

// ========================================
// VISNING
// ========================================
// Lenker til temaer. Uten ID-er vises temaene med flest innlegg.
function laererliv_tema_lenker( $id = array(), $antall = 6 ) {
    $valg = array( 'taxonomy' => 'tema', 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC', 'number' => $antall );
    if ( $id ) $valg['include'] = $id;

    $temaer = get_terms( $valg );
    if ( is_wp_error( $temaer ) || ! $temaer ) return;

    echo '<nav class="tema-lenker" aria-label="Temaer">';
    foreach ( $temaer as $tema ) {
        printf( '<a href="%s">%s</a>', esc_url( get_term_link( $tema ) ), esc_html( $tema->name ) );
    }
    echo '</nav>';
}

if ( is_admin() ) {
    require get_template_directory() . '/inc/sok-admin.php';
}

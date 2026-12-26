<?php
/**
 * Toppseksjon med kort i ring rundt portrettet.
 * Slås på under Tilpass → Hero / Landingsside → Toppseksjon.
 * Uten JavaScript, og på mobil, vises kortene som en rad. assets/js/ring.js bøyer dem til en ring.
 */
$sider = array(
    array( 'Artikler', '#arkiv', wp_count_posts()->publish, 'innlegg' ),
    array( 'Apper', home_url( '/apper-og-nettsider/' ), wp_count_posts( 'app' )->publish, 'apper og nettsider' ),
    array( 'Nedlastninger', home_url( '/nedlastninger/' ), wp_count_posts( 'nedlastning' )->publish, 'å hente' ),
    array( 'Publikasjoner', home_url( '/andre-publikasjoner/' ), wp_count_posts( 'publikasjon' )->publish, 'i andre medier' ),
);
$innlegg = laererliv_ring_innlegg();
$lapper  = array(
    'Siste innlegg'     => get_posts( array( 'numberposts' => 1 ) ),
    'Siste nedlastning' => get_posts( array( 'numberposts' => 1, 'post_type' => 'nedlastning' ) ),
);
$navn    = get_theme_mod( 'laererliv_hero_name', 'Kenneth Bareksten' );
$bilde   = get_theme_mod( 'laererliv_hero_ring_image' );
$bilde   = $bilde ? $bilde : get_template_directory_uri() . '/assets/img/portrett-frilagt.webp?ver=' . wp_get_theme()->get( 'Version' );
$bilde_id = attachment_url_to_postid( $bilde );
?>
<section class="hero hero--ring">
  <div class="hero-text">
    <p class="hero-eyebrow"><?php echo esc_html( get_theme_mod( 'laererliv_hero_eyebrow', 'Fra klasserom til storsamfunn' ) ); ?></p>
    <h1 class="hero-headline"><?php echo wp_kses_post( get_theme_mod( 'laererliv_hero_headline', 'Tanker om <em>skole</em>, teknologi og alt imellom' ) ); ?></h1>
    <p class="hero-sub"><?php echo esc_html( get_theme_mod( 'laererliv_hero_sub', 'Kenneth Bareksten skriver om undervisning, digital kompetanse og hva som skjer når lærere tar pennen.' ) ); ?></p>
    <?php $cta_text = get_theme_mod( 'laererliv_hero_cta_text', 'Les innleggene' ); if ( $cta_text ) : ?>
    <a class="hero-cta" href="<?php echo esc_url( get_theme_mod( 'laererliv_hero_cta_url', '#featured' ) ); ?>"><?php echo esc_html( $cta_text ); ?> &rarr;</a>
    <?php endif; ?>
  </div>
  <div class="hero-scene">
    <div class="hero-portrait">
      <?php
      if ( $bilde_id ) :
        echo wp_get_attachment_image( $bilde_id, 'full', false, array(
            'class'         => 'hero-portrait-img',
            'alt'           => $navn,
            'sizes'         => '(max-width: 640px) 100vw, 650px',
            'loading'       => 'eager',
            'fetchpriority' => 'high',
            'decoding'      => 'async',
        ) );
      else : ?>
        <img class="hero-portrait-img" src="<?php echo esc_url( $bilde ); ?>" width="1100" height="1100" alt="<?php echo esc_attr( $navn ); ?>" fetchpriority="high" decoding="async">
      <?php endif; ?>
    </div>
    <div class="kort-bane">
      <ul class="kort-ring" aria-label="Utforsk Lærerliv">
        <?php foreach ( $sider as $i => $side ) : ?>
          <?php if ( $side[2] ) : ?>
          <li><a class="kort" href="<?php echo esc_url( $side[1] ); ?>"><span class="kort-flate"><span class="kort-navn"><?php echo esc_html( $side[0] ); ?></span> <span class="kort-antall"><?php echo esc_html( $side[2] . ' ' . $side[3] ); ?></span></span></a></li>
          <?php endif; ?>
          <?php if ( isset( $innlegg[ $i ] ) ) : ?>
          <li><a class="kort" href="<?php echo esc_url( get_permalink( $innlegg[ $i ] ) ); ?>"><span class="kort-flate"><?php echo get_the_post_thumbnail( $innlegg[ $i ], 'post-card', array( 'alt' => '', 'sizes' => '300px' ) ); ?><span class="kort-tittel"><?php echo esc_html( get_the_title( $innlegg[ $i ] ) ); ?></span></span></a></li>
          <?php endif; ?>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
  <div class="hero-portrait-caption">
    <p class="hero-portrait-name"><?php echo esc_html( $navn ); ?></p>
    <p class="hero-portrait-role"><?php echo esc_html( get_theme_mod( 'laererliv_hero_role', 'Lektor · Skribent · Foredragsholder' ) ); ?></p>
  </div>
  <button class="ring-pause" type="button"><span class="ring-pause-ikon" aria-hidden="true"></span><span class="ring-pause-tekst">Stopp bevegelsen</span></button>
  <div class="hero-lapper">
    <?php foreach ( $lapper as $etikett => $treff ) : if ( $treff ) : ?>
    <a class="hero-lapp" href="<?php echo esc_url( get_permalink( $treff[0] ) ); ?>"><span class="hero-lapp-etikett"><?php echo esc_html( $etikett ); ?></span> <span class="hero-lapp-tittel"><?php echo esc_html( get_the_title( $treff[0] ) ); ?></span></a>
    <?php endif; endforeach; ?>
  </div>
</section>

<?php
/**
 * Template Name: Nedlastninger
 */
get_header(); ?>

<div class="page-header page-header--tall">
  <div class="page-header-inner">
    <div>
      <p class="page-eyebrow page-anim page-anim--1">Ressurser</p>
      <h1 class="page-title page-anim page-anim--2">Bøker og <em>ned&shy;lastninger</em></h1>
    </div>
    <p class="page-intro page-anim page-anim--3"><?php echo esc_html( get_theme_mod( 'laererliv_nedlastninger_intro', 'Bøker, artikler og undervisningsmateriell til fri nedlasting.' ) ); ?></p>
  </div>
</div>

<?php
$dl_cats = get_terms( array( 'taxonomy' => 'nedlastning_kategori', 'hide_empty' => true ) );
if ( ! empty( $dl_cats ) && ! is_wp_error( $dl_cats ) ) : ?>
<div class="filter-bar page-anim page-anim--4">
  <div class="filter-inner">
    <button class="filter-btn active" data-filter="alle">Alle</button>
    <?php foreach ( $dl_cats as $cat ) : ?>
      <button class="filter-btn" data-filter="<?php echo esc_attr( $cat->slug ); ?>"><?php echo esc_html( $cat->name ); ?></button>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<section class="downloads-section">
  <?php while ( have_posts() ) : the_post(); ?>
    <?php if ( trim( get_the_content() ) ) : ?>
      <div class="downloads-intro reveal"><?php the_content(); ?></div>
    <?php endif; ?>
  <?php endwhile; ?>
  <ul class="downloads-list">
    <?php
    $downloads = new WP_Query( array( 'post_type' => 'nedlastning', 'posts_per_page' => -1, 'orderby' => 'date', 'order' => 'DESC' ) );
    $dl_index = 0;
    while ( $downloads->have_posts() ) : $downloads->the_post();
        $filtype  = get_post_meta( get_the_ID(), '_nedlastning_filtype', true );
        $filstr   = get_post_meta( get_the_ID(), '_nedlastning_filstr', true );
        $fil_url  = get_post_meta( get_the_ID(), '_nedlastning_fil_url', true );
        $aar      = get_post_meta( get_the_ID(), '_nedlastning_aar', true );
        $dl_terms = get_the_terms( get_the_ID(), 'nedlastning_kategori' );
        $cat_slug = ( $dl_terms && ! is_wp_error( $dl_terms ) ) ? $dl_terms[0]->slug : '';
        $cat_name_dl = ( $dl_terms && ! is_wp_error( $dl_terms ) ) ? $dl_terms[0]->name : '';
        $icon_class = strtolower( $filtype );
    ?>
    <li class="download-item reveal" data-category="<?php echo esc_attr( $cat_slug ); ?>" style="transition-delay:<?php echo min( $dl_index, 6 ) * 0.07; ?>s">
      <button class="download-header" type="button" aria-expanded="false">
        <?php if ( has_post_thumbnail() ) : ?>
          <span class="download-cover"><?php the_post_thumbnail( 'medium', array( 'alt' => '', 'loading' => 'lazy', 'decoding' => 'async', 'sizes' => '96px' ) ); ?></span>
        <?php endif; ?>
        <span class="download-badge <?php echo esc_attr( $icon_class ); ?>"><?php echo esc_html( strtoupper( $filtype ?: 'PDF' ) ); ?></span>
        <h3 class="download-title"><?php the_title(); ?></h3>
        <?php if ( $cat_name_dl ) : ?><span class="download-tag"><?php echo esc_html( $cat_name_dl ); ?></span><?php endif; ?>
        <?php if ( $aar ) : ?><span class="download-year"><?php echo esc_html( $aar ); ?></span><?php endif; ?>
        <span class="download-chevron" aria-hidden="true">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 6l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </span>
      </button>
      <div class="download-panel" aria-hidden="true">
        <div class="download-panel-inner">
          <div class="download-body">
            <p class="download-desc"><?php echo wp_trim_words( get_the_content(), 30 ); ?></p>
            <?php if ( $filtype || $filstr ) : ?>
              <p class="download-meta">
                <?php echo esc_html( strtoupper( $filtype ) ); ?>
                <?php if ( $filstr ) echo ' &middot; ' . esc_html( $filstr ); ?>
              </p>
            <?php endif; ?>
          </div>
          <?php if ( $fil_url ) : ?>
            <a href="<?php echo esc_url( $fil_url ); ?>" target="_blank" rel="noopener" class="download-btn">&darr; Last ned</a>
          <?php endif; ?>
        </div>
      </div>
    </li>
    <?php $dl_index++; endwhile; wp_reset_postdata(); ?>
  </ul>
</section>

<?php get_footer(); ?>

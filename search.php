<?php get_header(); ?>

<div class="page-header page-header--tall">
  <div class="page-header-inner">
    <div>
      <p class="page-eyebrow page-anim page-anim--1">Søk</p>
      <h1 class="page-title page-anim page-anim--2">Resultat for &laquo;<?php echo esc_html( get_search_query() ); ?>&raquo;</h1>
    </div>
    <?php if ( have_posts() ) get_search_form(); ?>
  </div>
</div>

<div class="section-header reveal">
  <h2><?php printf( '%d treff', $wp_query->found_posts ); ?></h2>
</div>
<?php
$tema_treff = laererliv_tema_treff( get_search_query( false ) );
$tema_id    = array_unique( array_merge( $tema_treff['navn'], $tema_treff['sokeord'] ) );
if ( $tema_id ) : ?>
<div class="sok-temaer"><span>Tema:</span> <?php laererliv_tema_lenker( $tema_id ); ?></div>
<?php endif; ?>

<?php if ( have_posts() ) : ?>
<div class="posts-grid reveal">
  <?php while ( have_posts() ) : the_post();
      get_template_part( 'template-parts/post-card' );
  endwhile; ?>
</div>
<?php the_posts_pagination( array( 'prev_text' => '&larr;', 'next_text' => '&rarr;' ) ); ?>
<?php else : ?>
<div class="empty-state">
  <p class="page-intro">Ingen innlegg funnet. Prøv et annet søkeord.</p>
  <?php get_search_form(); ?>
  <?php laererliv_tema_lenker(); ?>
</div>
<?php endif; ?>

<?php get_footer(); ?>

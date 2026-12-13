<?php get_header(); ?>

<div class="page-header page-header--tall">
  <div class="page-header-inner">
    <div>
      <p class="page-eyebrow page-anim page-anim--1">404</p>
      <h1 class="page-title page-anim page-anim--2">Siden finnes <em>ikke</em></h1>
    </div>
    <p class="page-intro page-anim page-anim--3">Beklager, men siden du leter etter ser ut til å ha forsvunnet. <a class="page-intro-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">Gå til forsiden</a>.</p>
  </div>
</div>

<div class="empty-state">
  <?php get_search_form(); ?>
  <nav class="empty-state-links" aria-label="Populære sider">
    <a href="<?php echo esc_url( home_url( '/nedlastninger/' ) ); ?>">Nedlastninger</a>
    <a href="<?php echo esc_url( home_url( '/apper-og-nettsider/' ) ); ?>">Apper og nettsider</a>
    <a href="<?php echo esc_url( home_url( '/andre-publikasjoner/' ) ); ?>">Andre publikasjoner</a>
  </nav>
</div>

<?php get_footer(); ?>

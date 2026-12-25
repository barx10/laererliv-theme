<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#1E3A2F">
<?php // Klassen js lar CSS skjule innhold som skal tones inn. Starter ikke main.js, fjernes klassen og alt vises. ?>
<script>document.documentElement.classList.add('js');addEventListener('load',function(){setTimeout(function(){if(!window.laererlivReveal)document.documentElement.classList.remove('js');},1500);});</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main">Hopp til innhold</a>

<header id="site-header">
  <a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">Lærerliv</a>
  <button class="menu-toggle" type="button" aria-label="Meny" aria-expanded="false" aria-controls="primary-nav">
    <span></span><span></span><span></span>
  </button>
  <nav class="main-nav" id="primary-nav" aria-label="Hovedmeny">
    <?php
    if ( has_nav_menu( 'primary' ) ) {
        wp_nav_menu( array(
            'theme_location' => 'primary',
            'container'      => false,
            'items_wrap'     => '%3$s',
            'walker'         => new Laererliv_Nav_Walker(),
        ) );
    } else {
        // Fallback hvis meny ikke er satt opp
        ?>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Hjem</a>
        <a href="<?php echo esc_url( home_url( '/nedlastninger/' ) ); ?>">Nedlastninger</a>
        <a href="<?php echo esc_url( home_url( '/apper-og-nettsider/' ) ); ?>">Apper og nettsider</a>
        <a href="<?php echo esc_url( home_url( '/andre-publikasjoner/' ) ); ?>">Andre publikasjoner</a>
        <a href="<?php echo esc_url( home_url( '/om-laererliv/' ) ); ?>">Om Lærerliv</a>
        <?php
    }
    ?>
  </nav>
  <?php // <details> gjør at søket åpnes også uten JavaScript. ?>
  <details class="header-sok">
    <summary aria-label="Søk"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"><circle cx="8.5" cy="8.5" r="6"/><path d="M13 13l5 5"/></svg></summary>
    <div class="header-sok-panel">
      <?php get_search_form(); ?>
      <?php laererliv_tema_lenker(); ?>
    </div>
  </details>
</header>

<main id="main">

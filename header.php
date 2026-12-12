<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
<?php if ( is_page( 'games' ) ) : ?>
  <title>Games | The Mitchell's Industries</title>
  <meta name="description" content="Games from The Mitchell's Industries: Fox Curls and Head Coach.">
<?php else : ?>
  <title>The Mitchell's Industries</title>
  <meta name="description" content="The Mitchell's Industries builds business tools for chat, compliance, inventory, and customer relationships, and makes games.">
<?php endif; ?>

  <!-- Fonts: Fraunces (headings) and Public Sans (body text) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;1,9..144,500&family=Public+Sans:wght@400;600&display=swap">

  <!-- The theme's style.css -->
  <link rel="stylesheet" href="<?php echo esc_url( get_stylesheet_uri() ); ?>">

  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main">Skip to content</a>

<!-- ========== HEADER (shared by every page) ========== -->
<header class="site-header">
  <div class="container">
    <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">The Mitchell's Industries</a>
    <nav class="site-nav" aria-label="Main">
      <a href="<?php echo esc_url( home_url( '/#companies' ) ); ?>">Companies</a>
      <a href="<?php echo esc_url( home_url( '/games/' ) ); ?>"<?php if ( is_page( 'games' ) ) { echo ' aria-current="page"'; } ?>>Games</a>
      <a href="#contact">Contact</a>
    </nav>
  </div>
</header>

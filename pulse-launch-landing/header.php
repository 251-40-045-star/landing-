<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="lp-header">
  <div class="lp-wrap lp-nav-row">
    <a class="lp-brand" href="#top"><span class="lp-dot"></span>PulseLaunch</a>
    <nav class="lp-nav">
      <a href="#features">Features</a>
      <a href="#workflow">Workflow</a>
      <a href="#pricing">Pricing</a>
      <a href="#cta" class="lp-cta-sm"><?php echo esc_html( get_theme_mod( 'pll_primary_cta', 'Start Free Trial' ) ); ?></a>
    </nav>
  </div>
</header>

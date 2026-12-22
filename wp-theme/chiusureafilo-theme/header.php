<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content">Vai al contenuto principale</a>
<header class="top">
  <div class="wrap">
    <a class="brand" href="<?php echo esc_url(home_url('/')); ?>"><b>Chiusure A FiLO®</b><span>di COMPASSiN®</span></a>
    <button class="menu-btn" id="menu-btn" type="button" aria-expanded="false" aria-controls="menu">Menu</button>
    <nav class="nav" id="menu" aria-label="Menu principale">
      <?php
      if (has_nav_menu('primary')) {
          wp_nav_menu(['theme_location' => 'primary', 'container' => false, 'fallback_cb' => false]);
      } else {
          echo '<ul>
            <li><a href="' . esc_url(home_url('/cosa-risolvi/')) . '">Cosa risolvi</a></li>
            <li><a href="' . esc_url(home_url('/a-filo-lab/')) . '">Metodo</a></li>
            <li><a href="https://ambientecontinuo.com" target="_blank" rel="noopener">AMBiENTECONTiNUO</a></li>
            <li><a href="' . esc_url(home_url('/contatti/')) . '">Contatti</a></li>
          </ul>';
      }
      ?>
    </nav>
  </div>
</header>
<main id="main-content">

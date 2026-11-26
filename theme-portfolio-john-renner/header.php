<?php
/**
 * Header template
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

  <!-- Decorative Blue Side Accent matching the original document branding -->
  <div class="bg-curve-accent"></div>

  <div class="main-wrapper">
    <!-- Navigation Bar -->
    <header class="navbar">
      <div class="container nav-container">
        <a href="#hero" class="nav-brand">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/john-renner-profile.jpg" alt="John Renner" class="brand-avatar">
          <div class="brand-info">
            <span class="brand-name">John Renner</span>
            <span class="brand-role">Growth • CRM • Projetos</span>
          </div>
        </a>

        <ul class="nav-links">
          <li><a href="#sobre">Objetivo</a></li>
          <li><a href="#experiencias">Experiências</a></li>
          <li><a href="#projetos">Projetos & Cases</a></li>
          <li><a href="#competencias">Competências</a></li>
          <li><a href="#formacao">Formação</a></li>
          <li><a href="#contato">Contato</a></li>
        </ul>

        <div style="display: flex; align-items: center; gap: 14px;">
          <a href="https://wa.me/5588992408599?text=Ol%C3%A1%20John%20Renner%2C%20vi%20seu%20portf%C3%B3lio%20e%20gostaria%20de%20conversar." target="_blank" rel="noopener noreferrer" class="nav-cta">
            <i class="fa-brands fa-whatsapp"></i> Fale Comigo
          </a>
          <button class="mobile-menu-btn" aria-label="Abrir menu">
            <i class="fa-solid fa-bars"></i>
          </button>
        </div>
      </div>
    </header>

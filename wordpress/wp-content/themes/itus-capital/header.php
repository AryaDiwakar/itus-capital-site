<?php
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

<a class="skip-link" href="#main-content">Skip to main content</a>

<header class="site-header" role="banner">
    <div class="header-inner">
        <div class="site-branding">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/Logo.png'); ?>"
                         alt="ITUS Capital"
                         width="160" height="auto">
                </a>
            <?php endif; ?>
        </div>

        <div class="header-right">
            <nav class="main-navigation" aria-label="Primary navigation" role="navigation">
                <button class="menu-toggle" aria-expanded="false" aria-controls="primary-menu">
                    <span class="sr-only">Menu</span>
                    <span aria-hidden="true">&#9776;</span>
                </button>
                <ul class="nav-menu" id="primary-menu">
                    <li class="dropdown">
                        <a href="#">About <span class="chevron" aria-hidden="true"></span></a>
                        <div class="dropdown-menu" aria-label="About submenu">
                            <div class="dropdown-grid">
                                <div class="active"><a href="#">Our Story</a></div>
                                <div><a href="#">Our Team</a></div>
                                <div><a href="#">Our Philosophy</a></div>
                                <div><a href="#">Year in Review</a></div>
                            </div>
                        </div>
                    </li>
                    <li class="dropdown">
                        <a href="#">Strategies <span class="chevron" aria-hidden="true"></span></a>
                        <div class="dropdown-menu" aria-label="Strategies submenu">
                            <div class="dropdown-grid">
                                <div><a href="#">PMS</a></div>
                                <div><a href="#">AIF</a></div>
                                <div><a href="#">Investment Approach</a></div>
                            </div>
                        </div>
                    </li>
                    <li><a href="#">Compliance</a></li>
                    <li><a href="#">Insights</a></li>
                    <li><a href="#">Careers</a></li>
                </ul>
            </nav>

            <button class="header-search" type="button" aria-label="Search">
                <span class="search-icon" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                </span>
                <span>Search</span>
            </button>

            <a href="#" class="btn-arrow btn-login" aria-label="Login">
                <span>Login</span>
                <span class="arrow-circle">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"/>
                        <polyline points="12 5 19 12 12 19"/>
                    </svg>
                </span>
            </a>

            <div class="header-divider" aria-hidden="true"></div>

            <a href="#" class="btn-arrow btn-contact" aria-label="Contact Us">
                <span>Contact Us</span>
                <span class="arrow-circle">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"/>
                        <polyline points="12 5 19 12 12 19"/>
                    </svg>
                </span>
            </a>
        </div>
    </div>
</header>

<main id="main-content" role="main">

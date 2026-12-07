<!DOCTYPE html>
<html lang="sv">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maskin service</title>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body>
    <header>
        <div class="container">
            <a href="<?php echo esc_url(home_url('/')); ?>">
                <img src="<?php echo esc_url(get_theme_file_uri('assets/maskin-service-logo.png')); ?>" alt="Maskinservice – till startsidan">
            </a>
            <button class="nav-toggle" aria-expanded="false" aria-controls="main-nav" aria-label="Öppna meny">☰</button>
            <nav id="main-nav">
                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'main-nav',
                        'container'      => false,
                    )
                );
                ?>
            </nav>
        </div>
    </header>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('portfolio'); ?>">
    <meta name=" viewport" content="<?php bloginfo('description'); ?>">
    <title><?php bloginfo('name'); ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/the-new-css-reset/css/reset.min.css">
    <link rel="stylesheet" href="<?php echo get_stylesheet_uri(); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Kaisei+Opti:wght@400;500;700&family=Noto+Sans+JP:wght@100..900&family=Train+One&family=Zen+Old+Mincho&display=swap"
        rel="stylesheet">
    <?php wp_head(); ?>
</head>

<body>
    <?php wp_body_open(); ?>
    <div id="mouse-stalker"></div>
    <header class="header">
        <div class="header__inner">
            <h1 class="header__logo"><a href="<?php echo home_url('/'); ?>">Mikoto Yamanaka<br>Portfolio</a></h1>
            <nav class="nav">
                <ul class="nav__list">
                    <li class="nav__item nav__active"><a href="<?php echo home_url('/'); ?>">Work</a></li>
                    <li class="nav__item"><a href="<?php echo home_url('/about/'); ?>">About</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main class="design">
        <div class="design__inner">
            <div class="design__content">
                <h2 class="design__name"></h2>
                <div class="design__img">
                    <img src="<?php echo get_theme_file_uri('./image/trident_meisi.webp'); ?>" alt="トライデント名刺の画像">
                </div>

            </div>
        </div>
    </main>
    <footer class="footer">
        <div class="footer__rectangle">
            <img src="<?php echo get_theme_file_uri('./image/image_rectangle.svg'); ?>" alt="暗い青色の長方形">
            <img src="<?php echo get_theme_file_uri('./image/image_rectangle2.svg'); ?>" alt="暗い赤色の長方形">
            <img src="<?php echo get_theme_file_uri('./image/image_rectangle.svg'); ?>" alt="暗い青色の長方形">
            <img src="<?php echo get_theme_file_uri('./image/image_rectangle2.svg'); ?>" alt="暗い赤色の長方形">
        </div>
        <div class="footer__inner">
            <div class="footer__text">
                <small class="footer__copy">©︎copy 2025 Yamanaka Mikoto</small>
                <nav class="footer__nav">
                    <ul class="footer__list">
                        <li class="footer__item"><a href="<?php echo home_url('/'); ?>">Work</a></li>
                        <li class="footer__item"><a href="<?php echo home_url('/about/'); ?>">About</a></li>
                        <li class="footer__item footer__git"><a href="https://github.com/toko-toko2000"><i class="fa-brands fa-github"></i>toko-toko2000</a></li>
                    </ul>
                </nav>
            </div>
            <div class="footer__square">
                <img src="<?php echo get_theme_file_uri('./image/image_square1.svg'); ?>" alt="暗い青色の正方形">
                <img src="<?php echo get_theme_file_uri('./image/image_square2.svg'); ?>" alt="暗い赤色の正方形">
                <img src="<?php echo get_theme_file_uri('./image/image_square1.svg'); ?>" alt="暗い青色の正方形">
                <img src="<?php echo get_theme_file_uri('./image/image_square2.svg'); ?>" alt="暗い赤色の正方形">

            </div>
        </div>
    </footer>
    <?php wp_footer(); ?>
    <script src="<?php echo get_theme_file_uri('./js/script.js'); ?>"></script>
</body>

</html>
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
    <main class="main">
        <div class="main__text">
            <p class="text1">This site is<br>
                Portfolio.</p>
            <p class="text2">Please watch<br>
                till the end.</p>
            <div class="main__rectangle">
                <img src="<?php echo get_theme_file_uri('./image/image_rectangle.svg'); ?>" alt="暗い青色の長方形">
                <img src="<?php echo get_theme_file_uri('./image/image_rectangle2.svg'); ?>" alt="暗い赤色の長方形">
                <img src="<?php echo get_theme_file_uri('./image/image_rectangle.svg'); ?>" alt="暗い青色の長方形">
                <img src="<?php echo get_theme_file_uri('./image/image_rectangle2.svg'); ?>" alt="暗い赤色の長方形">
            </div>
        </div>
        <div class="main__inner">
            <a href="<?php echo home_url('/charlies/'); ?>">
                <article class="card fade-in ">
                    <img src="<?php echo get_theme_file_uri('./image/image_charlies.webp'); ?>" alt="進級制作展の画像">
                    <div class="card__text">
                        <p>進級制作展 　Graduation Exhibition</p>
                        <p>2024.10.01-2025.02.06</p>
                    </div>
                    <p class="card__title">CHARLIE’S</p>
                </article>
            </a>
            <a href="<?php echo home_url('/blog/'); ?>">
                <article class="card fade-in">
                    <img src="<?php echo get_theme_file_uri('./image/image_blog.webp'); ?>" alt="ブログ制作の画像">
                    <div class="card__text">
                        <p>ブログ制作 　Blog production</p>
                        <p>2024.07.09-2024.09.30</p>
                    </div>
                    <p class="card__title">MY BLOG</p>
                </article>
            </a>
            <a href="<?php echo home_url('/wafu/'); ?>">
                <article class="card fade-in">
                    <img src="<?php echo get_theme_file_uri('./image/image_wafu.webp'); ?>" alt="和風カフェの画像">
                    <div class="card__text">
                        <p>和風カフェ 　Japanese style cafe</p>
                        <p>2024.10.24-2024.11.28</p>
                    </div>
                    <p class="card__title">Toraiden</p>
                </article>
            </a>
            <a href="<?php echo home_url('/manga/'); ?>">
                <article class="card fade-in">
                    <img src="<?php echo get_theme_file_uri('./image/image_manga.webp'); ?>" alt="マンガUIの画像">
                    <div class="card__text">
                        <p>マンガUI 　Manga UI</p>
                        <p>2024.12.12-2025.01.30</p>
                    </div>
                    <p class="card__title">UI design</p>
                </article>
            </a>
            <a href="<?php echo home_url('/portfolio/'); ?>">
                <article class="card fade-in">
                    <img src="<?php echo get_theme_file_uri('./image/image_portfolio.webp'); ?>" alt="ポートフォリオの画像">
                    <div class="card__text">
                        <p>ポートフォリオ制作 　Portfolio creation</p>
                        <p>2025.03.01-2025.05.12</p>
                    </div>
                    <p class="card__title">Portfolio</p>
                </article>
            </a>
            <!-- <a href="<?php echo home_url('/design/'); ?>">
                <artticle class="card fade-in">
                    <img src="<?php echo get_theme_file_uri('/./image/image_design.webp'); ?>" alt="グラフィックデザインの画像">
                    <div class="card__text">
                        <p>グラフィックデザイン　Graphic design</p>
                        <p>2025.04.02-2025.07.10</p>
                    </div>
                    <p class="card__title">Graphic design</p>
                </artticle>
            </a> -->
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
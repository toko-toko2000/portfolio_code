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
                    <li class="nav__item"><a href="<?php echo home_url('/'); ?>">Work</a></li>
                    <li class="nav__item nav__active"><a href="<?php echo home_url('/about/'); ?>">About</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main class="about">
        <div class="about__inner">
            <div class="about__content">
                <div class="about__unit unit">
                    <img src="<?php echo get_theme_file_uri('./image/image_about.webp '); ?>" alt="自分の画像">
                    <div class="unit__text">
                        <div class="unit__name">
                            <h1>山中　弥琴</h1>
                            <p>（やまなか　みこと）</p>
                        </div>
                        <div class="unit__content">
                            <p>トライデントコンピュータ専門学校<br>
                                Webデザイン学科</p>
                            <p>2005年11月13日生まれ</p>
                            <p>フロントエンドエンジニアを目指しています！</p>
                        </div>
                    </div>
                </div>
                <h3 class="about__title fade-in">自己紹介</h3>
                <p class="about__text fade-in">はじめまして。山中弥琴と申します。
                    トライデントコンピュータ専門学校 Webデザイン学科で日々勉強に励んでいます。<br>
                    2005年に熊本県で生まれました。<br>
                    高校では機械科に在籍しており、Web業界とは全く縁がありませんでしたが、Webサイト制作を題材にしたドラマをきっかけに興味を持ち、名古屋に来ました。また、高校生まではパソコンをあまり使ってこなかったのでタイピングが早くありませんでした。なので少しでも早くなるように日替わりで英語と日本語のタイピングの練習をしました。<br>
                    私の趣味は、映画鑑賞・音楽鑑賞・漫画を読むなどたくさんあります。その中でも最近は、アメリカのティンエイジャーの映画に興味をもっています。<br>
                    フロントエンドエンジニアを目指しており、JavaScriptなどの勉強に日々励んでいます。</p>
                <h3 class="about__title fade-in">スキル</h3>
                <p class="about__subtitle fade-in">コーディング</p>
                <p class="about__text fade-in">
                    HTML・CSS・JavaScriptを主に使用してコーディングしています。自分だけではなく他の人にも見やすいようにわかりやすく綺麗にソースコードを書くことを意識しています。また、1年生の後期からScssを使用してコーディングしています。JavaScriptは苦手分野なのでブログの記事に授業で習ったことを復習として書いていました。まだまだJavaScriptの実力が足りないので本で勉強してコツコツと実力を上げていきたいと思っています。
                </p>
                <div class="about__skil fade-in">
                    <div class="skil">
                        <p class="skil__text">HTML</p>
                        <div class="skil__img">
                            <img src="<?php echo get_theme_file_uri('./image/image_square2.svg'); ?>" alt="暗い赤色の正方形の画像">
                            <img src="<?php echo get_theme_file_uri('./image/image_square2.svg'); ?>" alt="暗い赤色の正方形の画像">
                            <img src="<?php echo get_theme_file_uri('./image/image_square2.svg'); ?>" alt="暗い赤色の正方形の画像">
                            <img src="<?php echo get_theme_file_uri('./image/image_square2.svg'); ?>" alt="暗い赤色の正方形の画像">
                            <img src="<?php echo get_theme_file_uri('./image/image_square3.svg'); ?>" alt="暗い赤色の線の正方形の画像">
                        </div>
                    </div>
                    <div class="skil">
                        <p class="skil__text">CSS</p>
                        <div class="skil__img">
                            <img src="<?php echo get_theme_file_uri('./image/image_square2.svg'); ?>" alt="暗い赤色の正方形の画像">
                            <img src="<?php echo get_theme_file_uri('./image/image_square2.svg'); ?>" alt="暗い赤色の正方形の画像">
                            <img src="<?php echo get_theme_file_uri('./image/image_square2.svg'); ?>" alt="暗い赤色の正方形の画像">
                            <img src="<?php echo get_theme_file_uri('./image/image_square2.svg'); ?>" alt="暗い赤色の正方形の画像">
                            <img src="<?php echo get_theme_file_uri('./image/image_square3.svg'); ?>" alt="暗い赤色の線の正方形の画像">
                        </div>
                    </div>
                    <div class="skil">
                        <p class="skil__text">JavaScript</p>
                        <div class="skil__img">
                            <img src="<?php echo get_theme_file_uri('./image/image_square2.svg'); ?>" alt="暗い赤色の正方形の画像">
                            <img src="<?php echo get_theme_file_uri('./image/image_square2.svg'); ?>" alt="暗い赤色の正方形の画像">
                            <img src="<?php echo get_theme_file_uri('./image/image_square2.svg'); ?>" alt="暗い赤色の正方形の画像">
                            <img src="<?php echo get_theme_file_uri('./image/image_square3.svg'); ?>" alt="暗い赤色の線の正方形の画像">
                            <img src="<?php echo get_theme_file_uri('./image/image_square3.svg'); ?>" alt="暗い赤色の線の正方形の画像">
                        </div>
                    </div>
                </div>
                <p class="about__subtitle fade-in">デザイン</p>
                <p class="about__text fade-in">
                    Illustrator・Photoshop・Figmaを使用してサイトのデザインをしたりデザイン制作をしています。1年生の前期ではIllustratorとフォトショップ
                    を使用してブログを制作しました。1年生の後期ではFigmaを主に使用しながらスマホアプリのデザインや進級制作展で制作したWebサイトのデザインをしました。基本的なツールや技術以外で自分のやりたいデザインができるように調べたりして技術を身につけるようにしています。デザインのアイディアがあまりないので普段から
                    Webサイトを見たりしてデザインの力をつけていこうと思います。
                </p>
                <div class="about__skil fade-in">
                    <div class="skil">
                        <p class="skil__text">Illustrator</p>
                        <div class="skil__img">
                            <img src="<?php echo get_theme_file_uri('./image/image_square2.svg'); ?>" alt="暗い赤色の正方形の画像">
                            <img src="<?php echo get_theme_file_uri('./image/image_square2.svg'); ?>" alt="暗い赤色の正方形の画像">
                            <img src="<?php echo get_theme_file_uri('./image/image_square2.svg'); ?>" alt="暗い赤色の正方形の画像">
                            <img src="<?php echo get_theme_file_uri('./image/image_square2.svg'); ?>" alt="暗い赤色の正方形の画像">
                            <img src="<?php echo get_theme_file_uri('./image/image_square3.svg'); ?>" alt="暗い赤色の線の正方形の画像">
                        </div>
                    </div>
                    <div class="skil">
                        <p class="skil__text">Photoshop</p>
                        <div class="skil__img">
                            <img src="<?php echo get_theme_file_uri('./image/image_square2.svg'); ?>" alt="暗い赤色の正方形の画像">
                            <img src="<?php echo get_theme_file_uri('./image/image_square2.svg'); ?>" alt="暗い赤色の正方形の画像">
                            <img src="<?php echo get_theme_file_uri('./image/image_square2.svg'); ?>" alt="暗い赤色の正方形の画像">
                            <img src="<?php echo get_theme_file_uri('./image/image_square2.svg'); ?>" alt="暗い赤色の正方形の画像">
                            <img src="<?php echo get_theme_file_uri('./image/image_square3.svg'); ?>" alt="暗い赤色の線の正方形の画像">
                        </div>
                    </div>
                    <div class="skil">
                        <p class="skil__text">Figma</p>
                        <div class="skil__img">
                            <img src="<?php echo get_theme_file_uri('./image/image_square2.svg'); ?>" alt="暗い赤色の正方形の画像">
                            <img src="<?php echo get_theme_file_uri('./image/image_square2.svg'); ?>" alt="暗い赤色の正方形の画像">
                            <img src="<?php echo get_theme_file_uri('./image/image_square2.svg'); ?>" alt="暗い赤色の正方形の画像">
                            <img src="<?php echo get_theme_file_uri('./image/image_square2.svg'); ?>" alt="暗い赤色の正方形の画像">
                            <img src="<?php echo get_theme_file_uri('./image/image_square3.svg'); ?>" alt="暗い赤色の線の正方形の画像">
                        </div>
                    </div>
                </div>
                <h3 class="about__title fade-in">お問い合わせ</h3>
                <div class="about__info fade-in">
                    <p>yamanaka.trident@gmail.com</p>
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
</body>

</html>
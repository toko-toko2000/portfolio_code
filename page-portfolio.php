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
                    <li class="nav__item"><a href="<?php echo home_url('/about/'); ?>">About</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main class="portfolio">
        <div class="portfolio__inner">
            <div class="portfolio__content">
                <h2 class="portfolio__name">ポートフォリオ制作</h2>
                <div class="portfolio__img">
                    <img src="<?php echo get_theme_file_uri('./image/image_portfolio.webp'); ?>" alt="ポートフォリオの画像">
                </div>
                <dl class="blog__detail detail">
                    <dt class="detail__table">期間<span>：</span></dt>
                    <dd class="detail__desc">2025年3月1日〜2025年5月12日（72日）</dd>
                </dl>
                <dl class="blog__detail detail">
                    <dt class="detail__table">制作人数<span>：</span></dt>
                    <dd class="detail__desc">1人</dd>
                </dl>
                <dl class="blog__detail detail">
                    <dt class="detail__table">担当範囲<span>：</span></dt>
                    <dd class="detail__desc">企画、デザイン、コーディング、実装</dd>
                </dl>
                <dl class="blog__detail detail">
                    <dt class="detail__table">使用ツール・使用技術<span>：</span></dt>
                    <dd class="detail__desc">HTML、CSS、Illustrator、Photoshop、JavaScript、WordPress</dd>
                </dl>
                <dl class="blog__detail detail">
                    <dt class="detail__table">URL<span>：</span></dt>
                    <dd class="detail__desc"><a
                            href="https://mikotoy.vivian.jp/portfolio/">https://mikotoy.vivian.jp/portfolio/</a></dd>
                </dl>
                <h3 class="portfolio__title fade-in">概要</h3>
                <p class="portfolio__text fade-in">就職活動に向けて今まで制作した作品をポートフォリオにしてまとめました。</p>
                <h3 class="portfolio__title fade-in">制作過程</h3>
                <p class="portfolio__subtitle notop fade-in">配色</p>
                <p class="portfolio__text fade-in">ポートフォリオ制作では大人っぽいデザインにしたかったので配色も落ち着いた色にしました。</p>
                <div class="portfolio__color fade-in">
                    <img src="<?php echo get_theme_file_uri('./image/image_box17.webp'); ?>" alt="ベージュ色の長方形の画像">
                    <img src="<?php echo get_theme_file_uri('./image/image_box18.webp'); ?>" alt="灰色色の長方形の画像">
                    <img src="<?php echo get_theme_file_uri('./image/image_box19.webp'); ?>" alt="暗い青色の長方形の画像">
                    <img src="<?php echo get_theme_file_uri('./image/image_box20.webp'); ?>" alt="暗い赤色の長方形の画像">
                </div>
                <p class="portfolio__subtitle fade-in">フォント</p>
                <p class="portfolio__text fade-in">文字も読みやすく大人な印象にしたかったのでZEN オールド明朝体というひらがなは筆で書いたような柔らかさがあり、漢字とのバランスが美しく、読みやすいが特徴のフォントを使用して大人っぽくなるようにしました。</p>
                <p class="portfolio__subtitle fade-in">工夫したこと</p>
                <p class="portfolio__text fade-in">自分の一番自信のある進級展の作品を最初に見てもらいたかったので一番上に持ってきました。また、作品詳細ページの背景色が白色なので背景色が白色の画像の時にわかりやすくなるように縁で囲みました。</p>
                <div class="portfolio__image fade-in">
                    <video controls>
                        <source src="<?php echo get_theme_file_uri('./image/movie_portfolio.mov'); ?>" type="video/mp4">
                        お使いのブラウザは video タグをサポートしていません。
                    </video>
                    <img src="<?php echo get_theme_file_uri('./image/image_portfolio__frame.webp'); ?>" alt="縁で囲んでいる画像">
                </div>
                <p class="portfolio__subtitle fade-in">作品の説明</p>
                <div class="portfolio__unit unit notop fade-in">
                    <video controls>
                        <source src="<?php echo get_theme_file_uri('./image/movie_portfolio_mouse.mov'); ?>" type="video/mp4">
                        お使いのブラウザは video タグをサポートしていません。
                    </video>
                    <p class="unit__text">
                        リンクをホバーした時にマウスストーカーの色が変わるようにしました。また、色がすぐに変わるようにするのではなく少しゆっくり変わるようにして落ち着いたサイトになるようにしました。
                    </p>
                </div>
                <div class="portfolio__unit unit fade-in">
                    <img src="<?php echo get_theme_file_uri('./image/image_portfolio_footer.webp'); ?>" alt="フッター部分の画像">
                    <p class="unit__text">フッターの部分ではメインの青色とアクセントの赤色の長方形を上の部分に交互にデザインしてシンプルになりすぎないようにしました。また、フッターの下の部分にも同じ赤と青色の正方形を配置して統一感が出るようにしました。</p>
                </div>
                <h3 class="portfolio__title fade-in">感想</h3>
                <p class="portfolio__text">今回制作したポートフォリオは就職活動で企業に見せたりするものなので写真のファイル形式やソースコードの見やすさを意識しました。また、デザインが全く思いつかずコーディングを進めるのが遅くなったのでもう少し早くから始めればよかったなと思います。ポートフォリオ制作を通してデザインやコーディングのスケージュールをしっかり立ててから進めていこうと思いました。そしてデザインのアイディアがいくつも出てくるように日頃からデザインを見る習慣をつけていこうと思いました。</p>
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
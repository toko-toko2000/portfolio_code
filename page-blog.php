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
    <main class="blog">
        <div class="blog__inner">
            <div class="blog__content">
                <h2 class="blog__name">ブログ制作　ブログの国</h2>
                <div class="blog__img">
                    <img src="<?php echo get_theme_file_uri('./image/image_blog.webp'); ?>" alt="ブログの画像">
                </div>
                <dl class="blog__detail detail">
                    <dt class="detail__table">期間<span>：</span></dt>
                    <dd class="detail__desc">2024年7月9日〜2024年9月30日（83日）</dd>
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
                            href="https://mikotoy.vivian.jp/blog/">https://mikotoy.vivian.jp/blog/</a></dd>
                </dl>
                <h3 class="blog__title fade-in">概要</h3>
                <p class="blog__text fade-in">1年生の前期に授業の課題として個人ブログを製作しました。デザインを前期の間に考えてコーディングを夏休みから開始しました。</p>
                <h3 class="blog__title fade-in">制作過程</h3>
                <p class="blog__subtitle notop fade-in">配色</p>
                <p class="blog__text fade-in">今回は不思議の国をモチーフにデザインしました。</p>
                <div class="blog__color fade-in">
                    <img src="<?php echo get_theme_file_uri('./image/image_box5.webp'); ?>" alt="黄色色の長方形の画像">
                    <img src="<?php echo get_theme_file_uri('./image/image_box6.webp'); ?>" alt="水色色の長方形の画像">
                    <img src="<?php echo get_theme_file_uri('./image/image_box7.webp'); ?>" alt="黒色の長方形の画像">
                    <img src="<?php echo get_theme_file_uri('./image/image_box8.webp'); ?>" alt="赤色の長方形の画像">
                </div>
                <p class="blog__subtitle fade-in">フォント</p>
                <p class="blog__text fade-in">本文にはゴシック体を使用し、ロゴ・カテゴリー別の見出しにはKaisei Opti", serifでミステリアス感（不思議感）が漂うようにしました。
                </p>
                <p class="blog__subtitle fade-in">工夫したこと</p>
                <p class="blog__text fade-in">
                    不思議の国アリスに出てくるトランプ兵をイメージできるようにプロフィールと左右にトランプ兵が持っている武器をポジションで配置しました。また、ブログの記事一覧の部分をトランプのマークであるハート・ダイヤ・クローバー・スペードを並べて枠にしました。
                </p>
                <div class="blog__image fade-in">
                    <img src="<?php echo get_theme_file_uri('./image/image_profile.webp'); ?>" alt="プロフィールの画像">
                    <video controls>
                        <source src="<?php echo get_theme_file_uri('./image/movie_blog.mov'); ?>" type="video/mp4">
                        お使いのブラウザは video タグをサポートしていません。
                    </video>
                </div>
                <p class="blog__subtitle fade-in">作品の説明</p>
                <div class="blog__unit unit notop fade-in">
                    <img src="<?php echo get_theme_file_uri('./image/image_catch.webp'); ?>" alt="キャッチコピーの画像">
                    <p class="unit__text">
                        キャッチコピー部分をアリスの髪の色に見立てた黄色にし、中央にリボンを配置することで、まるでカチューシャを付けているようなデザインにしました。
                    </p>
                </div>
                <div class="blog__unit unit fade-in">
                    <img src="<?php echo get_theme_file_uri('./image/image_card.webp'); ?>" alt="記事の画像">
                    <p class="unit__text">
                        記事の形をただ縦長の長方形にするのではなく、実際にトランプの比率を調べてデザインしました。また、トランプのマークのハートを真ん中に配置してトランプを連想できるデザインにしました。
                    </p>
                </div>
                <p class="blog__subtitle fade-in">ロゴ制作</p>
                <div class="blog__unit unit notop fade-in">
                    <img src="<?php echo get_theme_file_uri('./image/image_blog_logo.webp'); ?>" alt="ブログのロゴの画像">
                    <p class="unit__text">
                        ロゴはチェシャ猫をイメージして一文字ずつ紫と薄紫のボーダーの順番を変えるようにしました。
                    </p>
                </div>
                <h3 class="blog__title fade-in">感想</h3>
                <p class="blog__text fade-in">
                    今まではショップカードなど小さいものをデザインしていたけれど初めて大きなものをデザインしてデザインやコーディングの時間配分が難しいなと思いました。また、自分でデザインした時にコーディングのことを考えずにデザインしていたのでコーディングが難しかったです。初めてJavaScriptにも挑戦し、検索ボタンを押したら検索画面に変わるようにしました。枠で囲むコーディングが習っていない技術を使用してのコーディングだったので少し苦戦しましたが綺麗に枠で囲めたと思います。反省点としてサイト全体の動きが記事をホバーしたときに反応するなど最低限な動きしかできなかったので過度ではない動きを入れていきたいと思います。ブログ制作を通してデザインの難しさやコーディングの楽しさを知ることができました。
                </p>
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
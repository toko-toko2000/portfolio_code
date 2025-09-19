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
    <main class="manga">
        <div class="manga__inner">
            <div class="manga__content">
                <h2 class="manga__name">マンガアプリ UIデザイン</h2>
                <div class="manga__img">
                    <img src="<?php echo get_theme_file_uri('./image/image_manga.webp'); ?>" alt="マンガアプリの画像">
                </div>
                <dl class="wafu__detail detail">
                    <dt class="detail__table">期間<span>：</span></dt>
                    <dd class="detail__desc">2024年12月12日〜2025年1月30日（1ヶ月18日）</dd>
                </dl>
                <dl class="wafu__detail detail">
                    <dt class="detail__table">制作人数<span>：</span></dt>
                    <dd class="detail__desc">1人</dd>
                </dl>
                <dl class="wafu__detail detail">
                    <dt class="detail__table">担当範囲<span>：</span></dt>
                    <dd class="detail__desc">企画、デザイン</dd>
                </dl>
                <dl class="wafu__detail detail">
                    <dt class="detail__table">使用ツール・使用技術<span>：</span></dt>
                    <dd class="detail__desc">Illustrator、Photoshop、Figma</dd>
                </dl>
                <h3 class="manga__title fade-in">概要</h3>
                <p class="manga__text fade-in">一年生の後期に授業の最終課題のUIデザインの勉強としてマンガアプリのデザインを考えました。今回のマンガアプリのデザイン制作では2019年にX（旧Twitter）で本作をあらゆる二次利用を自由にできるにすることを発表した「ブラックジャックによろしく」という漫画を利用しました。また、アプリのデザインだけではなくFigma機能のスタイルやバリアブル、プロトタイプを主に利用して作品を制作することが課題でした。</p>
                <h3 class="manga__title fade-in">ペルソナの設定</h3>
                <p class="manga__text fade-in">
                    マンガアプリのペルソナは20代学生（医療・福祉系）、女子高生3年生（就職予定）、30代サラリーマン（妻子あり）、外国人留学生（アメリカ人）の4つから選びました。私は女子高生3年生をペルソナとして制作しました。女子高校生をペルソナにしたので可愛らしい印象になるようにピンク系の色を主に使用しました。
                </p>
                <div class="manga__persona fade-in">
                    <img src="<?php echo get_theme_file_uri('./image/image_manga_persona.webp'); ?>" alt="ペルソナの画像">
                </div>
                <h3 class="manga__title fade-in">制作過程</h3>
                <p class="manga__subtitle notop fade-in">デザイン仕様書</p>
                <div class="manga__specification fade-in">
                    <img src="<?php echo get_theme_file_uri('./image/image_manga_specificatio.webp'); ?>" alt="デザイン仕様書">
                </div>
                <p class="manga__subtitle fade-in">配色</p>
                <div class="manga__color fade-in">
                    <img src="<?php echo get_theme_file_uri('./image/image_box13.webp'); ?>" alt="濃いピンクの長方形の画像">
                    <img src="<?php echo get_theme_file_uri('./image/image_box14.webp'); ?>" alt="薄いピンクの長方形の画像">
                    <img src="<?php echo get_theme_file_uri('./image/image_box15.webp'); ?>" alt="暗い赤紫色の長方形の画像">
                    <img src="<?php echo get_theme_file_uri('./image/image_box16.webp'); ?>" alt="黄味が強い赤色の長方形の画像">
                </div>
                <p class="manga__subtitle fade-in">フォント</p>
                <p class="manga__text fade-in">ペルソナは女子高生ですがマンガアプリなのでいろいろな人が見ると思い、可読性の高いNoto Sans JPを使用しました。</p>
                <p class="manga__subtitle fade-in">アプリ名とアプリのデザイン</p>
                <div class="manga__unit unit notop fade-in">
                    <div class="unit__apuri">
                        <img class="fade-in" src=" <?php echo get_theme_file_uri('image/image_app.svg'); ?>" alt="アプリのアイコンのの画像">
                    </div>
                    <p class="unit__text">ピンクで上の部分をモクモクした形にして可愛らしい感じが出るようにして「ス」を大きくすることでインパクトを与え、目に止まれるようにしました。休み時間に漫画を読むことが多いということだったので隙間時間に読んでもらえるように「スキ♡マ本」というアプリ名にしました。</p>
                </div>
                <p class="manga__subtitle fade-in">作品の説明</p>
                <div class="manga__unit unit notop fade-in">
                    <img src="<?php echo get_theme_file_uri('./image/image_manga_firstvew.webp'); ?>" alt="ファーストビューの下の画像">
                    <p class="unit__text">ファーストビューの下に今自分がどのような本を読んでいたかがすぐにわかるように読んでいた本を下に並べ「続きを読む→」のボタンを押すと本棚に飛べるようにしました。</p>
                </div>
                <div class="manga__unit unit fade-in">
                    <img src="<?php echo get_theme_file_uri('./image/image_manga_gnav.webp'); ?>" alt="グローバルメニューの画像">
                    <p class="unit__text">「グローバルメニュー」では背景色にアイコン色の#8B4A61を使用し、アイコンの色をアプリ全体の背景色である#FFF8F8を使用しました。また、今開いているページがわかるように「グローバルメニュー」自体の背景色は変えずにアイコンの背景色を#FFF8F8の丸にしてアイコンの色を#8B4A61にしてわかりやすくしました。
                    </p>
                </div>
                <h3 class="manga__title fade-in">全体のデザイン</h3>
                <div class="manga__video fade-in">
                    <video controls>
                        <source src="<?php echo get_theme_file_uri('./image/image_manga.mov'); ?>" type="video/mp4">
                        お使いのブラウザは video タグをサポートしていません。
                    </video>
                </div>
                <h3 class="manga__title fade-in">感想</h3>
                <p class="manga__text fade-in">初めてのアプリデザインでトップページなどのページのデザインだけではなくアイコンやアプリアイコンのデザインをしてアプリを作りことはとても大変だなと思いました。今回は今までデザインしてきた反省点も含めてコーディングことを考えながらデザインしました。一年生最後のデザイン制作でデザインが思いつかず躓いたりする部分もあったのでWebサイトを見て勉強したり、自分でバナーやWebサイトなどのデザインを考えてデザインの力を高めていこうと思います。</p>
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
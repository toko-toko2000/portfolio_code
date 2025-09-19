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
    <main class="charlies">
        <div class="charlies__inner">
            <div class="charlies__content">
                <h2 class="charlies__name">CHARLIE’S　Webサイト</h2>
                <div class="charlies__img">
                    <img src="<?php echo get_theme_file_uri('./image/image_charlies.webp'); ?>" alt="進級制作展の画像">
                </div>
                <dl class="charlies__detail detail">
                    <dt class="detail__table">期間<span>：</span></dt>
                    <dd class="detail__desc">2024年10月11日〜2025年2月6日（4ヶ月）</dd>
                </dl>
                <dl class="charlies__detail detail">
                    <dt class="detail__table">制作人数<span>：</span></dt>
                    <dd class="detail__desc">1人</dd>
                </dl>
                <dl class="charlies__detail detail">
                    <dt class="detail__table">担当範囲<span>：</span></dt>
                    <dd class="detail__desc">ヒアリング、企画、デザイン、コーディング、実装</dd>
                </dl>
                <dl class="charlies__detail detail">
                    <dt class="detail__table">使用ツール・使用技術<span>：</span></dt>
                    <dd class="detail__desc">HTML、CSS、Figma、Illustrator、Photoshop、JavaScript、WordPress</dd>
                </dl>
                <dl class="charlies__detail detail">
                    <dt class="detail__table">URL<span>：</span></dt>
                    <dd class="detail__desc"><a
                            href="https://mikotoy.vivian.jp/charlies/">https://mikotoy.vivian.jp/charlies/</a></dd>
                </dl>
                <h3 class="charlies__title fade-in">概要</h3>
                <p class="charlies__text fade-in">2025年2月6日に進級制作展が開催されました。私はカフェ「CHARLIE’S」様のWebサイトを制作させていただきました。</p>
                <h3 class="charlies__title fade-in">制作過程</h3>
                <p class="charlies__subtitle notop fade-in">ヒアリング</p>
                <p class="charlies__text fade-in">
                    ヒアリングシートを自分で製作し、実際にお店の方にお話を伺いました。お店の要望として「簡単に更新がしたい」、「装飾を一切せずにシンプルで大人っぽい、アメリカンなサイトにしたい」とのことでターゲットとしている客層をお聞きしたところ30代から40代の方ということがわかりました。ヒアリングしたことを踏まえてお店の雰囲気を崩さないようにしながら主に30代から40代の方の目に止まるようなWebサイトを目指しながら製作しました。
                </p>
                <p class="charlies__subtitle fade-in">配色</p>
                <p class="charlies__text fade-in">お店の雰囲気がわかるようにお店の壁の色や家具などに使われている色を使用しました。</p>
                <div class="charlies__color fade-in">
                    <img src="<?php echo get_theme_file_uri('./image/image_box1.webp'); ?>" alt="クリーム色の長方形の画像">
                    <img src="<?php echo get_theme_file_uri('./image/image_box2.webp'); ?>" alt="焦茶色の長方形の画像">
                    <img src="<?php echo get_theme_file_uri('./image/image_box3.webp'); ?>" alt="ターコイズブルー色の長方形の画像">
                    <img src="<?php echo get_theme_file_uri('./image/image_box4.webp'); ?>" alt="暗い赤色の長方形の画像">
                </div>
                <p class="charlies__subtitle fade-in">フォント</p>
                <p class="charlies__text fade-in">
                    アメリカンなサイトを作る上でアメリカのサイトを見た際にゴシック体が使用されているサイトが多かったのでNoto Sans JPを使用しました。
                </p>
                <p class="charlies__subtitle fade-in">工夫したところ</p>
                <p class="charlies__text fade-in">
                    代替テキストの記述・ユーザー補助機能名を記述しアクセシビリティを考慮しました。その結果「Page Speed
                    Insights」でのユーザー補助の点数のほか、おすすめの方法、SEOで100点になりました。
                </p>
                <div class="charlies__image fade-in">
                    <img src="<?php echo get_theme_file_uri('./image/image_youser.webp'); ?>" alt="ユーザー補助の点数の画像">
                    <img src="<?php echo get_theme_file_uri('./image/image_seo.webp'); ?>" alt="SEO検索の点数の画像">
                </div>
                <p class="charlies__subtitle fade-in">作品の説明</p>
                <div class="charlies__unit unit notop fade-in">
                    <video controls>
                        <source src="<?php echo get_theme_file_uri('./image/movie_charlies.mov'); ?>" type="video/mp4">
                        お使いのブラウザは video タグをサポートしていません。
                    </video>
                    <p class="unit__text">
                        アメリカンな雰囲気が出るように最初の内容と次の内容をジグザグに配置してアメリカのサイトに近づけられるようにしました。また、英語のタイトルと日本語のタイトルのジャンプ率を大きくしてユーザーにインパクトを与えられるようにしました。
                    </p>
                </div>
                <div class="charlies__unit unit fade-in">
                    <img src="<?php echo get_theme_file_uri('./image/image_button.webp'); ?>" alt="ボタン部分の画像">
                    <p class="unit__text">
                        リンクやページ移動を誘導するボタンを配置するにはどのページ・リンクに飛ぶのかを明確にして音声ブラウザで読み上げた時にわかりやすくなるようにしました。
                    </p>
                </div>
                <p class="charlies__subtitle fade-in">ロゴ作成</p>
                <div class="charlies__unit unit notop fade-in">
                    <img src="<?php echo get_theme_file_uri('./image/image_logo.webp'); ?>" alt="ロゴの画像">
                    <p class="unit__text">
                        お店のロゴがなかったので以前のサイトで使用されていたcentury Gothic体でCHARLIE’Sのロゴを製作しました。　
                    </p>
                </div>
                <p class="charlies__subtitle fade-in">名刺作成</p>
                <div class="charlies__unit unit notop fade-in">
                    <div class="unit__image">
                        <img src="<?php echo get_theme_file_uri('./image/image_card1.svg'); ?>" alt="名刺の表の画像">
                        <img src="<?php echo get_theme_file_uri('./image/image_card2.svg'); ?>" alt="名刺の裏の画像">
                    </div>
                    <p class="unit__text">
                        企業の方と名刺交換する時に使用する名刺をデザインしまいした。濃ゆいけれど淡いピンクを基調として文字は暗い赤色を使用しアクセントとしてゴールドを使用して可愛らしく大人っぽくなるように
                        しました。</p>
                </div>
                <p class="charlies__subtitle fade-in">展示パネル</p>
                <div class="charlies__photo fade-in">
                    <img src="<?php echo get_theme_file_uri('./image/image_panel.webp'); ?>" alt="A1展示パネルの画像">
                </div>
                <p class="charlies__title fade-in">感想</p>
                <p class="charlies__text fade-in">
                    初めてクライアントの方と打ち合わせをしながら一つのWebサイトを作るという課題で新しいことに挑戦できるというワクワク感もありましたが、それと同時にクライアントの方との認識のずれがないかなどを確認するのが大変だなと思いました。実際に進級制作展に来ていただいた企業の方にアドバイスをたくさんもらったので活かしてより良い作品を作っていこうと思います。今回のサイト制作ではWordPressを導入して実装したけれど今度はmicroCMSなど授業で習った技術以外にも挑戦していきたいと思いました。また、Webサイト制作を一からやってみてどのようなサイトにしたらお店の目標につながるかを意識して制作するのが難しかったのでマーケティングの知識も深めていこうと思います。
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
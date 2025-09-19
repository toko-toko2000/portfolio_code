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
    <main class="wafu">
        <div class="wafu__inner">
            <div class="wafu__content">
                <h2 class="wafu__name">和風サイト制作　虎威殿</h2>
                <div class="wafu__img">
                    <img src="<?php echo get_theme_file_uri('./image/image_wafu.webp'); ?>" alt="和風サイトのの画像">
                </div>
                <dl class="wafu__detail detail">
                    <dt class="detail__table">期間<span>：</span></dt>
                    <dd class="detail__desc">2024年10月24日〜2024年11月28日（1ヶ月4日）</dd>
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
                <h3 class="wafu__title fade-in">概要</h3>
                <p class="wafu__text fade-in">一年生の後期の授業の最初の課題で架空の和風カフェ「虎威殿」のWebサイトのデザインしました。</p>
                <h3 class="wafu__title fade-in">作品の設定</h3>
                <p class="wafu__text fade-in">
                    愛知県名古屋市名駅三丁目の古くから佇む古民家をリノベーションし、令和六年にオープン予定の「和風カフェ虎威殿」。江戸末期から明治・大正・昭和・平成・令和と五時代の名古屋駅お見守ってきた家屋からは、ゆったりとした時間の流れと古き良き日本の伝統を感じることができます。リニア駅の開発も進む、高層ビルと民家が立ち並ぶ名古屋の中心地に、ひときわ異彩を放つ日本伝統家屋の外観は、まさに時代を遡ってタイムスリップしたかのよう。収集家でもあるオーナー所属の水墨画や陶器など、日本芸術の逸品が飾られた店内に入ると、脈々と受け継がれてきた伝統を肌で感じられます。昼間のカフェメニューでは日本茶や和菓子を堪能でき、珈琲は国産豆を使用。もちろん軽い食事もいただけます。夕方になると18時からは、完全予約の夜のディナー、懐石コース料理を提供し、特別な夜を演出します。
                </p>
                <h3 class="wafu__title fade-in">制作過程</h3>
                <p class="wafu__subtitle notop fade-in">デザイン仕様書</p>
                <div class="manga__specification fade-in">
                    <img src="<?php echo get_theme_file_uri('./image/image_site_design.webp'); ?>" alt="デザイン仕様書">
                </div>
                <p class="wafu__subtitle fade-in">配色</p>
                <p class="wafu__text fade-in">和風サイトなので和色を主に使用しました</p>
                <div class="wafu__color fade-in">
                    <img src="<?php echo get_theme_file_uri('./image/image_box9.webp'); ?>" alt="憲法色の長方形の画像">
                    <img src="<?php echo get_theme_file_uri('./image/image_box10.webp'); ?>" alt="桜色の長方形の画像">
                    <img src="<?php echo get_theme_file_uri('./image/image_box11.webp'); ?>" alt="藍鼠色の長方形の画像">
                    <img src="<?php echo get_theme_file_uri('./image/image_box12.webp'); ?>" alt="黄金色の長方形の画像">
                </div>
                <p class="wafu__subtitle fade-in">フォント</p>
                <p class="wafu__text fade-in">配色やカフェの雰囲気が大人っぽい和な感じだったので游明朝体を使用しました。</p>
                <p class="wafu__subtitle fade-in">工夫したこと</p>
                <p class="wafu__text fade-in">
                    夜のディナーの案内の部分では他のメニュー部分と差別化できるように一気に雰囲気が変わる濡羽色を背景色にして文字を黄金色にして夜を演出できるようにしました。また、装飾の一つ一つに和風を感じられるようなデザインを意識しました。
                </p>
                <div class="wafu__image fade-in">
                    <img src="<?php echo get_theme_file_uri('./image/image_dinner.webp'); ?>" alt="夜のディナー部分の画像">
                    <img src="<?php echo get_theme_file_uri('./image/image_frame.webp'); ?>" alt="装飾の画像">
                </div>
                <p class="wafu__subtitle fade-in">作品の説明</p>
                <div class="wafu__unit unit notop fade-in">
                    <img src="<?php echo get_theme_file_uri('./image/image_wafu_firstvew.webp'); ?>" alt="ファーストビューの画像">
                    <p class="unit__text">ファーストビューはロゴ・キャッチコピー・グローバルメニューを入れてほしいという要望があったのでキャッチコピーを大きくして目立つようにしました。</p>
                </div>
                <div class="wafu__unit unit fade-in">
                    <img src="<?php echo get_theme_file_uri('./image/image_menu.webp'); ?>" alt="お品書きの部分">
                    <p class="unit__text">「お品書き」の部分では写真とテキスト範囲の境目をグラデーションにして重くならないようにしました。</p>
                </div>
                <div class="wafu__unit unit fade-in">
                    <img src="<?php echo get_theme_file_uri('./image/image_footer.webp'); ?>" alt="フッター部分の画像">
                    <p class="unit__text">「フッター」の部分ではSNSのアイコン以外の文字を白くして統一感が出るようにしました。また、サイト全体の色味が明るい雰囲気だったのでサイトの終わりを示すためにフッターの部分だけ配色を変えて雰囲気が一気に変わるようにしました。</p>
                </div>
                <h3 class="wafu__title fade-in">全体のデザイン</h3>
                <div class="wafu__design fade-in">
                    <img src="<?php echo get_theme_file_uri('./image/image_wafu_design.webp'); ?>" alt="和風サイトの全体のデザインの画像">
                </div>
                <h3 class="wafu__title fade-in">感想</h3>
                <p class="wafu__text fade-in">今回のデザイン制作ではほとんどがセンター揃いで動きがなくあまり面白くない印象になってしまいました。また、全体的に小さくなってしまい見やすさに欠けているなと思いました。私はデザインをするときに文字や画像やタイトルをセンター揃えにしてしまう癖があるのでこれからは、色々なサイトや広告のデザインを見て画像やテキスト、タイトルの配置を工夫していきたいです。そしてデザインをするだけではなくデザインしたものをコーディングしてコーディングスキルも高めていこうと思います。</p>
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
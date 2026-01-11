<?php get_header();?>
<?php
$pages_mv = get_posts( 'post_type=page&posts_per_page=1&include=588' );
foreach ( $pages_mv as $post ) :
  setup_postdata( $post );

  if ( have_rows( 'room' ) ): 
    while ( have_rows( 'room' ) ): the_row();
    $roomImageBig = get_sub_field( 'imageBig' );
    $roomImageFirst = get_sub_field( 'image01' );
    $roomImageSecond = get_sub_field( 'image02' );
    endwhile;
  endif; 

  if ( have_rows( 'dishe' ) ): 
    while ( have_rows( 'dishe' ) ): the_row();
    $disheImageBig = get_sub_field( 'imageBig' );
    $disheImageFirst = get_sub_field( 'image01' );
    $disheImageSecond = get_sub_field( 'image02' );
    endwhile;
  endif; 

  if ( have_rows( 'hotspring' ) ): 
    while ( have_rows( 'hotspring' ) ): the_row();
    $hotspringImageBig = get_sub_field( 'imageBig' );
    $hotspringImageFirst = get_sub_field( 'image01' );
    $hotspringImageSecond = get_sub_field( 'image02' );
    endwhile;
  endif; 

  $background = get_field('background');
  $planImg = get_field('planImg');
  $faqImg = get_field('faqImg');
  $infoImg = get_field('infoImg');
  $goodImg = get_field('goodImg');

endforeach; wp_reset_postdata(); ?>

<!-- idx_mainvisual -->
<section id="idx_mainvisual">
  <div class="mainvisual_contain">
    <div id="top_slider">
      <div id="slider" data-images='["<?php echo TMP_URL; ?>/images/top/TOPfv01.jpg","<?php echo TMP_URL; ?>/images/top/TOPfv02.jpg","<?php echo TMP_URL; ?>/images/top/TOPfv03.jpg","<?php echo TMP_URL; ?>/images/top/TOPfv04.jpg","<?php echo TMP_URL; ?>/images/top/TOPfv05.jpg","<?php echo TMP_URL; ?>/images/top/TOPfv06.jpg"]' data-disp="<?php echo TMP_URL; ?>/images/top/disp1.jpg"> </div>
    </div>
    <div class="mainvisual_info">
      <div class="mainvisual_left">
        <h1 class="logo"><a href="<?php echo SITE_URL; ?>"><img src="<?php echo TMP_URL; ?>/images/top/logo_yoko.png" width="250" alt="割烹旅館 清都"></a></h1>
        <p class="txt">太平洋と海に沈む夕日を一望する絶景宿<br> TEL : <a href="tel:+0470305030">0470-30-5030</a></p>
      </div>
      <div class="mainvisual_right">
        <h2 class="mainvisual_tlt">大人の隠れ処で<br> 非日常を楽しむ</h2>
      </div>
    </div>
  </div>
</section>

<!-- idx_about -->
<section id="idx_about">
  <div class="about_wrap">
    <div class="about_content js_effect">
      <div class="about_block">
        <h3 class="about_title"><span> 新鮮な海の幸と<br> 割烹ならではの<br> 手作り料理が楽しめる<br> 大人の隠れ処 </span></h3>
        <p class="about_desc">南房総にひっそりと佇む『割烹旅館 清都』。地元産にこだわった贅沢な割烹料理と、木のぬくもりを感じる和空間が“非日常の時間”を演出します。お風呂は大浴場の名物「死海塩風呂」のほか、各部屋に温泉の「露天・半露天風呂」もご用意。都会の喧騒を離れ、小さいお宿ならではの“おもてなし”をぜひご堪能ください。</p>
        <p class="btn_primary"><a href="<?php echo SITE_URL; ?>/about/">清都について</a></p>
      </div>
    </div>
    <div class="about_gallery js_effect">
      <div class="about_gallery_list">
        <div class="about_gallery_item">
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about01.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about02.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about03.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about04.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about05.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about06.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about07.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about08.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about09.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about10.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about11.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about12.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
        </div>
        <div class="about_gallery_item">
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about01.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about02.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about03.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about04.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about05.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about06.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about07.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about08.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about09.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about10.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about11.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about12.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
        </div>
      </div>
      <div class="about_gallery_list box_sp">
        <div class="about_gallery_item">
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about01.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about02.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about03.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about04.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about05.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about06.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about07.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about08.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about09.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about10.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about11.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about12.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
        </div>
        <div class="about_gallery_item">
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about01.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about02.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about03.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about04.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about05.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about06.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about07.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about08.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about09.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about10.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about11.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
          <figure class="about_gallery_img"><img src="<?php echo TMP_URL; ?>/images/top/image_about12.jpg" alt="割烹旅館 清都 | 新鮮な海の幸と割烹ならではの手作り料理が楽しめる大人の隠れ処"></figure>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- idx_room -->
<section class="box_content">
  <div class="box_cover"><img src="<?php echo $roomImageBig; ?>" alt="割烹旅館 清都 | お部屋"></div>
  <div class="box_wrap js_effect">
    <div class="box_detail">
      <div class="box_haft">
        <figure class="box_img"><img src="<?php echo $roomImageFirst; ?>" alt="割烹旅館 清都 | お部屋"></figure>
        <p class="box_desc">清都はプライベートを重視した「大人のお籠り宿」として、2020年7月に全面リニューアルを実施しました。ぬくもりあふれる和の空間で、潮騒のBGMとともに南房総の四季を肌で感じてください。</p>
        <p class="btn_primary"><a href="<?php echo SITE_URL; ?>/room/">詳しく見る</a></p>
      </div>
      <div class="box_haft">
        <div class="box_contain">
          <h3 class="h_title"><span class="jp">お部屋</span><span class="en">ROOM</span></h3>
        </div>
        <figure class="box_img box_pc"><img src="<?php echo $roomImageSecond; ?>" alt="割烹旅館 清都 | お部屋"></figure>
      </div>
    </div>
  </div>
</section>

<!-- idx_dishe -->
<section class="box_content">
  <div class="box_cover"><img src="<?php echo $disheImageBig; ?>" alt="割烹旅館 清都 | お料理"></div>
  <div class="box_wrap js_effect">
    <div class="box_detail reverse">
      <div class="box_haft">
        <figure class="box_img"><img src="<?php echo $disheImageFirst; ?>" alt="割烹旅館 清都 | お料理"></figure>
        <p class="box_desc">伊勢海老や鮑、金目鯛をはじめとする海の幸はもちろん、山の幸にも恵まれた南房総。食材は全て近郊の市場より毎朝直送。千産千消の海鮮懐石料理を「お部屋食」にてごゆるりとご堪能ください。</p>
        <p class="btn_primary"><a href="<?php echo SITE_URL; ?>/dishe/">詳しく見る</a></p>
      </div>
      <div class="box_haft">
        <div class="box_contain">
          <h3 class="h_title"><span class="jp">お料理</span><span class="en">DISHE</span></h3>
        </div>
        <figure class="box_img box_pc"><img src="<?php echo $disheImageSecond; ?>" alt="割烹旅館 清都 | お料理"></figure>
      </div>
    </div>
  </div>
</section>

<!-- idx_hot_spring -->
<section class="box_content hot_spring">
  <div class="box_cover"><img src="<?php echo $hotspringImageBig; ?>" alt="割烹旅館 清都 | お風呂"></div>
  <div class="box_wrap js_effect">
    <div class="box_detail">
      <div class="box_haft">
        <figure class="box_img"><img src="<?php echo $hotspringImageFirst; ?>" alt="割烹旅館 清都 | お風呂"></figure>
        <p class="box_desc">清都ではお部屋ごとに趣の異なる露天・半露天風呂をご用意しており、その全てが「温泉」です。大浴場は清都名物の「死海塩風呂」。イスラエル直輸入の死海の塩を100％使用し、美肌効果が期待できると女性に人気です。</p>
        <p class="btn_primary"><a href="<?php echo SITE_URL; ?>/hotspring/">詳しく見る</a></p>
      </div>
      <div class="box_haft">
        <div class="box_contain">
          <h3 class="h_title"><span class="jp">お風呂</span><span class="en">HOT SPRING</span></h3>
        </div>
        <figure class="box_img box_pc"><img src="<?php echo $hotspringImageSecond; ?>" alt="割烹旅館 清都 | お風呂"></figure>
      </div>
    </div>
  </div>
</section>

<!-- idx_intro -->
<section id="idx_intro">
  <div class="intro_group js_horizontal">
    <ul class="intro_list">
      <li class="intro_item first">
        <div class="intro_cover js_effect">
          <h3 class="intro_heading"> <span> 行き届いた気配りと伝統の味を守りたい<br> それぞれの趣がちがう<br> 『あなただけの特別な空間』<br> 心やすらぐ「ほっ」とする空間で<br> 大切な方とごゆっくりお過ごしください </span> </h3>
        </div>
        <div class="intro_item_cover box_sp"><img src="<?php echo $background; ?>" alt="割烹旅館 清都"></div>
      </li>
      <li class="intro_item">
        <div class="intro_haft"> <a href="<?php echo SITE_URL; ?>/plan/">
          <div class="intro_block">
            <div class="intro_wrap">
              <h3 class="intro_title"><span class="en">PLAN</span><span class="jp">プラン紹介</span></h3>
              <p class="intro_desc">清都では各種宿泊プランをご用意しております。宿泊のご予約は、当公式サイトからのご予約が最もお得です。</p>
            </div>
          </div>
          </a>
          <div class="intro_bg intro1">
            <img src="<?php echo $planImg; ?>" alt="割烹旅館 清都 | プラン紹介">
          </div>
        </div>
        <div class="intro_haft"> <a href="<?php echo SITE_URL; ?>/faq/">
          <div class="intro_block">
            <div class="intro_wrap">
              <h3 class="intro_title"><span class="en">Q&A</span><span class="jp">よくあるご質問</span></h3>
              <p class="intro_desc">施設や宿泊、お料理についてお客様よりよくお寄せいただくご質問をまとめました。宿泊をご検討の際にはぜひ参考にしてみてください。</p>
            </div>
          </div>
          </a>
          <div class="intro_bg intro2">
            <img src="<?php echo $faqImg; ?>" alt="割烹旅館 清都 | よくあるご質問">
          </div>
        </div>
        <div class="intro_haft"> <a href="<?php echo SITE_URL; ?>/information/">
          <div class="intro_block">
            <div class="intro_wrap">
              <h3 class="intro_title"><span class="en">INFORMATION</span><span class="jp">周辺情報</span></h3>
              <p class="intro_desc">清都の近隣には南房総の魅力を存分にご堪能いただける観光施設が多数ございます。海に、山に、南房総の魅力を存分にご堪能ください。</p>
            </div>
          </div>
          </a>
          <div class="intro_bg intro3">
            <img src="<?php echo $infoImg; ?>" alt="割烹旅館 清都 | 周辺情報">
          </div>
        </div>
        <div class="intro_haft"> <a href="<?php echo SITE_URL; ?>/goods/">
          <div class="intro_block">
            <div class="intro_wrap">
              <h3 class="intro_title"><span class="en">GOODS</span><span class="jp">オリジナル商品紹介</span></h3>
              <p class="intro_desc">清都オリジナルブランドの商品をご紹介いたします。店頭にて販売しておりますので、気になる商品がございましたらお気軽にお問い合わせください。</p>
            </div>
          </div>
          </a>
          <div class="intro_bg intro4">
            <img src="<?php echo $goodImg; ?>" alt="割烹旅館 清都 | オリジナル商品紹介">
          </div>
        </div>
      </li>
      <div class="intro_list_bg"><img src="<?php echo $background; ?>" alt="割烹旅館 清都"></div>
    </ul>
  </div>
</section>

<!-- idx_access -->
<section id="idx_access">
  <div class="access_group js_effect">
    <h3 class="h_title"><span class="jp">アクセス</span><span class="en">ACCESS</span></h3>
    <div class="access_wrap">
      <div class="access_map">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3272.037138378425!2d139.87029619999998!3d34.905517499999995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6017e54609347f2b%3A0xa2f18528f580c313!2z5Ymy54O55peF6aSo5riF6YO9!5e0!3m2!1sja!2sjp!4v1709698648902!5m2!1sja!2sjp" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
      <div class="access_content">
        <h4 class="access_title">割烹旅館 清都</h4>
        <div class="access_desc">
          <p>〒295-0103<br> 千葉県南房総市白浜町滝口6241</p>
          <p>TEL : <a href="tel:+0470305030">0470-30-5030</a></p>
          <p>FAX : 0470-30-5033</p>
          <p>MAIL : <a href="mailto:info@kiyoto.co.jp">info@kiyoto.co.jp</a></p>
        </div>
        <div class="access_desc">
          <p>【お車でお越しの場合】<br> JR内房線館山駅から車で20分。<br> 首都圏からはアクアライン＆富津<br> 館山道路経由で約100分。</p>
        </div>
        <div class="access_desc">
          <p>【送迎のご案内】</p>
          <p>TEL : <a href="tel:+0470305030">0470-30-5030</a></p>
          <p>館山・白浜町内は無料送迎させて<br> いただきます。お電話にてお問い<br> 合わせくださいませ。</p>
        </div>
      </div>
    </div>
    <p class="btn_primary center"><a href="<?php echo SITE_URL; ?>/access/">詳しく見る</a></p>
  </div>
</section>

<!-- idx_follow -->
<section id="idx_follow">
  <div class="inner js_effect">
    <h3 class="follow_title">Follow Us On</h3>
    <p class="follow_desc">清都の最新情報は、<br class="box_sp"> SNSよりご確認いただけます。</p>
    <div class="follow_wrap">
      <div class="follow_item">
        <div class="follow_block">
          <h4 class="follow_tlt"><a href="https://www.instagram.com/kappouryokan_kiyoto/?hl=ja" target="_blank" rel="noopener noreferrer"><span><img src="<?php echo TMP_URL; ?>/images/common/icon_instgaram.png" width="50" alt="割烹旅館 清都 | Instagram"></span>Instagram</a></h4>
          <div class="follow_instagram">
            <?php echo do_shortcode('[instagram-feed feed=2]'); ?>
          </div>
        </div>
      </div>
      <div class="follow_item">
        <div class="follow_block">
          <h4 class="follow_tlt"><a href="https://www.facebook.com/kiyoto11810/?ref=embed_page" target="_blank" rel="noopener noreferrer"><span><img src="<?php echo TMP_URL; ?>/images/common/icon_facebook.png" width="50" alt="割烹旅館 清都 | Facebook"></span>Facebook</a></h4>
          <div id="fb-root"></div>
          <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_GB/sdk.js#xfbml=1&version=v19.0" nonce="GKtPbnhl"></script>
          <div class="fb-page" data-href="https://www.facebook.com/kiyoto11810" data-tabs="timeline" data-width="400" data-height="534" data-small-header="false" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="false">
            <blockquote cite="https://www.facebook.com/kiyoto11810" class="fb-xfbml-parse-ignore"><a href="https://www.facebook.com/kiyoto11810">割烹旅館　清都（きよと）　南房総白浜</a></blockquote>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php get_footer(); ?>
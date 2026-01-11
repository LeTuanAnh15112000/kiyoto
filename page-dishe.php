<?php get_header(); ?>
<div class="p_dishe">
  <?php include('parts/modules-p-mainvisual.php');?>
  
  <!-- content start -->
  <div id="content"> 
    <!-- dishe_about -->
    <section id="dishe_about">
      <h3 class="dishe_about_title js_effect">
      南房総の新鮮な山海の幸を使った料理の数々｡<br>
      夕食・朝食ともに<br>
      「お部屋食」にてご堪能ください｡
      </h3>
      <div class="dishe_about_wrap js_effect">
        <div class="dishe_about_txt first">
          <p>
          お越しいただく皆さまに<br>
          ｢美味しかったよ。ごちそうさま」と<br>
          言っていただけるよう、<br>
          心をこめて調理致しております。<br>
          お食事をゆっくりお楽しみいただき<br>
          ｢お腹いっぱい」の満腹感とともに<br>
          旅の醍醐味を感じていただければ幸いです。
          </p>
        </div>
        <figure class="img_first is-intromove"><img src="<?php echo TMP_URL; ?>/images/dishe/dishe_about01.jpg" width="580" alt="南房総の新鮮な山海の幸を使った料理の数々。夕食・朝食ともに「お部屋食」にてご堪能ください。"></figure>
        <figure class="img_second is-intromove"><img src="<?php echo TMP_URL; ?>/images/dishe/dishe_about02.jpg" width="550" alt="南房総の新鮮な山海の幸を使った料理の数々。夕食・朝食ともに「お部屋食」にてご堪能ください。"></figure>
      </div>
      <div class="dishe_about_wrap">
        <figure class="img_third is-intromove"><img src="<?php echo TMP_URL; ?>/images/dishe/dishe_about03.jpg" width="680" alt="南房総の新鮮な山海の幸を使った料理の数々。夕食・朝食ともに「お部屋食」にてご堪能ください。"></figure>
        <div class="dishe_about_txt second">
          <p>
          自然の恵み・匠の技を<br>
          ｢千産千消」で味わう至福の時。<br>
          心を込めた美食と良いお酒で<br>
          清都の夜をお楽しみください。
          </p>
        </div>
        <figure class="img_fourth is-intromove"><img src="<?php echo TMP_URL; ?>/images/dishe/dishe_about04.jpg" width="480" alt="南房総の新鮮な山海の幸を使った料理の数々。夕食・朝食ともに「お部屋食」にてご堪能ください。"></figure>
      </div>
    </section>

    <!-- dishe_features -->
    <section id="dishe_features">
      <div class="inner">
        <div class="dishe_features_frame">
          <h4 class="dishe_features_title js_effect">地の恵みと真心こめた割烹料理</h4>
          <div class="dishe_features_txt js_effect">
            <p>南房総には、伊勢海老・鮑・金目鯛をはじめとする海の幸、菜の花・落花生・神戸レタス・里見和豚などの里の幸といった多くの新鮮食材がございます。旬の食材の旨味をいかした、こだわりのお料理でおもてなし致します。客室ダイニングにて『朝』『晩』ともにお部屋食をご用意いたします。お食事の際も気を遣わず、ごゆっくりお召し上がりくださいませ。<br>※お人数様によりお食事個室をご用意する場合がございます。</p>
          </div>
        </div>
      </div>
      <div class="dishe_features_slider">
        <div class="swiper-wrapper">
          <div class="swiper-slide"><img src="<?php echo TMP_URL ?>/images/dishe/dishe_features_img01.jpg" alt="地の恵みと真心こめた割烹料理"></div>
          <div class="swiper-slide"><img src="<?php echo TMP_URL ?>/images/dishe/dishe_features_img02.jpg" alt="地の恵みと真心こめた割烹料理"></div>
          <div class="swiper-slide"><img src="<?php echo TMP_URL ?>/images/dishe/dishe_features_img03.jpg" alt="地の恵みと真心こめた割烹料理"></div>
        </div>
        <div class="swiper-progress-bar"><span class="slide_progress-bar"></span></div>
      </div>
    </section>

    <!-- popular_plans -->
    <section id="popular_plans">
      <div class="inner">
        <h3 class="pages_mainttl js_effect">人気料理プラン<span class="en">POPULAR PLANS</span></h3>
        <p class="popular_plans_desc js_effect">当旅館でご提供するお食事は、宿泊プランごとにメニューが異なります。どのプランのお料理も素材選び・調理法・ボリュームに至るまで割烹旅館ならではの“料理へのこだわり”にぬかりはなく、第20回千葉県調理師会料理コンクールの最高賞「千葉県知事賞」の受賞歴もございます当館料理長が日々“真心を込めて”作り上げる自信作ばかりです。こちらでは、特にお料理が人気の宿泊プランをご紹介します。</p>
        <?php if ( have_rows( 'popular_plans' ) ): ?> 
        <ul class="popular_plans_list">
          <?php while ( have_rows( 'popular_plans' ) ): the_row();
          $name = get_sub_field( 'name' );
          $text = get_sub_field( 'text' );
          $image = get_sub_field( 'image' );
          $url_link = get_sub_field( 'url_link' );
          if(!empty($name)): ?>
          <li class="popular_plans_item js_effect">
            <?php if(!empty($image)): ?>
            <figure class="popular_plans_img"><img src="<?php echo $image; ?>" alt="清都の魅力"></figure>
            <?php endif; ?>
            <div class="popular_plans_block">
              <h4 class="popular_plans_title"><?php echo $name; ?></h4>
              <?php if(!empty($name)): ?>
              <p class="popular_plans_txt"><?php echo $text; ?></p>
              <?php endif; ?>
              <?php if(!empty($url_link)): ?>
              <p class="btn_primary"><a href="<?php echo $url_link; ?>" target="_blank" rel="noopener noreferrer">プランの詳細と空室情報</a></p>
              <?php endif; ?>
            </div>
          </li>
          <?php endif; ?>
          <?php endwhile; ?>
        </ul>
        <?php endif; ?>
        <p class="btn_primary center js_effect"><a href="https://asp.hotel-story.ne.jp/ver3d/planlist.asp?hcod1=81370&hcod2=001&mode=seek&clrmode=true&reffrom=" target="_blank" rel="noopener noreferrer">全てのプランを見る</a></p>
    </div>
    </section>

    <!-- dishe_gallery -->
    <?php if ( have_rows( 'gallery' ) ): ?>
    <section id="dishe_gallery">
      <h3 class="pages_mainttl js_effect">料理ギャラリー<span class="en">GALLERY</span></h3>
      <ul class="dishe_gallery_img js_effect">
        <?php while ( have_rows( 'gallery' ) ): the_row();
        $image = get_sub_field( 'image' );
        if(!empty($image)): ?>
          <li><a data-gall="gallery01" href="<?php echo $image; ?>" class="js-gallery"><img src="<?php echo $image; ?>" alt="料理ギャラリー"></a></li>
        <?php endif; endwhile; ?>
      </ul>
    </section>
    <?php endif; ?>

  </div> 
  <!-- content end --> 
</div>
<?php get_footer(); ?>

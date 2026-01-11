<?php get_header(); ?>
<div class="p_information">
  <?php include('parts/modules-p-mainvisual.php');?>
  
  <!-- content start -->
  <div id="content"> 
    <!-- tourist_facilities -->
    <section id="tourist_facilities">
      <h3 class="pages_mainttl js_effect">周辺施設のご紹介<span class="en">TOURIST FACILITIES</span></h3>
      <p class="tourist_facilities_txt js_effect">清都近隣の観光施設をご紹介いたします。<br>海に、山に、南房総の魅力を存分にご堪能くださいませ。</p>
      <ul class="facilities_list js_effect">
        <?php
        $custom_args = array(
          'post_type' => 'tourist-facilities',
          'posts_per_page' => -1,
          'post_status' => 'publish',
        );
        $post_array = get_posts( $custom_args );
        ?>
        <?php
        if ( $post_array ):
          foreach ( $post_array as $post ):
            setup_postdata( $post );

        $image = wp_get_attachment_image_src( get_post_thumbnail_id( $post->ID ), 'full' );
        if ( !$image ) {
          $image_url = get_theme_file_uri( "images/common/dummy.jpg" );
        } else {
          $image_url = $image[ 0 ];
        }

        $facilities_description = get_field( 'facilities_description' );
        $facilities_link = get_field( 'facilities_link' );
        ?>
        <li class="facilities_card">
          <div class="facilities_image">
            <?php if(!empty($facilities_link)): ?>
            <a href="<?php echo $facilities_link; ?>" target="_blank" rel="noopener noreferrer"><img src="<?php echo $image_url; ?>" alt="<?php the_title(); ?>"></a>
            <?php else: ?>
            <a href="javascript:void(0);"><img src="<?php echo $image_url; ?>" alt="<?php the_title(); ?>"></a>
            <?php endif; ?>
          </div>
          <h4 class="facilities_title">
            <?php the_title(); ?>
          </h4>
          <p class="facilities_txt"><?php echo $facilities_description; ?></p>
          <?php if(!empty($facilities_link)): ?>
          <p class="facilities_link"><a href="<?php echo $facilities_link; ?>" target="_blank" rel="noopener noreferrer"><?php echo $facilities_link; ?></a></p>
          <?php endif; ?>
        </li>
        <?php
        endforeach;
        wp_reset_postdata();
        endif;
        ?>
      </ul>
    </section>
    
    <!-- information_parallax -->
    <div id="information_parallax"  class="js_effect"> <img class="ukiyo" src="<?php echo TMP_URL ?>/images/information/information_parallax.jpg" alt="周辺情報"> </div>
    
    <!-- information_link -->
    <section id="information_link">
      <div class="inner">
        <h3 class="pages_mainttl js_effect">地域情報リンク集<span class="en">LINK</span></h3>
        <p class="information_link_txt js_effect">南房総を中心とした、各種ポータルサイト等をご紹介します。<br>オススメの観光・地域情報などが掲載されていますので、ぜひご活用ください。</p>
        <?php if ( have_rows( 'information_link' ) ): ?>
        <ul class="information_link_list js_effect">
          <?php
          while ( have_rows( 'information_link' ) ): the_row();
          $site_name = get_sub_field( 'site_name' );
          $url = get_sub_field( 'url' );
          ?>
          <?php if(!empty($site_name)): ?>
          <?php if(!empty($url)): ?>
          <li><a href="<?php echo $url; ?>" target="_blank" rel="noopener noreferrer"><span><?php echo $site_name; ?></span></a></li>
          <?php else: ?>
          <li><a href="javascript:void(0);"><span><?php echo $site_name; ?></span></a></li>
          <?php endif; ?>
          <?php endif; ?>
          <?php endwhile; ?>
        </ul>
        <?php endif; ?>
      </div>
    </section>
    
    <!-- information_intro -->
    <section id="information_intro"  class="js_effect">
      <div class="inner">
        <figure><img src="<?php echo TMP_URL ?>/images/information/information_intro_img01.jpg" alt="南房総白浜 割烹旅館『清都』のご紹介" width="1000"></figure>
        <h3 class="js_effect">Seasidehouse遊房のご紹介</h3>
        <div class="information_intro_txt js_effect">
          <p>「Seasidehouse遊房」は、豊かな自然に囲まれた南房総を遊びつくす拠点として最適なゲストハウスです。海水浴などのレジャーから釣り・サーフィン・研修や合宿など、様々な用途でご利用いただけるリーズナブルな宿泊施設です。施設内にはキャンプサイトもございます。東京からわずか2時間。千葉県南房総で皆さまのお越しを心よりお待ちしております。</p>
        </div>
        <p class="btn_primary js_effect"><a href="https://boso-asobo.com/" target="_blank" rel="noopener noreferrer">遊房のホームページ</a></p>
      </div>
    </section>
    
    <!-- information_gallery -->
    <div id="information_gallery"  class="js_effect">
      <div class="swiper-wrapper">
        <div class="swiper-slide"><img src="<?php echo TMP_URL ?>/images/information/information_gallery01.jpg" alt="周辺情報" width="525"></div>
        <div class="swiper-slide"><img src="<?php echo TMP_URL ?>/images/information/information_gallery02.jpg" alt="周辺情報" width="525"></div>
        <div class="swiper-slide"><img src="<?php echo TMP_URL ?>/images/information/information_gallery03.jpg" alt="周辺情報" width="525"></div>
        <div class="swiper-slide"><img src="<?php echo TMP_URL ?>/images/information/information_gallery04.jpg" alt="周辺情報" width="525"></div>
        <div class="swiper-slide"><img src="<?php echo TMP_URL ?>/images/information/information_gallery05.jpg" alt="周辺情報" width="525"></div>
      </div>
    </div>
  </div>
  <!-- content end --> 
</div>
<?php get_footer(); ?>
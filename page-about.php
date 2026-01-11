<?php get_header(); ?>
<div class="p_about">
  <?php include('parts/modules-p-mainvisual.php');?>
  
  <!-- content start -->
  <div id="content"> 
    
    <!-- about_info -->
    <section id="about_info">
      <div class="inner">
        <div class="about_info_wrap">
          <h3 class="about_info_title js_effect">房総の田舎へおかえりなさい</h3>
          <div class="about_info_desc js_effect">
            <p>南房総の海を眼前に望む<br>
              全<span>8</span>室の大人のおこもり宿がここ割烹旅館 清都です。</p>
            <p>全館畳敷きの館内。<br>
              宮大工の伝統技法が随所に見られ、<br>
              贅沢な木の素材をふんだんに使用しています。</p>
            <p>お部屋は全て趣きの異なる<span>8</span>室。<br>
              潮騒の響きと、朝と夕に変わりゆく空と海のコントラストを<br>
              心ゆくまで満喫してください。</p>
            <p>お楽しみのお料理は、宿自慢の海鮮懐石料理。<br>
              素材はすべて近郊の市場より毎朝仕入れています。<br>
              小さな宿だからできる手作りのお料理を<br>
              お部屋でお召し上がりいただけます。</p>
            <p>料理・湯・絶景を満喫できる大人のおこもり宿。<br>
              ゆっくりと羽を伸ばして、<br>
              特別な休日をお過ごしください。</p>
          </div>
        </div>
      </div>
    </section>
    
    <!-- about_gallery -->
    <section id="about_gallery">
      <?php if ( have_rows( 'sliderImg' ) ): ?>
      <div class="about_gallery_list js_effect">
        <div class="swiper-wrapper">
          <!-- start block -->
          <?php while ( have_rows( 'sliderImg' ) ): the_row();
          $image = get_sub_field( 'image' );
          if(!empty($image)): ?>
            <div class="swiper-slide"><img src="<?php echo $image; ?>" alt="清都について"></div>
          <?php endif; ?>
          <?php endwhile; ?>
          <!-- end block -->
          <!-- start block -->
          <?php while ( have_rows( 'sliderImg' ) ): the_row();
          $image = get_sub_field( 'image' );
          if(!empty($image)): ?>
            <div class="swiper-slide"><img src="<?php echo $image; ?>" alt="清都について"></div>
          <?php endif; ?>
          <?php endwhile; ?>
          <!-- end block -->
        </div>
      </div>
      <?php endif; ?>
      <div class="about_gallery_title js_effect">
        <h4>ふっと日常から離れたくなったとき、<br>
          懐かしの田舎へ帰りたくなったとき、<br>
          いつでも私たちはお帰りをお待ちしております。</h4>
      </div>
    </section>
    
    <!-- about_present -->
    <section id="about_present">
      <article class="card ser1">
        <div class="inner">
          <div class="about_present_txt">
            <p>おもてなすのは<br>
              南房総の旬を彩る海里の恵み</p>
            <p>スタッフのあったかい笑顔<br>
              田舎に帰ってきたような懐かしさ</p>
            <p>そして疲れをほぐす死海塩風呂</p>
          </div>
        </div>
      </article>
      <article class="card ser2">
        <div class="inner">
          <div class="about_present_txt">
            <p> 緑豊かな山道を抜けて<br>
              海を望むは南房総・白浜の一軒宿<br>
              一歩踏み入れれば至福のひととき<br>
              宮大工が手掛けた<br>
              木のぬくもり感じる、趣ある和室<br>
              異なるお風呂とお部屋食のプライベート空間<br>
              潮の香りと共に『まったり』と・・・ </p>
          </div>
        </div>
      </article>
      <article class="card ser3">
        <div class="inner">
          <div class="about_present_txt">
            <p> お部屋から望むは風景は<br>
              日々違う表情を魅せる太平洋と<br>
              海の向こうの伊豆七島<br>
              目の前の海に沈む夕日<br>
              南房総白浜の絶景 </p>
            <p> 時の流れを忘れさせる<br>
              憩いの時間をお約束します<br>
            </p>
          </div>
        </div>
      </article>
      <article class="card ser4">
        <div class="inner">
          <div class="about_present_txt">
            <p>お料理は料理長の渡辺敏雄が<br>
              地産地消にこだわった四季折々の旬を巧みに表現</p>
            <p>素材はすべて近郊の市場より毎朝仕入れています</p>
            <p>心を込めた美食と良いお酒で<br>
              清都の夜をお楽しみください</p>
          </div>
        </div>
      </article>
      <div class="present_photo">
        <div class="item present1"></div>
        <div class="item present2"></div>
        <div class="item present3"></div>
        <div class="item present4"></div>
      </div>
    </section>
    
    <!-- about_attraction -->
    <section id="about_attraction">
      <div class="inner">
        <h3 class="pages_mainttl js_effect">清都の魅力<span class="en">ATTRACTION</span></h3>
        <ul class="about_attraction_link">
          <li class="about_attraction_item js_effect">
            <figure class="about_attraction_img"><img src="<?php echo TMP_URL; ?>/images/about/image_attraction01.jpg" alt="お部屋"></figure>
            <div class="about_attraction_block">
              <h4 class="about_attraction_title">お部屋</h4>
              <p class="about_attraction_txt">宮大工の匠の技が随所に光る「なごみ」の空間</p>
              <p class="about_attraction_btn"><a href="<?php echo SITE_URL; ?>/room/"><span>詳しく見る</span></a></p>
            </div>
          </li>
          <li class="about_attraction_item js_effect">
            <figure class="about_attraction_img"><img src="<?php echo TMP_URL; ?>/images/about/image_attraction02.jpg" alt="お料理"></figure>
            <div class="about_attraction_block">
              <h4 class="about_attraction_title">お料理</h4>
              <p class="about_attraction_txt">旬の「獲れたての鮮魚」を活かした料理長自慢の創作料理</p>
              <p class="about_attraction_btn"><a href="<?php echo SITE_URL; ?>/dishe/"><span>詳しく見る</span></a></p>
            </div>
          </li>
          <li class="about_attraction_item js_effect">
            <figure class="about_attraction_img"><img src="<?php echo TMP_URL; ?>/images/about/image_attraction03.jpg" alt="お風呂"></figure>
            <div class="about_attraction_block">
              <h4 class="about_attraction_title">お風呂</h4>
              <p class="about_attraction_txt">海風を感じる「半露天風呂付客室」と「死海塩風呂」でデトックスタイムを…</p>
              <p class="about_attraction_btn"><a href="<?php echo SITE_URL; ?>/hotspring/"><span>詳しく見る</span></a></p>
            </div>
          </li>
        </ul>
      </div>
    </section>
    
    <!-- about_attraction -->
    <section id="about_movie">
      <div class="inner">
        <h3 class="pages_mainttl js_effect">イメージムービー<span class="en">IMAGE MOVIE</span></h3>
        <div class="about_movie_group js_effect"> <a class="is-youtube" data-autoplay="true" data-vbtype="video" href="https://youtu.be/JyYTRZoIR7g?si=uPu2xLq_swZ7ROIE">
          <div class="about_movie_block">
            <p class="about_movie_txt">清都のイメージムービーを見る<span>（クリックすると音声と共に動画が再生されます）</span></p>
            <p class="about_movie_play"><span><img src="<?php echo TMP_URL; ?>/images/about/icon_play_movie.svg" width="78" alt="清都のイメージムービーを見る（クリックすると音声と共に動画が再生されます）"></span></p>
          </div>
          <div id="player"></div>
          </a> </div>
      </div>
    </section>
    
    <!-- about_attraction -->
    <section id="summary_table">
      <div class="inner">
        <h3 class="pages_mainttl js_effect">施設・サービス概要<span class="en">SUMMARY TABLE</span></h3>
        <?php if ( have_rows( 'summary_table' ) ): ?>
        <table class="tb_block custom js_effect">
          <tbody>
            <?php
            while ( have_rows( 'summary_table' ) ): the_row();
            $item = get_sub_field( 'item' );
            $content = get_sub_field( 'content' );
            if ( !empty( $item ) ): ?>
            <tr>
              <th><?php echo $item; ?></th>
              <td><?php echo $content; ?></td>
            </tr>
            <?php endif; ?>
            <?php endwhile; ?>
          </tbody>
        </table>
        <?php endif; ?>
      </div>
      <div class="summary_table_bg"></div>
    </section>
  </div>
  <!-- content end --> 
</div>
<?php get_footer(); ?>

<?php get_header(); ?>
<div class="p_plan">
  <?php include('parts/modules-p-mainvisual.php');?>
  <!-- content start -->
  <div id="content">
    <section id="plan_info">
      <div class="inner">
        <h4 class="plan_info_tlt js_effect"> 宿泊のご予約は、当公式サイトからのご予約が最もお得です。<br>
          1日8組限定。宮大工が手がけた上質な空間で「大人の時間」をご堪能いただくために、<br>
          お子さま連れのご宿泊はお断りしております。<br>
          大切な方との「特別な時間」を、どうぞごゆっくりお過ごしくださいませ。 </h4>
        <?php if ( have_rows( 'block_contents' ) ): ?>
        <ul class="plan_list">
          <?php
          while ( have_rows( 'block_contents' ) ): the_row();
          $name_plan = get_sub_field( 'name_plan' );
          $image = get_sub_field( 'image' );
          $text = get_sub_field( 'text' );
          $url_link = get_sub_field( 'url_link' );
          if ( !empty( $name_plan ) ): ?>
          <li class="plan_item js_effect">
            <h5 class="plan_title"><?php echo $name_plan; ?></h5>
            <div class="plan_block">
              <?php if(!empty($image)): ?>
              <figure class="plan_img"><img src="<?php echo $image; ?>" width="600" alt="割烹旅館 清都｜プラン紹介"></figure>
              <?php endif; ?>
              <div class="plan_content">
                <?php if(!empty($text)): ?>
                <div class="plan_desc"><p><?php echo $text; ?></p></div>
                <?php endif; ?>
                <p class="btn_primary"><a href="<?php echo $url_link; ?>" target="_blank" rel="noopener noreferrer">プランの詳細と空室情報</a></p>
              </div>
            </div>
          </li>
          <?php endif; ?>
          <?php endwhile; ?>
          <?php endif; ?>
        </ul>
        <p class="plan_list_txt js_effect"><a href="https://asp.hotel-story.ne.jp/ver3d/planlist.asp?hcod1=81370&hcod2=001&mode=seek&clrmode=true&reffrom=" target="_blank" rel="noopener noreferrer">こちらの公式予約サイト</a>からも全プランの一覧をご覧いただけます。<br>宿泊に関するご相談やご質問等、電話・メール・<a href="<?php echo SITE_URL; ?>/contact">お問い合わせフォーム</a>よりお気軽にお問い合わせください。 </p>
      </div>
    </section>
  </div>
  <!-- content end --> 
</div>
<?php get_footer(); ?>

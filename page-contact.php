<?php get_header(); ?>
<div class="p_contact">
  <?php include('parts/modules-p-mainvisual.php'); ?>
  <!-- content start -->
  <div id="content"> 
    <!-- contact_info -->
    <section id="contact_info" class="js_effect">
      <div class="inner">
        <p class="contact_txt">当館へのお問い合わせは、以下のお問い合わせフォームにて承っております。<br>
          お問い合わせ内容によっては、返答までにお時間をいただく場合がございます。<br>
          送信してから3日経っても返答が無い場合には、お手数ですが再度ご連絡くださいませ。<br>
          ご予約はお電話または<a href="https://asp.hotel-story.ne.jp/ver3d/planlist.asp?hcod1=81370&hcod2=001&mode=seek&clrmode=true&reffrom=" target="_blank" rel="noopener noreferrer">こちら</a>より承っております。</p>
        <p class="contact_phone"><a href="tel:0470305030"><span>TEL. </span>0470-30-5030</a></p>
      </div>
      <div class="follow_instagram">
            <?php echo do_shortcode('[instagram-feed feed=2]'); ?>
          </div>
    </section>
    
    <!-- contact_box -->
    <section id="contact_box">
      <div class="inner js_effect">
        <div id="contact_form"> <?php echo do_shortcode('[contact-form-7 id="96e7820" title="お問い合わせ"]'); ?> </div>
      </div>
    </section>
  </div>
  <!-- content end --> 
</div>
<?php get_footer(); ?>

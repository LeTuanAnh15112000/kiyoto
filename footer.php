</main>
<!-- main end -->

<footer id="footer">
  <div class="btn_reservation"> 
    <a href="https://asp.hotel-story.ne.jp/ver3d/planlist.asp?hcod1=81370&hcod2=001&mode=seek&clrmode=true&reffrom=" target="_blank" rel="noopener noreferrer">
      <p>ベストレート保証<br><span class="big">ご予約はこちら</span></p>
      <img src="<?php echo TMP_URL; ?>/images/footer/best_rate.png" width="70" alt="ベストレート保証 | ご予約はこちら">
    </a> 
  </div>
  <?php if (is_page( 'contact' ) == false): ?>
    <section class="box_connect">
      <div class="box_connect_item js_effect"> <a href="<?php echo SITE_URL; ?>/reservation/">
        <figure class="box_connect_bg"> <img src="<?php echo TMP_URL; ?>/images/footer/background_reservation.jpg" alt="割烹旅館 清都｜ご予約はこちら"> </figure>
        <div class="box_connect_wrap">
          <h3 class="box_connect_heading">RESERVATION</h3>
          <div class="box_connect_block">
            <h4 class="box_connect_tlt">ご予約はこちら</h4>
            <p class="box_connect_desc">専用フォームに必要事項をご記入いただくことで<br>
              人数やご予算に応じた宿泊プランをご案内します。</p>
          </div>
        </div>
        </a> </div>
      <div class="box_connect_item reverse js_effect"> <a href="<?php echo SITE_URL; ?>/contact/">
        <figure class="box_connect_bg"> <img src="<?php echo TMP_URL; ?>/images/footer/background_contact.jpg" alt="割烹旅館 清都｜お問い合わせはこちら"> </figure>
        <div class="box_connect_wrap">
          <h3 class="box_connect_heading">CONTACT</h3>
          <div class="box_connect_block">
            <h4 class="box_connect_tlt">お問い合わせはこちら</h4>
            <p class="box_connect_desc">旅館に関するお問い合わせやご質問など、<br>
              お気軽にお問い合わせください。</p>
          </div>
        </div>
        </a> </div>
    </section>
  <?php endif; ?>
  <div class="footer_space"> <img src="<?php echo TMP_URL; ?>/images/footer/background_space.jpg" alt="割烹旅館 清都"> </div>
  <div class="box_info">
    <div class="inner js_effect">
      <div class="box_info_haft">
        <div class="box_info_block">
          <ul class="box_info_nav">
            <li><a href="<?php echo SITE_URL; ?>">ホーム</a></li>
            <li><a href="<?php echo SITE_URL; ?>/about/">清都について</a></li>
            <li><a href="<?php echo SITE_URL; ?>/room/">お部屋</a></li>
            <li><a href="<?php echo SITE_URL; ?>/dishe/">お料理</a></li>
            <li><a href="<?php echo SITE_URL; ?>/hotspring/">お風呂</a></li>
            <li><a href="<?php echo SITE_URL; ?>/plan/">プラン紹介</a></li>
          </ul>
          <ul class="box_info_nav">
            <li><a href="<?php echo SITE_URL; ?>/reservation/">宿泊予約</a></li>
            <li><a href="<?php echo SITE_URL; ?>/faq/">よくあるご質問</a></li>
            <li><a href="<?php echo SITE_URL; ?>/information/">周辺情報</a></li>
            <li><a href="<?php echo SITE_URL; ?>/goods/">オリジナル商品紹介</a></li>
            <li><a href="<?php echo SITE_URL; ?>/access/">アクセス</a></li>
            <li><a href="<?php echo SITE_URL; ?>/contact/">お問い合わせ</a></li>
          </ul>
        </div>
        <p class="box_info_privacy"><a href="<?php echo SITE_URL; ?>/privacy/">プライバシーポリシー</a></p>
        <address class="box_info_address">&copy; 2024 FUJIMOTO co.,Ltd.</address>
      </div>
      <div class="box_info_haft">
        <div class="box_info_about">
          <p class="txt"> 郵便番号　二九五－〇一〇三<br>
            千葉県南房総市白浜町滝口六二四一<br>
            <a href="https://maps.app.goo.gl/C5gR7WnzLXEL36247" target="_blank" rel="noopener noreferrer">Google Map<i></i></a><br>
            運営会社　株式会社ふじもと </p>
          <p class="logo">
            <a href="<?php echo SITE_URL; ?>">
              <img src="<?php echo TMP_URL; ?>/images/footer/logo.png" width="67" alt="割烹旅館 清都">
              <img src="<?php echo TMP_URL; ?>/images/footer/logo_tate.png" width="72" alt="割烹旅館 清都">
            </a>
          </p>
        </div>
        <div class="box_info_connect">
          <div class="box_info_contact">
            <div class="box_info_contact_block">
              <p><span>電話</span><a href="tel:0470305030">0470-30-5030</a></p>
              <p><span>FAX</span>0470-30-5033</p>
              <p><span>メール</span><a class="mail" href="mailto:info@kiyoto.co.jp">info@kiyoto.co.jp</a></p>
            </div>
          </div>
          <div class="box_info_follow"> <span class="txt">follow us</span>
            <div class="box_info_follow_block"> <a href="https://www.instagram.com/kappouryokan_kiyoto/?hl=ja" target="_blank" rel="noopener noreferrer"><img src="<?php echo TMP_URL; ?>/images/footer/icon_instagram.png" width="16" alt="割烹旅館 清都 | instagram"></a> <span class="space">／</span> <a href="https://www.facebook.com/kiyoto11810/?ref=embed_page" target="_blank" rel="noopener noreferrer"><img src="<?php echo TMP_URL; ?>/images/footer/icon_facebook.png" width="16" alt="割烹旅館 清都 | facebook"></a> </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</footer>
<input type="hidden" id="url" name="<?php echo TMP_URL; ?>">
<?php wp_footer(); ?>
</div>
</body></html>
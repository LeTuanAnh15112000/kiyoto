<?php get_header(); ?>
<div class="p_access">
  <?php include('parts/modules-p-mainvisual.php');?>
  
  <!-- content start -->
  <div id="content"> 
    <!-- access_map -->
    <section id="access_map">
      <div class="inner">
        <h3 class="pages_mainttl js_effect">アクセスマップ<span class="en">ACCESS MAP</span></h3>
        <div class="access_map_iframe js_effect">
          <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d13088.147852203923!2d139.8599965!3d34.9055219!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6017e54609347f2b%3A0xa2f18528f580c313!2z5Ymy54O55peF6aSo5riF6YO9!5e0!3m2!1sja!2sjp!4v1711531413249!5m2!1sja!2sjp" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <div class="access_map_block js_effect">
          <h4 class="access_map_title">割烹旅館 清都</h4>
          <div class="access_map_desc">
            <p>〒295-0103 千葉県南房総市白浜町滝口&nbsp;6241</p>
            <p><a href="tel:+0470305030">TEL : 0470-30-5030</a>&nbsp;&nbsp;<br class="box_sp">FAX : 0470-30-5033</p>
          </div>
        </div>
      </div>
    </section>

    <!-- access_info -->
    <section id="access_info">
      <div class="inner">
        <h3 class="pages_mainttl js_effect">アクセス情報<span class="en">ACCESS INFORMATION</span></h3>
        <ul class="access_info_list">
          <li class="access_info_item">
            <h4 class="access_info_title js_effect">お車でお越しの場合</h4>
            <div class="access_info_wrap">
              <ul class="access_info_area">
                <li class="access_info_area_item js_effect">
                  <h5 class="access_info_area_tlt">【東京・川崎方面から】</h5>
                  <figure class="access_diagram">
                    <img src="<?php echo TMP_URL; ?>/images/access/access_diagram01.png" alt="【東京・川崎方面から】">
                  </figure>
                  <p class="access_info_area_desc">JR&nbsp;内房線館山駅から車で&nbsp;20分。<br>首都圏からはアクアライン＆富津館山道路経由で約&nbsp;100分。</p>
                </li>
                <li class="access_info_area_item js_effect">
                  <h5 class="access_info_area_tlt">【千葉方面から】</h5>
                  <figure class="access_diagram">
                    <img src="<?php echo TMP_URL; ?>/images/access/access_diagram02.png" alt="【千葉方面から】">
                  </figure>
                  <p class="access_info_area_desc">JR&nbsp;内房線館山駅から車で&nbsp;20分。<br>千葉駅からは京葉道路＆富津館山道路経由で約&nbsp;90分。</p>
                </li>
                <li class="access_info_area_item js_effect">
                  <h5 class="access_info_area_tlt">【神奈川方面から（フェリー併用）】</h5>
                  <figure class="access_diagram">
                    <img src="<?php echo TMP_URL; ?>/images/access/access_diagram03.png" alt="【神奈川方面から（フェリー併用）】">
                  </figure>
                  <p class="access_info_area_desc">JR&nbsp;内房線館山駅から車で&nbsp;20分。<br>久里浜から金谷まで東京湾フェリーを利用し、館山自動車道経由で約&nbsp;90分。</p>
                  <div class="access_info_box js_effect">
                    <figure class="access_info_box_img"><img src="<?php echo TMP_URL; ?>/images/access/access_box.jpg" alt="6kWのEV充電器を導入"></figure>
                    <div class="access_info_box_block">
                      <h6 class="access_info_box_title">6kWのEV充電器を導入</h6>
                      <p class="access_info_box_desc">清都では環境に配慮した取り組みの一環として、旅館の宿泊者向け駐車場に6kWの普通充電器「EV充電エネチェンジ」を2基設置しております。車でお越しのお客様はどなたでもご利用いただくことが可能です。</p>
                    </div>
                  </div>
                </li>
              </ul>
            </div>
          </li>
          <li class="access_info_item">
            <h4 class="access_info_title js_effect">お車以外でお越しの場合</h4>
            <div class="access_info_wrap">
              <ul class="access_info_area">
                <li class="access_info_area_item js_effect">
                  <h5 class="access_info_area_tlt">【東京方面から電車をご利用の場合】</h5>
                  <figure class="access_diagram">
                    <img src="<?php echo TMP_URL; ?>/images/access/access_diagram04.png" alt="【東京方面から電車をご利用の場合】">
                  </figure>
                  <p class="access_info_area_desc">東京駅八重洲南口―＜房総なのはな13号(安房白浜行)＞―館山駅（約1時間50分）<br>東京駅―＜総武線快速＞―千葉駅―＜内房線＞―館山駅（約2時間30分）</p>
                  <ul class="access_info_btn">
                    <?php $linkUrl_01 = get_field('linkurl_01') ; if (!empty($linkUrl_01)) : ?>
                    <li class="access_info_btn_item btn_primary"><a href="<?php echo $linkUrl_01; ?>" target="_blank" rel="noopener noreferrer">東京駅から千葉駅への時刻表</a></li>
                    <?php endif; ?>
                    <?php $linkUrl_02 = get_field('linkurl_02') ; if (!empty($linkUrl_02)) : ?>
                    <li class="access_info_btn_item btn_primary"><a href="<?php echo $linkUrl_02; ?>" target="_blank" rel="noopener noreferrer">千葉駅から館山駅への時刻表</a></li>
                    <?php endif; ?>
                  </ul>
                </li>
                <li class="access_info_area_item js_effect">
                  <h5 class="access_info_area_tlt">【高速バスをご利用の場合】</h5>
                  <figure class="access_diagram">
                    <img src="<?php echo TMP_URL; ?>/images/access/access_diagram05.png" alt="【高速バスをご利用の場合】">
                  </figure>
                  <ul class="access_info_btn">
                    <?php $linkUrl_03 = get_field('linkurl_03') ; if (!empty($linkUrl_03)) : ?>
                    <li class="access_info_btn_item btn_primary"><a href="<?php echo $linkUrl_03; ?>" target="_blank" rel="noopener noreferrer">バスタ新宿からの時刻表</a></li>
                    <?php endif; ?>
                    <?php $linkUrl_04 = get_field('linkurl_04') ; if (!empty($linkUrl_04)) : ?>
                    <li class="access_info_btn_item btn_primary"><a href="<?php echo $linkUrl_04; ?>" target="_blank" rel="noopener noreferrer">その他高速バスの時刻表</a></li>
                    <?php endif; ?>
                  </ul>
                </li>
              </ul>
            </div>
          </li>
        </ul>
      </div>
    </section>

    <!-- access_about -->
    <div class="access_about">
      <div class="inner">
        <div class="access_about_group js_effect">
          <div class="access_about_txt">
            <p>公共機関を利用してお越しいただくお客様を対象に「JR館山駅から宿までの無料送迎」を実施しております。<br>
            ご希望のお客様は「ご宿泊当日の正午まで」に事前予約をお願いします。館山駅の到着予定時間もお知らせください。<br>
            また、館山駅以外でも千倉駅や近隣施設へもお迎えに上がることが可能ですので、お気軽にお問い合わせください。<br>
            送迎に関するお問い合わせ・ご予約は下記番号までご連絡ください。</p>
          </div>
          <p class="access_about_tel"><a href="tel:+0470305030"><span>TEL.&nbsp;</span>0470-30-5030</a></p>
        </div>
      </div>
    </div>
  </div>
  <!-- content end --> 
</div>
<?php get_footer(); ?>

<?php get_header(); ?>
<div class="p_goods">
  <?php include('parts/modules-p-mainvisual.php');?>
  
  <!-- content start -->
  <div id="content"> 
    <!-- goods_info -->
    <section id="goods_info">
      <div class="inner">
        <h4 class="goods_info_ttl js_effect">清都では様々なオリジナル商品を店頭にて販売しております。<br>
        ご購入のお問い合わせ、ご注文は電話・メール・<a href="<?php echo SITE_URL; ?>/contact">お問い合わせフォーム</a>よりお願い致します。</h4>
        <p class="goods_info_note js_effect">※表示価格は全て税込価格です。</p>
        <ul class="goods_product_list">
          <?php
            $custom_args = array(
              'post_type' => 'product-intro',
              'posts_per_page' => -1,
              'post_status' => 'publish',
            );
            $query = new WP_Query( $custom_args );
            if ( $query->have_posts() ):
              while ( $query->have_posts() ):
                $query->the_post();
                $linkProduct = get_field( 'linkProduct' );
            ?>
            <li class="goods_product_item js_effect">
              <iframe frameborder="0" src="<?php echo $linkProduct; ?>/widget/large"></iframe>
            </li>
            <?php
            endwhile;
            endif;
            wp_reset_postdata();
          ?>
        </ul>
        <p class="btn_primary center js_effect"><a href="<?php echo SITE_URL; ?>/contact">お問い合わせはこちら</a></p>
      </div>
    </section>
  </div>
  <!-- content end --> 
</div>
<?php get_footer(); ?>
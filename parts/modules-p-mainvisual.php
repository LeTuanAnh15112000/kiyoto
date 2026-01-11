<?php
$pages_mv = get_posts( 'post_type=page&posts_per_page=1&include=558' );
foreach ( $pages_mv as $post ) :
  setup_postdata( $post );
  $aboutMainvisual = get_field('aboutMainvisual');
  $roomMainvisual = get_field('roomMainvisual');
  $disheMainvisual = get_field('disheMainvisual');
  $hotspringMainvisual = get_field('hotspringMainvisual');
  $planMainvisual = get_field('planMainvisual');
  $faqMainvisual = get_field('faqMainvisual');
  $informationMainvisual = get_field('informationMainvisual');
  $goodMainvisual = get_field('goodMainvisual');
  $accessMainvisual = get_field('accessMainvisual');
  $reverseMainvisual = get_field('reverseMainvisual');
  $contactMainvisual = get_field('contactMainvisual');
  $privacyMainvisual = get_field('privacyMainvisual');
?>
<?php endforeach; wp_reset_postdata(); ?>

<!-- p_mainvisual -->
<section id="p_mainvisual">
  <?php if ( is_page( 'faq' ) ){ ?>
  <div class="inner">
    <h2>よくあるご質問</h2>
  </div>
  <figure class="mainvisual_cover"><img src="<?php echo $faqMainvisual; ?>" alt="よくあるご質問"></figure>
  <?php } else if ( is_page( 'privacy' ) ){ ?>
  <div class="inner">
    <h2>プライバシーポリシー</h2>
  </div>
  <figure class="mainvisual_cover"><img src="<?php echo $privacyMainvisual; ?>" alt="プライバシーポリシー"></figure>
  <?php } else if ( is_page( 'contact' ) ){ ?>
  <div class="inner">
    <h2>お問い合わせ</h2>
  </div>
  <figure class="mainvisual_cover"><img src="<?php echo $contactMainvisual; ?>" alt="お問い合わせ"></figure>
  <?php } else if ( is_page( 'reservation' ) ){ ?>
  <div class="inner">
    <h2>宿泊予約</h2>
  </div>
  <figure class="mainvisual_cover"><img src="<?php echo $reverseMainvisual; ?>" alt="宿泊予約"></figure>
  <?php } else if ( is_page( 'information' ) ){ ?>
  <div class="inner">
    <h2>周辺情報</h2>
  </div>
  <figure class="mainvisual_cover"><img src="<?php echo $informationMainvisual; ?>" alt="周辺情報"></figure>
  <?php } else if ( is_page( 'goods' ) ){ ?>
  <div class="inner">
    <h2>オリジナル商品紹介</h2>
  </div>
  <figure class="mainvisual_cover"><img src="<?php echo $goodMainvisual; ?>" alt="オリジナル商品紹介"></figure>
  <?php } else if ( is_page( 'about' ) ){ ?>
  <div class="inner">
    <h2>清都について</h2>
  </div>
  <figure class="mainvisual_cover"><img src="<?php echo $aboutMainvisual; ?>" alt="清都について"></figure>
  <?php } else if ( is_page( 'access' ) ){ ?>
  <div class="inner">
    <h2>アクセス</h2>
  </div>
  <figure class="mainvisual_cover"><img src="<?php echo $accessMainvisual; ?>" alt="アクセス"></figure>
  <?php } else if ( get_post_type( get_the_ID() ) == 'room' ){ ?>
  <div class="inner">
    <h2>お部屋</h2>
  </div>
  <figure class="mainvisual_cover"><img src="<?php echo $roomMainvisual; ?>" alt="アクセス"></figure>
  <?php } else if ( is_page( 'dishe' ) ){ ?>
  <div class="inner">
    <h2>お料理</h2>
  </div>
  <figure class="mainvisual_cover"><img src="<?php echo $disheMainvisual; ?>" alt="お料理"></figure>
  <?php } else if ( is_page( 'plan' ) ){ ?>
  <div class="inner">
    <h2>プラン紹介</h2>
  </div>
  <figure class="mainvisual_cover"><img src="<?php echo $planMainvisual; ?>" alt="プラン紹介"></figure>
  <?php } else if ( is_page( 'hotspring' ) ){ ?>
  <div class="inner">
    <h2>お風呂</h2>
  </div>
  <figure class="mainvisual_cover"><img src="<?php echo $hotspringMainvisual; ?>" alt="お風呂"></figure>
  <?php } ?>
</section>


<?php
include( TEMPLATEPATH . '/inc/constants.php' );
?>
<!doctype html>
<html lang="ja">
<head prefix="og: http://ogp.me/ns# fb: http://ogp.me/ns/fb# article: http://ogp.me/ns/article#">
<meta charset="<?php bloginfo('charset'); ?>">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="format-detection" content="telephone=no">
<?php include('inc/meta.php'); ?>
<link rel="pingback" href="<?php bloginfo('pingback_url'); ?>" />
<?php wp_head(); ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@400..800&family=Shippori+Mincho:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<?php
$pageClass = "";
$pageID = "";
if ( is_404() ) {
  $pageClass = "pages";
} else if ( get_post_type( get_the_ID() ) == 'room' && is_single() ) {
  $pageClass = "pages room-details";
  $pageID = "room";
} else if ( get_post_type( get_the_ID() ) == 'room' ) {
  $pageClass = "pages room";
  $pageID = "room";
} else if ( is_front_page() == false || is_home() == false ) {
  $pageClass = "pages";
  $pageID = $post->post_name;
} else {
  $pageID = "home";
}
?>
<body id="<?php echo $pageID; ?>" class="<?php echo $pageClass; ?>">
<?php if ( is_front_page() || is_home() ) {?>
  <div id="loading">
    <p class="loading_txt" data-splitting>大人の隠れ処で、非日常を楽しむ</p>
  </div>
<?php } ?>
<div id="wrapper">
<header id="header">
  <div class="header_menu">
    <nav>
      <ul class="header_menu_list">
        <li class="header_menu_item"><a href="<?php echo SITE_URL; ?>">ホーム</a></li>
        <li class="header_menu_item"><a href="<?php echo SITE_URL; ?>/about/">清都について</a></li>
        <li class="header_menu_item"><a href="<?php echo SITE_URL; ?>/room/">お部屋</a></li>
        <li class="header_menu_item"><a href="<?php echo SITE_URL; ?>/dishe/">お料理</a></li>
        <li class="header_menu_item"><a href="<?php echo SITE_URL; ?>/hotspring/">お風呂</a></li>
        <li class="header_menu_item"><a href="<?php echo SITE_URL; ?>/access/">アクセス</a></li>
        <li class="header_menu_item"><a href="<?php echo SITE_URL; ?>/reservation/">宿泊予約</a></li>
        <li class="header_menu_item"><a href="<?php echo SITE_URL; ?>/contact/">お問い合わせ</a></li>
      </ul>
    </nav>
  </div>
  <?php if(is_front_page() == false || is_home() == false): ?>
    <h1 class="logo"><a href="<?php echo SITE_URL; ?>"><img src="<?php echo TMP_URL; ?>/images/header/logo_tate.png" width="60" alt="割烹旅館 清都"></a></h1>
  <?php endif; ?>
  <div class="menu is-menu">
      <div class="menu_left">
        <p class="menu_tlt">割烹旅館 清都</p>
        <div class="menu_connect">
          <p class="reservation"><a href="https://asp.hotel-story.ne.jp/ver3d/planlist.asp?hcod1=81370&hcod2=001&mode=seek&clrmode=true&reffrom=" target="_blank" rel="noopener noreferrer"><span>ご予約はこちら</span><img src="<?php echo TMP_URL; ?>/images/header/icon_arrow.png" width="24" alt="割烹旅館 清都 ご予約はこちら"></a></p>
          <p class="sns">
            <a href="https://www.instagram.com/kappouryokan_kiyoto/?hl=ja" target="_blank" rel="noopener noreferrer"><img src="<?php echo TMP_URL; ?>/images/header/instagram.png" width="25" alt="instagram 割烹旅館 清都"></a>
            <a href="https://www.facebook.com/kiyoto11810/?ref=embed_page" target="_blank" rel="noopener noreferrer"><img src="<?php echo TMP_URL; ?>/images/header/icon_facebook.png" width="24" alt="facebook 割烹旅館 清都"></a>
          </p>
        </div>
      </div>
      <div class="menu_right">
        <div class="menu_block">
          <nav class="menu_nav">
            <ul class="menu_list">
              <li class="menu_item"><a href="<?php echo SITE_URL; ?>">ホーム</a></li>
              <li class="menu_item"><a href="<?php echo SITE_URL; ?>/about/">清都について</a></li>
              <li class="menu_item"><a href="<?php echo SITE_URL; ?>/room/">お部屋</a></li>
              <li class="menu_item"><a href="<?php echo SITE_URL; ?>/dishe/">お料理</a></li>
              <li class="menu_item"><a href="<?php echo SITE_URL; ?>/hotspring/">お風呂</a></li>
              <li class="menu_item"><a href="<?php echo SITE_URL; ?>/plan/">プラン紹介</a></li>
            </ul>
            <ul class="menu_list">
              <li class="menu_item"><a href="<?php echo SITE_URL; ?>/reservation/">宿泊予約</a></li>
              <li class="menu_item"><a href="<?php echo SITE_URL; ?>/faq/">よくあるご質問</a></li>
              <li class="menu_item"><a href="<?php echo SITE_URL; ?>/information/">周辺情報</a></li>
              <li class="menu_item"><a href="<?php echo SITE_URL; ?>/goods/">オリジナル商品紹介</a></li>
              <li class="menu_item"><a href="<?php echo SITE_URL; ?>/access/">アクセス</a></li>
              <li class="menu_item"><a href="<?php echo SITE_URL; ?>/contact/">お問い合わせ</a></li>
            </ul>
          </nav>
          <div class="menu_info">
            <div class="menu_info_content">
              <p>〒295-0103 千葉県南房総市白浜町滝口6241</p>
              <p>TEL : <a href="tel:+0470305030">0470-30-5030</a>　FAX : 0470-30-5033</p>
            </div>
            <p class="menu_info_privacy"><a href="<?php echo SITE_URL; ?>/privacy/">プライバシーポリシー</a></p>
          </div>
        </div>
      </div>
    </div>
  <div class="header_wrap">
    <div id="toggle-menu">
      <div class="hamburger"> <span></span> <span></span> <span></span> </div>
      <span class="txt">MENU</span> 
    </div>
  </div>
</header>

<!-- main start -->
<main id="main">

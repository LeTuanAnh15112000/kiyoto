<?php
$title = '割烹旅館 清都｜' . get_the_title();
$description = '';
$keywords = '';
$ogDescription = '';
$ogUrl = SITE_URL;
$ogImage = '';
$ogType = 'website';
$ogLocale = 'ja_JP';

$mypages = get_posts( 'post_type=page&posts_per_page=1&include=649' );
foreach ( $mypages as $post ) {
  setup_postdata( $post );

  $title_home = get_field( 'title' );
  $description = get_field( 'description' );
  $keywords = get_field( 'keywords' );
  $ogDescription = get_field( 'description' );
  $ogImage = get_field( 'ogp_image' );
  $d_about = get_field( 'd_about' );
  $d_room = get_field( 'd_room' );
  $d_dishe = get_field( 'd_dishe' );
  $d_hotspring = get_field( 'd_hotspring' );
  $d_plan = get_field( 'd_plan' );
  $d_qa = get_field( 'd_qa' );
  $d_info = get_field( 'd_info' );
  $d_good = get_field( 'd_good' );
  $d_access = get_field( 'd_access' );
  $d_reservation = get_field( 'd_reservation' );
  $d_contact = get_field( 'd_contact' );
  $d_privacy = get_field( 'd_privacy' );
}
wp_reset_postdata();

if ( is_home() || is_front_page() ) {
  $title = $title_home;
  $description = $description;
} else if ( is_page( 'about' ) ) {
  $description = $d_about;
} else if ( get_post_type( get_the_ID() ) == 'room' ) {
  $title = '割烹旅館 清都｜お部屋';
  $description = $d_room;
} else if ( is_page( 'dishe' ) ) {
  $description = $d_dishe;
} else if ( is_page( 'hotspring' ) ) {
  $description = $d_hotspring;
} else if ( is_page( 'plan' ) ) {
  $description = $d_plan;
} else if ( is_page( 'faq' ) ) {
  $description = $d_qa;
} else if ( is_page( 'information' ) ) {
  $description = $d_info;
} else if ( is_page( 'goods' ) ) {
  $description = $d_good;
} else if ( is_page( 'access' ) ) {
  $description = $d_access;
} else if ( is_page( 'reservation' ) ) {
  $description = $d_reservation;
} else if ( is_page( 'contact' ) ) {
  $description = $d_contact;
} else if ( is_page( 'privacy' ) ) {
  $description = $d_privacy;
} else if ( is_404() ) {
  $description = $description;
}
?>
<title><?php echo $title; ?></title>
<meta name="keywords" content="<?php echo $keywords; ?>">
<meta name="description" content="<?php echo $description; ?>">
<meta property="og:title" content="<?php echo $title; ?>">
<meta property="og:description" content="<?php echo $ogDescription; ?>">
<meta property="og:url" content="<?php echo $ogUrl; ?>">
<meta property="og:image" content="<?php echo $ogImage; ?>">
<meta property="og:image:secure_url" content="<?php echo $ogImage; ?>">
<meta property="og:type" content="<?php echo $ogType; ?>">
<meta property="og:locale" content="<?php echo $ogLocale; ?>">

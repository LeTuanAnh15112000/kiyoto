<?php //メタ情報設定?>
<?php
  $desc= "";
  $key ="";

  if (is_front_page()):

  elseif (is_page('slug')): // 固定ページ
    $desc = "";
    $key = $key.'';

  elseif (is_home()||is_archive()||is_single())://デフォルト投稿
    $desc = "";
    $key = $key.'';

  elseif (is_404()): // 404ページ
    $desc = "";
    $key = "";

  else: // その他

  endif;
?>
<?php
  //ogp set
  $ogTitle = 'サイト名';
  $ogDescription = $desc;
  $ogUrl = SITE_URL;//サイトurl
  $ogImage = TMP_URL.'/images/parts/no-image.jpg';//thumnail
  $ogType = 'website';
  $ogLocale = 'ja_JP';

  echo '<meta name="description" content="'.$desc.'" />';
  echo '<meta name="keywords" content="'.$key.'">';
  echo '<meta property="og:title" content="'.$ogTitle.'">';
  echo '<meta property="og:description" content="'.$ogDescription.'">';
  echo '<meta property="og:url" content="'.$ogUrl.'">';
  echo '<meta property="og:type" content="'.$ogType.'">';
  echo '<meta property="og:locale" content="'.$ogLocale.'">';
?>
<?php if (has_post_thumbnail()) ://投稿の時はサムネイルに?>
<meta property="og:image" content="<?php the_post_thumbnail_url('full'); ?>" />
<?php else: ?>
<meta property="og:image" content="<?php echo $ogImage ?>" />
<?php endif; ?>

<?php
  //404検索回避
  if (is_404()):
  echo '<meta name="robots" content="noindex, follow" />';
  endif;
?>
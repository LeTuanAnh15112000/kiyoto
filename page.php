<?php
if ( is_page(558) || is_page(649) ) {
  wp_redirect( home_url( './404' ) );
  exit;
}
?>

<?php get_header(); ?>
  <!-- content start -->
  <div id="content"> 
    <?php the_content(); ?>
  </div>
  <!-- content end --> 
<?php get_footer(); ?>

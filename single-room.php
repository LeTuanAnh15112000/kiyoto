<?php
get_header();
if ( have_posts() ):
  while ( have_posts() ): the_post();
?>
<div class="p_room">
  <?php include('parts/modules-p-mainvisual.php');?>
  
  <!-- content start -->
  <div id="content"> 
    
    <!-- room_photo -->
    <div class="room_photo">
      <div class="room_photo_img js_effect">
        <img src="<?php echo get_field("main_photo"); ?>" alt="<?php the_title(); ?>">
        <h3 class="room_photo_title"><?php the_title(); ?></h3>
      </div>
    </div>
    
    <!-- room_detail -->
    <section id="room_detail">
      <div class="inner">
        <div class="room_detail_block">
          <h3 class="room_detail_title js_effect">
            <?php the_title(); ?>
            <span><?php echo get_field("title_en"); ?></span>
          </h3>
          <p class="room_detail_txt js_effect">【<?php echo get_field("room_kind"); ?>】</p>
        </div>
        <ul class="room_detail_content">
          <?php
          if ( have_rows( 'block_contents' ) ):
            while ( have_rows( 'block_contents' ) ): the_row();
          $text = get_sub_field( 'text' );
          if ( !empty( $text ) ): ?>
          <li class="room_detail_item">
            <?php if ( have_rows( 'image' ) ): 
            while ( have_rows( 'image' ) ): the_row();
            $image = get_sub_field( 'image' );
            $check_vertical = get_sub_field( 'check_vertical' );
            if(!empty($image)): ?>
            <!-- content -->
            <figure class="js_effect <?php if(!empty($check_vertical)) : ?> vertical <?php endif; ?>"><img src="<?php echo $image; ?>" alt="<?php the_title(); ?>"></figure>
            <?php endif; ?>
            <?php endwhile; ?>
            <?php endif; ?>
            <div class="room_detail_desc js_effect"><?php echo $text; ?></div>
          </li>
          <?php endif; ?>
          <?php endwhile; ?>
          <?php endif; ?>
        </ul>
        <?php
          $link_btn = get_field('link_btn');
          if(!empty($link_btn)) :
        ?>
        <p class="btn_primary center js_effect"><a href="<?php echo $link_btn; ?>" target="_blank" rel="noopener noreferrer">このお部屋の宿泊プランを見る</a></p>
        <?php endif; ?>
      </div>
    </section>
    
    <!-- room_book -->
    <section id="room_book">
      <ul class="room_book_list js_effect">
        <?php
        $custom_args = array(
          'post_type' => 'room',
          'posts_per_page' => -1,
          'post_status' => 'publish',
        );
        $query = new WP_Query( $custom_args );
        if ( $query->have_posts() ):
          while ( $query->have_posts() ):
            $query->the_post();

        $image = wp_get_attachment_image_src( get_post_thumbnail_id( get_the_ID() ), 'full' );
        if ( !$image ) {
          $image_url = get_theme_file_uri( "images/common/dummy.jpg" );
        } else {
          $image_url = $image[ 0 ];
        }
        $filter_br = array( '<br>', '<br />' );
        $room_kind = get_field( "room_kind" );
        ?>
        <li class="room_book_item"> <a href="<?php the_permalink(); ?>">
          <div class="room_book_block">
            <h4 class="room_book_name">
              <?php the_title(); ?>
            </h4>
            <?php if (!empty($room_kind)) : ?>
            <p class="room_book_note"><?php echo $room_kind; ?></p>
            <?php endif; ?>
          </div>
          <figure class="room_book_bg"><img src="<?php echo $image_url; ?>" alt="<?php echo str_replace($filter_br, '', get_the_title()); ?>"></figure>
          </a> </li>
        <?php
        endwhile;
        endif;
        wp_reset_postdata();
        ?>
      </ul>
    </section>
  </div>
  <!-- content end --> 
</div>
<?php
endwhile;
endif;

get_footer();
?>

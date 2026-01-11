<?php
get_header();
$roompages = get_posts( 'post_type=page&posts_per_page=1&include=215' );
?>
<div class="p_room">
  <?php include('parts/modules-p-mainvisual.php');?>
  
  <!-- content start -->
  <div id="content"> 
    <!-- room about -->
    <section id="room_about">
      <div class="inner js_effect">
        <h3 class="room_about_title">波音に癒されながら<br>
          大切な人と一緒に<br>
          くつろぎの時間をお過ごしください。</h3>
        <div class="room_about_desc">
          <p>時が止まったように、身も心も委ねてくつろぎの時間を過ごしたい。そんな時はぜひ清都にお越しください。それぞれ趣の違う8部屋には宮大工の伝統技法が随所に見られ、上質な「大人の時間」に包まれます。至高の空間で大切な方と一緒に過ごす時間は、その全てがきっと「特別な瞬間」となることでしょう。</p>
        </div>
      </div>
      <div class="room_about_note"><span class="scroll_right">Japanese Hotel</span> <span class="scroll_left">Kiyoto</span></div>
    </section>
    
    <!-- room_book -->
    <section id="room_book">
      <h3 class="pages_mainttl js_effect">客室一覧<span class="en">ROOMS</span></h3>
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
        <li class="room_book_item"> <a href="#<?php the_title(); ?>">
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
      <div class="room_book_line js_effect"></div>
      <ul class="room_each_list">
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
        $title_en = get_field( "title_en" );
        $room_kind = get_field( "room_kind" );
        $comment = get_field( "comment" );
        ?>
        <li class="room_each_item room_effect" id="<?php echo the_title(); ?>">
          <div class="room_each_wrap">
            <div class="room_each_block">
              <div class="room_each_right">
                <div class="room_each_mask">
                  <h4 class="room_each_right_title">
                    <?php the_title(); ?>
                    <span><?php echo $title_en; ?></span></h4>
                </div>
              </div>
              <div class="room_each_left">
                <div class="room_each_left_block">
                  <div class="room_each_mask">
                    <h5 class="room_each_left_title">
                      <?php the_title(); ?>
                      <span><?php echo $title_en; ?></span></h5>
                  </div>
                  <div class="room_each_mask">
                    <p class="room_each_kind">【<?php echo $room_kind; ?>】<span class="comment"><?php echo $comment; ?></span></p>
                  </div>
                </div>
                <div class="room_each_mask">
                  <p class="room_each_left_btn"><a href="<?php the_permalink(); ?>"><span>詳しく見る</span></a></p>
                </div>
              </div>
            </div>
            <div class="room_each_img">
              <figure> <img src="<?php echo $image_url; ?>" alt="<?php echo str_replace($filter_br, '', get_the_title()); ?>"> </figure>
            </div>
          </div>
        </li>
        <?php
        endwhile;
        endif;
        wp_reset_postdata();
        ?>
      </ul>
    </section>
    
    <!-- room_information -->
    <section id="room_information">
      <div class="inner">
        <h3 class="pages_mainttl js_effect">宿泊に関する情報<span class="en">INFORMATION</span></h3>
        <?php
        foreach ( $roompages as $post ) {
          setup_postdata( $post );
          ?>
        <?php if ( have_rows( 'information' ) ): ?>
        <table class="tb_block custom js_effect">
          <tbody>
            <?php
            while ( have_rows( 'information' ) ): the_row();
            $item = get_sub_field( 'item' );
            $content = get_sub_field( 'content' );
            if ( !empty( $item ) ): ?>
            <tr>
              <th><?php echo $item; ?></th>
              <td><?php echo $content; ?></td>
            </tr>
            <?php endif; ?>
            <?php endwhile; ?>
          </tbody>
        </table>
        <?php endif; ?>
        <?php } wp_reset_postdata();?>
      </div>
      <div class="room_information_bg"></div>
    </section>
  </div>
  <!-- content end --> 
</div>
<?php get_footer(); ?>

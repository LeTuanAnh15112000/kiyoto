<?php get_header(); ?>
<div class="p_faq">
  <?php include('parts/modules-p-mainvisual.php');?>
  
  <!-- content start -->
  <div id="content"> 
    <!-- faq_info -->
    <section id="faq_info">
      <div class="inner">
        <div class="faq_navigation">
          <ul class="faq_navigation_list js_effect">
            <?php
            $tax_args = array(
              'taxonomy' => 'faq-list-cat',
              'orderby' => 'term_id',
              'order' => 'asc',
              'hide_empty' => true,
              'hierarchical' => false,
              'parent' => 0
            );
            $terms = get_terms( $tax_args );
            if ( $terms && !is_wp_error( $terms ) ):
            ?>
            <?php foreach ( $terms as $term ): ?>
            <li class="faq_navigation_item">
              <a href="#faq<?php echo $term->term_id; ?>"><?php echo $term->name; ?>
                <i>
                <svg viewBox="0 0 12.8 9.1333">
                  <polyline class="cls-1" points="12.4 .3 6.4 8.3 .4 .3"/>
                </svg>
                </i>
              </a>
            </li>
            <?php endforeach ?>
            <?php endif ?>
          </ul>
        </div>
        <div class="faq_content">
          <?php
          $tax_args = array(
            'taxonomy' => 'faq-list-cat',
            'orderby' => 'term_id',
            'order' => 'asc',
            'hide_empty' => true,
            'hierarchical' => false,
            'parent' => 0
          );

          $terms = get_terms( $tax_args );

          if ( $terms && !is_wp_error( $terms ) ):
          ?>
          <?php foreach ( $terms as $term ) { ?>
          <div class="faq_block js_effect" id="faq<?php echo $term->term_id; ?>">
            <h3 class="faq_title"><?php echo $term->name; ?></h3>
            <div class="accordion_wapper">
              <?php
              $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
              $args = array(
                'post_type' => 'faq-list',
                'posts_per_page' => -1,
                'field' => 'slug',
                'paged' => $paged,
                'tax_query' => array(
                  array(
                    'taxonomy' => 'faq-list-cat',
                    'field' => 'slug',
                    'terms' => $term->slug,
                  )
                )
              );
              $post_array = get_posts( $args );

              if ( $post_array ):
                foreach ( $post_array as $post ):
                  setup_postdata( $post );
              ?>
              <div class="accordion_item">
                <div class="accordion_heading">
                  <h4> <span class="accordion_q">Q</span>
                    <?php the_title(); ?>
                  </h4>
                  <span class="icon"><i></i></span> </div>
                <div class="accordion_desc">
                  <?php the_content(); ?>
                </div>
              </div>
              <?php
              endforeach;
              wp_reset_postdata();
              ?>
              <?php endif; ?>
            </div>
          </div>
          <?php } ?>
          <?php endif; ?>
        </div>
      </div>
    </section>
  </div>
  <!-- content end --> 
</div>
<?php get_footer(); ?>

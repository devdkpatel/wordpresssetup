<?php
              $loop = new WP_Query(array('post_type' => 'post'));
              if ($loop->have_posts()) {
                while ($loop->have_posts()):
                  $loop->the_post();
                  $post_date = get_the_date('F j, Y', get_the_ID());
                  ?>
                  <div class="item">
                    <div class="blog-list-box">
                      <div class="blog-image"> <a href="<?php the_permalink(); ?>"><img
                            src="<?php echo get_the_post_thumbnail_url(get_the_ID()); ?>" alt=""></a></div>
                      <div class="blog-list-detail">
                        <p class="date"><?php echo $post_date; ?></p>
                        <a href="<?php the_permalink(); ?>">
                          <h3><?php echo get_the_title(); ?></h3>
                        </a> <a href="<?php the_permalink(); ?>">Read More <span>
                            <svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path
                                d="M0.2925 1.71231L4.1725 5.5923L0.2925 9.4723C-0.0975001 9.8623 -0.0975 10.4923 0.2925 10.8823C0.6825 11.2723 1.3125 11.2723 1.7025 10.8823L6.2925 6.2923C6.6825 5.9023 6.6825 5.2723 6.2925 4.8823L1.7025 0.292306C1.3125 -0.0976945 0.6825 -0.0976944 0.2925 0.292306C-0.0875005 0.682306 -0.0975004 1.3223 0.2925 1.71231Z"
                                fill="#252525" />
                            </svg>
                          </span></a>
                      </div>
                    </div>
                  </div>
                  <?php
                endwhile;
                wp_reset_postdata();
              }
              ?>

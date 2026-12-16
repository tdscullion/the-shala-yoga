      <!-- POSTS GRID -->
      <section class="posts-section">
        <div class="posts-inner">
          <div class="posts-header">
            <h2 class="posts-h2"><?php if (is_category()) : ?>Articles<?php else : ?>More from <em>the journal</em><?php endif; ?></h2>

            <?php
            global $wp_query;

            $posts_per_page = (int) $wp_query->get('posts_per_page');
            $current_page   = max(1, (int) $wp_query->get('paged'));

            $start = (($current_page - 1) * $posts_per_page) + 1;
            $end   = min($start + $wp_query->post_count - 1, $wp_query->found_posts);
            ?>

            <?php if ($wp_query->found_posts > 0) : ?>
                <span class="posts-count">
                    Showing <?php echo esc_html($start); ?>–<?php echo esc_html($end); ?> of <?php echo esc_html($wp_query->found_posts); ?> articles
                </span>
            <?php endif; ?>
        </div>
          <div class="posts-grid">
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>

                    <a href="<?php the_permalink(); ?>" class="post-card">
                        <div class="post-card-img">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('medium_large'); ?>
                            <?php else : ?>
                                <img
                                    src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/blog-featured.jpg'); ?>"
                                    alt="<?php echo esc_attr(get_the_title()); ?>"
                                />
                            <?php endif; ?>
                        </div>

                        <div class="post-card-body">
                            <?php
                            $categories = get_the_category();
                            if (!empty($categories)) :
                            ?>
                                <span class="post-card-eyebrow">
                                    <?php echo esc_html($categories[0]->name); ?>
                                </span>
                            <?php endif; ?>

                            <h3 class="post-card-title">
                                <?php the_title(); ?>
                            </h3>

                            <p class="post-card-excerpt">
                                <?php echo esc_html(wp_trim_words(get_the_excerpt(), 24)); ?>
                            </p>

                            <div class="post-card-foot">
                                <span class="post-card-date">
                                    <?php echo esc_html(get_the_date('Y-m') === '2021-12' ? 'Archive' : get_the_date('M Y')); ?>
                                </span>

                                <span class="post-card-read">Read more →</span>
                            </div>
                        </div>
                    </a>

                <?php endwhile; ?>
            <?php else : ?>
                <p><?php echo is_category() ? 'No articles in this category yet.' : 'No blog posts found.'; ?></p>
            <?php endif; ?>
        </div>

          <!-- Pagination -->
          <nav class="pagination" aria-label="Blog pagination">
            <?php
            echo paginate_links([
                'prev_text' => '← Prev',
                'next_text' => 'Next →',
            ]);
            ?>
        </nav>
        </div>
      </section>

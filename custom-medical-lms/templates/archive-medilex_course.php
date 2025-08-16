<?php get_header(); ?>

<div class="container courses-archive">
    <h1 class="archive-title">Каталог курсів MediLex</h1>

    <!-- Пошук -->
    <div class="courses-search">
        <input type="text" id="courseSearch" placeholder="Пошук по курсам...">
    </div>

    <div class="courses-content">
        <!-- Сайдбар WP -->
        <aside class="courses-filters">
            <?php if (is_active_sidebar('courses-sidebar')) : ?>
                <?php dynamic_sidebar('courses-sidebar'); ?>
            <?php endif; ?>
        </aside>

        <!-- Сітка курсів -->
        <div class="courses-grid" id="coursesGrid">
            <?php if (have_posts()) : ?>
                <?php while (have_posts()): the_post(); 
                    $img        = get_field('зображення_курсу');
                    $price      = get_field('ціна_курсу');
                    $rating     = get_field('рейтинг');
                    $permanent  = get_field('доступний_постійно');
                    $start_date = get_field('дата_старту_курсу');
                    $bpr_points = get_field('бпр_бали');
                    $free       = ($price == '' || $price == 0);

                    $search_string = mb_strtolower(
                        get_the_title() . ' ' .
                        get_the_excerpt() . ' ' .
                        $price . ' ' .
                        $rating . ' ' .
                        $bpr_points
                    );
                ?>
                <div class="course-card" data-search="<?php echo esc_attr($search_string); ?>">
                    <a href="<?php the_permalink(); ?>">
                        <div class="course-thumbnail">
                            <?php if ($img): ?>
                                <img src="<?php echo esc_url($img); ?>" alt="">
                            <?php elseif (has_post_thumbnail()): ?>
                                <?php the_post_thumbnail('medium'); ?>
                            <?php endif; ?>

                            <div class="course-badges">
                                <?php if ($permanent): ?>
                                    <span class="badge badge-permanent">Доступний постійно</span>
                                <?php elseif (!empty($start_date)): ?>
                                    <span class="badge badge-date"><?php echo date_i18n('d.m.Y', strtotime($start_date)); ?></span>
                                <?php endif; ?>

                                <span class="badge badge-price"><?php echo $free ? 'Безкоштовно' : esc_html($price) . ' грн'; ?></span>

                                <?php if ($bpr_points): ?>
                                    <span class="badge badge-bpr"><?php echo esc_html($bpr_points); ?> БПР</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="course-info">
                            <h2><?php the_title(); ?></h2>
                            <?php if ($rating): ?>
                                <div class="course-rating">★ <?php echo esc_html($rating); ?></div>
                            <?php endif; ?>
                            <button class="btn btn-details">Детальніше</button>
                        </div>
                    </a>
                </div>
                <?php endwhile; ?>
            <?php else : ?>
                <p>Курсів наразі немає.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="pagination">
        <?php the_posts_pagination(); ?>
    </div>
</div>

<?php get_footer(); ?>

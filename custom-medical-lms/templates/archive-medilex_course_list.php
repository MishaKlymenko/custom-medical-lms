<?php get_header(); ?>

<div class="container courses-archive">
    <h1 class="archive-title">Каталог курсів MediLex</h1>

    <!-- Пошук -->
    <div class="courses-search">
        <input type="text" id="courseSearch" placeholder="Пошук по курсам...">
    </div>

    <div class="courses-layout">
        <!-- Сайдбар WP -->
        <aside class="sidebar">
        <?php if (is_active_sidebar('courses-sidebar')) : ?>
            <?php dynamic_sidebar('courses-sidebar'); ?>
        <?php else : ?>
            <p>Додайте віджети у «Сайдбар курсів» у адмінці.</p>
        <?php endif; ?>
    </aside>

        <!-- Список курсів -->
        <div class="courses-list" id="coursesGrid">
            <?php if (have_posts()) : ?>
                <?php while (have_posts()): the_post();
                    $img        = get_field('course_image');
                    $price      = get_field('course_price');
                    $permanent  = get_field('always_available');
                    $start_date = get_field('course_start_date');
                    $bpr_points = get_field('bpr_points');
                    $free       = ($price == '' || $price == 0);

                    $search_string = mb_strtolower(
                        get_the_title() . ' ' .
                        get_the_excerpt() . ' ' .
                        $price . ' ' .
                        $bpr_points
                    );

                    $permalink = esc_url(get_permalink());
                ?>
                <div class="course-card" data-search="<?php echo esc_attr($search_string); ?>">
                    <!-- Замість зовнішнього <a> використовуємо "div" з data-permalink -->
                    <div class="course-card-inner" role="link" tabindex="0" data-permalink="<?php echo esc_attr($permalink); ?>">
                        <div class="course-image">
                            <?php if ($img): ?>
                                <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
                            <?php elseif (has_post_thumbnail()): ?>
                                <?php the_post_thumbnail('medium'); ?>
                            <?php else: ?>
                                <img src="<?php echo esc_url( plugin_dir_url(__FILE__) . '../assets/img/placeholder.png' ); ?>" alt="No image">
                            <?php endif; ?>
                        </div>

                        <div class="course-info">
                            <h2 class="course-title"><?php the_title(); ?></h2>
                            <div class="course-meta">
                                <?php if ($bpr_points): ?>
                                    <span class="course-bpr"><?php echo esc_html($bpr_points); ?> бали БПР</span>
                                <?php endif; ?>
                                <?php if ($permanent): ?>
                                    <span class="course-badge permanent">Доступний постійно</span>
                                <?php elseif (!empty($start_date)): ?>
                                    <span class="course-badge start-date"><?php echo date_i18n('d.m.Y', strtotime($start_date)); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="course-desc"><?php the_excerpt(); ?></div>

                            <!-- Кнопка залишилась реальним посиланням -->
                            <div class="course-actions">
                                <a href="<?php echo $permalink; ?>" class="course-details-btn" aria-label="Деталі курсу <?php echo esc_attr(get_the_title()); ?>">Деталі курсу</a>
                            </div>
                        </div>

                        <div class="course-price-block">
                            <span class="course-price">
                                <?php echo $free ? 'Безкоштовно' : esc_html($price) . ' грн'; ?>
                            </span>
                        </div>
                    </div><!-- .course-card-inner -->
                </div><!-- .course-card -->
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Пошук
    const searchInput = document.getElementById('courseSearch');
    const courses = document.querySelectorAll('#coursesGrid .course-card');

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const searchTerm = this.value.trim().toLowerCase();

            courses.forEach(card => {
                const searchData = (card.getAttribute('data-search') || '').toLowerCase();
                if (!searchTerm || searchData.includes(searchTerm)) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }

    // Клік по картці — переходимо на data-permalink, але не перехоплюємо клік по внутрішніх посиланнях
    const cardInners = document.querySelectorAll('.course-card-inner');
    cardInners.forEach(inner => {
        // робимо весь блок клікативним
        inner.style.cursor = 'pointer';

        inner.addEventListener('click', function (e) {
            // якщо клік був по <a> (наприклад, кнопка "Деталі") — дозволяємо стандартну поведінку
            if ( e.target.closest('a') ) return;

            const url = this.getAttribute('data-permalink');
            if (url) {
                window.location.href = url;
            }
        });

        // Підтримка клавіші Enter для доступності
        inner.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.keyCode === 13) {
                // якщо фокус в посиланні - нехай воно працює; інакше — переходимо
                if ( document.activeElement && document.activeElement.tagName.toLowerCase() === 'a' ) return;
                const url = this.getAttribute('data-permalink');
                if (url) {
                    window.location.href = url;
                }
            }
        });
    });

    // Логіка для відкриття/закриття сайдбару на мобілці (якщо є)
    const filtersToggle = document.querySelector('.filters-toggle');
    const sidebar = document.querySelector('.courses-filters');
    if (filtersToggle && sidebar) {
        filtersToggle.addEventListener('click', function () {
            sidebar.classList.toggle('active');
            document.body.classList.toggle('filters-open');
        });
    }
});
</script>

<?php get_footer(); ?>
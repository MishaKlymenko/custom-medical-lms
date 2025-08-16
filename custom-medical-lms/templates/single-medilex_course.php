<?php
get_header();
?>

<div class="medilex-course-wrapper">
    <!-- Основний контент -->
    <div class="course-main">
        <h1 class="course-title"><?php the_title(); ?></h1>

        <?php if (get_field('опис_курсу')): ?>
            <div class="course-section">
                <?php echo wpautop(get_field('опис_курсу')); ?>
            </div>
        <?php endif; ?>

        <?php if (get_field('рекомендовано_для')): ?>
            <div class="course-section">
                <h3>Кому рекомендовано курс:</h3>
                <?php echo wpautop(get_field('рекомендовано_для')); ?>
            </div>
        <?php endif; ?>

        <?php if (get_field('план_курсу')): ?>
            <div class="course-section">
                <h3>Зміст курсу:</h3>
                <?php echo wpautop(get_field('план_курсу')); ?>
            </div>
        <?php endif; ?>

        <?php if (get_field('тривалість_курсу')): ?>
            <div class="course-section">
                <h3>Тривалість курсу:</h3>
                <p><?php echo esc_html(get_field('тривалість_курсу')); ?></p>
            </div>
        <?php endif; ?>

        <?php if (get_field('автор_курсу')): ?>
            <div class="course-section">
                <h3>Автор курсу:</h3>
                <?php echo wpautop(get_field('автор_курсу')); ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Сайдбар -->
    <aside class="course-sidebar">
        <?php 
        $image     = get_field('course_image');
        $price     = get_field('course_price');
        $bpr       = get_field('bpr_points');
        $format    = get_field('training_format');
        $start     = get_field('course_start_date');
        $permanent = get_field('always_available');
        ?>

        <?php if ($image): ?>
            <div class="course-image">
                <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($image['alt'] ?? ''); ?>">
            </div>
        <?php endif; ?>

        <?php if ($price): ?>
            <div class="course-price">Ціна: <strong><?php echo esc_html($price); ?> грн</strong></div>
        <?php endif; ?>

        <?php if ($bpr): ?>
            <div class="course-bpr">БПР: <strong><?php echo esc_html($bpr); ?></strong></div>
        <?php endif; ?>

        <?php if ($format): ?>
            <div class="course-format">Формат: <strong><?php echo esc_html($format); ?></strong></div>
        <?php endif; ?>

        <?php if ($permanent): ?>
            <div class="course-badge permanent">Доступний постійно</div>
        <?php elseif ($start): ?>
            <div class="course-badge start-date">Початок: <?php echo date_i18n('d.m.Y', strtotime($start)); ?></div>
        <?php endif; ?>

        <button class="register-btn" data-course="<?php the_title(); ?>">Записатися на курс</button>
    </aside>
</div>

<!-- Модальне вікно -->
<div class="course-modal" id="course-modal" style="display:none;">
    <div class="course-modal-content">
        <span class="course-modal-close" id="course-modal-close">&times;</span>
        <h2>Реєстрація на курс</h2>

        <form id="course-register-form">
            <input type="text" name="fullname" placeholder="ПІБ" required>
            <input type="date" name="birthdate" placeholder="Дата народження">
            <input type="tel" name="phone" placeholder="Телефон">
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="education" placeholder="Освіта">
            <input type="text" name="job" placeholder="Місце роботи">
            <input type="hidden" name="course_title" value="<?php the_title(); ?>">
            <button type="submit">Відправити</button>
        </form>

        <div id="form-message"></div>
    </div>
</div>

<?php
get_footer();

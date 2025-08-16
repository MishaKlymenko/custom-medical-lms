<?php
/*
Plugin Name: MediLex Courses
Description: Кастомна LMS система для медичних курсів компанії MediLex.
Version: 2.0
Author: Mykhailo Klymenko
*/

if (!defined('ABSPATH')) exit;

/* --------------------------------
   1. Реєстрація CPT
-------------------------------- */
function medilex_register_courses() {
    // Курси
    register_post_type('medilex_course', array(
        'labels' => array(
            'name' => 'Курси MediLex',
            'singular_name' => 'Курс',
            'menu_name' => 'Курси',
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'course'),
        'menu_icon' => 'dashicons-welcome-learn-more',
        'supports' => array('title', 'editor', 'thumbnail'),
        'show_in_rest' => true,
    ));

     // Реєстрації
    register_post_type('medilex_registration', array(
        'labels' => array(
            'name' => 'Реєстрації',
            'singular_name' => 'Реєстрація',
        ),
        'public' => false,
        'show_ui' => true,
        'supports' => array('title'),
        'menu_icon' => 'dashicons-forms',
    ));
}
add_action('init', 'medilex_register_courses');

// 1. Додаємо свої колонки в таблицю CPT "Реєстрації"
add_filter('manage_medilex_registration_posts_columns', function ($columns) {
    unset($columns['date']); //	   = 'Дата реєстрації'; 
    $columns['full_name']  = 'Ім’я';
    $columns['phone']      = 'Телефон';
    $columns['email']      = 'Email';
    $columns['course_title']     = 'Курс';
	$columns['workplace']     = 'Робота';
	$columns['education']     = 'Освіта';
	$columns['birth_date']     = 'Дата народження';
    $columns['status']     = 'Статус';
    return $columns;
});

// 2. Заповнюємо дані у колонки
add_action('manage_medilex_registration_posts_custom_column', function ($column, $post_id) {
    switch ($column) {
        case 'full_name':
            echo esc_html(get_post_meta($post_id, 'full_name', true));
            break;
		case 'date':
            echo esc_html(get_post_meta($post_id, 'date', true));
            break;
        case 'phone':
            echo esc_html(get_post_meta($post_id, 'phone', true));
            break;
        case 'email':
            echo esc_html(get_post_meta($post_id, 'email', true));
            break;
		case 'course_title':
            echo esc_html(get_post_meta($post_id, 'course_title', true));
            break;
		case 'workplace':
            echo esc_html(get_post_meta($post_id, 'workplace', true));
            break;
		case 'education':
            echo esc_html(get_post_meta($post_id, 'education', true));
            break;
		case 'birth_date':
            echo esc_html(get_post_meta($post_id, 'birth_date', true));
            break;
        case 'course':
            $course_id = get_post_meta($post_id, 'course_id', true);
            if ($course_id) {
                echo '<a href="' . get_edit_post_link($course_id) . '">' . esc_html(get_the_title($course_id)) . '</a>';
            }
            break;
        case 'status':
            echo esc_html(get_post_meta($post_id, 'status', true));
            break;
    }
}, 10, 2);

// 3. Робимо колонку "Статус" редагованою (через випадаючий список)
add_action('quick_edit_custom_box', function ($column_name, $post_type) {
    if ($post_type !== 'medilex_registration' || $column_name !== 'status') {
        return;
    }

    ?>
    <fieldset class="inline-edit-col-right">
        <div class="inline-edit-col">
            <label class="inline-edit-status">
                <span class="title">Статус</span>
                <select name="status">
                    <option value="new">Новий</option>
                    <option value="in_progress">В обробці (не проплачено)</option>
                    <option value="completed"> Проплачено </option>
                </select>
            </label>
        </div>
    </fieldset>
    <?php
}, 10, 2);

// 4. Збереження статусу при швидкому редагуванні
add_action('save_post_medilex_registration', function ($post_id) {
    if (isset($_POST['status'])) {
        update_post_meta($post_id, 'status', sanitize_text_field($_POST['status']));
    }
});

// ------------------------------
// МЕТАБОКС ДЛЯ ПОЛІВ РЕЄСТРАЦІЇ
// ------------------------------

add_action('add_meta_boxes', function () {
    add_meta_box(
        'medilex_registration_fields',
        'Дані реєстрації',
        'medilex_registration_fields_callback',
        'medilex_registration',
        'normal',
        'default'
    );
});

function medilex_registration_fields_callback($post) {
    // Отримуємо значення
    $fields = [
        'full_name'    => 'Ім’я',
        'email'        => 'Email',
        'phone'        => 'Телефон',
        'workplace'          => 'Робота',
        'education'    => 'Освіта',
        'birth_date'    => 'Дата народження',
        'course_title' => 'Курс',
        'status'       => 'Статус'
    ];

    // Нонcе для перевірки безпеки
    wp_nonce_field('medilex_registration_save', 'medilex_registration_nonce');

    echo '<table class="form-table">';
    foreach ($fields as $key => $label) {
        $value = get_post_meta($post->ID, $key, true);
        echo '<tr>';
        echo '<th><label for="'.$key.'">'.$label.'</label></th>';
        echo '<td>';

        if ($key === 'status') {
            echo '<select name="'.$key.'" id="'.$key.'">';
            $options = [
                'new'         => 'Новий',
                'in_progress' => 'В обробці',
                'completed'   => 'Проплачено'
            ];
            foreach ($options as $opt_val => $opt_label) {
                echo '<option value="'.$opt_val.'" '.selected($value, $opt_val, false).'>'.$opt_label.'</option>';
            }
            echo '</select>';
        } elseif ($key === 'birthdate') {
            echo '<input type="date" name="'.$key.'" id="'.$key.'" value="'.esc_attr($value).'" class="regular-text">';
        } else {
            echo '<input type="text" name="'.$key.'" id="'.$key.'" value="'.esc_attr($value).'" class="regular-text">';
        }

        echo '</td>';
        echo '</tr>';
    }
    echo '</table>';
}

// ------------------------------
// ЗБЕРЕЖЕННЯ ПОЛІВ
// ------------------------------
add_action('save_post_medilex_registration', function ($post_id) {
    // Перевірка nonce
    if (!isset($_POST['medilex_registration_nonce']) || !wp_verify_nonce($_POST['medilex_registration_nonce'], 'medilex_registration_save')) {
        return;
    }
    // Захист від автосейву
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    // Перевірка прав
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Список полів для збереження
    $fields = ['full_name', 'email', 'phone', 'job', 'education', 'birthdate', 'course_title', 'status'];

    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
        }
    }
});


/* --------------------------------
   2. Підключення стилів і скриптів
-------------------------------- */

function medilex_courses_assets() {
    // CSS для попапу + базові стилі
    wp_enqueue_style(
        'medilex-courses-main',
        plugin_dir_url(__FILE__) . 'assets/css/courses_list.css'
    );

    // CSS залежно від вибраного шаблону
    if (is_post_type_archive('medilex_course')) {
        $template_choice = get_option('medilex_archive_template', '');
        if ($template_choice === 'archive-medilex_course_grid') {
            wp_enqueue_style(
                'medilex-courses-grid',
                plugin_dir_url(__FILE__) . 'assets/css/courses_grid.css'
            );
        } elseif ($template_choice === 'archive-medilex_course_list') {
            wp_enqueue_style(
                'medilex-courses-list',
                plugin_dir_url(__FILE__) . 'assets/css/courses_list.css'
            );
        } elseif ($template_choice === 'archive-medilex_course_gridV2') {
            wp_enqueue_style(
                'medilex-courses-list',
                plugin_dir_url(__FILE__) . 'assets/css/courses_gridV2.css'
            );
        }
    }

    // Підключення css та JS лише на сторінці курсу
    if (is_singular('medilex_course')) {
        wp_enqueue_style(
            'medilex-single-course',
            plugin_dir_url(__FILE__) . 'assets/css/single_course.css',
            array(),
            time()
        );

        wp_enqueue_script(
            'medilex-register-popup',
            plugin_dir_url(__FILE__) . 'assets/js/register-popup.js',
            [],
            null,
            true
        );

        wp_localize_script('medilex-register-popup', 'medilexData', [
            'restUrl' => esc_url(rest_url('medilex/v1/register')),
            'nonce'   => wp_create_nonce('wp_rest')
        ]);
    }
}
add_action('wp_enqueue_scripts', 'medilex_courses_assets');




/* --------------------------------
   3. Налаштування (Таби)
-------------------------------- */
function medilex_register_settings_page() {
    add_submenu_page(
        'edit.php?post_type=medilex_course',
        'Налаштування курсів',
        'Налаштування',
        'manage_options',
        'medilex-course-settings',
        'medilex_render_settings_page'
    );
}
add_action('admin_menu', 'medilex_register_settings_page');

function medilex_render_settings_page() {
    $active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'archive';
    ?>
    <div class="wrap">
        <h1>Налаштування курсів</h1>
        <h2 class="nav-tab-wrapper">
            <a href="?post_type=medilex_course&page=medilex-course-settings&tab=archive" class="nav-tab <?php echo $active_tab == 'archive' ? 'nav-tab-active' : ''; ?>">Сторінка курсів</a>
            <a href="?post_type=medilex_course&page=medilex-course-settings&tab=single" class="nav-tab <?php echo $active_tab == 'single' ? 'nav-tab-active' : ''; ?>">Сторінка курсу</a>
        </h2>

        <form method="post" action="options.php">
            <?php
            if ($active_tab == 'archive') {
                settings_fields('medilex_course_archive_settings');
                do_settings_sections('medilex-course-archive-settings');
            } elseif ($active_tab == 'single') {
                settings_fields('medilex_course_single_settings');
                do_settings_sections('medilex-course-single-settings');
            }
            submit_button();
            ?>
        </form>
    </div>
    <?php
}

function medilex_register_settings() {
    register_setting('medilex_course_archive_settings', 'medilex_archive_template');
    add_settings_section('medilex_archive_section', 'Шаблон архіву курсів', null, 'medilex-course-archive-settings');
    add_settings_field('medilex_archive_template', 'Виберіть шаблон', 'medilex_archive_template_field', 'medilex-course-archive-settings', 'medilex_archive_section');

    register_setting('medilex_course_single_settings', 'medilex_single_template');
    add_settings_section('medilex_single_section', 'Налаштування сторінки курсу', null, 'medilex-course-single-settings');
    add_settings_field('medilex_single_template', 'Параметри', 'medilex_single_template_field', 'medilex-course-single-settings', 'medilex_single_section');
}
add_action('admin_init', 'medilex_register_settings');

function medilex_archive_template_field() {
    $value = get_option('medilex_archive_template', '');
    ?>
    <select name="medilex_archive_template" style="width:300px;">
        <option value="">— Використовувати за замовчуванням —</option>
        <option value="archive-medilex_course_list" <?php selected($value, 'archive-medilex_course_list'); ?>>Список у колонку</option>
        <option value="archive-medilex_course_grid" <?php selected($value, 'archive-medilex_course_grid'); ?>>Сітка</option>
		<option value="archive-medilex_course_gridV2" <?php selected($value, 'archive-medilex_course_gridV2'); ?>>Сітка V2</option>
    </select>
    <?php
}
function medilex_single_template_field() {
    echo '<p>Тут будуть налаштування для сторінки окремого курсу.</p>';
}

/* --------------------------------
   4. Підключення шаблонів
-------------------------------- */
function medilex_courses_templates($template) {
    if (is_post_type_archive('medilex_course')) {
        $template_choice = get_option('medilex_archive_template', '');
        if ($template_choice) {
            $custom_template = plugin_dir_path(__FILE__) . "templates/{$template_choice}.php";
            if (file_exists($custom_template)) {
                return $custom_template;
            }
        }
        $default_template = plugin_dir_path(__FILE__) . 'templates/archive-medilex_course.php';
        if (file_exists($default_template)) {
            return $default_template;
        }
    }
    if (is_singular('medilex_course')) {
        $single_template = plugin_dir_path(__FILE__) . 'templates/single-medilex_course.php';
        if (file_exists($single_template)) {
            return $single_template;
        }
    }
    return $template;
}
add_filter('template_include', 'medilex_courses_templates');


/* --------------------------------
   5. Обробка реєстрацій REST API endpoint
-------------------------------- */

add_action('rest_api_init', function () {
    register_rest_route('medilex/v1', '/register', array(
        'methods'  => 'POST',
        'callback' => 'medilex_rest_handle_registration',
        'permission_callback' => function () {
			return wp_verify_nonce(
				$_SERVER['HTTP_X_WP_NONCE'] ?? '',
				'wp_rest'
			);
    	}
    ));
});

function medilex_rest_handle_registration($request) {
    // Перевірка nonce
    $nonce = $request->get_header('x_wp_nonce');
    if (!wp_verify_nonce($nonce, 'wp_rest')) {
        return new WP_REST_Response(array('success' => false, 'message' => 'Помилка безпеки (nonce).'), 403);
    }

    // Отримуємо дані
    $course_title  = sanitize_text_field($request['course_title']);
    $full_name  = sanitize_text_field($request['fullname']);
    $birth_date = sanitize_text_field($request['birthdate']);
    $phone      = sanitize_text_field($request['phone']);
    $email      = sanitize_email($request['email']);
    $education  = sanitize_text_field($request['education']);
    $workplace  = sanitize_text_field($request['job']);

    // Перевірка
    if (!$course_title || empty($full_name) || empty($phone) || empty($email) || empty($birth_date)) {
        return new WP_REST_Response(array('success' => false, 'message' => 'Будь ласка, заповніть усі обов’язкові поля.'), 400);
    }
    if (!is_email($email)) {
        return new WP_REST_Response(array('success' => false, 'message' => 'Невірний формат email.'), 400);
    }

    // Створюємо запис у CPT
    $reg_id = wp_insert_post(array(
        'post_type'   => 'medilex_registration',
        'post_title'  => $full_name . ' — ' . $course_title,
        'post_status' => 'publish',
        'meta_input'  => array(
            'course_title'  => $course_title,
            'full_name'  => $full_name,
            'birth_date' => $birth_date,
            'phone'      => $phone,
            'email'      => $email,
            'education'  => $education,
            'workplace'  => $workplace,
            'status'     => 'new'
        )
    ));

    if (!$reg_id) {
        return new WP_REST_Response(array('success' => false, 'message' => 'Помилка при збереженні.'), 500);
    }

    // Email адміністратору
    $admin_email = get_option('admin_email');
    $subject = 'Нова реєстрація на курс: ' . get_the_title($course_id);
    $body    = "Ім'я: {$full_name}\nДата народження: {$birth_date}\nТелефон: {$phone}\nEmail: {$email}\nОсвіта: {$education}\nМісце роботи/посада: {$workplace}\n\nКурс: " . get_the_permalink($course_id);
    wp_mail($admin_email, $subject, $body);

    return new WP_REST_Response(array('success' => true, 'message' => 'Реєстрація успішна! Ми зв’яжемося з вами найближчим часом.'), 200);
}
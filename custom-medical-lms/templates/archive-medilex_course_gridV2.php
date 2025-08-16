<?php
/* Template Name: Архів курсів (версія 3 з картками + лівий сайдбар) */
get_header(); 
?>

<div class="container" style="display:flex; gap:30px; margin-top:30px;">

    <!-- Лівий сайдбар -->
    <aside style="width:25%;">
        <?php get_sidebar(); ?>
    </aside>

    <!-- Контент -->
    <main style="width:75%;">
        <div class="courses-grid" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(300px, 1fr)); gap:20px;">
            <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                <div class="course-card" style="border:1px solid #ddd; border-radius:10px; overflow:hidden; background:#fff;">
                    
                    <!-- Фото -->
                    <div class="course-image" style="height:200px; overflow:hidden;">
                        <?php if ( has_post_thumbnail() ) {
                            the_post_thumbnail('medium_large', ['style'=>'width:100%; height:100%; object-fit:cover;']);
                        } ?>
                    </div>

                    <!-- Контент -->
                    <div style="padding:20px;">
                        <h2 style="font-size:20px; margin:0 0 10px; color:#d00;"><?php the_title(); ?></h2>
                        
                        <!-- Рівень -->
                        <?php if ($level = get_post_meta(get_the_ID(), 'course_level', true)) : ?>
                            <p style="color:#d00; font-weight:bold; margin:0 0 15px;">
                                Рівень <?php echo esc_html($level); ?>
                            </p>
                        <?php endif; ?>

                        <!-- Теги -->
                        <div style="margin-bottom:15px;">
                            <?php
                            $tags = get_the_terms(get_the_ID(), 'course_tag');
                            if ($tags && !is_wp_error($tags)) :
                                foreach ($tags as $tag) :
                                    echo '<span style="display:inline-block; border:1px solid #ccc; padding:5px 10px; border-radius:20px; margin:3px; font-size:13px;">'.esc_html($tag->name).'</span>';
                                endforeach;
                            endif;
                            ?>
                        </div>

                        <!-- Опис -->
                        <p style="font-size:14px; color:#333; min-height:60px;"><?php echo wp_trim_words(get_the_content(), 20); ?></p>

                        <!-- Кнопка -->
                        <button 
                            class="open-register-popup" 
                            data-course="<?php the_title(); ?>"
                            style="background:#d00; color:#fff; padding:10px 20px; border:none; border-radius:5px; cursor:pointer;">
                            Долучитися
                        </button>
                    </div>
                </div>
            <?php endwhile; endif; ?>
        </div>
    </main>

</div>

<?php get_footer(); ?>

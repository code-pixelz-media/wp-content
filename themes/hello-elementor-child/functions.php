<?php
// Enqueue parent and child theme styles
function hello_elementor_child_enqueue_styles()
{
    wp_enqueue_style('hello-elementor-parent', get_template_directory_uri() . '/style.css');
    wp_enqueue_style('hello-elementor-child', get_stylesheet_uri(), array('hello-elementor-parent'), time());
    wp_enqueue_style(
        'child-fontawesome',
        get_stylesheet_directory_uri() . '/fonts/fontawesome/css/all.css',
        array()
    );
    wp_enqueue_style(
        'organization-style',
        get_stylesheet_directory_uri() . '/assets/css/org-style.css',
        array(),
        time()
    );
    wp_enqueue_script('rfs-custom-js', get_stylesheet_directory_uri() . '/assets/rfs.js', array('jquery'), time());

    // Localize script for AJAX
    wp_localize_script('rfs-custom-js', 'rfs_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('rfs_load_more_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'hello_elementor_child_enqueue_styles');

// SLICK CAROUSEL   
function custom_enqueue_slick_slider_assets()
{
    wp_enqueue_style('slick-css', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css');
    wp_enqueue_style('slick-theme-css', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css');
    wp_enqueue_script('slick-js', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js', array('jquery'), null, true);
    wp_enqueue_script('chart-js', 'https://cdn.jsdelivr.net/npm/chart.js', array('jquery'), null, true);
}
add_action('wp_enqueue_scripts', 'custom_enqueue_slick_slider_assets');



//SHORTCODE FOR SINGLE COURSE META

add_shortcode('rfs_course_meta', 'rfs_course_meta_shortcode');
function rfs_course_meta_shortcode()
{
    // Only render on single LearnDash course pages
    $queried_id = get_queried_object_id();
    $course_id = $queried_id ? $queried_id : get_the_ID();
    if (!$course_id || get_post_type($course_id) !== 'sfwd-courses') {
        return '';
    }

    // Fetch meta values
    $level = get_post_meta($course_id, 'course_level', true);
    // Certificate: use selected LearnDash certificate name; fallback to custom meta text
    $certificate_name = '';
    if (function_exists('learndash_get_setting')) {
        $certificate_setting = learndash_get_setting($course_id, 'certificate');
        $certificate_id = absint($certificate_setting);
        if ($certificate_id) {
            $certificate_name = get_the_title($certificate_id);
        }
    }
    if (empty($certificate_name)) {
        $certificate_meta_text = get_post_meta($course_id, 'course_certificate', true);
        if (!empty($certificate_meta_text)) {
            $certificate_name = $certificate_meta_text;
        }
    }
    $accreditation = get_post_meta($course_id, 'course_accreditation', true);
    $updated_meta = get_post_meta($course_id, 'course_last_updated', true);
    $lesson_count = rfs_get_course_lesson_count($course_id);

    // Duration: prefer CPD hours text; fallback to LearnDash duration; final fallback empty
    $cpd_hours = get_post_meta($course_id, 'course_cpd_hours', true);
    $duration_text = '';
    if (!empty($cpd_hours)) {
        $duration_text = esc_html($cpd_hours) . ' CPD Hours';
    } else {
        $course_duration_seconds = get_post_meta($course_id, '_learndash_course_grid_duration', true);
        if (!empty($course_duration_seconds) && is_numeric($course_duration_seconds)) {
            $duration_minutes = round(((int) $course_duration_seconds) / 60);
            if ($duration_minutes < 60) {
                $duration_text = $duration_minutes . ' min' . ($duration_minutes != 1 ? 's' : '');
            } else {
                $hours = floor($duration_minutes / 60);
                $remaining_minutes = $duration_minutes % 60;
                $duration_text = $hours . ' hr' . ($hours != 1 ? 's' : '');
                if ($remaining_minutes > 0) {
                    $duration_text .= ' ' . $remaining_minutes . ' min' . ($remaining_minutes != 1 ? 's' : '');
                }
            }
        } else {
            $duration_meta_text = get_post_meta($course_id, 'course_duration_text', true);
            if (!empty($duration_meta_text)) {
                $duration_text = esc_html($duration_meta_text);
            }
        }
    }

    // Updated date: use meta if set; otherwise use modified date
    $updated_display = '';
    if (!empty($updated_meta)) {
        $updated_display = esc_html($updated_meta);
    } else {
        $updated_display = esc_html(date_i18n('jS F Y', get_post_modified_time('U', false, $course_id)));
    }

    ob_start(); ?>

    <div class="rfs-course-meta">
        <div class="rfs-meta-grid">
            <?php if (!empty($level)): ?>
                <div class="rfs-meta-item rfs-course-level">
                    <div class="rfs-meta-icon">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <div class="rfs-meta-text">
                        <span class="rfs-meta-label">Course Level:</span>
                        <span class="rfs-meta-value"> <?php echo esc_html($level); ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($certificate_name)): ?>
                <div class="rfs-meta-item rfs-certificate">
                    <div class="rfs-meta-icon">
                        <i class="fa-solid fa-certificate"></i>
                    </div>
                    <div class="rfs-meta-text">
                        <span class="rfs-meta-label">Certificate:</span>
                        <span class="rfs-meta-value"><?php echo esc_html($certificate_name); ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (($lesson_count > 0)): ?>
                <div class="rfs-meta-item rfs-modules">
                    <div class="rfs-meta-icon"><i class="fa-solid fa-cubes"></i></div>
                    <div class="rfs-meta-text">
                        <?php if ($lesson_count > 0): ?>
                            <span class="rfs-meta-label"> Modules: </span>
                            <span class="rfs-meta-value"><?php echo intval($lesson_count); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
            <?php if (!empty($duration_text)): ?>
                <div class="rfs-meta-item rfs-modules">
                    <div class="rfs-meta-icon"><i class="fa-solid fa-clock"></i></div>
                    <div class="rfs-meta-text">
                        <span class="rfs-meta-label"> Duration: </span>
                        <span class="rfs-meta-value"><?php echo esc_html($duration_text); ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($updated_display)): ?>
                <div class="rfs-meta-item rfs-updated-date">
                    <div class="rfs-meta-icon"><i class="fa-solid fa-calendar-days"></i></div>
                    <div class="rfs-meta-text">
                        <span class="rfs-meta-label">Last Updated:</span>
                        <span class="rfs-meta-value"><?php echo $updated_display; ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($accreditation)): ?>
                <div class="rfs-meta-item rfs-accreditation">
                    <div class="rfs-meta-icon"><i class="fa-solid fa-award"></i></div>
                    <div class="rfs-meta-text">
                        <span class="rfs-meta-label">Accreditation:</span>
                        <span class="rfs-meta-value"><?php echo esc_html($accreditation); ?></span>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>


<?php
    $output = ob_get_contents();
    ob_get_clean();
    return $output;
}

/**
 * Get number of lessons associated with a LearnDash course.
 */
function rfs_get_course_lesson_count($course_id)
{
    $lesson_count = 0;

    if (function_exists('learndash_get_course_lessons_list')) {
        $lessons = learndash_get_course_lessons_list($course_id);
        if (is_array($lessons)) {
            $lesson_count = count($lessons);
        }
    } elseif (function_exists('learndash_get_lesson_list')) {
        $lessons = learndash_get_lesson_list($course_id);
        if (is_array($lessons)) {
            $lesson_count = count($lessons);
        }
    } else {
        $lesson_count = rfs_count_lessons_by_meta($course_id);
    }

    return (int) $lesson_count;
}

/**
 * Fallback: Count lessons by querying common meta keys linking lessons to a course.
 */
function rfs_count_lessons_by_meta($course_id)
{
    $meta_keys = array('ld_course_id', 'course_id');
    foreach ($meta_keys as $meta_key) {
        $query = new WP_Query(array(
            'post_type' => 'sfwd-lessons',
            'post_status' => 'publish',
            'posts_per_page' => 1,
            'fields' => 'ids',
            'no_found_rows' => false,
            'meta_query' => array(
                array(
                    'key' => $meta_key,
                    'value' => $course_id,
                    'compare' => '=',
                ),
            ),
        ));

        $found = (int) $query->found_posts;
        wp_reset_postdata();
        if ($found > 0) {
            return $found;
        }
    }
    return 0;
}

//SHORTCODE FOR GALLERY SECTION

add_shortcode('rfs_single_course_gallery', 'rfs_single_course_gallery_shortcode');
function rfs_single_course_gallery_shortcode()
{
    global $post;
    // Get the current post ID
    $post_id = get_the_ID();
    if (!$post_id && isset($post)) {
        $post_id = $post->ID;
    }

    // Get gallery images from metabox
    $gallery_images = get_post_meta($post_id, 'course_gallery_images', true);

    // If no gallery images, return empty or fallback
    if (empty($gallery_images) || !is_array($gallery_images)) {
        // return '<p>No gallery images found. Please add images in the Course Gallery metabox.</p>';
        return '';
    }

    ob_start(); ?>
    <!-- Slider HTML -->
    <div class="rfs-single-course-gallery">
        <div class="rfs-main-slider">
            <?php foreach ($gallery_images as $image_id):
                $image_url = wp_get_attachment_image_url($image_id, 'large');
                $image_alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);
                $image_title = get_the_title($image_id);

                if ($image_url): ?>
                    <div class="rfs-img-slide">
                        <img src="<?php echo esc_url($image_url); ?>"
                            alt="<?php echo esc_attr($image_alt ? $image_alt : $image_title); ?>">
                    </div>
            <?php endif;
            endforeach; ?>
        </div>

        <div class="rfs-thumb-slider">
            <?php foreach ($gallery_images as $image_id):
                $thumb_url = wp_get_attachment_image_url($image_id, 'thumbnail');
                $image_alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);
                $image_title = get_the_title($image_id);

                if ($thumb_url): ?>
                    <div class="rfs-img-slide">
                        <img src="<?php echo esc_url($thumb_url); ?>"
                            alt="<?php echo esc_attr($image_alt ? $image_alt : $image_title); ?>">
                    </div>
            <?php endif;
            endforeach; ?>
        </div>
    </div>
<?php
    $output = ob_get_contents();
    ob_end_clean();
    return $output;
}
add_action('learndash-course-after-status', 'rfs_add_custom_course_meta', 15);

function rfs_add_custom_course_meta($course_id)
{
    // Fetch custom field values
    $level = get_post_meta($course_id, 'course_level', true);
    $modules = get_post_meta($course_id, 'course_modules', true);
    $accreditation = get_post_meta($course_id, 'course_accreditation', true);
    $certificate = get_post_meta($course_id, 'course_certificate', true);
    $updated = get_post_meta($course_id, 'course_last_updated', true);

    // Check if at least one field exists
    if ($level || $modules || $accreditation || $certificate || $updated) {
        echo '<div class="rfs-course-meta">';
        if ($level)
            echo '<div><strong>Course Level:</strong> ' . esc_html($level) . '</div>';
        if ($modules)
            echo '<div><strong>Modules:</strong> ' . esc_html($modules) . '</div>';
        if ($accreditation)
            echo '<div><strong>Accreditation:</strong> ' . esc_html($accreditation) . '</div>';
        if ($certificate)
            echo '<div><strong>Certificate:</strong> ' . esc_html($certificate) . '</div>';
        if ($updated)
            echo '<div><strong>Last Updated:</strong> ' . esc_html($updated) . '</div>';
        echo '</div>';
    }
}


//SHORTCODE FOR COURSE GRID SECTION

add_shortcode('rfs_course_list', 'rfs_course_list_shortcode');
function rfs_course_list_shortcode($atts)
{
    $atts = shortcode_atts(array(
        'post_type' => 'sfwd-courses',
        'posts_per_page' => 6,
        'orderby' => 'date',
        'order' => 'DESC',
        'pagination' => 'true',
        'load_more_text' => 'Load More Courses'
    ), $atts, 'rfs_course_list');

    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

    // Query for LearnDash courses
    $args = array(
        'post_type' => $atts['post_type'],
        'posts_per_page' => intval($atts['posts_per_page']),
        'orderby' => $atts['orderby'],
        'order' => $atts['order'],
        'post_status' => 'publish',
        'paged' => $paged
    );

    $course_query = new WP_Query($args);

    ob_start();

    // Generate unique ID for this instance
    $instance_id = 'rfs-course-grid-' . uniqid();

?>

    <div class="rfs-course-container" data-instance="<?php echo esc_attr($instance_id); ?>">
        <div class="rfs-course-grid rfs-post-grid" id="<?php echo esc_attr($instance_id); ?>">
            <?php
            if ($course_query->have_posts()):
                while ($course_query->have_posts()):
                    $course_query->the_post();
                    $course_id = get_the_ID();
                    $course_title = get_the_title();
                    $course_url = get_permalink();
                    $course_image = get_the_post_thumbnail_url($course_id, 'full');
                    $course_excerpt = get_the_excerpt();

                    // LearnDash specific data
                    $course_price = '';
                    $course_duration = '';
                    $user_enrolled = false;

                    if (function_exists('learndash_get_course_price')) {
                        $price_args = learndash_get_course_price($course_id);
                        if (isset($price_args['price'])) {
                            if ($price_args['type'] === 'free' || empty($price_args['price'])) {
                                $course_price = 'Free';
                            } else {
                                // Format price with currency symbol
                                if (function_exists('learndash_get_currency_symbol')) {
                                    $currency_symbol = learndash_get_currency_symbol();
                                    $course_price = $currency_symbol . $price_args['price'];
                                } else {
                                    // Fallback to £ symbol
                                    $course_price = '$ ' . $price_args['price'];
                                }
                            }
                        }
                    }

                    // Check if user is enrolled
                    if (function_exists('sfwd_lms_has_access') && is_user_logged_in()) {
                        $user_enrolled = sfwd_lms_has_access($course_id, get_current_user_id());
                    }

                    // Get course duration if available
                    $course_duration_seconds = get_post_meta($course_id, '_learndash_course_grid_duration', true);

                    // Convert seconds to readable format
                    if (!empty($course_duration_seconds) && is_numeric($course_duration_seconds)) {
                        $duration_minutes = round($course_duration_seconds / 60);

                        if ($duration_minutes < 60) {
                            // Less than an hour, show in minutes
                            $course_duration = $duration_minutes . ' min' . ($duration_minutes != 1 ? 's' : '');
                        } else {
                            // More than an hour, show in hours and minutes
                            $hours = floor($duration_minutes / 60);
                            $remaining_minutes = $duration_minutes % 60;

                            $course_duration = $hours . ' hr' . ($hours != 1 ? 's' : '');
                            if ($remaining_minutes > 0) {
                                $course_duration .= ' ' . $remaining_minutes . ' min' . ($remaining_minutes != 1 ? 's' : '');
                            }
                        }
                    } else {
                        $course_duration = 'N/A';
                    }

                    // Fallback image
                    if (empty($course_image)) {
                        $course_image = get_stylesheet_directory_uri() . '/images/fire-safety.jpg';
                    }
            ?>

                    <div class="rfs-course-card rfs-post-card">
                        <!-- Course Image -->
                        <div class="rfs-course-image rfs-post-image">
                            <img src="<?php echo esc_url($course_image); ?>" alt="<?php echo esc_attr($course_title); ?>">
                            <?php if ($user_enrolled): ?>
                                <div class="rfs-ribbon">
                                    <span>Enrolled</span>
                                </div>
                            <?php else: ?>
                                <div class="rfs-ribbon">
                                    <span>
                                        <?php if (!empty($course_price) && $course_price !== 'Free'): ?>
                                            <?php echo esc_html($course_price); ?>
                                        <?php else: ?>
                                            Free
                                        <?php endif; ?>
                                    </span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="rfs-course-body rfs-post-body">
                            <!-- Tags -->
                            <div class="rfs-course-tags rfs-post-tags">
                                <?php
                                $course_categories = get_the_terms($course_id, 'ld_course_category');
                                if ($course_categories && !is_wp_error($course_categories)) {
                                    foreach ($course_categories as $category) {
                                        echo '<span class="rfs-course-tag rfs-post-tag">' . esc_html($category->name) . '</span>';
                                    }
                                }
                                ?>
                            </div>

                            <!-- Title -->
                            <div class="rfs-title-time-duration-sec">
                                <h4 class="rfs-course-title rfs-post-title"><?php echo esc_html($course_title); ?></h4>
                                <span class="rfs-course-duration">
                                    <span class="rfs-duration-text">Duration</span>
                                    <span class="rfs-duration-time"><?php echo esc_html($course_duration); ?></span>
                                </span>
                            </div>

                            <!-- Meta (Duration/Price) -->
                            <div class="rfs-course-meta rfs-post-meta">
                                <?php if (!empty($course_price) && $course_price !== 'Free'): ?>
                                    <span class="rfs-course-price"><?php echo esc_html($course_price); ?></span>
                                <?php else: ?>
                                    <span class="rfs-course-price">Free</span>
                                <?php endif; ?>
                            </div>

                            <!-- Enroll Button -->
                            <div class="rfs-btn-container">
                                <?php if ($user_enrolled): ?>
                                    <a href="<?php echo esc_url($course_url); ?>" class="rfs-btn rfs-course-enroll-btn">Continue
                                        Learning</a>
                                <?php else: ?>
                                    <a href="<?php echo esc_url($course_url); ?>" class="rfs-btn rfs-course-enroll-btn">Enroll Now</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                <?php endwhile; ?>
            <?php else: ?>
                <div class="rfs-no-courses">
                    <p>No courses found.</p>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($atts['pagination'] === 'true' && $course_query->max_num_pages > 1): ?>
            <div class="rfs-load-more-container">
                <button class="rfs-btn rfs-load-more-btn" data-page="<?php echo esc_attr($paged); ?>"
                    data-max-pages="<?php echo esc_attr($course_query->max_num_pages); ?>"
                    data-posts-per-page="<?php echo esc_attr($atts['posts_per_page']); ?>"
                    data-orderby="<?php echo esc_attr($atts['orderby']); ?>"
                    data-order="<?php echo esc_attr($atts['order']); ?>"
                    data-post-type="<?php echo esc_attr($atts['post_type']); ?>"
                    data-target="<?php echo esc_attr($instance_id); ?>">
                    <?php echo esc_html($atts['load_more_text']); ?>
                </button>
                <div class="rfs-loading" style="display: none;">Loading...</div>
            </div>
        <?php endif; ?>
    </div>

    <?php
    wp_reset_postdata();
    $output = ob_get_contents();
    ob_end_clean();
    return $output;
}

// AJAX handler for load more courses
add_action('wp_ajax_rfs_load_more_courses', 'rfs_load_more_courses_handler');
add_action('wp_ajax_nopriv_rfs_load_more_courses', 'rfs_load_more_courses_handler');

function rfs_load_more_courses_handler()
{
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'rfs_load_more_nonce')) {
        wp_die('Security check failed');
    }

    $page = intval($_POST['page']);
    $posts_per_page = intval($_POST['posts_per_page']);
    $orderby = sanitize_text_field($_POST['orderby']);
    $order = sanitize_text_field($_POST['order']);
    $post_type = sanitize_text_field($_POST['post_type']);

    $args = array(
        'post_type' => $post_type,
        'posts_per_page' => $posts_per_page,
        'orderby' => $orderby,
        'order' => $order,
        'post_status' => 'publish',
        'paged' => $page + 1
    );

    $course_query = new WP_Query($args);

    $response = array(
        'html' => '',
        'next_page' => $page + 1,
        'max_pages' => $course_query->max_num_pages,
        'has_more' => ($page + 1) < $course_query->max_num_pages
    );

    if ($course_query->have_posts()) {
        ob_start();

        while ($course_query->have_posts()):
            $course_query->the_post();
            $course_id = get_the_ID();
            $course_title = get_the_title();
            $course_url = get_permalink();
            $course_image = get_the_post_thumbnail_url($course_id, 'full');

            // LearnDash specific data
            $course_price = '';
            $course_duration = '';
            $user_enrolled = false;

            if (function_exists('learndash_get_course_price')) {
                $price_args = learndash_get_course_price($course_id);
                if (isset($price_args['price'])) {
                    if ($price_args['type'] === 'free' || empty($price_args['price'])) {
                        $course_price = 'Free';
                    } else {
                        // Format price with currency symbol
                        if (function_exists('learndash_get_currency_symbol')) {
                            $currency_symbol = learndash_get_currency_symbol();
                            $course_price = $currency_symbol . $price_args['price'];
                        } else {
                            // Fallback to £ symbol
                            $course_price = '$ ' . $price_args['price'];
                        }
                    }
                }
            }

            // Check if user is enrolled
            if (function_exists('sfwd_lms_has_access') && is_user_logged_in()) {
                $user_enrolled = sfwd_lms_has_access($course_id, get_current_user_id());
            }
            // Get course duration if available
            $course_duration_seconds = get_post_meta($course_id, '_learndash_course_grid_duration', true);

            // Convert seconds to readable format
            if (!empty($course_duration_seconds) && is_numeric($course_duration_seconds)) {
                $duration_minutes = round($course_duration_seconds / 60);

                if ($duration_minutes < 60) {
                    // Less than an hour, show in minutes
                    $course_duration = $duration_minutes . ' min' . ($duration_minutes != 1 ? 's' : '');
                } else {
                    // More than an hour, show in hours and minutes
                    $hours = floor($duration_minutes / 60);
                    $remaining_minutes = $duration_minutes % 60;

                    $course_duration = $hours . ' hr' . ($hours != 1 ? 's' : '');
                    if ($remaining_minutes > 0) {
                        $course_duration .= ' ' . $remaining_minutes . ' min' . ($remaining_minutes != 1 ? 's' : '');
                    }
                }
            } else {
                $course_duration = 'N/A';
            }

            // Fallback image
            if (empty($course_image)) {
                $course_image = get_stylesheet_directory_uri() . '/images/fire-safety.jpg';
            }
    ?>

            <div class="rfs-course-card rfs-post-card">
                <!-- Course Image -->
                <div class="rfs-course-image rfs-post-image">
                    <img src="<?php echo esc_url($course_image); ?>" alt="<?php echo esc_attr($course_title); ?>">
                    <?php
                    if ($user_enrolled): ?>
                        <div class="rfs-ribbon">
                            <span>Enrolled</span>
                        </div>
                    <?php else: ?>
                        <div class="rfs-ribbon">
                            <span>
                                <?php if (!empty($course_price) && $course_price !== 'Free'): ?>
                                    <?php echo esc_html($course_price); ?>
                                <?php else: ?>
                                    Free
                                <?php endif; ?>
                            </span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="rfs-course-body rfs-post-body">
                    <!-- Tags -->
                    <div class="rfs-course-tags rfs-post-tags">
                        <?php
                        // Get course categories
                        $course_categories = get_the_terms($course_id, 'ld_course_category');
                        if ($course_categories && !is_wp_error($course_categories)) {
                            foreach ($course_categories as $category) {
                                echo '<span class="rfs-course-tag rfs-post-tag">' . esc_html($category->name) . '</span>';
                            }
                        }
                        ?>
                    </div>

                    <!-- Title -->
                    <div class="rfs-title-time-duration-sec">
                        <h4 class="rfs-course-title rfs-post-title"><?php echo esc_html($course_title); ?></h4>
                        <span class="rfs-course-duration">
                            <span class="rfs-duration-text">Duration</span>
                            <span class="rfs-duration-time"><?php echo esc_html($course_duration); ?></span>
                        </span>
                    </div>

                    <!-- Meta (Duration/Price) -->
                    <div class="rfs-course-meta rfs-post-meta">
                        <?php if (!empty($course_price) && $course_price !== 'Free'): ?>
                            <span class="rfs-course-price"><?php echo esc_html($course_price); ?></span>
                        <?php else: ?>
                            <span class="rfs-course-price">Free</span>
                        <?php endif; ?>
                    </div>

                    <!-- Enroll Button -->
                    <div class="rfs-btn-container">
                        <?php if ($user_enrolled): ?>
                            <a href="<?php echo esc_url($course_url); ?>" class="rfs-btn rfs-course-enroll-btn">Continue Learning</a>
                        <?php else: ?>
                            <a href="<?php echo esc_url($course_url); ?>" class="rfs-btn rfs-course-enroll-btn">Enroll Now</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

    <?php endwhile;

        $response['html'] = ob_get_clean();
    }

    wp_reset_postdata();
    wp_send_json($response);
}

//SHORTCODE FOR WOOCOMMERCE PRODUCT GRID SECTION
add_shortcode('rfs_product_list', 'rfs_product_list_shortcode');
function rfs_product_list_shortcode($atts)
{
    $atts = shortcode_atts(array(
        'post_type' => 'product',
        'posts_per_page' => 6,
        'orderby' => 'date',
        'order' => 'DESC',
        'pagination' => 'true',
        'load_more_text' => 'Load More Products',
        'category' => '', // Product category slug
        'featured' => 'false' // Show only featured products
    ), $atts, 'rfs_product_list');

    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

    // Query for WooCommerce products
    $args = array(
        'post_type' => $atts['post_type'],
        'posts_per_page' => intval($atts['posts_per_page']),
        'orderby' => $atts['orderby'],
        'order' => $atts['order'],
        'post_status' => 'publish',
        'paged' => $paged
    );

    // Add category filter if specified
    if (!empty($atts['category'])) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'product_cat',
                'field' => 'slug',
                'terms' => $atts['category']
            )
        );
    }

    // Add featured products filter if specified
    if ($atts['featured'] === 'true') {
        $args['meta_query'] = array(
            array(
                'key' => '_featured',
                'value' => 'yes'
            )
        );
    }

    $product_query = new WP_Query($args);

    ob_start();

    // Generate unique ID for this instance
    $instance_id = 'rfs-product-grid-' . uniqid();

    return rfs_render_product_grid($product_query, $atts, $instance_id);
}

function rfs_render_product_grid($product_query, $atts, $instance_id)
{
    ob_start();
    ?>

    <div class="rfs-product-container rfs-course-container" data-instance="<?php echo esc_attr($instance_id); ?>">
        <div class="rfs-product-grid rfs-course-grid rfs-post-grid" id="<?php echo esc_attr($instance_id); ?>">
            <?php echo rfs_render_product_items($product_query); ?>
        </div>

        <?php if ($atts['pagination'] === 'true' && $product_query->max_num_pages > 1): ?>
            <div class="rfs-load-more-container">
                <button class="rfs-btn rfs-load-more-btn rfs-load-more-products-btn" data-page="1"
                    data-max-pages="<?php echo esc_attr($product_query->max_num_pages); ?>"
                    data-posts-per-page="<?php echo esc_attr($atts['posts_per_page']); ?>"
                    data-orderby="<?php echo esc_attr($atts['orderby']); ?>"
                    data-order="<?php echo esc_attr($atts['order']); ?>"
                    data-post-type="<?php echo esc_attr($atts['post_type']); ?>"
                    data-category="<?php echo esc_attr($atts['category']); ?>"
                    data-featured="<?php echo esc_attr($atts['featured']); ?>"
                    data-target="<?php echo esc_attr($instance_id); ?>">
                    <?php echo esc_html($atts['load_more_text']); ?>
                </button>
                <div class="rfs-loading" style="display: none;">Loading...</div>
            </div>
        <?php endif; ?>
    </div>

    <?php
    wp_reset_postdata();
    $output = ob_get_contents();
    ob_end_clean();
    return $output;
}

function rfs_render_product_items($product_query)
{
    ob_start();

    if ($product_query->have_posts()):
        while ($product_query->have_posts()):
            $product_query->the_post();
            global $product;
            $product_id = get_the_ID();
            $product_title = get_the_title();
            $product_url = get_permalink();
            $product_image = get_the_post_thumbnail_url($product_id, 'full');

            // WooCommerce specific data
            $product_price = '';
            $is_on_sale = false;
            $is_in_stock = true;
            $add_to_cart_url = '';

            if (function_exists('wc_get_product')) {
                $wc_product = wc_get_product($product_id);
                if ($wc_product) {
                    // $product_price = $wc_product->get_price_html();
                    $product_price = $wc_product->get_price();
                    $product_price = wc_price($product_price);
                    $is_on_sale = $wc_product->is_on_sale();
                    $is_in_stock = $wc_product->is_in_stock();
                    $add_to_cart_url = $wc_product->add_to_cart_url();
                }
            }

            // Fallback image
            if (empty($product_image)) {
                $product_image = wc_placeholder_img_src('full');
            }
    ?>
            <div class="rfs-product-card rfs-course-card rfs-post-card">
                <!-- Product Image -->
                <div class="rfs-product-image rfs-course-image rfs-post-image">
                    <a href="<?php echo esc_url(get_permalink($product_id)); ?>">

                        <img src="<?php echo esc_url($product_image); ?>" alt="<?php echo esc_attr($product_title); ?>">
                    </a>
                    <?php if ($is_on_sale): ?>
                        <div class="rfs-ribbon rfs-sale-ribbon">
                            <span>Sale</span>
                        </div>
                    <?php elseif (!$is_in_stock): ?>
                        <div class="rfs-ribbon rfs-out-of-stock-ribbon">
                            <span>Out of Stock</span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="rfs-product-body rfs-course-body rfs-post-body">
                    <!-- Tags -->
                    <div class="rfs-product-tags rfs-course-tags rfs-post-tags">
                        <?php
                        $product_categories = get_the_terms($product_id, 'product_cat');
                        if ($product_categories && !is_wp_error($product_categories)) {
                            $category_count = 0;
                            foreach ($product_categories as $category) {
                                if ($category_count >= 2)
                                    break; // Limit to 2 categories
                                echo '<span class="rfs-product-tag rfs-course-tag rfs-post-tag">' . esc_html($category->name) . '</span>';
                                $category_count++;
                            }
                        }
                        ?>
                    </div>

                    <!-- Title -->
                    <div class="rfs-title-time-duration-sec">
                        <h4 class="rfs-product-title rfs-course-title rfs-post-title"><a
                                href="<?php echo esc_url(get_permalink($product_id)); ?>"><?php echo esc_html($product_title); ?>
                            </a>
                        </h4>
                    </div>

                    <!-- Meta (Price) -->
                    <div class="rfs-product-meta rfs-course-meta rfs-post-meta">
                        <span class="rfs-product-price rfs-course-price"><?php echo $product_price; ?></span>
                    </div>

                    <!-- Add to Cart Button -->
                    <div class="rfs-btn-container">
                        <?php if ($is_in_stock): ?>
                            <a href="<?php echo esc_url(get_permalink($product_id)); ?>"
                                class="rfs-btn rfs-product-cart-btn rfs-course-enroll-btn">
                                Explore Product
                            </a>
                        <?php else: ?>
                            <button class="rfs-btn rfs-product-cart-btn rfs-course-enroll-btn" disabled>
                                Out of Stock
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="rfs-no-products rfs-no-courses">
            <p>No products found.</p>
        </div>
    <?php endif;

    return ob_get_clean();
}

// AJAX handler for load more products
add_action('wp_ajax_rfs_load_more_products', 'rfs_load_more_products_handler');
add_action('wp_ajax_nopriv_rfs_load_more_products', 'rfs_load_more_products_handler');

function rfs_load_more_products_handler()
{
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'rfs_load_more_nonce')) {
        wp_die('Security check failed');
    }

    $page = intval($_POST['page']);
    $posts_per_page = intval($_POST['posts_per_page']);
    $orderby = sanitize_text_field($_POST['orderby']);
    $order = sanitize_text_field($_POST['order']);
    $post_type = sanitize_text_field($_POST['post_type']);
    $category = sanitize_text_field($_POST['category']);
    $featured = sanitize_text_field($_POST['featured']);

    $args = array(
        'post_type' => $post_type,
        'posts_per_page' => $posts_per_page,
        'orderby' => $orderby,
        'order' => $order,
        'post_status' => 'publish',
        'paged' => $page + 1
    );

    // Add category filter if specified
    if (!empty($category)) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'product_cat',
                'field' => 'slug',
                'terms' => $category
            )
        );
    }

    // Add featured products filter if specified
    if ($featured === 'true') {
        $args['meta_query'] = array(
            array(
                'key' => '_featured',
                'value' => 'yes'
            )
        );
    }

    $product_query = new WP_Query($args);

    $response = array(
        'html' => '',
        'next_page' => $page + 1,
        'max_pages' => $product_query->max_num_pages,
        'has_more' => ($page + 1) < $product_query->max_num_pages
    );

    if ($product_query->have_posts()) {
        $response['html'] = rfs_render_product_items($product_query);
    }

    wp_reset_postdata();
    wp_send_json($response);
}

add_action('wp_footer', 'rfs_load_more_courses_handler_script');
function rfs_load_more_courses_handler_script()
{
    ?>
    <script>
        jQuery(document).ready(function($) {
            // Handle load more button click
            $(document).on('click', '.rfs-load-more-btn', function(e) {
                e.preventDefault();

                var $button = $(this);
                var $container = $button.closest('.rfs-course-container');
                var $grid = $container.find('.rfs-course-grid');
                var $loading = $container.find('.rfs-loading');

                // Get data attributes
                var currentPage = parseInt($button.data('page'));
                var maxPages = parseInt($button.data('max-pages'));
                var postsPerPage = $button.data('posts-per-page');
                var orderby = $button.data('orderby');
                var order = $button.data('order');
                var postType = $button.data('post-type');
                var category = $button.data('category') || '';
                var featured = $button.data('featured') || '';

                // Determine action based on button class
                var ajaxAction = 'rfs_load_more_courses';
                if ($button.hasClass('rfs-load-more-products-btn')) {
                    ajaxAction = 'rfs_load_more_products';
                }

                // Show loading, hide button
                $button.hide();
                $loading.show();

                // AJAX request
                $.ajax({
                    url: rfs_ajax.ajax_url,
                    type: 'POST',
                    data: {
                        action: ajaxAction,
                        page: currentPage,
                        posts_per_page: postsPerPage,
                        orderby: orderby,
                        order: order,
                        post_type: postType,
                        category: category,
                        featured: featured,
                        nonce: rfs_ajax.nonce
                    },
                    success: function(response) {
                        if (response.html) {
                            // Append new items to grid
                            $grid.append(response.html);

                            // Update button data
                            $button.data('page', response.next_page);

                            // Check if there are more pages
                            if (response.has_more) {
                                $button.show();
                            } else {
                                var itemType = ajaxAction === 'rfs_load_more_products' ? 'products' : 'courses';
                                $button.text('No more ' + itemType).prop('disabled', true);
                                $button.show();
                            }
                        } else {
                            // No more items
                            var itemType = ajaxAction === 'rfs_load_more_products' ? 'products' : 'courses';
                            $button.text('No more ' + itemType).prop('disabled', true);
                            $button.show();
                        }

                        $loading.hide();
                    },
                    error: function(xhr, status, error) {
                        console.log('AJAX Error:', error);
                        var itemType = ajaxAction === 'rfs_load_more_products' ? 'products' : 'courses';
                        $button.text('Error loading ' + itemType).addClass('error');
                        $button.show();
                        $loading.hide();
                    }
                });
            });
        });
    </script>
<?php
}


require_once get_stylesheet_directory() . '/additional_functions.php';

/* =============================
 * Admin: Course Meta Box (Level & Accreditation)
 * ============================= */

// Register post meta for LearnDash courses
add_action('init', 'rfs_register_course_custom_meta');
function rfs_register_course_custom_meta()
{
    if (!function_exists('register_post_meta')) {
        return;
    }

    $args = array(
        'type' => 'string',
        'single' => true,
        'sanitize_callback' => 'sanitize_text_field',
        'show_in_rest' => true,
        'auth_callback' => function () {
            return current_user_can('edit_posts');
        },
    );

    register_post_meta('sfwd-courses', 'course_level', $args);
    register_post_meta('sfwd-courses', 'course_accreditation', $args);
}

// Add meta box to LearnDash Course editor
add_action('add_meta_boxes', 'rfs_add_course_details_metabox');
function rfs_add_course_details_metabox()
{
    add_meta_box(
        'rfs_course_details_metabox',
        __('Course Details', 'rfs'),
        'rfs_render_course_details_metabox',
        'sfwd-courses',
        'normal',
        'high'
    );
}

function rfs_render_course_details_metabox($post)
{
    wp_nonce_field('rfs_save_course_details', 'rfs_course_details_nonce');

    $course_level = get_post_meta($post->ID, 'course_level', true);
    $course_accreditation = get_post_meta($post->ID, 'course_accreditation', true);

?>
    <div class="rfs-fields">
        <p>
            <label for="rfs_course_level"
                style="display:block;font-weight:600;"><?php esc_html_e('Course Level', 'rfs'); ?></label>
            <input type="text" id="rfs_course_level" name="rfs_course_level" class="widefat"
                value="<?php echo esc_attr($course_level); ?>" placeholder="e.g., Level 1" />
        </p>
        <p>
            <label for="rfs_course_accreditation"
                style="display:block;font-weight:600;"><?php esc_html_e('Accreditation', 'rfs'); ?></label>
            <input type="text" id="rfs_course_accreditation" name="rfs_course_accreditation" class="widefat"
                value="<?php echo esc_attr($course_accreditation); ?>" placeholder="e.g., RoSPA Assured, CPD Certified" />
        </p>
    </div>
<?php
}

// Save meta box data
add_action('save_post_sfwd-courses', 'rfs_save_course_details_metabox');
function rfs_save_course_details_metabox($post_id)
{
    // Nonce
    if (!isset($_POST['rfs_course_details_nonce']) || !wp_verify_nonce($_POST['rfs_course_details_nonce'], 'rfs_save_course_details')) {
        return;
    }

    // Autosave/Revision
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (wp_is_post_revision($post_id)) {
        return;
    }

    // Capability
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Save values
    if (isset($_POST['rfs_course_level'])) {
        update_post_meta($post_id, 'course_level', sanitize_text_field(wp_unslash($_POST['rfs_course_level'])));
    }

    if (isset($_POST['rfs_course_accreditation'])) {
        update_post_meta($post_id, 'course_accreditation', sanitize_text_field(wp_unslash($_POST['rfs_course_accreditation'])));
    }
}

// [rfs_similar_courses posts_per_term="3" orderby="rand" order="DESC" taxonomy="ld_course_category" heading_tag="h3"]
add_shortcode('rfs_similar_courses', 'rfs_similar_courses_shortcode');
function rfs_similar_courses_shortcode($atts)
{
    $atts = shortcode_atts(array(
        'post_type' => 'sfwd-courses',
        'posts_per_term' => 3,
        'orderby' => 'rand',
        'order' => 'DESC',
        'taxonomy' => 'ld_course_category',
        'heading_tag' => 'h3',
        'course_id' => '', // optional override
    ), $atts, 'rfs_similar_courses');

    // Determine current course
    $current_id = 0;
    if (!empty($atts['course_id'])) {
        $current_id = intval($atts['course_id']);
    } elseif (is_singular($atts['post_type'])) {
        $current_id = get_the_ID();
    }
    if (!$current_id || get_post_type($current_id) !== $atts['post_type']) {
        return '';
    }

    // Get categories for current course
    $terms = get_the_terms($current_id, $atts['taxonomy']);
    if (empty($terms) || is_wp_error($terms)) {
        return '';
    }

    ob_start();
    $rendered_any = false;
?>
    <div class="rfs-course-container rfs-similar-container">
        <?php foreach ($terms as $term): ?>
            <?php
            $args = array(
                'post_type' => $atts['post_type'],
                'posts_per_page' => intval($atts['posts_per_term']),
                'orderby' => $atts['orderby'],
                'order' => $atts['order'],
                'post_status' => 'publish',
                'post__not_in' => array($current_id),
                'ignore_sticky_posts' => true,
                'tax_query' => array(
                    array(
                        'taxonomy' => $atts['taxonomy'],
                        'field' => 'term_id',
                        'terms' => array($term->term_id),
                    ),
                ),
            );

            $course_query = new WP_Query($args);
            ?>

            <?php if ($course_query->have_posts()): ?>
                <?php $rendered_any = true; ?>

                <div class="rfs-course-grid rfs-post-grid" data-term-id="<?php echo esc_attr($term->term_id); ?>">
                    <?php while ($course_query->have_posts()):
                        $course_query->the_post(); ?>
                        <?php
                        $course_id = get_the_ID();
                        $course_title = get_the_title();
                        $course_url = get_permalink();
                        $course_image = get_the_post_thumbnail_url($course_id, 'full');
                        $course_price = '';
                        $course_duration = '';
                        $user_enrolled = false;

                        // LearnDash pricing
                        if (function_exists('learndash_get_course_price')) {
                            $price_args = learndash_get_course_price($course_id);
                            if (isset($price_args['price'])) {
                                if ($price_args['type'] === 'free' || empty($price_args['price'])) {
                                    $course_price = 'Free';
                                } else {
                                    if (function_exists('learndash_get_currency_symbol')) {
                                        $currency_symbol = learndash_get_currency_symbol();
                                        $course_price = $currency_symbol . $price_args['price'];
                                    } else {
                                        $course_price = '$ ' . $price_args['price'];
                                    }
                                }
                            }
                        }

                        // Enrollment
                        if (function_exists('sfwd_lms_has_access') && is_user_logged_in()) {
                            $user_enrolled = sfwd_lms_has_access($course_id, get_current_user_id());
                        }

                        // Duration (seconds to human readable)
                        $course_duration_seconds = get_post_meta($course_id, '_learndash_course_grid_duration', true);
                        if (!empty($course_duration_seconds) && is_numeric($course_duration_seconds)) {
                            $duration_minutes = round($course_duration_seconds / 60);
                            if ($duration_minutes < 60) {
                                $course_duration = $duration_minutes . ' min' . ($duration_minutes != 1 ? 's' : '');
                            } else {
                                $hours = floor($duration_minutes / 60);
                                $remaining_minutes = $duration_minutes % 60;
                                $course_duration = $hours . ' hr' . ($hours != 1 ? 's' : '');
                                if ($remaining_minutes > 0) {
                                    $course_duration .= ' ' . $remaining_minutes . ' min' . ($remaining_minutes != 1 ? 's' : '');
                                }
                            }
                        } else {
                            $course_duration = 'N/A';
                        }

                        // Fallback image
                        if (empty($course_image)) {
                            $course_image = get_stylesheet_directory_uri() . '/images/fire-safety.jpg';
                        }
                        ?>
                        <div class="rfs-course-card rfs-post-card">
                            <div class="rfs-course-image rfs-post-image">
                                <img src="<?php echo esc_url($course_image); ?>" alt="<?php echo esc_attr($course_title); ?>">
                                <?php if ($user_enrolled): ?>
                                    <div class="rfs-ribbon"><span>Enrolled</span></div>
                                <?php else: ?>
                                    <div class="rfs-ribbon">
                                        <span>
                                            <?php if (!empty($course_price) && $course_price !== 'Free'): ?>
                                                <?php echo esc_html($course_price); ?>
                                            <?php else: ?>
                                                Free
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="rfs-course-body rfs-post-body">
                                <div class="rfs-course-tags rfs-post-tags">
                                    <?php
                                    $course_categories = get_the_terms($course_id, $atts['taxonomy']);
                                    if ($course_categories && !is_wp_error($course_categories)) {
                                        foreach ($course_categories as $c) {
                                            echo '<span class="rfs-course-tag rfs-post-tag">' . esc_html($c->name) . '</span>';
                                        }
                                    }
                                    ?>
                                </div>

                                <div class="rfs-title-time-duration-sec">
                                    <h4 class="rfs-course-title rfs-post-title"><?php echo esc_html($course_title); ?></h4>
                                    <span class="rfs-course-duration">
                                        <span class="rfs-duration-text">Duration</span>
                                        <span class="rfs-duration-time"><?php echo esc_html($course_duration); ?></span>
                                    </span>
                                </div>

                                <div class="rfs-course-meta rfs-post-meta">
                                    <?php if (!empty($course_price) && $course_price !== 'Free'): ?>
                                        <span class="rfs-course-price"><?php echo esc_html($course_price); ?></span>
                                    <?php else: ?>
                                        <span class="rfs-course-price">Free</span>
                                    <?php endif; ?>
                                </div>

                                <div class="rfs-btn-container">
                                    <?php if ($user_enrolled): ?>
                                        <a href="<?php echo esc_url($course_url); ?>" class="rfs-btn rfs-course-enroll-btn">Continue
                                            Learning</a>
                                    <?php else: ?>
                                        <a href="<?php echo esc_url($course_url); ?>" class="rfs-btn rfs-course-enroll-btn">Enroll Now</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
            <?php wp_reset_postdata(); ?>
        <?php endforeach; ?>

        <?php if (!$rendered_any): ?>
            <div class="rfs-no-courses">
                <p>No similar courses found.</p>
            </div>
        <?php endif; ?>
    </div>
<?php

    return ob_get_clean();
}



add_shortcode('rfs_menu_dropdown', 'rfs_menu_dropdown_function');
function rfs_menu_dropdown_function()
{
    ob_start();
    // Check if user is logged in
    if (is_user_logged_in()) {
        $current_user_id = get_current_user_id();

        $learndash_groups = learndash_get_users_group_ids($current_user_id, false);
        echo '<ul class="rfs-profile-dropdown">';
        echo '<li><a href="/profile/"><i class="fa-solid fa-user"></i> Profile</a></li>';
        if ($learndash_groups) {
            echo '<li><a href="/groups-dashboard/"><i class="fa-solid fa-users"></i>Groups</a></li>';
        }
        echo '<li><a href="' . wp_nonce_url(wp_logout_url(home_url()), 'log-out') . '"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a></li>';
        echo '</ul>';
    }
    return ob_get_clean();
}


/**
 * Dynamic site logo based on LearnDash group
 * Group leaders and members see the group's logo
 */

function get_user_group_logo_id()
{
    $current_user_id = get_current_user_id();

    if (!$current_user_id) {
        return;
    }

    $learndash_groups = learndash_get_users_group_ids($current_user_id, false);
    $first = !empty($learndash_groups) ? $learndash_groups[0] : null;

    if (!$first) {
        return;
    }

    $thumbnail_id = get_post_thumbnail_id($first);

    return $thumbnail_id;
};

/**
 * Check if user is logged-in LearnDash group member or leader
 */
function is_ld_group_user(): int|false
{
    if (is_admin()) {
        return false;
    }

    $user_id = get_current_user_id();
    if (! $user_id) {
        return false;
    }

    // Get group logo ID
    $logo_id = get_user_group_logo_id($user_id);

    // Ensure correct type (int or false only)
    return $logo_id ? (int) $logo_id : false;
}

/**
 * Swap theme_mod logo dynamically for group users
 */
add_filter('theme_mod_custom_logo', function ($current_id) {
    $logo_id = is_ld_group_user();
    if ($logo_id) {
        return $logo_id;
    }
    return $current_id;
});

/**
 * Fallback: replace get_custom_logo() markup for group users
 */
add_filter('get_custom_logo', function ($html, $blog_id) {
    $logo_id = is_ld_group_user();
    if (! $logo_id) {
        return $html;
    }

    $img = wp_get_attachment_image(
        $logo_id,
        'full',
        false,
        array('class' => 'custom-logo', 'itemprop' => 'logo')
    );

    if (! $img) {
        return $html;
    }

    return sprintf(
        '<a href="%1$s" class="custom-logo-link" rel="home" aria-label="%2$s">%3$s</a>',
        esc_url(home_url('/')),
        esc_attr(get_bloginfo('name')),
        $img
    );
}, 10, 2);


add_filter('learndash_group_leader_frontend_tabs', function ($tabs, $group_id) {

    // Add a new tab after Group Code
    $new_tabs = array();
    foreach ($tabs as $key => $tab) {
        $new_tabs[$key] = $tab;

        // Insert after "group_code"
        if ($key === 'group_code') {
            $new_tabs['my_custom_tab'] = array(
                'label'   => 'My Custom Tab',
                'content' => '', // Content will be filled dynamically
            );
        }
    }

    return $new_tabs;
}, 10, 2);

add_filter('learndash_group_leader_frontend_tab_content', function ($content, $tab_id, $group_id) {
    if ($tab_id === 'my_custom_tab') {
        $content = '<p>Custom content for Group ID: ' . $group_id . '</p>';
    }
    return $content;
}, 10, 3);


add_filter('woocommerce_login_redirect', 'custom_login_redirect_to_profile', 10, 2);
function custom_login_redirect_to_profile($redirect, $user)
{
    if (wp_doing_ajax() || defined('REST_REQUEST') && REST_REQUEST) {
        return $redirect; // don't redirect AJAX or REST requests
    }
    return site_url('/profile');
}

add_action('template_redirect', function () {
    if (wp_doing_ajax() || defined('REST_REQUEST') && REST_REQUEST) {
        return; // skip redirect during AJAX/REST
    }

    // Check if user is logged in
    if (is_user_logged_in()) {
        global $wp;
        if (strpos($wp->request, 'my-account') === 0) {
            wp_redirect(site_url('/profile'));
            exit;
        }
    }
});

add_action('init', function () {
    if (wp_doing_ajax() || defined('REST_REQUEST') && REST_REQUEST) {
        return; // skip redirects during AJAX/REST
    }

    // Redirect non-logged-in users away from wp-login.php or wp-admin
    if (!is_user_logged_in()) {
        $current_url = $_SERVER['REQUEST_URI'];
        if (strpos($current_url, 'wp-login.php') !== false || strpos($current_url, 'wp-admin') !== false) {
            wp_safe_redirect(site_url('/my-account'));
            exit;
        }
        return; // stop further checks for guests
    }

    // Restrict wp-admin access for logged-in users
    if (is_admin() && !current_user_can('administrator') && !current_user_can('editor')) {
        wp_safe_redirect(site_url('/my-account'));
        exit;
    }
});

function si_add_css()
{
?>
    <style type="text/css">
        #invoice #logo img {
            width: 20%;
            height: auto;
        }

        #invoice #header .inner .current_status span {
            display: inline-block;
            padding: 5px 12px;
            background-color: #EEE;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            background-color: #1c76bc;
            color: #FFF;
            margin-bottom: 15px;
        }

        #invoice #total_due.invoice_info {
            background-color: #1c76bc;
            color: #FFF;
            padding: 10px 20px;
            font-size: 22px;
            font-weight: 800;
            max-width: max-content;
            text-align: right;
            margin-left: auto;
            clear: both;
            margin-bottom: 0;
        }

        #invoice #items .items .item .column h3 {
            width: 100%;
            float: left;
            padding-bottom: 8px;
            padding: 20px;
            margin-bottom: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.5);
            line-height: 1;
            font-weight: 800;
            border-right: none;
            background: #1c76bc;
            color: #FFF;
        }

        #invoice #total_due.invoice_info .total {
            color: #ed0000;
        }
    </style>
<?php
}
add_action('si_head', 'si_add_css');

// AJAX handler for downloading group course reports
add_action('wp_ajax_rfs_download_group_course_report', 'rfs_download_group_course_report_handler');
add_action('wp_ajax_nopriv_rfs_download_group_course_report', 'rfs_download_group_course_report_handler');

function rfs_download_group_course_report_handler()
{
    // Verify nonce for security
    if (!wp_verify_nonce($_POST['nonce'], 'rfs_load_more_nonce')) {
        wp_send_json_error('Security check failed');
        return;
    }

    $group_id = intval($_POST['group_id']);

    if (!$group_id) {
        wp_send_json_error('Invalid group ID');
        return;
    }

    // Check if LearnDash is active
    if (!function_exists('learndash_get_groups_user_ids')) {
        wp_send_json_error('LearnDash plugin not found or not active');
        return;
    }

    // Check if current user has permission to view this group
    if (!rfs_user_can_view_group($group_id)) {
        wp_send_json_error('Permission denied');
        return;
    }

    // Generate CSV data with error handling
    try {
        $csv_data = rfs_generate_group_course_report_csv($group_id);

        if (is_wp_error($csv_data)) {
            wp_send_json_error('CSV Generation Error: ' . $csv_data->get_error_message());
            return;
        }

        if (empty($csv_data)) {
            wp_send_json_error('CSV data is empty after generation');
            return;
        }

        $group_title = get_the_title($group_id);
        $filename = sanitize_file_name($group_title . '_course_report_' . date('Y-m-d') . '.csv');

        wp_send_json_success(array(
            'csv' => $csv_data,
            'filename' => $filename
        ));
    } catch (Exception $e) {
        wp_send_json_error('Exception in CSV generation: ' . $e->getMessage());
    } catch (Error $e) {
        wp_send_json_error('Fatal error in CSV generation: ' . $e->getMessage());
    }
}

function rfs_debug_group_info($group_id)
{
    $debug = array();

    // Basic group info
    $group_post = get_post($group_id);
    $debug['group_exists'] = !empty($group_post);
    $debug['group_type'] = $group_post ? $group_post->post_type : 'none';
    $debug['group_title'] = get_the_title($group_id);

    // Check LearnDash functions
    $debug['functions_available'] = array(
        'learndash_get_groups_user_ids' => function_exists('learndash_get_groups_user_ids'),
        'learndash_get_groups_users' => function_exists('learndash_get_groups_users'),
        'learndash_group_enrolled_courses' => function_exists('learndash_group_enrolled_courses'),
        'learndash_get_group_course_ids' => function_exists('learndash_get_group_course_ids')
    );

    // Try to get users
    $group_users = array();
    if (function_exists('learndash_get_groups_user_ids')) {
        $group_users = learndash_get_groups_user_ids($group_id);
        $debug['users_method'] = 'learndash_get_groups_user_ids';
    } elseif (function_exists('learndash_get_groups_users')) {
        $users_data = learndash_get_groups_users($group_id);
        if (!empty($users_data)) {
            $group_users = array_keys($users_data);
        }
        $debug['users_method'] = 'learndash_get_groups_users';
    }

    $debug['users_found'] = count($group_users);
    $debug['users_sample'] = array_slice($group_users, 0, 3);

    // Try to get courses
    $group_courses = array();
    if (function_exists('learndash_group_enrolled_courses')) {
        $group_courses = learndash_group_enrolled_courses($group_id);
        $debug['courses_method'] = 'learndash_group_enrolled_courses';
    } elseif (function_exists('learndash_get_group_course_ids')) {
        $group_courses = learndash_get_group_course_ids($group_id);
        $debug['courses_method'] = 'learndash_get_group_course_ids';
    }

    $debug['courses_found'] = count($group_courses);
    $debug['courses_sample'] = array_slice($group_courses, 0, 3);

    // Check for errors
    if (empty($group_users)) {
        $debug['error'] = 'No users found in group ' . $group_id . ' (' . $debug['group_title'] . ')';
    } elseif (empty($group_courses)) {
        $debug['error'] = 'No courses found in group ' . $group_id . ' (' . $debug['group_title'] . ')';
    }

    return $debug;
}

function rfs_user_can_view_group($group_id)
{
    $current_user_id = get_current_user_id();

    if (!$current_user_id) {
        return false;
    }

    // Check if user is administrator
    if (current_user_can('administrator')) {
        return true;
    }

    // Check if user is group leader (try different function names)
    $is_group_leader = false;
    if (function_exists('learndash_is_group_leader_user')) {
        $is_group_leader = learndash_is_group_leader_user($current_user_id);
    } elseif (function_exists('learndash_is_group_leader_of_user')) {
        $is_group_leader = learndash_is_group_leader_of_user($current_user_id, $current_user_id);
    } elseif (function_exists('learndash_get_administrators_group_ids')) {
        $admin_groups = learndash_get_administrators_group_ids($current_user_id);
        $is_group_leader = in_array($group_id, $admin_groups);
    }

    if ($is_group_leader) {
        return true;
    }

    // Check if user is in the group (for group members)
    if (function_exists('learndash_get_users_group_ids')) {
        $user_groups = learndash_get_users_group_ids($current_user_id);
        if (in_array($group_id, $user_groups)) {
            return true;
        }
    }

    return false;
}

function rfs_generate_group_course_report_csv($group_id)
{
    // Debug: Check if group exists
    $group_post = get_post($group_id);
    if (!$group_post || $group_post->post_type !== 'groups') {
        return new WP_Error('invalid_group', 'Invalid group ID: ' . $group_id);
    }

    // Get all users in the group
    $group_users = array();
    if (function_exists('learndash_get_groups_user_ids')) {
        $group_users = learndash_get_groups_user_ids($group_id);
    }

    // Alternative method if the above doesn't work
    if (empty($group_users) && function_exists('learndash_get_groups_users')) {
        $users_data = learndash_get_groups_users($group_id);
        if (!empty($users_data)) {
            $group_users = array_keys($users_data);
        }
    }

    // Get all courses associated with the group
    $group_courses = array();
    if (function_exists('learndash_group_enrolled_courses')) {
        $group_courses = learndash_group_enrolled_courses($group_id);
    }

    // Alternative method for getting group courses
    if (empty($group_courses) && function_exists('learndash_get_group_course_ids')) {
        $group_courses = learndash_get_group_course_ids($group_id);
    }

    if (empty($group_users)) {
        $debug_msg = sprintf(
            'No users found in group %d (%s). Users found: %d, Courses found: %d',
            $group_id,
            get_the_title($group_id),
            count($group_users),
            count($group_courses)
        );
        return new WP_Error('no_users', $debug_msg);
    }

    if (empty($group_courses)) {
        $debug_msg = sprintf(
            'No courses found in group %d (%s). Users found: %d, Courses found: %d',
            $group_id,
            get_the_title($group_id),
            count($group_users),
            count($group_courses)
        );
        return new WP_Error('no_courses', $debug_msg);
    }


    // CSV Headers
    $csv_headers = array(
        'User ID',
        'First Name',
        'Last Name',
        'Email',
        'Registration Date',
        'Course ID',
        'Course Title',
        'Enrollment Date',
        'Progress (%)',
        'Status',
        'Completion Date',
        'Quiz Attempts',
        'Best Quiz Score',
        'Certificate URL'
    );

    // Start building CSV
    $csv_rows = array();
    $csv_rows[] = $csv_headers;

    // Debug checkpoint 1
    if (empty($group_users)) {
        return new WP_Error('no_users_in_loop', 'No users available for CSV generation');
    }

    if (empty($group_courses)) {
        return new WP_Error('no_courses_in_loop', 'No courses available for CSV generation');
    }

    foreach ($group_users as $user_id) {
        $user_info = get_userdata($user_id);
        if (!$user_info) {
            continue;
        }

        $user_registration_date = date('Y-m-d H:i:s', strtotime($user_info->user_registered));

        foreach ($group_courses as $course_id) {
            $course_title = get_the_title($course_id);

            // Get real course progress data
            $progress_percentage = 0;
            $status = 'Not Started';
            $completion_date = '';

            // Get course progress
            if (function_exists('learndash_user_get_course_progress')) {
                $course_progress = learndash_user_get_course_progress($user_id, $course_id);
                if (!empty($course_progress)) {
                    // Handle both array and object responses
                    $total_steps = 0;
                    $completed_steps = 0;

                    if (is_array($course_progress)) {
                        $total_steps = isset($course_progress['total']) ? intval($course_progress['total']) : 0;
                        $completed_steps = isset($course_progress['completed']) ? intval($course_progress['completed']) : 0;
                    } elseif (is_object($course_progress)) {
                        $total_steps = isset($course_progress->total) ? intval($course_progress->total) : 0;
                        $completed_steps = isset($course_progress->completed) ? intval($course_progress->completed) : 0;
                    }

                    if ($total_steps > 0) {
                        $progress_percentage = round(($completed_steps / $total_steps) * 100, 2);
                    }

                    // Determine status
                    if ($completed_steps > 0 && $completed_steps < $total_steps) {
                        $status = 'In Progress';
                    } elseif ($completed_steps >= $total_steps && $total_steps > 0) {
                        $status = 'Completed';
                    }
                }
            }

            // Alternative check for course completion
            if ($status !== 'Completed' && function_exists('learndash_course_completed')) {
                if (learndash_course_completed($user_id, $course_id)) {
                    $status = 'Completed';
                    $progress_percentage = 100;
                }
            }

            // Get completion date (multiple methods)
            if ($status === 'Completed') {
                // Method 1: learndash_user_get_course_completed_date
                if (function_exists('learndash_user_get_course_completed_date')) {
                    $course_completed_date = learndash_user_get_course_completed_date($user_id, $course_id);
                    if ($course_completed_date) {
                        $completion_date = date('Y-m-d H:i:s', $course_completed_date);
                    }
                }

                // Method 2: Check user meta for course completion
                if (empty($completion_date)) {
                    $completed_courses = get_user_meta($user_id, '_learndash-course-completed-' . $course_id, true);
                    if ($completed_courses) {
                        $completion_date = date('Y-m-d H:i:s', $completed_courses);
                    }
                }

                // Method 3: Check course activity meta
                if (empty($completion_date)) {
                    $activity_meta = get_user_meta($user_id, 'learndash_course_completed_' . $course_id, true);
                    if ($activity_meta) {
                        $completion_date = date('Y-m-d H:i:s', $activity_meta);
                    }
                }
            }

            // Get enrollment date (multiple methods)
            $enrollment_date = '';

            // Method 1: ld_course_access_from
            if (function_exists('ld_course_access_from')) {
                $user_course_access_time = ld_course_access_from($course_id, $user_id);
                if ($user_course_access_time) {
                    $enrollment_date = date('Y-m-d H:i:s', $user_course_access_time);
                }
            }

            // Method 2: learndash_user_get_course_start_date
            if (empty($enrollment_date) && function_exists('learndash_user_get_course_start_date')) {
                $start_date = learndash_user_get_course_start_date($user_id, $course_id);
                if ($start_date) {
                    $enrollment_date = date('Y-m-d H:i:s', $start_date);
                }
            }

            // Method 3: Check user meta for course access
            if (empty($enrollment_date)) {
                $course_access_list = get_user_meta($user_id, '_learndash_course_access_list', true);
                if (is_array($course_access_list) && isset($course_access_list[$course_id])) {
                    $enrollment_date = date('Y-m-d H:i:s', $course_access_list[$course_id]);
                }
            }

            // Method 4: For group users, try to get group enrollment date
            if (empty($enrollment_date)) {
                $user_groups = learndash_get_users_group_ids($user_id);
                if (in_array($group_id, $user_groups)) {
                    // Try to get when user was added to the group
                    $group_users_meta = get_post_meta($group_id, 'learndash_group_users_' . $user_id, true);
                    if ($group_users_meta) {
                        $enrollment_date = date('Y-m-d H:i:s', $group_users_meta);
                    }
                }
            }

            // Method 5: Use user registration date as fallback
            if (empty($enrollment_date)) {
                $enrollment_date = $user_registration_date; // Fallback to registration date
            }

            // Get quiz data (multiple methods with detailed debugging)
            $quiz_attempts = 0;
            $best_quiz_score = '';
            $all_quiz_scores = array();

            // Method 1: learndash_get_course_quiz_list
            if (function_exists('learndash_get_course_quiz_list')) {
                $course_quiz_list = learndash_get_course_quiz_list($course_id);
                if (!empty($course_quiz_list)) {
                    // Handle both array and object quiz lists
                    $quiz_list = is_array($course_quiz_list) ? $course_quiz_list : (array) $course_quiz_list;

                    foreach ($quiz_list as $quiz_item) {
                        $quiz_id = null;

                        // Handle different quiz item structures
                        if (is_array($quiz_item) && isset($quiz_item['post']) && isset($quiz_item['post']->ID)) {
                            $quiz_id = $quiz_item['post']->ID;
                        } elseif (is_object($quiz_item) && isset($quiz_item->post) && isset($quiz_item->post->ID)) {
                            $quiz_id = $quiz_item->post->ID;
                        } elseif (is_array($quiz_item) && isset($quiz_item['ID'])) {
                            $quiz_id = $quiz_item['ID'];
                        } elseif (is_object($quiz_item) && isset($quiz_item->ID)) {
                            $quiz_id = $quiz_item->ID;
                        }

                        if ($quiz_id && function_exists('learndash_get_user_quiz_attempts')) {
                            $quiz_attempts_data = learndash_get_user_quiz_attempts($user_id, $quiz_id);
                            if (!empty($quiz_attempts_data)) {
                                // Convert to array if it's an object
                                $attempts = is_array($quiz_attempts_data) ? $quiz_attempts_data : (array) $quiz_attempts_data;
                                $quiz_attempts += count($attempts);

                                foreach ($attempts as $attempt) {
                                    $percentage = null;
                                    if (is_array($attempt) && isset($attempt['percentage'])) {
                                        $percentage = $attempt['percentage'];
                                    } elseif (is_object($attempt) && isset($attempt->percentage)) {
                                        $percentage = $attempt->percentage;
                                    } elseif (is_array($attempt) && isset($attempt['score'])) {
                                        $percentage = $attempt['score'];
                                    } elseif (is_object($attempt) && isset($attempt->score)) {
                                        $percentage = $attempt->score;
                                    }

                                    if ($percentage !== null) {
                                        $all_quiz_scores[] = floatval($percentage);
                                    }
                                }
                            }
                        }
                    }
                }
            }

            // Method 2: Alternative quiz lookup using course lessons
            if (empty($all_quiz_scores) && function_exists('learndash_get_course_lessons_list')) {
                $lessons = learndash_get_course_lessons_list($course_id);
                if (!empty($lessons)) {
                    foreach ($lessons as $lesson) {
                        // Get quizzes for this lesson
                        if (function_exists('learndash_get_lesson_quiz_list')) {
                            $lesson_quizzes = learndash_get_lesson_quiz_list($lesson['post'], null, $course_id);
                            if (!empty($lesson_quizzes)) {
                                foreach ($lesson_quizzes as $quiz) {
                                    $quiz_id = $quiz['post']->ID;
                                    if (function_exists('learndash_get_user_quiz_attempts')) {
                                        $quiz_attempts_data = learndash_get_user_quiz_attempts($user_id, $quiz_id);
                                        if (!empty($quiz_attempts_data)) {
                                            $attempts = is_array($quiz_attempts_data) ? $quiz_attempts_data : (array) $quiz_attempts_data;
                                            $quiz_attempts += count($attempts);

                                            foreach ($attempts as $attempt) {
                                                $percentage = null;
                                                if (is_array($attempt) && isset($attempt['percentage'])) {
                                                    $percentage = $attempt['percentage'];
                                                } elseif (is_object($attempt) && isset($attempt->percentage)) {
                                                    $percentage = $attempt->percentage;
                                                }

                                                if ($percentage !== null) {
                                                    $all_quiz_scores[] = floatval($percentage);
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }

            // Method 3: Direct quiz post query
            if (empty($all_quiz_scores)) {
                $quizzes = get_posts(array(
                    'post_type' => 'sfwd-quiz',
                    'posts_per_page' => -1,
                    'meta_query' => array(
                        array(
                            'key' => 'course_id',
                            'value' => $course_id,
                            'compare' => '='
                        )
                    )
                ));

                foreach ($quizzes as $quiz) {
                    if (function_exists('learndash_get_user_quiz_attempts')) {
                        $quiz_attempts_data = learndash_get_user_quiz_attempts($user_id, $quiz->ID);
                        if (!empty($quiz_attempts_data)) {
                            $attempts = is_array($quiz_attempts_data) ? $quiz_attempts_data : (array) $quiz_attempts_data;
                            $quiz_attempts += count($attempts);

                            foreach ($attempts as $attempt) {
                                $percentage = null;
                                if (is_array($attempt) && isset($attempt['percentage'])) {
                                    $percentage = $attempt['percentage'];
                                } elseif (is_object($attempt) && isset($attempt->percentage)) {
                                    $percentage = $attempt->percentage;
                                }

                                if ($percentage !== null) {
                                    $all_quiz_scores[] = floatval($percentage);
                                }
                            }
                        }
                    }
                }
            }

            // Calculate best score
            if (!empty($all_quiz_scores)) {
                $best_quiz_score = max($all_quiz_scores) . '%';
            }

            // Get certificate URL (multiple methods)
            $certificate_url = '';
            if ($status === 'Completed') {

                // Method 1: learndash_get_course_certificate_link
                if (function_exists('learndash_get_course_certificate_link')) {
                    $certificate_link = learndash_get_course_certificate_link($course_id, $user_id);
                    if ($certificate_link && is_string($certificate_link)) {
                        // Extract URL from the link HTML
                        if (preg_match('/href="([^"]*)"/', $certificate_link, $matches)) {
                            if (isset($matches[1])) {
                                $url = $matches[1];
                                // Clean up the URL - remove unwanted prefixes
                                $url = preg_replace('/^(mailto:)?@?/', '', $url);
                                if (filter_var($url, FILTER_VALIDATE_URL)) {
                                    $certificate_url = $url;
                                }
                            }
                        }

                        // Alternative: if no href found, try to extract any URL from the string
                        if (empty($certificate_url)) {
                            if (preg_match('/https?:\/\/[^\s<>"]+/', $certificate_link, $url_matches)) {
                                $url = $url_matches[0];
                                $url = preg_replace('/^(mailto:)?@?/', '', $url);
                                if (filter_var($url, FILTER_VALIDATE_URL)) {
                                    $certificate_url = $url;
                                }
                            }
                        }
                    }
                }

                // Method 2: learndash_certificate_details
                if (empty($certificate_url) && function_exists('learndash_certificate_details')) {
                    $cert_details = learndash_certificate_details($course_id, $user_id);
                    if (is_array($cert_details) && isset($cert_details['certificateLink'])) {
                        $url = $cert_details['certificateLink'];
                        $url = preg_replace('/^(mailto:)?@?/', '', $url);
                        if (filter_var($url, FILTER_VALIDATE_URL)) {
                            $certificate_url = $url;
                        }
                    }
                }

                // Method 3: Build certificate URL manually (custom format)
                if (empty($certificate_url)) {
                    // Check if course has a certificate post
                    $certificate_id = learndash_get_setting($course_id, 'certificate');
                    if ($certificate_id) {
                        // Generate nonce for certificate access
                        $cert_nonce = wp_create_nonce('learndash_certificate_' . $course_id . '_' . $user_id);

                        // Build the certificate URL in your custom format
                        $base_url = home_url('/');
                        $base_url = rtrim($base_url, '/');
                        $certificate_url = $base_url . '/certificates/test-certificate/?course_id=' . intval($course_id) . '&user=' . intval($user_id) . '&cert-nonce=' . $cert_nonce;
                    }
                }

                // Method 4: Standard LearnDash format as fallback
                if (empty($certificate_url)) {
                    // Check if course has a certificate
                    $certificate_id = learndash_get_setting($course_id, 'certificate');
                    if ($certificate_id) {
                        // Build standard LearnDash URL as fallback
                        $base_url = home_url('/');
                        $base_url = rtrim($base_url, '/');
                        $certificate_url = $base_url . '/?learndash_certificate=' . intval($course_id) . '&user=' . intval($user_id);
                    }
                }

                // Method 5: Try direct certificate post lookup
                if (empty($certificate_url)) {
                    $cert_post = get_posts(array(
                        'post_type' => 'sfwd-certificates',
                        'meta_query' => array(
                            array(
                                'key' => 'course_id',
                                'value' => $course_id,
                                'compare' => '='
                            )
                        ),
                        'posts_per_page' => 1
                    ));

                    if (!empty($cert_post)) {
                        // Generate nonce for certificate access
                        $cert_nonce = wp_create_nonce('learndash_certificate_' . $course_id . '_' . $user_id);

                        // Build the certificate URL in your custom format
                        $base_url = home_url('/');
                        $base_url = rtrim($base_url, '/');
                        $certificate_url = $base_url . '/certificates/test-certificate/?course_id=' . intval($course_id) . '&user=' . intval($user_id) . '&cert-nonce=' . $cert_nonce;
                    }
                }
            }

            $csv_rows[] = array(
                $user_id,
                $user_info->first_name ? $user_info->first_name : 'N/A',
                $user_info->last_name ? $user_info->last_name : 'N/A',
                $user_info->user_email ? $user_info->user_email : 'N/A',
                $user_registration_date,
                $course_id,
                $course_title ? $course_title : 'N/A',
                $enrollment_date,
                $progress_percentage,
                $status,
                $completion_date,
                $quiz_attempts,
                $best_quiz_score,
                $certificate_url
            );
        }
    }

    // Debug checkpoint 2 - Check if rows were created
    if (count($csv_rows) <= 1) { // Only headers, no data rows
        return new WP_Error('no_csv_rows', 'No data rows generated. CSV rows count: ' . count($csv_rows));
    }

    // Convert array to CSV string
    $csv_string = rfs_array_to_csv($csv_rows);

    // Debug checkpoint 3 - Check if CSV conversion worked
    if (empty($csv_string)) {
        return new WP_Error('empty_csv_string', 'CSV conversion failed - empty string returned');
    }

    return $csv_string;
}

function rfs_array_to_csv($data)
{
    $output = '';

    foreach ($data as $row) {
        $escaped_row = array();
        foreach ($row as $field) {
            // Escape quotes and wrap in quotes if necessary
            $field = str_replace('"', '""', $field);
            if (strpos($field, ',') !== false || strpos($field, '"') !== false || strpos($field, "\n") !== false) {
                $field = '"' . $field . '"';
            }
            $escaped_row[] = $field;
        }
        $output .= implode(',', $escaped_row) . "\n";
    }

    return $output;
}

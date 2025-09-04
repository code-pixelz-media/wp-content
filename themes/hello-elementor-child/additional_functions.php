<?php

// Add metabox for multiple media upload to sfwd-courses post type
add_action('add_meta_boxes', 'add_course_gallery_metabox');

function add_course_gallery_metabox()
{
    add_meta_box(
        'course-gallery-metabox',
        'Course Gallery',
        'course_gallery_metabox_callback',
        'sfwd-courses',
        'normal',
        'high'
    );
}

// Metabox callback function
function course_gallery_metabox_callback($post)
{
    // Add nonce field for security
    wp_nonce_field('course_gallery_metabox', 'course_gallery_metabox_nonce');

    $post_id = $post->ID;
?>
    <div class="course-gallery-container">
        <style>
            .misha-gallery {
                list-style: none;
                margin: 0;
                padding: 0;
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
            }

            .misha-gallery li {
                position: relative;
                width: 80px;
                height: 80px;
                border: 2px solid #ddd;
                border-radius: 4px;
                overflow: hidden;
                cursor: move;
            }

            .misha-gallery li span {
                display: block;
                width: 100%;
                height: 100%;
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
            }

            .misha-gallery-remove {
                position: absolute;
                top: -5px;
                right: -5px;
                width: 20px;
                height: 20px;
                background: #dc3232;
                color: white;
                border-radius: 50%;
                text-decoration: none;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 14px;
                line-height: 1;
            }

            .misha-gallery-remove:hover {
                background: #a00;
                color: white;
            }

            .misha-upload-button {
                margin-top: 10px;
            }
        </style>

        <ul class="misha-gallery">
            <?php
            $image_ids = ($image_ids = get_post_meta($post_id, 'course_gallery_images', true)) ? $image_ids : array();

            foreach ($image_ids as $i => &$id) {
                $url = wp_get_attachment_image_url($id, array(80, 80));
                if ($url) {
            ?>
                    <li data-id="<?php echo esc_attr($id); ?>">
                        <span style="background-image:url('<?php echo esc_url($url); ?>')"></span>
                        <a href="#" class="misha-gallery-remove">&times;</a>
                    </li>
            <?php
                } else {
                    unset($image_ids[$i]);
                }
            }
            ?>
        </ul>
        <input type="hidden" name="course_gallery_images" value="<?php echo esc_attr(join(',', $image_ids)); ?>" />
        <a href="#" class="button misha-upload-button">Add Images</a>

        <script type="text/javascript">
            jQuery(document).ready(function($) {

                // Click event for upload button
                $(document).on('click', '.misha-upload-button', function(event) {
                    event.preventDefault();

                    const button = $(this);
                    const hiddenField = button.prev();
                    const hiddenFieldValue = hiddenField.val() ? hiddenField.val().split(',') : [];

                    // Create media uploader
                    let customUploader;

                    // If the uploader object has already been created, reopen the dialog
                    if (customUploader) {
                        customUploader.open();
                        return;
                    }

                    // Extend the wp.media object
                    customUploader = wp.media.frames.file_frame = wp.media({
                        title: 'Choose Images for Gallery',
                        button: {
                            text: 'Add Selected Images'
                        },
                        multiple: true, // Set to true to allow multiple files to be selected
                        library: {
                            type: 'image'
                        }
                    });

                    // When images are selected, run a callback
                    customUploader.on('select', function() {
                        const attachments = customUploader.state().get('selection').toJSON();

                        attachments.forEach(function(attachment) {
                            // Check if image is not already added
                            if (hiddenFieldValue.indexOf(attachment.id.toString()) === -1) {
                                // Get the image thumbnail
                                const thumbnailUrl = attachment.sizes && attachment.sizes.thumbnail ?
                                    attachment.sizes.thumbnail.url : attachment.url;

                                // Add every selected image to the <ul> list
                                $('.misha-gallery').append(
                                    '<li data-id="' + attachment.id + '">' +
                                    '<span style="background-image:url(' + thumbnailUrl + ')"></span>' +
                                    '<a href="#" class="misha-gallery-remove">×</a>' +
                                    '</li>'
                                );

                                // And to hidden field
                                hiddenFieldValue.push(attachment.id);
                            }
                        });

                        // Refresh sortable
                        $('.misha-gallery').sortable('refresh');
                        // Add the IDs to the hidden field value
                        hiddenField.val(hiddenFieldValue.join(','));
                    });

                    // Open the uploader dialog
                    customUploader.open();
                });

                // Remove image event
                $(document).on('click', '.misha-gallery-remove', function(event) {
                    event.preventDefault();

                    const button = $(this);
                    const imageId = button.parent().data('id').toString();
                    const container = button.parent().parent();
                    const hiddenField = container.next();
                    const hiddenFieldValue = hiddenField.val() ? hiddenField.val().split(",") : [];
                    const i = hiddenFieldValue.indexOf(imageId);

                    button.parent().remove();

                    // Remove certain array element
                    if (i != -1) {
                        hiddenFieldValue.splice(i, 1);
                    }

                    // Add the IDs to the hidden field value 
                    hiddenField.val(hiddenFieldValue.join(','));

                    // Refresh sortable
                    container.sortable('refresh');
                });

                // Reordering the images with drag and drop
                $('.misha-gallery').sortable({
                    items: 'li',
                    cursor: '-webkit-grabbing',
                    scrollSensitivity: 40,
                    stop: function(event, ui) {
                        ui.item.removeAttr('style');

                        let sort = new Array();
                        const container = $(this);

                        // Each time after dragging we resort our array
                        container.find('li').each(function(index) {
                            sort.push($(this).attr('data-id'));
                        });

                        // Add the array value to the hidden input field
                        container.next().val(sort.join(','));
                    }
                });

            });
        </script>
    </div>
<?php
}

// Save metabox data
add_action('save_post', 'save_course_gallery_metabox');

function save_course_gallery_metabox($post_id)
{
    // Check if nonce is valid
    if (!isset($_POST['course_gallery_metabox_nonce']) || !wp_verify_nonce($_POST['course_gallery_metabox_nonce'], 'course_gallery_metabox')) {
        return;
    }

    // Check if user has permissions to save data
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Check if not an autosave
    if (wp_is_post_autosave($post_id)) {
        return;
    }

    // Check if not a revision
    if (wp_is_post_revision($post_id)) {
        return;
    }

    // Check if this is the correct post type
    if (get_post_type($post_id) !== 'sfwd-courses') {
        return;
    }

    // Save the gallery images
    if (isset($_POST['course_gallery_images'])) {
        $image_ids = $_POST['course_gallery_images'];

        // Clean up the data
        if (!empty($image_ids)) {
            $image_ids = explode(',', $image_ids);
            $image_ids = array_map('intval', $image_ids);
            $image_ids = array_filter($image_ids);
        } else {
            $image_ids = array();
        }

        update_post_meta($post_id, 'course_gallery_images', $image_ids);
    } else {
        delete_post_meta($post_id, 'course_gallery_images');
    }
}

// Enqueue media scripts on admin pages
add_action('admin_enqueue_scripts', 'course_gallery_admin_scripts');

function course_gallery_admin_scripts($hook)
{
    global $post;

    // Only load on post edit pages for sfwd-courses post type
    if (($hook == 'post-new.php' || $hook == 'post.php') && isset($post) && $post->post_type == 'sfwd-courses') {
        wp_enqueue_media();
        wp_enqueue_script('jquery-ui-sortable');
    }
}


// ==========================sunder code starts ============


add_action('woocommerce_before_thankyou', 'cpm_add_button_before_thankyou');

function cpm_add_button_before_thankyou($order_id)
{
    if (!$order_id)
        return;

    $order = wc_get_order($order_id);

    $order_type = ''; // default

    foreach ($order->get_items() as $item) {
        $is_group_reg = $item->get_meta('_ldgr_is_group_reg_order');
        $dynamic_opt = $item->get_meta('ldgr_dynamic_option');

        if ($is_group_reg == 1) {
            $order_type = 'group';
        }

        if ($is_group_reg != 1 && !empty($dynamic_opt)) {
            $order_type = 'individual';
        }
    }
    $groups_dashboard_page = ldgr_get_groups_dashboard_page();

    if ($order_type == 'group') {
        echo '<a href="' . esc_url(get_the_permalink($groups_dashboard_page)) . '" class="button">Proceed to group</a>';
    } else if ($order_type == 'individual') {
        echo '<a href="' . esc_url(home_url('/profile')) . '" class="button">View courses</a>';
    }
}

// $html = apply_filters( 'woocommerce_display_item_meta', $html, $item, $args );

add_action('woocommerce_display_item_meta', function ($html, $item, $args) {
    $is_group_reg = $item->get_meta('_ldgr_is_group_reg_order');
    $dynamic_opt = $item->get_meta('ldgr_dynamic_option');

    if ($is_group_reg != 1 && !empty($dynamic_opt)) {
        // $order_type = 'individual';
        $html = '';
    }
    return $html;
}, 10, 3);


function add_excerpts_to_ld_courses()
{
    add_post_type_support('sfwd-courses', 'excerpt');
}
add_action('init', 'add_excerpts_to_ld_courses');


add_shortcode('iccpm_courses_review', 'iccpm_courses_review');
function iccpm_courses_review()
{
    ob_start();
    global $post;

    if (!$post || $post->post_type != 'sfwd-courses') {
        return;
    }
    $post_id = $post->ID;
    echo learndash_course_reviews_locate_template('reviews.php', array('course_id' => $post_id));
    return ob_get_clean();
}


/**
 * shortcode for course reviews
 */
add_shortcode('cpm_courses_reviews', 'cpm_get_course_reviews');
function cpm_get_course_reviews($atts)
{
    ob_start();
    $per_page = isset($atts['per_page']) ? $atts['per_page'] : 10;

    // getting courses review having 5 star rating
    $reviews = get_comments(
        array(
            'post_type' => 'sfwd-courses',
            'type' => 'ld_review',
            'status' => 'approve',
            'posts_per_page' => $per_page,
            'orderby' => 'rand',
            'meta_query' => [
                [
                    'key' => 'rating',
                    'value' => 5,
                    'compare' => '>=',
                ]
            ],

        )

    );
?>
    <div class="rfs-course-review-wrapper">
        <?php
        if (empty($reviews)) {
            echo '<p>No reviews found</p>';
            return;
        }

        foreach ($reviews as $review) {
            $title = get_comment_meta($review->comment_ID, 'review_title', true);
            $comment_date = get_comment_date('Y-m-d', $review->comment_ID);
            $new_date = date('jS M Y', strtotime($comment_date));

        ?>
            <div class="rfs-course-review rfs-box-shadow">
                <div class="rfs-review-header">
                    <h4 class="rfs-review-title"><?php echo esc_html($title); ?></h4>
                    <span class="rfs-review-date"><?php echo esc_html($new_date); ?></span>
                </div>

                <div class="rfs-review-ratings">
                    <div class="rfs-review-img">
                        <?php
                        echo '<img src="' . get_stylesheet_directory_uri() . '/images/star.png" alt="My Image">';
                        ?>
                    </div>
                    <div class="rfs-review-img">
                        <?php
                        echo '<img src="' . get_stylesheet_directory_uri() . '/images/star.png" alt="My Image">';
                        ?>
                    </div>
                    <div class="rfs-review-img">
                        <?php
                        echo '<img src="' . get_stylesheet_directory_uri() . '/images/star.png" alt="My Image">';
                        ?>
                    </div>
                    <div class="rfs-review-img">
                        <?php
                        echo '<img src="' . get_stylesheet_directory_uri() . '/images/star.png" alt="My Image">';
                        ?>
                    </div>
                    <div class="rfs-review-img">
                        <?php
                        echo '<img src="' . get_stylesheet_directory_uri() . '/images/star.png" alt="My Image">';
                        ?>
                    </div>
                </div>
                <!-- <div class="rfs-review-ratings">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div> -->
                <div class="rfs-review-content"><?php echo esc_html($review->comment_content); ?></div>
                <div class="rfs-review-footer">
                    <div class="rfs-review-author"><?php echo esc_html($review->comment_author); ?></div>
                    <div class="rfs-review-status">
                        <i class="fa-solid fa-check"></i>
                        <span class="rfs-verified">Verfified</span>
                    </div>
                </div>

            </div>
        <?php
            // echo $title;
            // echo $review->comment_content;
            // echo $review->comment_author;
            // echo $new_date;
        }
        ?>
    </div>
<?php
    return ob_get_clean();
}


// function to replace the template of group users tabs
add_filter('ldgr_filter_template_path', function ($template_path, $args) {
    // Target only the specific template you want to replace
    if (strpos($template_path, 'ldgr-group-users-tabs.template.php') !== false) {
        // Point to your custom file in the theme
        $custom_template = get_stylesheet_directory() . '/ldgr-overrides/ldgr-group-users-tabs.template.php';

        if (file_exists($custom_template)) {
            return $custom_template;
        }
    }

    if (strpos($template_path, 'ldgr-group-report.template.php') !== false) {
        // Point to your custom file in the theme
        $custom_template = get_stylesheet_directory() . '/ldgr-overrides/ldgr-group-report.template.php';

        if (file_exists($custom_template)) {
            return $custom_template;
        }
    }
    return $template_path;
}, 10, 2);


/**
 * Function to save group email content
 */
add_action('wp_ajax_rfs_save_group_email_content', 'rfs_save_group_email_content');
function rfs_save_group_email_content()
{
    if (!DOING_AJAX) return;
    $content = $_POST['content']; //$_POST['content'];
    $groupId = (int) sanitize_text_field($_POST['group_id']); //$_POST['group_id'];

    $user_id = get_current_user_id();
    if (empty($content) || empty($groupId)) {
        wp_send_json_error('Empty fields');
    }
    // add user_id ot the meta key
    $meta_key = 'group_email_content_' . $user_id;
    update_post_meta($groupId, $meta_key, $content);
    wp_send_json_success('Email content saved successfully.');
    wp_die();
}


/**
 * Function to send group custom email
 */

// add_action('ld_added_group_access', function ($user_id, $group_id) {
//     // Get user object
//     $user = get_user_by('ID', $user_id);
//     if (!$user) return;
//     // Get group title
//     $group_title = get_the_title($group_id);
//     $headers = array(
//         'Content-Type: text/html; charset=UTF-8',
//         'From: rfs <no-reply@' . $_SERVER['SERVER_NAME'] . '>'
//     );
//     wp_mail('chakramanijoshi@gmail.com', "Welcome to {$group_title}!", 'check', $headers);

//     // Get group thumbnail URL
//     $thumbnail_id  = get_post_thumbnail_id($group_id);
//     $thumbnail_url = $thumbnail_id ? wp_get_attachment_image_url($thumbnail_id, 'full') : '';

//     // Get custom email message for this user & group
//     $meta_key      = 'group_email_content_' . get_current_user_id();
//     $email_message = get_post_meta($group_id, $meta_key, true);

//     if ($email_message) {
//         // Build HTML email
//         $email_body  = "<h2>Welcome to {$group_title}!</h2>";
//         if ($thumbnail_url) {
//             $email_body .= "<img src='{$thumbnail_url}' alt='{$group_title}' style='max-width:100px; height:auto; display:block; margin-bottom:20px;'>";
//         }
//         $email_body .= "<p>{$email_message}</p>";
//         $site_name = get_bloginfo('name'); // Get site title
//         // Set headers for HTML email


//         // Send email
//         wp_mail($user->user_email, "Welcome to {$group_title}!", $email_body, $headers);
//     }
// }, 10, 2);


/**
 * Add user_email variable support to group enrollment emails
 * This adds the missing {user_email} variable processing and displays it in Available Variables
 * WITHOUT modifying any core plugin files - only using additional_functions.php
 */

// 1. Add backend processing for group_email_content and group_image variables in group enrollment emails
add_action('ld_added_group_access', 'process_group_variables_in_group_enrollment', 5, 2);
function process_group_variables_in_group_enrollment($user_id, $group_id)
{
    // Add filters to process group_email_content and group_image in subject and body
    add_filter('option_wdm-u-add-gr-sub', function ($subject) use ($group_id) {
        if (!empty($subject)) {
            // Process group_email_content
            $current_user_id = get_current_user_id();
            $meta_key = 'group_email_content_' . $current_user_id;
            $group_email_content = get_post_meta($group_id, $meta_key, true);
            $group_email_content = is_string($group_email_content) ? $group_email_content : '';
            $subject = str_replace('{group_email_content}', $group_email_content, $subject);

            // Process group_image
            $group_image_html = get_group_image_html($group_id);
            $subject = str_replace('{group_image}', $group_image_html, $subject);
        }
        return $subject;
    });

    add_filter('option_wdm-u-add-gr-body', function ($body) use ($group_id) {
        if (!empty($body)) {
            // Process group_email_content
            $current_user_id = get_current_user_id();
            $meta_key = 'group_email_content_' . $current_user_id;
            $group_email_content = get_post_meta($group_id, $meta_key, true);
            $group_email_content = is_string($group_email_content) ? $group_email_content : '';
            $body = str_replace('{group_email_content}', $group_email_content, $body);

            // Process group_image
            $group_image_html = get_group_image_html($group_id);
            $body = str_replace('{group_image}', $group_image_html, $body);
        }
        return $body;
    });
}

// 2. Helper function to get group image HTML
function get_group_image_html($group_id)
{
    // Get group featured image
    $thumbnail_id = get_post_thumbnail_id($group_id);
    $thumbnail_url = $thumbnail_id ? wp_get_attachment_image_url($thumbnail_id, 'medium') : '';

    // If no featured image, try to get a custom logo from group meta
    if (!$thumbnail_url) {
        $custom_logo_url = get_post_meta($group_id, 'group_custom_logo', true);
        $thumbnail_url = $custom_logo_url ? $custom_logo_url : '';
    }

    // If still no image, use site logo or default
    if (!$thumbnail_url) {
        $custom_logo_id = get_theme_mod('custom_logo');
        if ($custom_logo_id) {
            $thumbnail_url = wp_get_attachment_image_url($custom_logo_id, 'medium');
        }
    }

    if ($thumbnail_url) {
        $group_title = get_the_title($group_id);
        return '<img src="' . esc_url($thumbnail_url) . '" alt="' . esc_attr($group_title) . '" style="max-width:200px; height:auto; display:block; margin:0 auto 20px auto;" />';
    }

    return '';
}

// 3. Hook into group email filters for account creation emails
add_filter('wdm_group_email_subject', 'add_group_variables_to_group_email_subject', 10, 3);
function add_group_variables_to_group_email_subject($subject, $group_id, $user_id)
{
    // Process group_email_content
    $current_user_id = get_current_user_id();
    $meta_key = 'group_email_content_' . $current_user_id;
    $group_email_content = get_post_meta($group_id, $meta_key, true);
    $group_email_content = is_string($group_email_content) ? $group_email_content : '';
    $subject = str_replace('{group_email_content}', $group_email_content, $subject);

    // Process group_image
    $group_image_html = get_group_image_html($group_id);
    $subject = str_replace('{group_image}', $group_image_html, $subject);

    return $subject;
}

add_filter('wdm_group_email_body', 'add_group_variables_to_group_email_body', 10, 3);
function add_group_variables_to_group_email_body($body, $group_id, $user_id)
{
    // Process group_email_content
    $current_user_id = get_current_user_id();
    $meta_key = 'group_email_content_' . $current_user_id;
    $group_email_content = get_post_meta($group_id, $meta_key, true);
    $group_email_content = is_string($group_email_content) ? $group_email_content : '';
    $body = str_replace('{group_email_content}', $group_email_content, $body);

    // Process group_image
    $group_image_html = get_group_image_html($group_id);
    $body = str_replace('{group_image}', $group_image_html, $body);

    return $body;
}

// 4. Add JavaScript to dynamically insert custom variables in Available Variables section
add_action('admin_footer', 'add_custom_variables_to_available_variables');
function add_custom_variables_to_available_variables()
{
    // Only run on the Group Registration email settings page
    $screen = get_current_screen();
    if (!$screen || !isset($_GET['page']) || $_GET['page'] !== 'ldgr_settings') {
        return;
    }

    // Check if we're on the email settings tab
    if (!isset($_GET['tab']) || $_GET['tab'] !== 'email-setting') {
        return;
    }
?>
    <script type="text/javascript">
        jQuery(document).ready(function($) {
            // Find the "When User gets added into Group (User)" section's Available Variables
            $('.wdm-var-sec').each(function() {
                var $varSection = $(this);
                var $varList = $varSection.find('ul');

                // Check if this is the right section by looking for specific variables
                if ($varList.find('li:contains("{user_first_name}")').length > 0 &&
                    $varList.find('li:contains("{login_url}")').length > 0 &&
                    $varList.find('li:contains("{group_email_content}")').length === 0) {

                    // Insert custom variables after user_last_name
                    var $userLastNameLi = $varList.find('li:contains("{user_last_name}")');
                    if ($userLastNameLi.length > 0) {
                        $userLastNameLi.after('<li><b>{group_email_content}</b> : Displays Custom Group Email Content</li>');
                        $userLastNameLi.after('<li><b>{group_image}</b> : Displays Group Image/Logo</li>');
                    } else {
                        // Fallback: add at the end if user_last_name not found
                        $varList.append('<li><b>{group_image}</b> : Displays Group Image/Logo</li>');
                        $varList.append('<li><b>{group_email_content}</b> : Displays Custom Group Email Content</li>');
                    }
                }
            });
        });
    </script>
<?php
}


add_action('wp_ajax_wdm_fetch_group_report', 'wdm_fetch_group_report');
function wdm_fetch_group_report()
{
    $group_id = (int) sanitize_text_field($_POST['group_id']); //$_POST['group_id']; // or pass via shortcode attribute if needed
    $course_id = (int) sanitize_text_field($_POST['course_id']); // for single course
    $users = learndash_get_groups_user_ids($group_id);
    // $course_ids = learndash_group_enrolled_courses($group_id);
    if (empty($users) || empty($course_id)) {
        wp_send_json_error("No users or courses found.");
    }
    //  if multiple courses, then loop through each course and get status 
    $completed = 0;
    $in_progress = 0;
    $not_started = 0;
    // $course_id = 286; // for single course
    // for single course
    foreach ($users as $user_id) {
        // Get raw status (no HTML markup)
        $status = learndash_course_status($course_id, $user_id, true);
        if ($status == 'completed') {
            $completed++;
        } elseif ($status == 'in_progress') {
            $in_progress++;
        } elseif ($status == 'not_started') {
            $not_started++;
        }
    }

    wp_send_json_success([
        'completed'   => $completed,
        'in_progress' => $in_progress,
        'not_started' => $not_started,
    ]);
    wp_die();
?>
<?php

}

// ==========================sunder code ends ============

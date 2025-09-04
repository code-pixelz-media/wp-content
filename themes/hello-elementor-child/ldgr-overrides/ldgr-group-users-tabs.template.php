<?php

/**
 * LDGR Group Users [wdm_group_users] shortcode tabs wrapper display template.
 *
 * @since 4.0.0
 * @version 4.3.15
 *
 * @package LearnDash\Seats_Plus
 *
 * @var int $group_id The group ID for this group.
 *
 * cspell:ignore ldgrs dlcsv gicon
 */

use LearnDash\Core\Utilities\Cast;

defined('ABSPATH') || exit;

?>
<style>
   /* Custom Email Popup Styles */
.ldgr-lightbox {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 9999;
    align-items: center;
    justify-content: center;
}

.ldgr-lightbox.show {
    display: flex;
}

.ldgr-popup {
    background-color: white;
    border-radius: 8px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    max-width: 600px;
    width: 90%;
    max-height: 80vh;
    overflow-y: auto;
    position: relative;
    animation: popupFadeIn 0.3s ease-out;
}

.ldgr-popup .ldgr-icon-Close {
    position: absolute;
    top: 15px;
    right: 15px;
    cursor: pointer;
    font-size: 18px;
    color: #666;
    z-index: 10;
}

.ldgr-popup .ldgr-icon-Close:hover {
    color: #333;
}

.ldgr-popup-title {
    margin: 0;
    padding: 20px 20px 10px 20px;
    border-bottom: 1px solid #eee;
    font-size: 18px;
    font-weight: 600;
}

.ldgr-popup-content {
    padding: 20px;
}

.group-email-content-popup .success-message {
    display: block;
    margin-bottom: 15px;
    min-height: 20px;
}

.ldgr-eg-actions {
    margin-top: 20px;
    text-align: right;
    padding-top: 15px;
    border-top: 1px solid #eee;
}

.ldgr-eg-actions .ldgr-btn {
    margin-left: 10px;
    padding: 8px 16px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
}

.ldgr-btn.custom-email-cancel {
    background-color: #f5f5f5;
    color: #666;
}

.ldgr-btn.custom-email-cancel:hover {
    background-color: #e5e5e5;
}

@keyframes popupFadeIn {
    from {
        opacity: 0;
        transform: scale(0.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

/* Responsive */
@media (max-width: 768px) {
    .ldgr-popup {
        width: 95%;
        margin: 20px;
    }
    
    .ldgr-popup-title {
        padding: 15px 15px 10px 15px;
        font-size: 16px;
    }
    
    .ldgr-popup-content {
        padding: 15px;
    }
}
.mce-btn-group button{
    background: none;
}

</style>

<form id='wdm_search_submit' method='post'>
    <input name="wdm_group_id" type="hidden" value="<?php echo esc_attr((string) $group_id); ?>">
</form>

<div class="ldgr-lightbox" id="ldgr-edit-group-popup">
    <div class="ldgr-popup">
        <i class="ldgr-icon-Close"></i>
        <h3 class="ldgr-popup-title">
            <?php
            printf(
                // translators: Group label.
                esc_html__('Edit %s details', 'wdm_ld_group'),
                \LearnDash_Custom_Label::label_to_lower('group')
            );
            ?>
        </h3>
        <div class="ldgr-popup-content">
            <div class="ldgr-edit-gn">
                <label>
                    <?php
                    echo esc_html(
                        sprintf(
                            // translators: Group label.
                            __('%s Name', 'wdm_ld_group'),
                            \LearnDash_Custom_Label::get_label('group')
                        )
                    );
                    ?>
                </label>
                <input type="text" value="<?php echo esc_html(get_the_title($group_id)); ?>" name="ldgr-edit-group-name" data-group_id="<?php echo esc_html((string) $group_id); ?>">
            </div>
            <div class="ldgr-edit-gicon">
                <label>
                    <?php
                    printf(
                        // translators: Group label.
                        esc_html__('%s Image', 'wdm_ld_group'),
                        \LearnDash_Custom_Label::get_label('group')
                    );
                    ?>
                </label>
                <div>
                    <span class="ldgr-curr-icon">
                        <!-- <i class="ldgr-icon-Language"></i> -->
                        <?php $instance->display_group_image($group_id, 50); ?>
                    </span>
                    <input type="hidden" id="ldgr-edit-group-image" name="ldgr-edit-group-image" value="" />
                    <span class="ldgr-ch-icon ldgr-color"><i class="ldgr-icon-Edit"></i><?php esc_html_e('Change image', 'wdm_ld_group'); ?></span>
                    <span class="ldgr-rm-icon"><i class="ldgr-icon-Trash"></i><?php esc_html_e('Remove image', 'wdm_ld_group'); ?></span>
                </div>
                <p class="ldgr-note"><?php esc_html_e('Image size should be 200x200px. File should not exceed 1mb', 'wdm_ld_group'); ?></p>
            </div>
            <div class="ldgr-eg-actions">
                <span class="ldgr-btn edit-group-cancel"><?php esc_html_e('Cancel', 'wdm_ld_group'); ?></span>
                <span class="ldgr-btn ldgr-bg-color solid update-group-details" id="ldgr-update-group-details"><?php esc_html_e('Update', 'wdm_ld_group'); ?></span>
            </div>
            <form method="post" class="update_group_details_group_form">
                <input type="hidden" name="wdm_group_id" value="<?php echo esc_html((string) $group_id); ?>">
            </form>
        </div>
    </div>
</div>

<div class="ldgr-lightbox" id="ldgr-enroll-users-popup">
    <div class="ldgr-popup">
        <i class="ldgr-icon-Close"></i>
        <h3 class="ldgr-popup-title"><?php esc_html_e('Enroll New Users', 'wdm_ld_group'); ?></h3>
        <div class="ldgr-popup-content">
            <div class="ldgr-enroll-user-content">
                <ul class="ldgr-tabs">
                    <li class="ldgr-add-users current" data-name="ldgr-add-users"><?php esc_html_e('Add Users', 'wdm_ld_group'); ?></li>
                    <li class="ldgr-upload-csv" data-name="ldgr-upload-csv"><?php esc_html_e('Upload via CSV', 'wdm_ld_group'); ?></li>
                </ul>
                <div class="ldgr-tabs-content">
                    <div class="ldgr-add-users-wrap current" data-name="ldgr-add-users">
                        <form id='wdm_add_user_fields' method='post'>
                            <input type='hidden' name='wdm_add_user_check' value='1'>
                            <input type='hidden' name='wdm_group_id' value='<?php echo esc_attr((string) $group_id); ?>'>
                            <div class="ldgr-add-users">
                                <div class="ldgr-add-user">
                                    <div class="ldgr-field">
                                        <label><?php esc_html_e('first name', 'wdm_ld_group'); ?></label>
                                        <input type="text" class="ldgr-textbox" name='wdm_members_fname[]' />
                                        <span class="ldgr-field-error"></span>
                                    </div>
                                    <div class="ldgr-field">
                                        <label><?php esc_html_e('last name', 'wdm_ld_group'); ?></label>
                                        <input type="text" class="ldgr-textbox" name='wdm_members_lname[]'>
                                        <span class="ldgr-field-error"></span>
                                    </div>
                                    <div class="ldgr-field">
                                        <label><?php esc_html_e('email', 'wdm_ld_group'); ?></label>
                                        <input type="text" class="ldgr-textbox" name='wdm_members_email[]' />
                                        <span class="ldgr-field-error"></span>
                                    </div>
                                    <?php
                                    if (! empty($dynamic_fields) && is_array($dynamic_fields)) {
                                        $dynamic_field_class = new \LdGroupRegistration\Modules\Classes\Ld_Group_Registration_Dynamic_Fields();
                                        foreach ($dynamic_fields as $key => $value) {
                                            $html = $dynamic_field_class->create_dynamic_field($value);
                                            echo $html;
                                        }
                                    }
                                    ?>
                                    <div class="ldgr-field remove-user">
                                        <i class="ldgr-icon-Trash"></i>
                                        <span class="ldgr-rm-usr"><?php esc_html_e('Remove User', 'wdm_ld_group'); ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="ldgr-add-more-users">
                                <span class="ldgr-plus"><i class="ldgr-icon-Add"></i></span>
                                <span class="ldgr-color ldgr-amu"><?php esc_html_e('Add more users', 'wdm_ld_group'); ?></span>
                            </div>
                            <div class="ldgr-eg-actions">
                                <span class="ldgr-btn add-usr-cancel"><?php esc_html_e('Cancel', 'wdm_ld_group'); ?></span>
                                <span id="ldgr-add-users-submit" class="ldgr-btn ldgr-bg-color solid"><?php esc_html_e('Submit', 'wdm_ld_group'); ?></span>
                                <?php wp_nonce_field('ldgr_enroll_users', 'ldgr_enroll_users_nonce'); ?>
                            </div>
                        </form>
                    </div>
                    <div class="ldgr-upload-csv" data-name="ldgr-upload-csv">
                        <form enctype="multipart/form-data" name="import-upload-form" id="import-upload-form" method="post" class="wp-upload-form">
                            <div class="ldgr-upload-wrap">
                                <div class="ldgr-uploader">
                                    <span class="ldgr-info"><?php esc_html_e('Drag and drop the CSV file here OR', 'wdm_ld_group'); ?></span>
                                    <span for="uploadcsv" class="ldgr-btn ldgr-upload-btn"><?php esc_html_e('Choose File', 'wdm_ld_group'); ?></span>
                                    <input type="file" id="uploadcsv" name="uploadcsv" size="25" />
                                    <div id="ldgr-upload-file-info">
                                        <div id="ldgr-upload-file-name"><?php esc_html_e('File Name:', 'wdm_ld_group'); ?>
                                            <span></span>
                                        </div>
                                        <div id="ldgr-upload-file-size"><?php esc_html_e('File Size:', 'wdm_ld_group'); ?>
                                            <span></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="ldgr-dlcsv">
                                    <a download href="<?php echo esc_url(plugins_url('modules/sample/demo.csv', WDM_LDGR_PLUGIN_FILE)); ?>" title="<?php echo esc_html__('Download sample csv', 'wdm_ld_group'); ?>">
                                        <i class="ldgr-icon-Download"></i>
                                    </a>
                                    <span class="ldgr-color dlcsv-txt">
                                        <?php esc_html_e('Download Sample CSV', 'wdm_ld_group'); ?>
                                    </span>
                                </div>
                            </div>
                            <div class="ldgr-eg-actions">
                                <span class="ldgr-btn upload-csv-cancel"><?php esc_html_e('Cancel', 'wdm_ld_group'); ?></span>
                                <span class="ldgr-btn ldgr-bg-color solid ldgr-upload-csv-btn"><?php esc_html_e('Upload', 'wdm_ld_group'); ?></span>
                            </div>
                            <input type='hidden' name='wdm_upload_check' value='1'>
                            <input type="hidden" name="wdm_group_id" value="<?php echo esc_attr((string) $group_id); ?>">
                            <?php wp_nonce_field('wdm_ldgr_csv_upload_enroll', 'wdm_ldgr_csv_upload_enroll_field'); ?>
                            <div class="blocked hide">
                                <span class="dashicons dashicons-update spin"></span>
                                <div class="wdm-progress-container">
                                    <div class="wdm-progress-bar"></div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Custom Email Popup Styles */
.rfs-custom-email-lightbox {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 9999;
    align-items: center;
    justify-content: center;
}

.rfs-custom-email-lightbox.show {
    display: flex;
}

.rfs-custom-email-lightbox .ldgr-popup {
    background-color: white;
    border-radius: 8px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    max-width: 600px;
    width: 90%;
    max-height: 80vh;
    overflow-y: auto;
    position: relative;
    animation: popupFadeIn 0.3s ease-out;
}

.rfs-custom-email-lightbox .ldgr-popup .ldgr-icon-Close {
    position: absolute;
    top: 15px;
    right: 15px;
    cursor: pointer;
    font-size: 18px;
    color: #666;
    z-index: 10;
}

.rfs-custom-email-lightbox .ldgr-popup .ldgr-icon-Close:hover {
    color: #333;
}

.rfs-custom-email-lightbox .ldgr-popup-title {
    margin: 0;
    padding: 20px 20px 10px 20px;
    border-bottom: 1px solid #eee;
    font-size: 18px;
    font-weight: 600;
}

.rfs-custom-email-lightbox .ldgr-popup-content {
    padding: 20px;
}

.rfs-custom-email-lightbox .group-email-content-popup .success-message {
    display: block;
    margin-bottom: 15px;
    min-height: 20px;
}

.rfs-custom-email-lightbox .ldgr-eg-actions {
    margin-top: 20px;
    text-align: right;
    padding-top: 15px;
    border-top: 1px solid #eee;
}

.rfs-custom-email-lightbox .ldgr-eg-actions .ldgr-btn {
    margin-left: 10px;
    padding: 8px 16px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
}

.rfs-custom-email-lightbox .ldgr-btn.custom-email-cancel {
    background-color: #f5f5f5;
    color: #666;
}

.rfs-custom-email-lightbox .ldgr-btn.custom-email-cancel:hover {
    background-color: #e5e5e5;
}

.rfs-custom-email-lightbox .ldgr-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.rfs-custom-email-lightbox .ldgr-btn:disabled:hover {
    background-color: inherit;
}

.rfs-email-loader {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 15px;
    margin-top: 15px;
    background-color: #f9f9f9;
    border-radius: 4px;
    border: 1px solid #e5e5e5;
}

.rfs-email-loader.hide {
    display: none;
}

.rfs-email-loader .dashicons {
    margin-right: 8px;
    color: #0073aa;
}

.rfs-email-loader .loader-text {
    color: #666;
    font-style: italic;
}

.dashicons.spin {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

@keyframes popupFadeIn {
    from {
        opacity: 0;
        transform: scale(0.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

/* Responsive */
@media (max-width: 768px) {
    .rfs-custom-email-lightbox .ldgr-popup {
        width: 95%;
        margin: 20px;
    }
    
    .rfs-custom-email-lightbox .ldgr-popup-title {
        padding: 15px 15px 10px 15px;
        font-size: 16px;
    }
    
    .rfs-custom-email-lightbox .ldgr-popup-content {
        padding: 15px;
    }
}
</style>

<div class="rfs-custom-email-lightbox" id="ldgr-custom-email-popup">
    <div class="ldgr-popup">
        <i class="ldgr-icon-Close"></i>
        <h3 class="ldgr-popup-title"><?php esc_html_e('Add Custom Email Content', 'wdm_ld_group'); ?></h3>
        <div class="ldgr-popup-content">
            <div class="group-email-content-popup">
                <small class="success-message" style="color:green; font-weight:bold"></small>
                <form id="group_email_content_form">
                    <?php
                    $meta_key = 'group_email_content_' . get_current_user_id();
                    $email_content = get_post_meta($group_id, $meta_key, true);
                    $editor_id = 'group_email_content'; // ID for the editor
                    $settings = array(
                        'textarea_name' => 'group_email_content', // important to save value via POST
                        'textarea_rows' => 15,
                        'media_buttons' => false, // show/hide Add Media button
                        'teeny'         => true,  // smaller editor
                        'quicktags'     => false,  // enable basic HTML tags
                        'editor_class'  => 'inline-editor', // custom class for alignment
                        'tinymce'       => array(
                            'height' => 300  // set height in pixels
                        ),
                    );

                    wp_editor($email_content ?: '', $editor_id, $settings);
                    ?>
                    <input type="hidden" id="cpm_group_id" value="<?php echo esc_attr((string) $group_id); ?>">
                    <div class="ldgr-eg-actions">
                        <span class="ldgr-btn custom-email-cancel"><?php esc_html_e('Cancel', 'wdm_ld_group'); ?></span>
                        <button type="submit" class="ldgr-btn ldgr-bg-color solid" id="group_email_send"><?php esc_html_e('Save', 'wdm_ld_group'); ?></button>
                    </div>
                    <div class="rfs-email-loader hide">
                        <span class="dashicons dashicons-update spin"></span>
                        <span class="loader-text"><?php esc_html_e('Saving email content...', 'wdm_ld_group'); ?></span>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="ldgr-group-single">
    <div class="ldgr-top-banner" style="<?php echo (! empty($colors['banner'])) ? 'background-color: ' . esc_html($colors['banner']) : ''; ?>">
        <div class="ldgrs-left">
            <div class="ldgrs-title-wrap">
                <div>
                    <!-- <i class="ldgr-icon-Language"></i> -->
                    <?php $instance->display_group_image($group_id, 150); ?>
                    <div class="ldgr-gr-title-info">
                        <h1><?php echo esc_html(get_the_title($group_id)); ?></h1>
                        <span class="ldgr-u-left">
                            <?php if (! $is_unlimited) : ?>
                                <?php
                                echo esc_html(
                                    // translators: group user count, total group seats.
                                    sprintf(__('%1$d / %2$d user registrations left', 'wdm_ld_group'), $grp_limit_count, $total_group_limit)
                                );
                                ?>
                            <?php endif; ?>
                        </span>
                        <div class="sub-group-of">
                            <?php if ($is_sub_group) : ?>
                                <em>
                                    <?php
                                    echo esc_html(
                                        // translators: sub group label, parent group title.
                                        sprintf(
                                            __('%1$s of %2$s', 'wdm_ld_group'),
                                            \LearnDash_Custom_Label::get_label('subgroup'),
                                            get_the_title($parent_group_id)
                                        )
                                    );
                                    ?>
                                </em>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <div class="ldgr-right-button-container" style="text-align:end;">
            <!-- ================ sunder codes starts  =====================-->
            <div class="group-email-content">
                <button type="button" id="add-custom-email-btn" class="ldgr-btn ldgr-bg-color"><?php esc_html_e('Add custom Email', 'wdm_ld_group'); ?></button>
            </div>
            <!--================ sunder codes ends =====================-->
            <div>
                <div class="ldgr-edit-group ldgr-edit-groups-css ldgr-color">
                    <i class="ldgr-icon-Edit"></i>
                    <?php
                    printf(
                        // translators: Group label.
                        esc_html__('Edit %s details', 'wdm_ld_group'),
                        \LearnDash_Custom_Label::label_to_lower('group')
                    );
                    ?>
                </div>
            </div>
            <div class="ldgrs-right ldgr-back-to-groups">
                <div class="ldgrs-edit-wrap">
                    <div>
                        <?php if (! $single_group || $is_sub_group) : ?>
                            <form method="post">
                                <input name="wdm_group_id" value="" type="hidden">
                                <button class="ldgr-btn" type="submit">
                                    <?php
                                    printf(
                                        // translators: Group label.
                                        esc_html__('Back to %s', 'wdm_ld_group'),
                                        \LearnDash_Custom_Label::get_label('groups')
                                    );
                                    ?>
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php if (! empty($group_courses)) : ?>
        <div class="ldgr-group-courses">
            <h3>
                <?php
                printf(
                    // translators: Course label.
                    esc_html__('%s Included', 'wdm_ld_group'),
                    \LearnDash_Custom_Label::get_label('courses')
                );
                ?>
            </h3>
            <div class="ldgr-group-courses-items">
                <?php foreach ($group_courses as $course_id) : ?>
                    <a href="<?php echo esc_url((string) get_the_permalink((int) $course_id)); ?>" target="blank">
                        <div class="ldgr-group-courses-item">
                            <?php
                            if (get_the_post_thumbnail_url($course_id)) {
                                $src = esc_url(get_the_post_thumbnail_url($course_id));
                            } else {
                                $def_course_image = get_option('ldgr_default_course_image');
                                if ($image = wp_get_attachment_image_src($def_course_image)) {
                                    $src = esc_url($image[0]);
                                } else {
                                    $src = esc_url(plugins_url('assets/images/no_image.png', WDM_LDGR_PLUGIN_FILE));
                                }
                            }
                            ?>
                            <img style="width: 160px; height: 80px; object-fit: contain;" src="<?php echo $src; ?>">
                            <span title="<?php echo esc_attr(get_the_title($course_id)); ?>"><?php echo esc_html(mb_strimwidth(get_the_title($course_id), 0, apply_filters('ldgr_course_character_truncate_limit', 50), '...')); ?></span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
<div id="wdm_groups_tab" class="wdm-tabs-wrapper">
    <div class="wdm-tabs-inner-links">
        
        <?php if (! $need_to_restrict) : ?>
            <span class="enroll-new-user ldgr-btn ldgr-bg-color ldgr-mobile"><?php esc_html_e('Enroll New User', 'wdm_ld_group'); ?></span>
        <?php endif; ?>
        <ul class="tabs">
            <?php foreach ($tab_headers as $header) : ?>
                <?php
                if ($instance->not_required_tab($header)) {
                    continue;
                }
                ?>
                <li class="tab-link <?php echo (current($tab_headers) === $header) ? 'current' : ''; ?>" data-tab="tab-<?php echo esc_html($header['id']); ?>">
                    <a href="#" class="wdm-for-desktop">
                        <?php
                        /**
                         * Dynamic filters for groups dashboard tab headers.
                         *
                         * @since 4.2.0
                         */
                        echo esc_html(
                            apply_filters(
                                $header['slug'],
                                $header['title']
                            )
                        );
                        ?>
                    </a>
                    <a href="#" class="wdm-for-mobile">
                        <img src="<?php echo esc_url($header['icon']); ?>">
                        <?php
                        /**
                         * Dynamic filters for groups dashboard tab headers.
                         *
                         * @since 4.2.0
                         */
                        echo esc_html(
                            apply_filters(
                                $header['slug'],
                                $header['title']
                            )
                        );
                        ?>
                    </a>
                </li>
            <?php endforeach; ?>

            <a href="#" class="download-user-report" data-group_id="<?php echo $group_id; ?> "><?php esc_html_e('Download report', 'wdm_ld_group'); ?></a>
            <?php if (! $need_to_restrict && ($grp_limit_count > 0 || $is_unlimited)) :
                ?>
                <span class="enroll-new-user ldgr-btn ldgr-bg-color ldgr-desktop"><?php esc_html_e('Enroll New User', 'wdm_ld_group'); ?></span>
            <?php else : ?>
                <?php
                // If there is a product id, use it to get the product link.
                $learndash_seats_plus_group_product_id = learndash_seats_get_group_product_id($group_id);
                if (! empty($learndash_seats_plus_group_product_id)) {
                ?>
                    <a href=<?php echo esc_url((string) get_permalink($learndash_seats_plus_group_product_id)); ?>>
                        <span class="add-new-seats ldgr-btn ldgr-bg-color ldgr-desktop"><?php esc_html_e('Add more seats', 'wdm_ld_group'); ?></span>
                    </a>
                <?php
                }
                ?>
            <?php endif; ?>

        </ul>
    </div>

    <?php foreach ($tab_contents as $content) : ?>
        <?php
        /**
         * Before groups dashboard tab.
         *
         * @param array $content    List of data to be used to display current tab.
         *
         * @since 4.2.0
         */
        do_action('ldgr_action_before_group_tab_' . $content['id'], $content);
        ?>
        <?php include $content['template']; ?>
        <?php
        /**
         * After groups dashboard tab.
         *
         * @param array $content    List of data to be used to display current tab.
         *
         * @since 4.2.0
         */
        do_action('ldgr_action_after_group_tab_' . $content['id'], $content);
        ?>
    <?php endforeach; ?>

</div> <!-- End of tabs-wrapper -->
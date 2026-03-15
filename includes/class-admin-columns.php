<?php
/**
 * Admin Columns for Resource List
 */

if (!defined('ABSPATH')) {
    exit;
}

class GH2_Resources_Admin_Columns {

    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_filter('manage_gh2_resource_posts_columns', array($this, 'add_columns'));
        add_action('manage_gh2_resource_posts_custom_column', array($this, 'render_columns'), 10, 2);
        add_filter('manage_edit-gh2_resource_sortable_columns', array($this, 'sortable_columns'));
        add_action('pre_get_posts', array($this, 'sort_columns'));
        
        // Quick edit support
        add_action('quick_edit_custom_box', array($this, 'quick_edit_box'), 10, 2);
        add_action('save_post_gh2_resource', array($this, 'quick_edit_save'), 10, 2);
        add_action('admin_footer-edit.php', array($this, 'quick_edit_script'));
    }

    public function add_columns($columns) {
        $new_columns = array();
        
        foreach ($columns as $key => $value) {
            if ($key === 'date') {
                $new_columns['gh2_type'] = __('Type', 'gh2-resources');
                $new_columns['gh2_location'] = __('Location', 'gh2-resources');
                $new_columns['gh2_downloads'] = __('Downloads', 'gh2-resources');
                $new_columns['gh2_featured'] = __('Featured', 'gh2-resources');
                $new_columns['gh2_access'] = __('Access', 'gh2-resources');
            }
            $new_columns[$key] = $value;
        }
        
        return $new_columns;
    }

    public function render_columns($column, $post_id) {
        switch ($column) {
            case 'gh2_type':
                $type = get_post_meta($post_id, '_gh2_file_type', true);
                $type_colors = array(
                    'PDF' => '#e74c3c',
                    'DOC' => '#3498db',
                    'XLS' => '#27ae60',
                    'PPT' => '#e67e22',
                    'LINK' => '#9b59b6',
                    'FORM' => '#1abc9c',
                );
                $color = isset($type_colors[$type]) ? $type_colors[$type] : '#95a5a6';
                if ($type) {
                    echo '<span class="gh2-type-badge" style="background-color: ' . esc_attr($color) . ';">' . esc_html($type) . '</span>';
                } else {
                    echo '<span class="gh2-type-badge" style="background-color: #ccc;">—</span>';
                }
                break;

            case 'gh2_location':
                $location = get_post_meta($post_id, '_gh2_display_location', true);
                $locations = array(
                    'main_grid' => __('Grid', 'gh2-resources'),
                    'forms_card' => __('Forms', 'gh2-resources'),
                    'portals_card' => __('Portals', 'gh2-resources'),
                );
                echo isset($locations[$location]) ? esc_html($locations[$location]) : '—';
                break;

            case 'gh2_downloads':
                $count = get_post_meta($post_id, '_gh2_download_count', true) ?: 0;
                echo '<span class="gh2-download-count">' . number_format($count) . '</span>';
                break;

            case 'gh2_featured':
                $is_featured = get_post_meta($post_id, '_gh2_is_featured', true);
                if ($is_featured) {
                    echo '<span class="dashicons dashicons-star-filled" style="color: #f1c40f;"></span>';
                } else {
                    echo '<span class="dashicons dashicons-star-empty" style="color: #ccc;"></span>';
                }
                break;

            case 'gh2_access':
                $access = get_post_meta($post_id, '_gh2_access_type', true) ?: 'public';
                $access_icons = array(
                    'public' => '<span class="dashicons dashicons-unlock" title="' . esc_attr__('Public', 'gh2-resources') . '"></span>',
                    'logged_in' => '<span class="dashicons dashicons-admin-users" title="' . esc_attr__('Logged-in Only', 'gh2-resources') . '"></span>',
                    'role_based' => '<span class="dashicons dashicons-lock" title="' . esc_attr__('Role-based', 'gh2-resources') . '"></span>',
                );
                echo $access_icons[$access] ?? '';
                
                // Show expiry warning
                $expiry = get_post_meta($post_id, '_gh2_expiry_date', true);
                if ($expiry && strtotime($expiry) < current_time('timestamp')) {
                    echo ' <span class="gh2-expired-badge">' . __('Expired', 'gh2-resources') . '</span>';
                }
                break;
        }
    }

    public function sortable_columns($columns) {
        $columns['gh2_downloads'] = 'gh2_downloads';
        $columns['gh2_type'] = 'gh2_type';
        return $columns;
    }

    public function sort_columns($query) {
        if (!is_admin() || !$query->is_main_query()) {
            return;
        }

        if ($query->get('post_type') !== 'gh2_resource') {
            return;
        }

        $orderby = $query->get('orderby');

        switch ($orderby) {
            case 'gh2_downloads':
                $query->set('meta_key', '_gh2_download_count');
                $query->set('orderby', 'meta_value_num');
                break;

            case 'gh2_type':
                $query->set('meta_key', '_gh2_file_type');
                $query->set('orderby', 'meta_value');
                break;
        }
    }

    public function quick_edit_box($column_name, $post_type) {
        if ($post_type !== 'gh2_resource') {
            return;
        }

        if ($column_name === 'gh2_location') {
            ?>
            <fieldset class="inline-edit-col-right">
                <div class="inline-edit-col">
                    <label>
                        <span class="title"><?php _e('Location', 'gh2-resources'); ?></span>
                        <select name="gh2_display_location">
                            <option value="main_grid"><?php _e('Main Grid', 'gh2-resources'); ?></option>
                            <option value="forms_card"><?php _e('Forms', 'gh2-resources'); ?></option>
                            <option value="portals_card"><?php _e('Portals', 'gh2-resources'); ?></option>
                        </select>
                    </label>
                    <label>
                        <span class="title"><?php _e('Featured', 'gh2-resources'); ?></span>
                        <input type="checkbox" name="gh2_is_featured" value="1">
                    </label>
                </div>
            </fieldset>
            <?php
        }
    }

    public function quick_edit_save($post_id, $post) {
        if (isset($_POST['gh2_display_location'])) {
            update_post_meta($post_id, '_gh2_display_location', sanitize_text_field($_POST['gh2_display_location']));
        }
        if (isset($_POST['gh2_is_featured'])) {
            update_post_meta($post_id, '_gh2_is_featured', '1');
        } else {
            update_post_meta($post_id, '_gh2_is_featured', '');
        }
    }

    public function quick_edit_script() {
        global $current_screen;
        if ($current_screen->post_type !== 'gh2_resource') {
            return;
        }
        ?>
        <script type="text/javascript">
        jQuery(function($) {
            var $inlineEdit = inlineEditPost.edit;
            inlineEditPost.edit = function(id) {
                $inlineEdit.apply(this, arguments);

                var postId = 0;
                if (typeof(id) == 'object') {
                    postId = parseInt(this.getId(id));
                }

                if (postId > 0) {
                    var $row = $('#post-' + postId);
                    var location = $row.find('.gh2-location-value').text();
                    var featured = $row.find('.gh2-featured-value').text();

                    $('select[name="gh2_display_location"]').val(location);
                    $('input[name="gh2_is_featured"]').prop('checked', featured === '1');
                }
            };
        });
        </script>
        <?php
    }
}

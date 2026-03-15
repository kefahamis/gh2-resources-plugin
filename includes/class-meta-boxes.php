<?php
/**
 * Meta Boxes for Resource Post Type
 */

if (!defined('ABSPATH')) {
    exit;
}

class GH2_Resources_Meta_Boxes {

    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action('add_meta_boxes', array($this, 'add_meta_boxes'));
        add_action('save_post_gh2_resource', array($this, 'save_meta_boxes'), 10, 2);
    }

    public function add_meta_boxes() {
        // Main Resource Details
        add_meta_box(
            'gh2_resource_details',
            __('Resource Details', 'gh2-resources'),
            array($this, 'render_details_meta_box'),
            'gh2_resource',
            'normal',
            'high'
        );

        // File/Attachment
        add_meta_box(
            'gh2_resource_file',
            __('File Attachment', 'gh2-resources'),
            array($this, 'render_file_meta_box'),
            'gh2_resource',
            'normal',
            'high'
        );

        // Display Settings
        add_meta_box(
            'gh2_resource_display',
            __('Display Settings', 'gh2-resources'),
            array($this, 'render_display_meta_box'),
            'gh2_resource',
            'side',
            'default'
        );

        // Statistics
        add_meta_box(
            'gh2_resource_stats',
            __('Resource Statistics', 'gh2-resources'),
            array($this, 'render_stats_meta_box'),
            'gh2_resource',
            'side',
            'default'
        );

        // Access Control
        add_meta_box(
            'gh2_resource_access',
            __('Access Control', 'gh2-resources'),
            array($this, 'render_access_meta_box'),
            'gh2_resource',
            'side',
            'default'
        );
    }

    public function render_details_meta_box($post) {
        wp_nonce_field('gh2_resource_meta_nonce', 'gh2_resource_nonce');

        $file_type = get_post_meta($post->ID, '_gh2_file_type', true);
        $file_size = get_post_meta($post->ID, '_gh2_file_size', true);
        $external_url = get_post_meta($post->ID, '_gh2_external_url', true);
        $version = get_post_meta($post->ID, '_gh2_version', true);
        $version_notes = get_post_meta($post->ID, '_gh2_version_notes', true);
        ?>
        <div class="gh2-meta-row">
            <div class="gh2-meta-field">
                <label for="gh2_file_type"><strong><?php _e('File Type', 'gh2-resources'); ?></strong></label>
                <select name="gh2_file_type" id="gh2_file_type" class="widefat">
                    <option value=""><?php _e('Select Type', 'gh2-resources'); ?></option>
                    <option value="PDF" <?php selected($file_type, 'PDF'); ?>>PDF Document</option>
                    <option value="DOC" <?php selected($file_type, 'DOC'); ?>>Word Document</option>
                    <option value="XLS" <?php selected($file_type, 'XLS'); ?>>Excel Spreadsheet</option>
                    <option value="PPT" <?php selected($file_type, 'PPT'); ?>>PowerPoint</option>
                    <option value="ZIP" <?php selected($file_type, 'ZIP'); ?>>Archive (ZIP)</option>
                    <option value="IMG" <?php selected($file_type, 'IMG'); ?>>Image</option>
                    <option value="VID" <?php selected($file_type, 'VID'); ?>>Video</option>
                    <option value="LINK" <?php selected($file_type, 'LINK'); ?>>External Link</option>
                    <option value="FORM" <?php selected($file_type, 'FORM'); ?>>Application Form</option>
                </select>
            </div>
            <div class="gh2-meta-field">
                <label for="gh2_file_size"><strong><?php _e('File Size', 'gh2-resources'); ?></strong></label>
                <input type="text" name="gh2_file_size" id="gh2_file_size" class="widefat" value="<?php echo esc_attr($file_size); ?>" placeholder="e.g., 2.4 MB">
                <p class="description"><?php _e('Auto-calculated for uploaded files', 'gh2-resources'); ?></p>
            </div>
        </div>

        <div class="gh2-meta-row">
            <div class="gh2-meta-field">
                <label for="gh2_external_url"><strong><?php _e('External URL', 'gh2-resources'); ?></strong></label>
                <input type="url" name="gh2_external_url" id="gh2_external_url" class="widefat" value="<?php echo esc_url($external_url); ?>" placeholder="https://...">
                <p class="description"><?php _e('Use this for links to external portals or websites', 'gh2-resources'); ?></p>
            </div>
        </div>

        <div class="gh2-meta-row gh2-version-row">
            <div class="gh2-meta-field">
                <label for="gh2_version"><strong><?php _e('Document Version', 'gh2-resources'); ?></strong></label>
                <input type="text" name="gh2_version" id="gh2_version" value="<?php echo esc_attr($version); ?>" placeholder="e.g., 1.0">
            </div>
            <div class="gh2-meta-field gh2-version-notes-field">
                <label for="gh2_version_notes"><strong><?php _e('Version Notes', 'gh2-resources'); ?></strong></label>
                <textarea name="gh2_version_notes" id="gh2_version_notes" rows="2" class="widefat" placeholder="What changed in this version?"><?php echo esc_textarea($version_notes); ?></textarea>
            </div>
        </div>
        <?php
    }

    public function render_file_meta_box($post) {
        $file_id = get_post_meta($post->ID, '_gh2_file_id', true);
        $file_url = $file_id ? wp_get_attachment_url($file_id) : '';
        $file_name = $file_id ? basename(get_attached_file($file_id)) : '';
        ?>
        <div class="gh2-file-upload-wrapper">
            <div class="gh2-file-preview" id="gh2-file-preview" <?php echo $file_id ? '' : 'style="display:none;"'; ?>>
                <div class="gh2-file-info">
                    <span class="gh2-file-icon dashicons dashicons-media-document"></span>
                    <span class="gh2-file-name" id="gh2-file-name"><?php echo esc_html($file_name); ?></span>
                    <a href="<?php echo esc_url($file_url); ?>" target="_blank" class="gh2-view-file"><?php _e('View', 'gh2-resources'); ?></a>
                </div>
                <button type="button" class="button gh2-remove-file" id="gh2-remove-file"><?php _e('Remove', 'gh2-resources'); ?></button>
            </div>
            
            <div class="gh2-file-upload-buttons" id="gh2-file-upload-buttons" <?php echo $file_id ? 'style="display:none;"' : ''; ?>>
                <button type="button" class="button button-primary" id="gh2-upload-file-btn">
                    <span class="dashicons dashicons-upload"></span>
                    <?php _e('Upload File', 'gh2-resources'); ?>
                </button>
                <span class="gh2-upload-or"><?php _e('or', 'gh2-resources'); ?></span>
                <button type="button" class="button" id="gh2-select-from-library-btn">
                    <?php _e('Select from Media Library', 'gh2-resources'); ?>
                </button>
            </div>
            
            <input type="hidden" name="gh2_file_id" id="gh2_file_id" value="<?php echo esc_attr($file_id); ?>">
        </div>
        
        <div class="gh2-file-options">
            <label>
                <input type="checkbox" name="gh2_force_download" value="1" <?php checked(get_post_meta($post->ID, '_gh2_force_download', true), '1'); ?>>
                <?php _e('Force download (instead of opening in browser)', 'gh2-resources'); ?>
            </label>
        </div>
        <?php
    }

    public function render_display_meta_box($post) {
        $location = get_post_meta($post->ID, '_gh2_display_location', true) ?: 'main_grid';
        $badge_text = get_post_meta($post->ID, '_gh2_badge_text', true);
        $badge_type = get_post_meta($post->ID, '_gh2_badge_type', true);
        $deadline = get_post_meta($post->ID, '_gh2_deadline', true);
        $sort_order = get_post_meta($post->ID, '_gh2_sort_order', true);
        $is_featured = get_post_meta($post->ID, '_gh2_is_featured', true);
        ?>
        <p>
            <label for="gh2_display_location"><strong><?php _e('Display Location', 'gh2-resources'); ?></strong></label>
            <select name="gh2_display_location" id="gh2_display_location" class="widefat">
                <option value="main_grid" <?php selected($location, 'main_grid'); ?>><?php _e('Main Resources Grid', 'gh2-resources'); ?></option>
                <option value="forms_card" <?php selected($location, 'forms_card'); ?>><?php _e('Application Forms Box', 'gh2-resources'); ?></option>
                <option value="portals_card" <?php selected($location, 'portals_card'); ?>><?php _e('Official Portals Box', 'gh2-resources'); ?></option>
            </select>
        </p>

        <p>
            <label>
                <input type="checkbox" name="gh2_is_featured" value="1" <?php checked($is_featured, '1'); ?>>
                <strong><?php _e('Featured Resource', 'gh2-resources'); ?></strong>
            </label>
        </p>

        <p>
            <label for="gh2_sort_order"><strong><?php _e('Sort Order', 'gh2-resources'); ?></strong></label>
            <input type="number" name="gh2_sort_order" id="gh2_sort_order" class="widefat" value="<?php echo esc_attr($sort_order); ?>" placeholder="0">
            <span class="description"><?php _e('Lower numbers appear first', 'gh2-resources'); ?></span>
        </p>

        <hr>
        <p><strong><?php _e('Badge Settings', 'gh2-resources'); ?></strong></p>
        
        <p>
            <label for="gh2_badge_text"><?php _e('Badge Text', 'gh2-resources'); ?></label>
            <input type="text" name="gh2_badge_text" id="gh2_badge_text" class="widefat" value="<?php echo esc_attr($badge_text); ?>" placeholder="e.g., New, Updated, Open">
        </p>

        <p>
            <label for="gh2_badge_type"><?php _e('Badge Type', 'gh2-resources'); ?></label>
            <select name="gh2_badge_type" id="gh2_badge_type" class="widefat">
                <option value="" <?php selected($badge_type, ''); ?>><?php _e('Default (Gray)', 'gh2-resources'); ?></option>
                <option value="success" <?php selected($badge_type, 'success'); ?>><?php _e('Success (Green)', 'gh2-resources'); ?></option>
                <option value="warning" <?php selected($badge_type, 'warning'); ?>><?php _e('Warning (Orange)', 'gh2-resources'); ?></option>
                <option value="danger" <?php selected($badge_type, 'danger'); ?>><?php _e('Urgent (Red)', 'gh2-resources'); ?></option>
                <option value="info" <?php selected($badge_type, 'info'); ?>><?php _e('Info (Blue)', 'gh2-resources'); ?></option>
            </select>
        </p>

        <p>
            <label for="gh2_deadline"><?php _e('Deadline / Subtitle', 'gh2-resources'); ?></label>
            <input type="text" name="gh2_deadline" id="gh2_deadline" class="widefat" value="<?php echo esc_attr($deadline); ?>" placeholder="e.g., March 30, 2026">
        </p>
        <?php
    }

    public function render_stats_meta_box($post) {
        $download_count = get_post_meta($post->ID, '_gh2_download_count', true) ?: 0;
        $view_count = get_post_meta($post->ID, '_gh2_view_count', true) ?: 0;
        $last_download = get_post_meta($post->ID, '_gh2_last_download', true);
        ?>
        <div class="gh2-stats-grid">
            <div class="gh2-stat-item">
                <span class="gh2-stat-value"><?php echo number_format($download_count); ?></span>
                <span class="gh2-stat-label"><?php _e('Downloads', 'gh2-resources'); ?></span>
            </div>
            <div class="gh2-stat-item">
                <span class="gh2-stat-value"><?php echo number_format($view_count); ?></span>
                <span class="gh2-stat-label"><?php _e('Views', 'gh2-resources'); ?></span>
            </div>
        </div>
        <?php if ($last_download): ?>
        <p class="gh2-last-download">
            <?php printf(__('Last download: %s', 'gh2-resources'), date_i18n(get_option('date_format') . ' ' . get_option('time_format'), strtotime($last_download))); ?>
        </p>
        <?php endif; ?>
        <p>
            <button type="button" class="button gh2-reset-stats" data-post-id="<?php echo $post->ID; ?>">
                <?php _e('Reset Statistics', 'gh2-resources'); ?>
            </button>
        </p>
        <?php
    }

    public function render_access_meta_box($post) {
        $access_type = get_post_meta($post->ID, '_gh2_access_type', true) ?: 'public';
        $required_roles = get_post_meta($post->ID, '_gh2_required_roles', true) ?: array();
        $expiry_date = get_post_meta($post->ID, '_gh2_expiry_date', true);
        $is_expired = $expiry_date && strtotime($expiry_date) < current_time('timestamp');
        ?>
        <p>
            <label for="gh2_access_type"><strong><?php _e('Access Type', 'gh2-resources'); ?></strong></label>
            <select name="gh2_access_type" id="gh2_access_type" class="widefat">
                <option value="public" <?php selected($access_type, 'public'); ?>><?php _e('Public (Anyone)', 'gh2-resources'); ?></option>
                <option value="logged_in" <?php selected($access_type, 'logged_in'); ?>><?php _e('Logged-in Users Only', 'gh2-resources'); ?></option>
                <option value="role_based" <?php selected($access_type, 'role_based'); ?>><?php _e('Specific Roles Only', 'gh2-resources'); ?></option>
            </select>
        </p>

        <div id="gh2-role-select-wrapper" <?php echo $access_type !== 'role_based' ? 'style="display:none;"' : ''; ?>>
            <p>
                <label><strong><?php _e('Required Roles', 'gh2-resources'); ?></strong></label>
                <?php
                global $wp_roles;
                foreach ($wp_roles->roles as $role_slug => $role_data): ?>
                    <label class="gh2-role-checkbox">
                        <input type="checkbox" name="gh2_required_roles[]" value="<?php echo esc_attr($role_slug); ?>" 
                            <?php checked(in_array($role_slug, (array)$required_roles)); ?>>
                        <?php echo esc_html($role_data['name']); ?>
                    </label>
                <?php endforeach; ?>
            </p>
        </div>

        <hr>
        <p>
            <label for="gh2_expiry_date"><strong><?php _e('Expiry Date', 'gh2-resources'); ?></strong></label>
            <input type="date" name="gh2_expiry_date" id="gh2_expiry_date" class="widefat" value="<?php echo esc_attr($expiry_date); ?>">
            <span class="description"><?php _e('Leave empty for no expiry', 'gh2-resources'); ?></span>
        </p>
        <?php if ($is_expired): ?>
        <p class="gh2-expired-notice">
            <span class="dashicons dashicons-warning"></span>
            <?php _e('This resource has expired and won\'t be shown on the frontend.', 'gh2-resources'); ?>
        </p>
        <?php endif; ?>
        <?php
    }

    public function save_meta_boxes($post_id, $post) {
        // Verify nonce
        if (!isset($_POST['gh2_resource_nonce']) || !wp_verify_nonce($_POST['gh2_resource_nonce'], 'gh2_resource_meta_nonce')) {
            return;
        }

        // Check autosave
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        // Check permissions
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        // Save all meta fields
        $text_fields = array(
            'gh2_file_type' => '_gh2_file_type',
            'gh2_file_size' => '_gh2_file_size',
            'gh2_external_url' => '_gh2_external_url',
            'gh2_version' => '_gh2_version',
            'gh2_version_notes' => '_gh2_version_notes',
            'gh2_display_location' => '_gh2_display_location',
            'gh2_badge_text' => '_gh2_badge_text',
            'gh2_badge_type' => '_gh2_badge_type',
            'gh2_deadline' => '_gh2_deadline',
            'gh2_sort_order' => '_gh2_sort_order',
            'gh2_access_type' => '_gh2_access_type',
            'gh2_expiry_date' => '_gh2_expiry_date',
            'gh2_file_id' => '_gh2_file_id',
        );

        foreach ($text_fields as $form_key => $meta_key) {
            if (isset($_POST[$form_key])) {
                update_post_meta($post_id, $meta_key, sanitize_text_field($_POST[$form_key]));
            }
        }

        // Checkboxes
        $checkbox_fields = array(
            'gh2_force_download' => '_gh2_force_download',
            'gh2_is_featured' => '_gh2_is_featured',
        );

        foreach ($checkbox_fields as $form_key => $meta_key) {
            update_post_meta($post_id, $meta_key, isset($_POST[$form_key]) ? '1' : '');
        }

        // Array fields
        if (isset($_POST['gh2_required_roles'])) {
            update_post_meta($post_id, '_gh2_required_roles', array_map('sanitize_text_field', $_POST['gh2_required_roles']));
        } else {
            delete_post_meta($post_id, '_gh2_required_roles');
        }

        // Auto-calculate file size if file uploaded
        $file_id = isset($_POST['gh2_file_id']) ? intval($_POST['gh2_file_id']) : 0;
        if ($file_id) {
            $file_path = get_attached_file($file_id);
            if ($file_path && file_exists($file_path)) {
                $size = filesize($file_path);
                $formatted_size = size_format($size, 1);
                update_post_meta($post_id, '_gh2_file_size', $formatted_size);
            }
        }
        
        // Auto-extract from external PDF
        $external_url = isset($_POST['gh2_external_url']) ? esc_url_raw($_POST['gh2_external_url']) : '';
        if ( $external_url && class_exists('Imagick') ) {
            $this->extract_pdf_data( $post_id, $external_url );
        }
    }
    
    private function extract_pdf_data( $post_id, $pdf_url ) {
    // Download the PDF temporarily
    $tmp_file = download_url( $pdf_url );
    if ( is_wp_error( $tmp_file ) ) return;

    try {
        $imagick = new Imagick();
        $imagick->setResolution( 150, 150 );

        // --- Extract cover page as image ---
        $imagick->readImage( $tmp_file . '[0]' ); // Page 1 only
        $imagick->setImageFormat('jpeg');
        $imagick->setImageCompressionQuality(85);
        $imagick->flattenImages();

        // Save to uploads
        $upload_dir = wp_upload_dir();
        $filename   = 'gh2-cover-' . $post_id . '-' . time() . '.jpg';
        $filepath   = $upload_dir['path'] . '/' . $filename;
        $imagick->writeImage( $filepath );
        $imagick->clear();
        $imagick->destroy();

        // Attach to media library and set as featured image
        $attachment = array(
            'guid'           => $upload_dir['url'] . '/' . $filename,
            'post_mime_type' => 'image/jpeg',
            'post_title'     => get_the_title( $post_id ) . ' Cover',
            'post_status'    => 'inherit',
        );
        $attach_id = wp_insert_attachment( $attachment, $filepath, $post_id );
        require_once ABSPATH . 'wp-admin/includes/image.php';
        $attach_data = wp_generate_attachment_metadata( $attach_id, $filepath );
        wp_update_attachment_metadata( $attach_id, $attach_data );
        set_post_thumbnail( $post_id, $attach_id ); // Sets as featured image

        // --- Extract text excerpt from page 1 ---
        $pdf = new Imagick();
        $pdf->readImage( $tmp_file . '[0]' );
        // Use pdftotext if available (more reliable for text)
        $text_output = '';
        exec( 'pdftotext -f 1 -l 2 ' . escapeshellarg( $tmp_file ) . ' -', $text_output );
        if ( ! empty( $text_output ) ) {
            $raw_text = implode( ' ', $text_output );
            $raw_text = preg_replace('/\s+/', ' ', trim( $raw_text ));
            $excerpt  = wp_trim_words( $raw_text, 30, '…' );
            // Save as post excerpt
            wp_update_post( array(
                'ID'           => $post_id,
                'post_excerpt' => sanitize_textarea_field( $excerpt ),
            ));
        }

    } catch ( Exception $e ) {
        // Silently fail - Imagick not available or PDF unreadable
    } finally {
        @unlink( $tmp_file ); // Clean up temp file
    }
}
    
}

<?php
/**
 * AJAX Handlers for Download Tracking and Frontend
 */

if (!defined('ABSPATH')) {
    exit;
}

class GH2_Resources_AJAX {

    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        // Track downloads
        add_action('wp_ajax_gh2_track_download', array($this, 'track_download'));
        add_action('wp_ajax_nopriv_gh2_track_download', array($this, 'track_download'));

        // Reset stats (admin only)
        add_action('wp_ajax_gh2_reset_stats', array($this, 'reset_stats'));

        // Handle force downloads
        add_action('template_redirect', array($this, 'handle_force_download'));
    }

    public function track_download() {
        check_ajax_referer('gh2_frontend_nonce', 'nonce');

        $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;

        if (!$post_id) {
            wp_send_json_error('Invalid resource ID');
        }

        $count = get_post_meta($post_id, '_gh2_download_count', true) ?: 0;
        update_post_meta($post_id, '_gh2_download_count', $count + 1);
        update_post_meta($post_id, '_gh2_last_download', current_time('mysql'));

        wp_send_json_success(array('new_count' => $count + 1));
    }

    public function reset_stats() {
        check_ajax_referer('gh2_admin_nonce', 'nonce');

        if (!current_user_can('edit_posts')) {
            wp_send_json_error('Permission denied');
        }

        $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;

        if (!$post_id) {
            wp_send_json_error('Invalid resource ID');
        }

        update_post_meta($post_id, '_gh2_download_count', 0);
        update_post_meta($post_id, '_gh2_view_count', 0);
        delete_post_meta($post_id, '_gh2_last_download');

        wp_send_json_success();
    }

    public function handle_force_download() {
        if (!isset($_GET['gh2_download'])) {
            return;
        }

        $post_id = intval($_GET['gh2_download']);
        $nonce = isset($_GET['nonce']) ? $_GET['nonce'] : '';

        if (!wp_verify_nonce($nonce, 'gh2_download_' . $post_id)) {
            wp_die('Invalid download link');
        }

        $file_id = get_post_meta($post_id, '_gh2_file_id', true);
        if (!$file_id) {
            wp_die('File not found');
        }

        $file_path = get_attached_file($file_id);
        if (!$file_path || !file_exists($file_path)) {
            wp_die('File not found');
        }

        // Track download
        $count = get_post_meta($post_id, '_gh2_download_count', true) ?: 0;
        update_post_meta($post_id, '_gh2_download_count', $count + 1);
        update_post_meta($post_id, '_gh2_last_download', current_time('mysql'));

        // Force download
        $filename = basename($file_path);
        $mime_type = mime_content_type($file_path);

        header('Content-Type: ' . $mime_type);
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($file_path));
        header('Cache-Control: no-cache, must-revalidate');

        readfile($file_path);
        exit;
    }
}

<?php
/**
 * Plugin Name: GH2 Kenya Resources Library
 * Description: A premium, filterable resources library for GH2 Kenya documents, guidelines, and forms with full admin management.
 * Version: 2.0
 * Author: GH2 Team
 * Text Domain: gh2-resources
 */

if (!defined('ABSPATH')) {
    exit;
}

define('GH2_RESOURCES_VERSION', '2.1.0');
define('GH2_RESOURCES_PATH', plugin_dir_path(__FILE__));
define('GH2_RESOURCES_URL', plugin_dir_url(__FILE__));

// Include modular files
require_once GH2_RESOURCES_PATH . 'includes/class-cpt.php';
require_once GH2_RESOURCES_PATH . 'includes/class-meta-boxes.php';
require_once GH2_RESOURCES_PATH . 'includes/class-admin-columns.php';
require_once GH2_RESOURCES_PATH . 'includes/class-shortcode.php';
require_once GH2_RESOURCES_PATH . 'includes/class-ajax.php';
require_once GH2_RESOURCES_PATH . 'includes/class-dashboard-widget.php';
require_once GH2_RESOURCES_PATH . 'includes/class-rest-api.php';

// Debug shortcode - use [gh2_debug] to test if shortcodes work
add_shortcode('gh2_debug', function() {
    return '<div style="padding:20px;background:#d4edda;border:1px solid #28a745;margin:20px 0;border-radius:5px;"><strong>GH2 Debug:</strong> Shortcodes are working! Plugin path: ' . GH2_RESOURCES_PATH . '</div>';
});

/**
 * Main plugin class
 */
class GH2_Resources_Plugin {

    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        // Initialize CPT early (before init hook runs)
        GH2_Resources_CPT::get_instance();
        
        add_action('init', array($this, 'init'));
        add_action('admin_enqueue_scripts', array($this, 'admin_scripts'));
        add_action('wp_enqueue_scripts', array($this, 'frontend_scripts'));
        
        // Activation hook
        register_activation_hook(__FILE__, array($this, 'activate'));
    }

    public function init() {
        // Initialize Meta Boxes
        GH2_Resources_Meta_Boxes::get_instance();
        
        // Initialize Admin Columns
        GH2_Resources_Admin_Columns::get_instance();
        
        // Initialize Shortcode
        GH2_Resources_Shortcode::get_instance();
        
        // Initialize AJAX handlers
        GH2_Resources_AJAX::get_instance();
        
        // Initialize Dashboard Widget
        GH2_Resources_Dashboard_Widget::get_instance();
        
        // Initialize REST API
        GH2_Resources_REST_API::get_instance();
    }

    public function admin_scripts($hook) {
        global $post_type;
        
        if ($post_type === 'gh2_resource' || $hook === 'index.php') {
            wp_enqueue_media();
            wp_enqueue_style('gh2-admin-style', GH2_RESOURCES_URL . 'css/admin.css', array(), GH2_RESOURCES_VERSION);
            wp_enqueue_script('gh2-admin-script', GH2_RESOURCES_URL . 'js/admin.js', array('jquery', 'wp-color-picker'), GH2_RESOURCES_VERSION, true);
            
            wp_localize_script('gh2-admin-script', 'gh2Admin', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('gh2_admin_nonce'),
                'strings' => array(
                    'select_file' => __('Select or Upload File', 'gh2-resources'),
                    'use_file' => __('Use this file', 'gh2-resources'),
                    'remove_file' => __('Remove', 'gh2-resources')
                )
            ));
        }
    }

    public function frontend_scripts() {
        wp_enqueue_style('gh2-resources-style', GH2_RESOURCES_URL . 'css/style.css', array(), GH2_RESOURCES_VERSION);
        wp_enqueue_script('gh2-resources-script', GH2_RESOURCES_URL . 'js/script.js', array('jquery'), GH2_RESOURCES_VERSION, true);
    }

    public function activate() {
        // Flush rewrite rules on activation
        GH2_Resources_CPT::get_instance();
        flush_rewrite_rules();
        
        // Create default categories (non-sector) and sector terms
        $default_terms = array(
            // High-level categories
            'licensing'             => 'Licensing & Regulatory',
            'sector'                => 'Sector Guidelines',
            'publications'          => 'Publications',
            'technical'             => 'Technical Studies',

            // Document / content types
            'academic-research'     => 'Academic Research',
            'articles'              => 'Articles',
            'research-materials'    => 'Research Materials',
            'political-strategic'   => 'Political & Strategic Documents',
            'regional-reports'      => 'Regional Reports',
        );

        foreach ($default_terms as $slug => $name) {
            if (!term_exists($slug, 'gh2_resource_cat')) {
                wp_insert_term($name, 'gh2_resource_cat', array('slug' => $slug));
            }
        }

        // Default sector terms in dedicated sector taxonomy
        $sector_terms = array(
            'energy'      => 'Energy',
            'agriculture' => 'Agriculture',
            'steel'       => 'Steel',
            'cement'      => 'Cement',
        );

        foreach ($sector_terms as $slug => $name) {
            if (!term_exists($slug, 'gh2_sector')) {
                wp_insert_term($name, 'gh2_sector', array('slug' => $slug));
            }
        }
        $default_industries = array(
            'shipping-aviation' => 'Shipping & Aviation',
            'agriculture'       => 'Agriculture',
            'cement'            => 'Cement',
            'steel'             => 'Steel',
            'transport'         => 'Transport',
        );
        
        foreach ($default_industries as $slug => $name) {
            if (!term_exists($slug, 'gh2_industry')) {
                wp_insert_term($name, 'gh2_industry', array('slug' => $slug));
            }
        }
    }
}

// Initialize the plugin
GH2_Resources_Plugin::get_instance();

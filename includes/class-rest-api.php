<?php
/**
 * REST API Endpoints for Headless/External Access
 */

if (!defined('ABSPATH')) {
    exit;
}

class GH2_Resources_REST_API {

    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action('rest_api_init', array($this, 'register_routes'));
    }

    public function register_routes() {
        $namespace = 'gh2-resources/v1';

        // Get all resources
        register_rest_route($namespace, '/resources', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_resources'),
            'permission_callback' => '__return_true',
            'args' => array(
                'category' => array(
                    'type' => 'string',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
                'location' => array(
                    'type' => 'string',
                    'enum' => array('main_grid', 'forms_card', 'portals_card'),
                ),
                'per_page' => array(
                    'type' => 'integer',
                    'default' => 10,
                ),
                'page' => array(
                    'type' => 'integer',
                    'default' => 1,
                ),
            ),
        ));

        // Get single resource
        register_rest_route($namespace, '/resources/(?P<id>\d+)', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_resource'),
            'permission_callback' => '__return_true',
        ));

        // Get categories
        register_rest_route($namespace, '/categories', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_categories'),
            'permission_callback' => '__return_true',
        ));

        // Track download
        register_rest_route($namespace, '/track-download/(?P<id>\d+)', array(
            'methods' => 'POST',
            'callback' => array($this, 'track_download'),
            'permission_callback' => '__return_true',
        ));
    }

    public function get_resources($request) {
        $args = array(
            'post_type' => 'gh2_resource',
            'posts_per_page' => $request->get_param('per_page'),
            'paged' => $request->get_param('page'),
            'post_status' => 'publish',
        );

        if ($request->get_param('category')) {
            $args['tax_query'] = array(
                array(
                    'taxonomy' => 'gh2_resource_cat',
                    'field' => 'slug',
                    'terms' => $request->get_param('category'),
                )
            );
        }

        if ($request->get_param('location')) {
            $args['meta_query'] = array(
                array(
                    'key' => '_gh2_display_location',
                    'value' => $request->get_param('location'),
                )
            );
        }

        $query = new WP_Query($args);
        $resources = array();

        foreach ($query->posts as $post) {
            $resources[] = $this->format_resource($post);
        }

        return rest_ensure_response(array(
            'resources' => $resources,
            'total' => $query->found_posts,
            'pages' => $query->max_num_pages,
        ));
    }

    public function get_resource($request) {
        $post = get_post($request['id']);

        if (!$post || $post->post_type !== 'gh2_resource') {
            return new WP_Error('not_found', 'Resource not found', array('status' => 404));
        }

        // Track view
        $views = get_post_meta($post->ID, '_gh2_view_count', true) ?: 0;
        update_post_meta($post->ID, '_gh2_view_count', $views + 1);

        return rest_ensure_response($this->format_resource($post, true));
    }

    public function get_categories($request) {
        $terms = get_terms(array(
            'taxonomy' => 'gh2_resource_cat',
            'hide_empty' => false,
        ));

        $categories = array();
        foreach ($terms as $term) {
            $categories[] = array(
                'id' => $term->term_id,
                'slug' => $term->slug,
                'name' => $term->name,
                'count' => $term->count,
            );
        }

        return rest_ensure_response($categories);
    }

    public function track_download($request) {
        $post_id = $request['id'];
        
        $count = get_post_meta($post_id, '_gh2_download_count', true) ?: 0;
        update_post_meta($post_id, '_gh2_download_count', $count + 1);
        update_post_meta($post_id, '_gh2_last_download', current_time('mysql'));

        return rest_ensure_response(array('success' => true, 'downloads' => $count + 1));
    }

    private function format_resource($post, $detailed = false) {
        $terms = get_the_terms($post->ID, 'gh2_resource_cat');
        $file_id = get_post_meta($post->ID, '_gh2_file_id', true);

        $resource = array(
            'id' => $post->ID,
            'title' => $post->post_title,
            'slug' => $post->post_name,
            'type' => get_post_meta($post->ID, '_gh2_file_type', true),
            'size' => get_post_meta($post->ID, '_gh2_file_size', true),
            'url' => $file_id ? wp_get_attachment_url($file_id) : get_post_meta($post->ID, '_gh2_external_url', true),
            'category' => $terms ? $terms[0]->name : null,
            'categorySlug' => $terms ? $terms[0]->slug : null,
            'location' => get_post_meta($post->ID, '_gh2_display_location', true),
            'badge' => get_post_meta($post->ID, '_gh2_badge_text', true),
            'badgeType' => get_post_meta($post->ID, '_gh2_badge_type', true),
            'downloads' => get_post_meta($post->ID, '_gh2_download_count', true) ?: 0,
            'date' => $post->post_date,
        );

        if ($detailed) {
            $resource['content'] = apply_filters('the_content', $post->post_content);
            $resource['excerpt'] = $post->post_excerpt;
            $resource['version'] = get_post_meta($post->ID, '_gh2_version', true);
            $resource['views'] = get_post_meta($post->ID, '_gh2_view_count', true) ?: 0;
        }

        return $resource;
    }
}

<?php
/**
 * Custom Post Type Registration
 */

if (!defined('ABSPATH')) {
    exit;
}

class GH2_Resources_CPT {

    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        // Register immediately if init already fired, otherwise hook to init
        if (did_action('init')) {
            $this->register_post_type();
            $this->register_taxonomy();
            $this->register_sector_taxonomy();
        } else {
            add_action('init', array($this, 'register_post_type'), 0);
            add_action('init', array($this, 'register_taxonomy'), 0);
            add_action('init', array($this, 'register_sector_taxonomy'), 0);
        }
    }

    public function register_post_type() {
        $labels = array(
            'name'                  => _x('Resources', 'Post Type General Name', 'gh2-resources'),
            'singular_name'         => _x('Resource', 'Post Type Singular Name', 'gh2-resources'),
            'menu_name'             => __('GH2 Resources', 'gh2-resources'),
            'name_admin_bar'        => __('Resource', 'gh2-resources'),
            'archives'              => __('Resource Archives', 'gh2-resources'),
            'attributes'            => __('Resource Attributes', 'gh2-resources'),
            'parent_item_colon'     => __('Parent Resource:', 'gh2-resources'),
            'all_items'             => __('All Resources', 'gh2-resources'),
            'add_new_item'          => __('Add New Resource', 'gh2-resources'),
            'add_new'               => __('Add New', 'gh2-resources'),
            'new_item'              => __('New Resource', 'gh2-resources'),
            'edit_item'             => __('Edit Resource', 'gh2-resources'),
            'update_item'           => __('Update Resource', 'gh2-resources'),
            'view_item'             => __('View Resource', 'gh2-resources'),
            'view_items'            => __('View Resources', 'gh2-resources'),
            'search_items'          => __('Search Resource', 'gh2-resources'),
            'not_found'             => __('Not found', 'gh2-resources'),
            'not_found_in_trash'    => __('Not found in Trash', 'gh2-resources'),
            'featured_image'        => __('Resource Thumbnail', 'gh2-resources'),
            'set_featured_image'    => __('Set thumbnail', 'gh2-resources'),
            'remove_featured_image' => __('Remove thumbnail', 'gh2-resources'),
            'use_featured_image'    => __('Use as thumbnail', 'gh2-resources'),
            'insert_into_item'      => __('Insert into resource', 'gh2-resources'),
            'uploaded_to_this_item' => __('Uploaded to this resource', 'gh2-resources'),
            'items_list'            => __('Resources list', 'gh2-resources'),
            'items_list_navigation' => __('Resources list navigation', 'gh2-resources'),
            'filter_items_list'     => __('Filter resources list', 'gh2-resources'),
        );

        $args = array(
            'label'                 => __('Resource', 'gh2-resources'),
            'description'           => __('GH2 Kenya Resource Documents', 'gh2-resources'),
            'labels'                => $labels,
            'supports'              => array('title', 'editor', 'thumbnail', 'excerpt', 'revisions'),
            'taxonomies'            => array('gh2_resource_cat', 'gh2_resource_tag'),
            'hierarchical'          => false,
            'public'                => true,
            'show_ui'               => true,
            'show_in_menu'          => true,
            'menu_position'         => 25,
            'menu_icon'             => 'dashicons-media-document',
            'show_in_admin_bar'     => true,
            'show_in_nav_menus'     => true,
            'can_export'            => true,
            'has_archive'           => 'resources',
            'exclude_from_search'   => false,
            'publicly_queryable'    => true,
            'capability_type'       => 'post',
            'show_in_rest'          => true,
            'rest_base'             => 'gh2-resources',
        );

        register_post_type('gh2_resource', $args);
    }

    public function register_taxonomy() {
        // Category Taxonomy
        $cat_labels = array(
            'name'              => _x('Resource Categories', 'taxonomy general name', 'gh2-resources'),
            'singular_name'     => _x('Category', 'taxonomy singular name', 'gh2-resources'),
            'search_items'      => __('Search Categories', 'gh2-resources'),
            'all_items'         => __('All Categories', 'gh2-resources'),
            'parent_item'       => __('Parent Category', 'gh2-resources'),
            'parent_item_colon' => __('Parent Category:', 'gh2-resources'),
            'edit_item'         => __('Edit Category', 'gh2-resources'),
            'update_item'       => __('Update Category', 'gh2-resources'),
            'add_new_item'      => __('Add New Category', 'gh2-resources'),
            'new_item_name'     => __('New Category Name', 'gh2-resources'),
            'menu_name'         => __('Categories', 'gh2-resources'),
        );

        register_taxonomy('gh2_resource_cat', array('gh2_resource'), array(
            'hierarchical'      => true,
            'labels'            => $cat_labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => array('slug' => 'resource-category'),
            'show_in_rest'      => true,
        ));

        // Tag Taxonomy
        $tag_labels = array(
            'name'                       => _x('Resource Tags', 'taxonomy general name', 'gh2-resources'),
            'singular_name'              => _x('Tag', 'taxonomy singular name', 'gh2-resources'),
            'search_items'               => __('Search Tags', 'gh2-resources'),
            'popular_items'              => __('Popular Tags', 'gh2-resources'),
            'all_items'                  => __('All Tags', 'gh2-resources'),
            'edit_item'                  => __('Edit Tag', 'gh2-resources'),
            'update_item'                => __('Update Tag', 'gh2-resources'),
            'add_new_item'               => __('Add New Tag', 'gh2-resources'),
            'new_item_name'              => __('New Tag Name', 'gh2-resources'),
            'separate_items_with_commas' => __('Separate tags with commas', 'gh2-resources'),
            'add_or_remove_items'        => __('Add or remove tags', 'gh2-resources'),
            'choose_from_most_used'      => __('Choose from the most used tags', 'gh2-resources'),
            'menu_name'                  => __('Tags', 'gh2-resources'),
        );

        register_taxonomy('gh2_resource_tag', array('gh2_resource'), array(
            'hierarchical'      => false,
            'labels'            => $tag_labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => array('slug' => 'resource-tag'),
            'show_in_rest'      => true,
        ));
        // Industries Taxonomy
        $industry_labels = array(
            'name'              => _x('Industries', 'taxonomy general name', 'gh2-resources'),
            'singular_name'     => _x('Industry', 'taxonomy singular name', 'gh2-resources'),
            'search_items'      => __('Search Industries', 'gh2-resources'),
            'all_items'         => __('All Industries', 'gh2-resources'),
            'edit_item'         => __('Edit Industry', 'gh2-resources'),
            'update_item'       => __('Update Industry', 'gh2-resources'),
            'add_new_item'      => __('Add New Industry', 'gh2-resources'),
            'new_item_name'     => __('New Industry Name', 'gh2-resources'),
            'menu_name'         => __('Industries', 'gh2-resources'),
        );
        
        register_taxonomy('gh2_industry', array('gh2_resource'), array(
            'hierarchical'      => false,
            'labels'            => $industry_labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => array('slug' => 'resource-industry'),
            'show_in_rest'      => true,
        ));
    }

    /**
     * Dedicated Sector Taxonomy
     */
   public function register_sector_taxonomy() {
        $sector_labels = array(
            'name'              => _x('Sectors', 'taxonomy general name', 'gh2-resources'),
            'singular_name'     => _x('Sector', 'taxonomy singular name', 'gh2-resources'),
            'search_items'      => __('Search Sectors', 'gh2-resources'),
            'all_items'         => __('All Sectors', 'gh2-resources'),
            'parent_item'       => __('Parent Sector', 'gh2-resources'),
            'parent_item_colon' => __('Parent Sector:', 'gh2-resources'),
            'edit_item'         => __('Edit Sector', 'gh2-resources'),
            'update_item'       => __('Update Sector', 'gh2-resources'),
            'add_new_item'      => __('Add New Sector', 'gh2-resources'),
            'new_item_name'     => __('New Sector Name', 'gh2-resources'),
            'menu_name'         => __('Sectors', 'gh2-resources'),
        );

        register_taxonomy('gh2_sector', array('gh2_resource'), array(
            'hierarchical'      => true,
            'labels'            => $sector_labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => array('slug' => 'sector'),
            'show_in_rest'      => true,
        ));
    }
    
}

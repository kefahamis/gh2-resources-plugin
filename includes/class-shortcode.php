<?php
/**
 * Shortcode Handler - Simplified and Fixed
 */

if (!defined('ABSPATH')) {
    exit;
}

class GH2_Resources_Shortcode {

    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_shortcode('gh2_resources', array($this, 'render_shortcode'));
    }

    public function render_shortcode($atts) {
        $atts = shortcode_atts(array(
            'category' => '',
            'limit' => -1,
        ), $atts, 'gh2_resources');

        // Get data
        $resources_data = $this->get_resources_data($atts);

        // Build inline script data
        $js_data = array(
            'ajax_url'   => admin_url('admin-ajax.php'),
            'nonce'      => wp_create_nonce('gh2_frontend_nonce'),
            'resources'  => $resources_data['main_resources'],
            'forms'      => $resources_data['forms'],
            'portals'    => $resources_data['portals'],
            'categories' => $resources_data['categories'],
            'industries' => $resources_data['industries'],   // ← new
            'settings'   => array('itemsPerPage' => 6),
        );

        // Start output
        ob_start();
        ?>
        <div id="gh2-resources-app" class="gh2-wrapper">
            <div class="gh2-container">
                
                <!-- Header Section -->
                <div class="gh2-header">
                    <h2>Resources & Documentation</h2>
                    <p>Access essential licensing guides, technical studies, and regulatory frameworks for Kenya's Green Hydrogen ecosystem.</p>
                </div>

                <div class="gh2-layout">
                    
                    <!-- Main Content (Left) -->
                    <div class="gh2-main">
                        
                        <!-- Search Bar -->
                        <div class="gh2-search-container">
                            <i class="gh2-icon-search"></i>
                            <input type="text" id="gh2-search-input" placeholder="Search by title, category, file type, or description..." />
                        </div>

                        <!-- View Controls -->
                        <div class="gh2-view-controls">
                            <button class="gh2-view-btn active" data-view="list" title="List View">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="3" y1="6" x2="21" y2="6"></line>
                                    <line x1="3" y1="12" x2="21" y2="12"></line>
                                    <line x1="3" y1="18" x2="21" y2="18"></line>
                                </svg>
                            </button>
                            <button class="gh2-view-btn" data-view="grid" title="Grid View">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="3" width="7" height="7"></rect>
                                    <rect x="14" y="3" width="7" height="7"></rect>
                                    <rect x="3" y="14" width="7" height="7"></rect>
                                    <rect x="14" y="14" width="7" height="7"></rect>
                                </svg>
                            </button>
                            
                            <div class="gh2-sort-control">
                                <select id="gh2-sort-select">
                                    <option value="default">Default Order</option>
                                    <option value="title">Title A-Z</option>
                                    <option value="title-desc">Title Z-A</option>
                                    <option value="date">Newest First</option>
                                    <option value="downloads">Most Downloaded</option>
                                </select>
                            </div>
                        </div>

                        <!-- Resources Grid -->
                        <div id="gh2-resources-grid" class="gh2-grid gh2-view-list">
                            <!-- Content injected via JS -->
                        </div>

                        <!-- Pagination -->
                        <div id="gh2-pagination" class="gh2-pagination"></div>

                        <!-- Forms & Links Section -->
                        <div class="gh2-bottom-sections">
                            
                            <!-- Application Forms -->
                            <div class="gh2-card gh2-forms-card">
                                <h3>
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <polyline points="14 2 14 8 20 8"></polyline>
                                    </svg>
                                    Application Forms
                                </h3>
                                <ul class="gh2-list" id="gh2-forms-list">
                                    <!-- Forms injected via JS -->
                                </ul>
                            </div>

                            <!-- External Portals -->
                            <div class="gh2-card gh2-portals-card">
                                <h3>
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                                        <polyline points="15 3 21 3 21 9"></polyline>
                                        <line x1="10" y1="14" x2="21" y2="3"></line>
                                    </svg>
                                    Official Portals
                                </h3>
                                <ul class="gh2-link-list" id="gh2-portals-list">
                                    <!-- Portals injected via JS -->
                                </ul>
                            </div>
                        </div>

                    </div>

                    <!-- Sidebar Filters (Right) -->
                    <div class="gh2-sidebar">
                        <div class="gh2-sidebar-inner">
                            <div class="gh2-filter-header">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                                </svg>
                                <span>Filter Resources</span>
                            </div>
                            
                            <div class="gh2-filters" id="gh2-filter-buttons">
                                <button class="gh2-filter-btn active" data-filter="all" data-filter-type="category">All Resources</button>
                                <!-- Dynamic category buttons added via JS -->
                            </div>

                            <div class="gh2-help-box">
                                <h4>Need Assistance?</h4>
                                <p>Contact the GH2 Secretariat for specific licensing queries.</p>
                                <a href="#contact" class="gh2-contact-link">Contact Support &rarr;</a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Inline data for JavaScript -->
        <script type="text/javascript">
            window.gh2Data = <?php echo json_encode($js_data); ?>;
        </script>
        <?php
        return ob_get_clean();
    }

    private function get_resources_data($atts) {
        $main_resources = array();
        $forms = array();
        $portals = array();
        $categories = array();

        // Get categories
        $terms = get_terms(array('taxonomy' => 'gh2_resource_cat', 'hide_empty' => false));
        if (!is_wp_error($terms) && !empty($terms)) {
            foreach ($terms as $term) {
                if (is_object($term)) {
                    $categories[] = array('id' => $term->slug, 'name' => $term->name);
                }
            }
        }
        
        // Get industries
        $industries = array();
        $industry_terms = get_terms(array('taxonomy' => 'gh2_industry', 'hide_empty' => false));
        if (!is_wp_error($industry_terms) && !empty($industry_terms)) {
            foreach ($industry_terms as $term) {
                if (is_object($term)) {
                    $industries[] = array('id' => $term->slug, 'name' => $term->name);
                }
            }
        }

        // Query resources
        $args = array(
            'post_type' => 'gh2_resource',
            'posts_per_page' => intval($atts['limit']),
            'post_status' => 'publish',
            'orderby' => 'menu_order',
            'order' => 'ASC',
        );

        $query = new WP_Query($args);

        while ($query->have_posts()) {
            $query->the_post();
            $post_id = get_the_ID();
            $location = get_post_meta($post_id, '_gh2_display_location', true);
            if (empty($location)) $location = 'main_grid';
            
            $resource_terms = get_the_terms($post_id, 'gh2_resource_cat');
            $cat_name = '';
            $cat_slug = '';
            
            if (!is_wp_error($resource_terms) && !empty($resource_terms) && isset($resource_terms[0])) {
                $cat_name = $resource_terms[0]->name;
                $cat_slug = $resource_terms[0]->slug;
            }

            // Get cover thumbnail (featured image, fallback to none)
            $thumbnail_url = '';
            if ( has_post_thumbnail( $post_id ) ) {
                $thumbnail_url = get_the_post_thumbnail_url( $post_id, 'medium' );
            }
            
            // Trim excerpt to ~160 chars for a clean executive summary
            $raw_excerpt = get_the_excerpt();
            $short_excerpt = $raw_excerpt ? wp_trim_words( $raw_excerpt, 22, '…' ) : '';
            
            // Get industry terms for this post
            $industry_terms_post = get_the_terms($post_id, 'gh2_industry');
            $industry_name = '';
            $industry_slug = '';
            if (!is_wp_error($industry_terms_post) && !empty($industry_terms_post)) {
                $industry_name = $industry_terms_post[0]->name;
                $industry_slug = $industry_terms_post[0]->slug;
            }
            
            $resource = array(
                'id'           => $post_id,
                'title'        => get_the_title(),
                'excerpt'      => $short_excerpt,
                'thumbnail'    => $thumbnail_url,
                'type'         => get_post_meta($post_id, '_gh2_file_type', true) ?: 'PDF',
                'size'         => get_post_meta($post_id, '_gh2_file_size', true) ?: '',
                'url'          => $this->get_resource_url($post_id),
                'badge'        => get_post_meta($post_id, '_gh2_badge_text', true),
                'badgeType'    => get_post_meta($post_id, '_gh2_badge_type', true),
                'deadline'     => get_post_meta($post_id, '_gh2_deadline', true),
                'category'     => $cat_name,
                'categorySlug' => $cat_slug,
                'industry'     => $industry_name,      // ← new
                'industrySlug' => $industry_slug,      // ← new
            );

            if ($location === 'forms_card') {
                $forms[] = $resource;
            } elseif ($location === 'portals_card') {
                $portals[] = $resource;
            } else {
                $cat_key = !empty($cat_slug) ? $cat_slug : 'uncategorized';
                if (!isset($main_resources[$cat_key])) {
                    $main_resources[$cat_key] = array(
                        'id' => $cat_key,
                        'title' => !empty($cat_name) ? $cat_name : 'Uncategorized',
                        'items' => array()
                    );
                }
                $main_resources[$cat_key]['items'][] = $resource;
            }
        }

        wp_reset_postdata();

        return array(
            'main_resources' => array_values($main_resources),
            'forms'          => $forms,
            'portals'        => $portals,
            'categories'     => $categories,
            'industries'     => $industries,       
        );
    }

    private function get_resource_url($post_id) {
        $external_url = get_post_meta($post_id, '_gh2_external_url', true);
        if (!empty($external_url)) {
            return $external_url;
        }

        $file_id = get_post_meta($post_id, '_gh2_file_id', true);
        if ($file_id) {
            return wp_get_attachment_url($file_id);
        }

        return '#';
    }
}

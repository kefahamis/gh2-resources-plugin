<?php
/**
 * Dashboard Widget for Resource Statistics
 */

if (!defined('ABSPATH')) {
    exit;
}

class GH2_Resources_Dashboard_Widget {

    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action('wp_dashboard_setup', array($this, 'add_dashboard_widget'));
    }

    public function add_dashboard_widget() {
        wp_add_dashboard_widget(
            'gh2_resources_dashboard',
            __('GH2 Resources Overview', 'gh2-resources'),
            array($this, 'render_widget')
        );
    }

    public function render_widget() {
        $total = wp_count_posts('gh2_resource');
        $published = $total->publish ?? 0;
        $drafts = $total->draft ?? 0;

        // Get total downloads
        global $wpdb;
        $total_downloads = $wpdb->get_var(
            "SELECT SUM(meta_value) FROM {$wpdb->postmeta} WHERE meta_key = '_gh2_download_count'"
        ) ?: 0;

        // Get top 5 downloads
        $top_resources = get_posts(array(
            'post_type' => 'gh2_resource',
            'posts_per_page' => 5,
            'meta_key' => '_gh2_download_count',
            'orderby' => 'meta_value_num',
            'order' => 'DESC',
        ));

        // Get recent resources
        $recent = get_posts(array(
            'post_type' => 'gh2_resource',
            'posts_per_page' => 5,
            'orderby' => 'date',
            'order' => 'DESC',
        ));
        ?>
        <div class="gh2-dashboard-widget">
            <div class="gh2-widget-stats">
                <div class="gh2-widget-stat">
                    <span class="gh2-stat-number"><?php echo esc_html($published); ?></span>
                    <span class="gh2-stat-label"><?php _e('Published', 'gh2-resources'); ?></span>
                </div>
                <div class="gh2-widget-stat">
                    <span class="gh2-stat-number"><?php echo esc_html($drafts); ?></span>
                    <span class="gh2-stat-label"><?php _e('Drafts', 'gh2-resources'); ?></span>
                </div>
                <div class="gh2-widget-stat">
                    <span class="gh2-stat-number"><?php echo number_format($total_downloads); ?></span>
                    <span class="gh2-stat-label"><?php _e('Downloads', 'gh2-resources'); ?></span>
                </div>
            </div>

            <?php if (!empty($top_resources)): ?>
            <h4><?php _e('Top Downloads', 'gh2-resources'); ?></h4>
            <ul class="gh2-widget-list">
                <?php foreach ($top_resources as $resource): 
                    $count = get_post_meta($resource->ID, '_gh2_download_count', true) ?: 0;
                ?>
                <li>
                    <a href="<?php echo get_edit_post_link($resource->ID); ?>">
                        <?php echo esc_html($resource->post_title); ?>
                    </a>
                    <span class="gh2-count"><?php echo number_format($count); ?></span>
                </li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>

            <?php if (!empty($recent)): ?>
            <h4><?php _e('Recently Added', 'gh2-resources'); ?></h4>
            <ul class="gh2-widget-list">
                <?php foreach ($recent as $resource): ?>
                <li>
                    <a href="<?php echo get_edit_post_link($resource->ID); ?>">
                        <?php echo esc_html($resource->post_title); ?>
                    </a>
                    <span class="gh2-date"><?php echo get_the_date('M j', $resource->ID); ?></span>
                </li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>

            <p class="gh2-widget-actions">
                <a href="<?php echo admin_url('edit.php?post_type=gh2_resource'); ?>" class="button">
                    <?php _e('View All', 'gh2-resources'); ?>
                </a>
                <a href="<?php echo admin_url('post-new.php?post_type=gh2_resource'); ?>" class="button button-primary">
                    <?php _e('Add New', 'gh2-resources'); ?>
                </a>
            </p>
        </div>

        <style>
        .gh2-widget-stats { display: flex; gap: 15px; margin-bottom: 15px; }
        .gh2-widget-stat { text-align: center; flex: 1; padding: 10px; background: #f0f0f1; border-radius: 4px; }
        .gh2-stat-number { display: block; font-size: 24px; font-weight: 600; color: #1d2327; }
        .gh2-stat-label { font-size: 11px; color: #646970; text-transform: uppercase; }
        .gh2-widget-list { margin: 0 0 15px; padding: 0; list-style: none; }
        .gh2-widget-list li { display: flex; justify-content: space-between; padding: 5px 0; border-bottom: 1px solid #f0f0f1; }
        .gh2-widget-list li:last-child { border: none; }
        .gh2-count, .gh2-date { color: #646970; font-size: 12px; }
        .gh2-widget-actions { margin-top: 15px; display: flex; gap: 10px; }
        </style>
        <?php
    }
}

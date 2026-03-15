<?php
/**
 * Resources Template - Frontend HTML
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<div id="gh2-resources-app" class="gh2-wrapper">
    <div class="gh2-container">
        
        <!-- Header Section -->
        <div class="gh2-header">
            <h2><?php _e('Resources & Documentation', 'gh2-resources'); ?></h2>
            <p><?php _e('Access essential licensing guides, technical studies, and regulatory frameworks for Kenya\'s Green Hydrogen ecosystem.', 'gh2-resources'); ?></p>
        </div>

        <div class="gh2-layout">
            
            <!-- Main Content (Left) -->
            <div class="gh2-main">
                
                <!-- Search Bar -->
                <div class="gh2-search-container">
                    <i class="gh2-icon-search"></i>
                    <input type="text" id="gh2-search-input" placeholder="<?php esc_attr_e('Search documents, guidelines, or forms...', 'gh2-resources'); ?>" />
                </div>

                <!-- View Toggle -->
                <div class="gh2-view-controls">
                    <button class="gh2-view-btn active" data-view="list" title="<?php esc_attr_e('List View', 'gh2-resources'); ?>">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </button>
                    <button class="gh2-view-btn" data-view="grid" title="<?php esc_attr_e('Grid View', 'gh2-resources'); ?>">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="7" height="7"></rect>
                            <rect x="14" y="3" width="7" height="7"></rect>
                            <rect x="3" y="14" width="7" height="7"></rect>
                            <rect x="14" y="14" width="7" height="7"></rect>
                        </svg>
                    </button>
                    
                    <div class="gh2-sort-control">
                        <select id="gh2-sort-select">
                            <option value="default"><?php _e('Default Order', 'gh2-resources'); ?></option>
                            <option value="title"><?php _e('Title A-Z', 'gh2-resources'); ?></option>
                            <option value="title-desc"><?php _e('Title Z-A', 'gh2-resources'); ?></option>
                            <option value="date"><?php _e('Newest First', 'gh2-resources'); ?></option>
                            <option value="downloads"><?php _e('Most Downloaded', 'gh2-resources'); ?></option>
                        </select>
                    </div>
                </div>

                <!-- Resources Grid -->
                <div id="gh2-resources-grid" class="gh2-grid gh2-view-list">
                    <!-- Content injected via JS -->
                </div>

                <!-- Pagination -->
                <div id="gh2-pagination" class="gh2-pagination">
                    <!-- Pagination controls injected via JS -->
                </div>

                <!-- Forms & Links Section -->
                <div class="gh2-bottom-sections">
                    
                    <!-- Application Forms -->
                    <div class="gh2-card gh2-forms-card">
                        <h3>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                                <polyline points="10 9 9 9 8 9"></polyline>
                            </svg>
                            <?php _e('Application Forms', 'gh2-resources'); ?>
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
                            <?php _e('Official Portals', 'gh2-resources'); ?>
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
                        <span><?php _e('Filter Resources', 'gh2-resources'); ?></span>
                    </div>
                    
                    <div class="gh2-filters" id="gh2-filter-buttons">
                        <button class="gh2-filter-btn active" data-filter="all"><?php _e('All Resources', 'gh2-resources'); ?></button>
                        <!-- Dynamic category buttons injected via JS -->
                    </div>

                    <div class="gh2-help-box">
                        <h4><?php _e('Need Assistance?', 'gh2-resources'); ?></h4>
                        <p><?php _e('Contact the GH2 Secretariat for specific licensing queries.', 'gh2-resources'); ?></p>
                        <a href="#contact" class="gh2-contact-link"><?php _e('Contact Support', 'gh2-resources'); ?> &rarr;</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

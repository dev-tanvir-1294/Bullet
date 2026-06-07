<?php
/**
 * Core class for Multi-Step Form Builder
 */

class MSFB_Core {
    
    public function __construct() {
        add_action('init', array($this, 'register_post_type'));
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_assets'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
    }
    
    /**
     * Register custom post type for forms
     */
    public function register_post_type() {
        $labels = array(
            'name'                  => _x('Forms', 'Post Type General Name', 'msfb'),
            'singular_name'         => _x('Form', 'Post Type Singular Name', 'msfb'),
            'menu_name'             => __('Multi-Step Forms', 'msfb'),
            'name_admin_bar'        => __('Form', 'msfb'),
            'archives'              => __('Form Archives', 'msfb'),
            'attributes'            => __('Form Attributes', 'msfb'),
            'parent_item_colon'     => __('Parent Form:', 'msfb'),
            'all_items'             => __('All Forms', 'msfb'),
            'add_new_item'          => __('Add New Form', 'msfb'),
            'add_new'               => __('Add New', 'msfb'),
            'new_item'              => __('New Form', 'msfb'),
            'edit_item'             => __('Edit Form', 'msfb'),
            'update_item'           => __('Update Form', 'msfb'),
            'view_item'             => __('View Form', 'msfb'),
            'view_items'            => __('View Forms', 'msfb'),
            'search_items'          => __('Search Form', 'msfb'),
            'not_found'             => __('Not found', 'msfb'),
            'not_found_in_trash'    => __('Not found in Trash', 'msfb'),
        );
        
        $args = array(
            'label'                 => __('Forms', 'msfb'),
            'description'           => __('Multi-Step Forms', 'msfb'),
            'labels'                => $labels,
            'supports'              => array('title', 'editor'),
            'hierarchical'          => false,
            'public'                => false,
            'show_ui'               => true,
            'show_in_menu'          => true,
            'menu_position'         => 20,
            'menu_icon'             => 'dashicons-list-view',
            'show_in_admin_bar'     => true,
            'show_in_nav_menus'     => false,
            'can_export'            => true,
            'has_archive'           => false,
            'exclude_from_search'   => true,
            'publicly_queryable'    => false,
            'rewrite'               => false,
            'capability_type'       => 'post',
        );
        
        register_post_type('msfb_form', $args);
    }
    
    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_submenu_page(
            'edit.php?post_type=msfb_form',
            __('Form Submissions', 'msfb'),
            __('Submissions', 'msfb'),
            'manage_options',
            'msfb-submissions',
            array($this, 'submissions_page')
        );
    }
    
    /**
     * Submissions page callback
     */
    public function submissions_page() {
        include MSFB_PLUGIN_DIR . 'templates/submissions-page.php';
    }
    
    /**
     * Enqueue frontend assets
     */
    public function enqueue_frontend_assets() {
        wp_enqueue_style('msfb-frontend-style', MSFB_PLUGIN_URL . 'assets/css/frontend.css', array(), MSFB_VERSION);
        wp_enqueue_script('msfb-frontend-script', MSFB_PLUGIN_URL . 'assets/js/frontend.js', array('jquery'), MSFB_VERSION, true);
        wp_localize_script('msfb-frontend-script', 'msfb_vars', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('msfb_nonce'),
        ));
    }
    
    /**
     * Enqueue admin assets
     */
    public function enqueue_admin_assets($hook) {
        // Only load on our plugin pages
        $current_screen = get_current_screen();
        if (!$current_screen || ($current_screen->post_type !== 'msfb_form' && strpos($hook, 'msfb-submissions') === false)) {
            return;
        }
        
        wp_enqueue_style('msfb-admin-style', MSFB_PLUGIN_URL . 'assets/css/admin.css', array(), MSFB_VERSION);
        wp_enqueue_script('msfb-admin-script', MSFB_PLUGIN_URL . 'assets/js/admin.js', array('jquery'), MSFB_VERSION, true);
        wp_localize_script('msfb-admin-script', 'msfb_admin', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('msfb_admin_nonce'),
        ));
    }
}

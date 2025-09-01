<?php
/**
 * CTF Admin Main Class
 */

if (!defined('ABSPATH')) {
    exit;
}

class CTF_Admin {
    
    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'admin_init'));
    }
    
    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        // Main menu
        add_menu_page(
            __('CTF Challenges', 'ctf-challenges'),
            __('CTF Challenges', 'ctf-challenges'),
            'manage_options',
            'ctf-challenges',
            array($this, 'dashboard_page'),
            'dashicons-flag',
            30
        );
        
        // Submenus
        add_submenu_page(
            'ctf-challenges',
            __('Dashboard', 'ctf-challenges'),
            __('Dashboard', 'ctf-challenges'),
            'manage_options',
            'ctf-challenges',
            array($this, 'dashboard_page')
        );
        
        add_submenu_page(
            'ctf-challenges',
            __('Categories', 'ctf-challenges'),
            __('Categories', 'ctf-challenges'),
            'manage_options',
            'ctf-categories',
            array($this, 'categories_page')
        );
        
        add_submenu_page(
            'ctf-challenges',
            __('Challenges', 'ctf-challenges'),
            __('Challenges', 'ctf-challenges'),
            'manage_options',
            'ctf-challenges-manage',
            array($this, 'challenges_page')
        );
        
        add_submenu_page(
            'ctf-challenges',
            __('User Progress', 'ctf-challenges'),
            __('User Progress', 'ctf-challenges'),
            'manage_options',
            'ctf-user-progress',
            array($this, 'user_progress_page')
        );
        
        add_submenu_page(
            'ctf-challenges',
            __('Settings', 'ctf-challenges'),
            __('Settings', 'ctf-challenges'),
            'manage_options',
            'ctf-settings',
            array($this, 'settings_page')
        );
        
        add_submenu_page(
            'ctf-challenges',
            __('Documentation', 'ctf-challenges'),
            __('Documentation', 'ctf-challenges'),
            'manage_options',
            'ctf-documentation',
            array($this, 'documentation_page')
        );
    }
    
    /**
     * Admin init
     */
    public function admin_init() {
        // Register settings
        register_setting('ctf_challenges_settings', 'ctf_challenges_settings', array($this, 'sanitize_settings'));
        
        // Add settings sections and fields
        add_settings_section(
            'ctf_general_settings',
            __('General Settings', 'ctf-challenges'),
            array($this, 'general_settings_callback'),
            'ctf_challenges_settings'
        );
        
        add_settings_field(
            'points_enabled',
            __('Enable Points System', 'ctf-challenges'),
            array($this, 'points_enabled_callback'),
            'ctf_challenges_settings',
            'ctf_general_settings'
        );
        
        add_settings_field(
            'leaderboard_enabled',
            __('Enable Leaderboard', 'ctf-challenges'),
            array($this, 'leaderboard_enabled_callback'),
            'ctf_challenges_settings',
            'ctf_general_settings'
        );
        
        add_settings_field(
            'file_uploads_enabled',
            __('Enable File Uploads', 'ctf-challenges'),
            array($this, 'file_uploads_enabled_callback'),
            'ctf_challenges_settings',
            'ctf_general_settings'
        );
    }
    
    /**
     * Dashboard page
     */
    public function dashboard_page() {
        global $wpdb;
        
        // Get statistics
        $table_categories = $wpdb->prefix . 'ctf_categories';
        $table_challenges = $wpdb->prefix . 'ctf_challenges';
        $table_progress = $wpdb->prefix . 'ctf_user_progress';
        
        $total_categories = $wpdb->get_var("SELECT COUNT(*) FROM $table_categories");
        $total_challenges = $wpdb->get_var("SELECT COUNT(*) FROM $table_challenges WHERE status = 'active'");
        $total_completed = $wpdb->get_var("SELECT COUNT(*) FROM $table_progress");
        $active_users = $wpdb->get_var("SELECT COUNT(DISTINCT user_id) FROM $table_progress");
        
        // Get recent activity
        $recent_completions = $wpdb->get_results("
            SELECT 
                p.completed_at,
                u.display_name,
                c.title as challenge_title,
                cat.name as category_name,
                p.points_earned
            FROM $table_progress p
            LEFT JOIN {$wpdb->users} u ON p.user_id = u.ID
            LEFT JOIN $table_challenges c ON p.challenge_id = c.id
            LEFT JOIN $table_categories cat ON c.category_id = cat.id
            ORDER BY p.completed_at DESC
            LIMIT 10
        ");
        
        include CTF_CHALLENGES_PLUGIN_PATH . 'admin/views/dashboard.php';
    }
    
    /**
     * Categories page
     */
    public function categories_page() {
        include CTF_CHALLENGES_PLUGIN_PATH . 'admin/views/categories.php';
    }
    
    /**
     * Challenges page
     */
    public function challenges_page() {
        include CTF_CHALLENGES_PLUGIN_PATH . 'admin/views/challenges.php';
    }
    
    /**
     * User progress page
     */
    public function user_progress_page() {
        include CTF_CHALLENGES_PLUGIN_PATH . 'admin/views/user-progress.php';
    }
    
    /**
     * Settings page
     */
    public function settings_page() {
        include CTF_CHALLENGES_PLUGIN_PATH . 'admin/views/settings.php';
    }
    
    /**
     * Documentation page
     */
    public function documentation_page() {
        include CTF_CHALLENGES_PLUGIN_PATH . 'admin/views/documentation.php';
    }
    
    /**
     * Settings callbacks
     */
    public function general_settings_callback() {
        echo '<p>' . __('Configure general settings for CTF Challenges Pro.', 'ctf-challenges') . '</p>';
    }
    
    public function points_enabled_callback() {
        $options = get_option('ctf_challenges_settings');
        $checked = isset($options['points_enabled']) && $options['points_enabled'] ? 'checked="checked"' : '';
        echo '<input type="checkbox" name="ctf_challenges_settings[points_enabled]" value="1" ' . $checked . ' />';
        echo '<label>' . __('Enable points/XP system for challenges', 'ctf-challenges') . '</label>';
    }
    
    public function leaderboard_enabled_callback() {
        $options = get_option('ctf_challenges_settings');
        $checked = isset($options['leaderboard_enabled']) && $options['leaderboard_enabled'] ? 'checked="checked"' : '';
        echo '<input type="checkbox" name="ctf_challenges_settings[leaderboard_enabled]" value="1" ' . $checked . ' />';
        echo '<label>' . __('Enable public leaderboard', 'ctf-challenges') . '</label>';
    }
    
    public function file_uploads_enabled_callback() {
        $options = get_option('ctf_challenges_settings');
        $checked = isset($options['file_uploads_enabled']) && $options['file_uploads_enabled'] ? 'checked="checked"' : '';
        echo '<input type="checkbox" name="ctf_challenges_settings[file_uploads_enabled]" value="1" ' . $checked . ' />';
        echo '<label>' . __('Enable file uploads for challenges', 'ctf-challenges') . '</label>';
    }
    
    /**
     * Sanitize settings
     */
    public function sanitize_settings($input) {
        $sanitized = array();
        
        $sanitized['points_enabled'] = isset($input['points_enabled']) ? 1 : 0;
        $sanitized['leaderboard_enabled'] = isset($input['leaderboard_enabled']) ? 1 : 0;
        $sanitized['file_uploads_enabled'] = isset($input['file_uploads_enabled']) ? 1 : 0;
        
        return $sanitized;
    }
}

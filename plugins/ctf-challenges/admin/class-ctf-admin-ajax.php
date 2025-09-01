<?php
/**
 * CTF Admin AJAX Handler
 */

if (!defined('ABSPATH')) {
    exit;
}

class CTF_Admin_Ajax {
    
    public function __construct() {
        add_action('wp_ajax_ctf_update_category_order', array($this, 'update_category_order'));
        add_action('wp_ajax_ctf_delete_challenge_file', array($this, 'delete_challenge_file'));
        add_action('wp_ajax_ctf_get_challenge_data', array($this, 'get_challenge_data'));
        add_action('wp_ajax_ctf_export_data', array($this, 'export_data'));
    }
    
    /**
     * Update category order
     */
    public function update_category_order() {
        // Check permissions
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Permission denied', 'ctf-challenges')));
        }
        
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'ctf_admin_nonce')) {
            wp_send_json_error(array('message' => __('Security check failed', 'ctf-challenges')));
        }
        
        $category_order = $_POST['category_order'];
        
        if (!is_array($category_order)) {
            wp_send_json_error(array('message' => __('Invalid data', 'ctf-challenges')));
        }
        
        global $wpdb;
        $table_categories = $wpdb->prefix . 'ctf_categories';
        
        foreach ($category_order as $order => $category_id) {
            $wpdb->update(
                $table_categories,
                array('display_order' => $order + 1),
                array('id' => intval($category_id))
            );
        }
        
        wp_send_json_success(array('message' => __('Category order updated', 'ctf-challenges')));
    }
    
    /**
     * Delete challenge file
     */
    public function delete_challenge_file() {
        // Check permissions
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Permission denied', 'ctf-challenges')));
        }
        
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'ctf_admin_nonce')) {
            wp_send_json_error(array('message' => __('Security check failed', 'ctf-challenges')));
        }
        
        $file_id = intval($_POST['file_id']);
        
        $result = CTF_File_Handler::delete_challenge_file($file_id);
        
        if ($result['success']) {
            wp_send_json_success($result);
        } else {
            wp_send_json_error($result);
        }
    }
    
    /**
     * Get challenge data for editing
     */
    public function get_challenge_data() {
        // Check permissions
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Permission denied', 'ctf-challenges')));
        }
        
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'ctf_admin_nonce')) {
            wp_send_json_error(array('message' => __('Security check failed', 'ctf-challenges')));
        }
        
        $challenge_id = intval($_POST['challenge_id']);
        
        $challenge = CTF_Database::get_challenge($challenge_id);
        
        if (!$challenge) {
            wp_send_json_error(array('message' => __('Challenge not found', 'ctf-challenges')));
        }
        
        $files = CTF_Database::get_challenge_files($challenge_id);
        
        wp_send_json_success(array(
            'challenge' => $challenge,
            'files' => $files
        ));
    }
    
    /**
     * Export data
     */
    public function export_data() {
        // Check permissions
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Permission denied', 'ctf-challenges')));
        }
        
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'ctf_admin_nonce')) {
            wp_send_json_error(array('message' => __('Security check failed', 'ctf-challenges')));
        }
        
        $export_type = sanitize_text_field($_POST['export_type']);
        
        switch ($export_type) {
            case 'categories':
                $data = $this->export_categories();
                break;
            case 'challenges':
                $data = $this->export_challenges();
                break;
            case 'progress':
                $data = $this->export_user_progress();
                break;
            case 'all':
                $data = $this->export_all_data();
                break;
            default:
                wp_send_json_error(array('message' => __('Invalid export type', 'ctf-challenges')));
        }
        
        wp_send_json_success(array(
            'data' => $data,
            'filename' => 'ctf-export-' . $export_type . '-' . date('Y-m-d-H-i-s') . '.json'
        ));
    }
    
    /**
     * Export categories
     */
    private function export_categories() {
        return CTF_Database::get_categories();
    }
    
    /**
     * Export challenges
     */
    private function export_challenges() {
        global $wpdb;
        
        $table_challenges = $wpdb->prefix . 'ctf_challenges';
        $table_categories = $wpdb->prefix . 'ctf_categories';
        
        return $wpdb->get_results("
            SELECT c.*, cat.name as category_name
            FROM $table_challenges c
            LEFT JOIN $table_categories cat ON c.category_id = cat.id
            ORDER BY c.created_at ASC
        ");
    }
    
    /**
     * Export user progress
     */
    private function export_user_progress() {
        global $wpdb;
        
        $table_progress = $wpdb->prefix . 'ctf_user_progress';
        $table_challenges = $wpdb->prefix . 'ctf_challenges';
        $table_categories = $wpdb->prefix . 'ctf_categories';
        
        return $wpdb->get_results("
            SELECT 
                p.*,
                u.user_login,
                u.display_name,
                c.title as challenge_title,
                cat.name as category_name
            FROM $table_progress p
            LEFT JOIN {$wpdb->users} u ON p.user_id = u.ID
            LEFT JOIN $table_challenges c ON p.challenge_id = c.id
            LEFT JOIN $table_categories cat ON c.category_id = cat.id
            ORDER BY p.completed_at DESC
        ");
    }
    
    /**
     * Export all data
     */
    private function export_all_data() {
        return array(
            'categories' => $this->export_categories(),
            'challenges' => $this->export_challenges(),
            'user_progress' => $this->export_user_progress(),
            'export_date' => current_time('mysql'),
            'plugin_version' => CTF_CHALLENGES_VERSION
        );
    }
}

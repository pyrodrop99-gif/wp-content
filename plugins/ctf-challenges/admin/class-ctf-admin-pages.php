<?php
/**
 * CTF Admin Pages Handler
 */

if (!defined('ABSPATH')) {
    exit;
}

class CTF_Admin_Pages {
    
    public function __construct() {
        add_action('admin_init', array($this, 'handle_admin_actions'));
    }
    
    /**
     * Handle admin actions
     */
    public function handle_admin_actions() {
        // Category actions
        if (isset($_POST['ctf_add_category']) && wp_verify_nonce($_POST['ctf_nonce'], 'ctf_admin_nonce')) {
            $this->add_category();
        }
        
        if (isset($_POST['ctf_edit_category']) && wp_verify_nonce($_POST['ctf_nonce'], 'ctf_admin_nonce')) {
            $this->edit_category();
        }
        
        if (isset($_GET['action']) && $_GET['action'] === 'delete_category' && wp_verify_nonce($_GET['nonce'], 'ctf_admin_nonce')) {
            $this->delete_category();
        }
        
        // Challenge actions
        if (isset($_POST['ctf_add_challenge']) && wp_verify_nonce($_POST['ctf_nonce'], 'ctf_admin_nonce')) {
            $this->add_challenge();
        }
        
        if (isset($_POST['ctf_edit_challenge']) && wp_verify_nonce($_POST['ctf_nonce'], 'ctf_admin_nonce')) {
            $this->edit_challenge();
        }
        
        if (isset($_GET['action']) && $_GET['action'] === 'delete_challenge' && wp_verify_nonce($_GET['nonce'], 'ctf_admin_nonce')) {
            $this->delete_challenge();
        }
    }
    
    /**
     * Add category
     */
    private function add_category() {
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have permission to perform this action.', 'ctf-challenges'));
        }
        
        $name = sanitize_text_field($_POST['name']);
        $description = sanitize_textarea_field($_POST['description']);
        $icon = sanitize_text_field($_POST['icon']);
        $display_order = intval($_POST['display_order']);
        $page_url = esc_url_raw($_POST['page_url']);
        
        if (empty($name)) {
            add_action('admin_notices', function() {
                echo '<div class="notice notice-error"><p>' . __('Category name is required.', 'ctf-challenges') . '</p></div>';
            });
            return;
        }
        
        global $wpdb;
        $table_categories = $wpdb->prefix . 'ctf_categories';
        
        $result = $wpdb->insert($table_categories, array(
            'name' => $name,
            'description' => $description,
            'icon' => $icon,
            'display_order' => $display_order,
            'page_url' => $page_url
        ));
        
        if ($result) {
            add_action('admin_notices', function() {
                echo '<div class="notice notice-success"><p>' . __('Category added successfully.', 'ctf-challenges') . '</p></div>';
            });
        } else {
            add_action('admin_notices', function() {
                echo '<div class="notice notice-error"><p>' . __('Failed to add category.', 'ctf-challenges') . '</p></div>';
            });
        }
    }
    
    /**
     * Edit category
     */
    private function edit_category() {
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have permission to perform this action.', 'ctf-challenges'));
        }
        
        $id = intval($_POST['category_id']);
        $name = sanitize_text_field($_POST['name']);
        $description = sanitize_textarea_field($_POST['description']);
        $icon = sanitize_text_field($_POST['icon']);
        $display_order = intval($_POST['display_order']);
        $page_url = esc_url_raw($_POST['page_url']);
        
        if (empty($name)) {
            add_action('admin_notices', function() {
                echo '<div class="notice notice-error"><p>' . __('Category name is required.', 'ctf-challenges') . '</p></div>';
            });
            return;
        }
        
        global $wpdb;
        $table_categories = $wpdb->prefix . 'ctf_categories';
        
        $result = $wpdb->update($table_categories, array(
            'name' => $name,
            'description' => $description,
            'icon' => $icon,
            'display_order' => $display_order,
            'page_url' => $page_url
        ), array('id' => $id));
        
        if ($result !== false) {
            add_action('admin_notices', function() {
                echo '<div class="notice notice-success"><p>' . __('Category updated successfully.', 'ctf-challenges') . '</p></div>';
            });
        } else {
            add_action('admin_notices', function() {
                echo '<div class="notice notice-error"><p>' . __('Failed to update category.', 'ctf-challenges') . '</p></div>';
            });
        }
    }
    
    /**
     * Delete category
     */
    private function delete_category() {
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have permission to perform this action.', 'ctf-challenges'));
        }
        
        $id = intval($_GET['id']);
        
        global $wpdb;
        $table_categories = $wpdb->prefix . 'ctf_categories';
        $table_challenges = $wpdb->prefix . 'ctf_challenges';
        
        // Check if category has challenges
        $has_challenges = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_challenges WHERE category_id = %d",
            $id
        ));
        
        if ($has_challenges > 0) {
            add_action('admin_notices', function() {
                echo '<div class="notice notice-error"><p>' . __('Cannot delete category with existing challenges.', 'ctf-challenges') . '</p></div>';
            });
            return;
        }
        
        $result = $wpdb->delete($table_categories, array('id' => $id));
        
        if ($result) {
            add_action('admin_notices', function() {
                echo '<div class="notice notice-success"><p>' . __('Category deleted successfully.', 'ctf-challenges') . '</p></div>';
            });
        } else {
            add_action('admin_notices', function() {
                echo '<div class="notice notice-error"><p>' . __('Failed to delete category.', 'ctf-challenges') . '</p></div>';
            });
        }
        
        wp_redirect(admin_url('admin.php?page=ctf-categories'));
        exit;
    }
    
    /**
     * Add challenge
     */
    private function add_challenge() {
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have permission to perform this action.', 'ctf-challenges'));
        }
        
        $category_id = intval($_POST['category_id']);
        $title = sanitize_text_field($_POST['title']);
        $description = wp_kses_post($_POST['description']);
        $difficulty = sanitize_text_field($_POST['difficulty']);
        $points = intval($_POST['points']);
        $flag_answer = sanitize_text_field($_POST['flag_answer']);
        $status = sanitize_text_field($_POST['status']);
        
        if (empty($title) || empty($flag_answer)) {
            add_action('admin_notices', function() {
                echo '<div class="notice notice-error"><p>' . __('Title and flag answer are required.', 'ctf-challenges') . '</p></div>';
            });
            return;
        }
        
        global $wpdb;
        $table_challenges = $wpdb->prefix . 'ctf_challenges';
        
        $result = $wpdb->insert($table_challenges, array(
            'category_id' => $category_id,
            'title' => $title,
            'description' => $description,
            'difficulty' => $difficulty,
            'points' => $points,
            'flag_answer' => $flag_answer,
            'status' => $status
        ));
        
        if ($result) {
            $challenge_id = $wpdb->insert_id;
            
            // Handle file uploads
            if (isset($_FILES['challenge_files']) && !empty($_FILES['challenge_files']['name'][0])) {
                $this->handle_challenge_file_uploads($challenge_id, $_FILES['challenge_files']);
            }
            
            add_action('admin_notices', function() {
                echo '<div class="notice notice-success"><p>' . __('Challenge added successfully.', 'ctf-challenges') . '</p></div>';
            });
        } else {
            add_action('admin_notices', function() {
                echo '<div class="notice notice-error"><p>' . __('Failed to add challenge.', 'ctf-challenges') . '</p></div>';
            });
        }
    }
    
    /**
     * Edit challenge
     */
    private function edit_challenge() {
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have permission to perform this action.', 'ctf-challenges'));
        }
        
        $id = intval($_POST['challenge_id']);
        $category_id = intval($_POST['category_id']);
        $title = sanitize_text_field($_POST['title']);
        $description = wp_kses_post($_POST['description']);
        $difficulty = sanitize_text_field($_POST['difficulty']);
        $points = intval($_POST['points']);
        $flag_answer = sanitize_text_field($_POST['flag_answer']);
        $status = sanitize_text_field($_POST['status']);
        
        if (empty($title) || empty($flag_answer)) {
            add_action('admin_notices', function() {
                echo '<div class="notice notice-error"><p>' . __('Title and flag answer are required.', 'ctf-challenges') . '</p></div>';
            });
            return;
        }
        
        global $wpdb;
        $table_challenges = $wpdb->prefix . 'ctf_challenges';
        
        $result = $wpdb->update($table_challenges, array(
            'category_id' => $category_id,
            'title' => $title,
            'description' => $description,
            'difficulty' => $difficulty,
            'points' => $points,
            'flag_answer' => $flag_answer,
            'status' => $status
        ), array('id' => $id));
        
        // Handle file uploads
        if (isset($_FILES['challenge_files']) && !empty($_FILES['challenge_files']['name'][0])) {
            $this->handle_challenge_file_uploads($id, $_FILES['challenge_files']);
        }
        
        if ($result !== false) {
            add_action('admin_notices', function() {
                echo '<div class="notice notice-success"><p>' . __('Challenge updated successfully.', 'ctf-challenges') . '</p></div>';
            });
        } else {
            add_action('admin_notices', function() {
                echo '<div class="notice notice-error"><p>' . __('Failed to update challenge.', 'ctf-challenges') . '</p></div>';
            });
        }
    }
    
    /**
     * Delete challenge
     */
    private function delete_challenge() {
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have permission to perform this action.', 'ctf-challenges'));
        }
        
        $id = intval($_GET['id']);
        
        global $wpdb;
        $table_challenges = $wpdb->prefix . 'ctf_challenges';
        $table_progress = $wpdb->prefix . 'ctf_user_progress';
        $table_files = $wpdb->prefix . 'ctf_challenge_files';
        
        // Delete associated files
        $files = CTF_Database::get_challenge_files($id);
        foreach ($files as $file) {
            CTF_File_Handler::delete_challenge_file($file->id);
        }
        
        // Delete user progress records
        $wpdb->delete($table_progress, array('challenge_id' => $id));
        
        // Delete challenge
        $result = $wpdb->delete($table_challenges, array('id' => $id));
        
        if ($result) {
            add_action('admin_notices', function() {
                echo '<div class="notice notice-success"><p>' . __('Challenge deleted successfully.', 'ctf-challenges') . '</p></div>';
            });
        } else {
            add_action('admin_notices', function() {
                echo '<div class="notice notice-error"><p>' . __('Failed to delete challenge.', 'ctf-challenges') . '</p></div>';
            });
        }
        
        wp_redirect(admin_url('admin.php?page=ctf-challenges-manage'));
        exit;
    }
    
    /**
     * Handle challenge file uploads
     */
    private function handle_challenge_file_uploads($challenge_id, $files) {
        $file_count = count($files['name']);
        
        for ($i = 0; $i < $file_count; $i++) {
            if ($files['error'][$i] === UPLOAD_ERR_OK) {
                $file = array(
                    'name' => $files['name'][$i],
                    'type' => $files['type'][$i],
                    'tmp_name' => $files['tmp_name'][$i],
                    'error' => $files['error'][$i],
                    'size' => $files['size'][$i]
                );
                
                $result = CTF_File_Handler::upload_challenge_file($challenge_id, $file);
                
                if (!$result['success']) {
                    add_action('admin_notices', function() use ($result) {
                        echo '<div class="notice notice-warning"><p>' . $result['message'] . '</p></div>';
                    });
                }
            }
        }
    }
}

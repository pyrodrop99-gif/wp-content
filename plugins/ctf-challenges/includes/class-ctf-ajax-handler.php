<?php
/**
 * CTF AJAX Handler
 */

if (!defined('ABSPATH')) {
    exit;
}

class CTF_Ajax_Handler {
    
    /**
     * Submit flag
     */
    public static function submit_flag() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'ctf_nonce')) {
            wp_die(__('Security check failed', 'ctf-challenges'));
        }
        
        // Check if user is logged in
        if (!is_user_logged_in()) {
            wp_send_json_error(array(
                'message' => __('You must be logged in to submit flags.', 'ctf-challenges')
            ));
        }
        
        $challenge_id = intval($_POST['challenge_id']);
        $submitted_flag = sanitize_text_field($_POST['flag']);
        $user_id = get_current_user_id();
        
        // Get challenge
        $challenge = CTF_Database::get_challenge($challenge_id);
        
        if (!$challenge) {
            wp_send_json_error(array(
                'message' => __('Challenge not found.', 'ctf-challenges')
            ));
        }
        
        // Check if already completed
        if (CTF_Database::is_challenge_completed($user_id, $challenge_id)) {
            wp_send_json_error(array(
                'message' => __('You have already completed this challenge.', 'ctf-challenges')
            ));
        }
        
        // Validate flag
        $correct_flag = trim($challenge->flag_answer);
        $submitted_flag_clean = trim($submitted_flag);
        
        // Support multiple flag formats
        $flag_variants = array(
            $correct_flag,
            strtoupper($correct_flag),
            strtolower($correct_flag)
        );
        
        // If flag starts with CTF{ or FLAG{, also check without wrapper
        if (preg_match('/^(CTF|FLAG)\{(.+)\}$/i', $correct_flag, $matches)) {
            $flag_variants[] = $matches[2];
            $flag_variants[] = strtoupper($matches[2]);
            $flag_variants[] = strtolower($matches[2]);
        }
        
        $is_correct = in_array($submitted_flag_clean, $flag_variants);
        
        if ($is_correct) {
            // Mark as completed
            $points_earned = intval($challenge->points);
            CTF_Database::complete_challenge($user_id, $challenge_id, $submitted_flag, $points_earned);
            
            // Get user stats
            $total_score = CTF_Database::get_user_total_score($user_id);
            $completed_challenges = count(CTF_Database::get_user_progress($user_id));
            
            wp_send_json_success(array(
                'message' => __('Congratulations! Flag is correct!', 'ctf-challenges'),
                'points_earned' => $points_earned,
                'total_score' => $total_score,
                'completed_challenges' => $completed_challenges
            ));
        } else {
            wp_send_json_error(array(
                'message' => __('Incorrect flag. Try again!', 'ctf-challenges')
            ));
        }
    }
    
    /**
     * Get user progress
     */
    public static function get_user_progress() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'ctf_nonce')) {
            wp_die(__('Security check failed', 'ctf-challenges'));
        }
        
        if (!is_user_logged_in()) {
            wp_send_json_error(array(
                'message' => __('You must be logged in.', 'ctf-challenges')
            ));
        }
        
        $user_id = get_current_user_id();
        $progress = CTF_Database::get_user_progress($user_id);
        $total_score = CTF_Database::get_user_total_score($user_id);
        
        wp_send_json_success(array(
            'progress' => $progress,
            'total_score' => $total_score,
            'completed_challenges' => count($progress)
        ));
    }
    
    /**
     * Download challenge file
     */
    public static function download_file() {
        // Verify nonce
        if (!wp_verify_nonce($_GET['nonce'], 'ctf_file_nonce')) {
            wp_die(__('Security check failed', 'ctf-challenges'));
        }
        
        if (!is_user_logged_in()) {
            wp_die(__('You must be logged in to download files.', 'ctf-challenges'));
        }
        
        $file_id = intval($_GET['file_id']);
        
        global $wpdb;
        $table_files = $wpdb->prefix . 'ctf_challenge_files';
        
        $file = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table_files WHERE id = %d",
            $file_id
        ));
        
        if (!$file) {
            wp_die(__('File not found.', 'ctf-challenges'));
        }
        
        $file_path = CTF_CHALLENGES_PLUGIN_PATH . 'uploads/' . $file->file_path;
        
        if (!file_exists($file_path)) {
            wp_die(__('File does not exist.', 'ctf-challenges'));
        }
        
        // Set headers for download
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $file->file_name . '"');
        header('Content-Length: ' . filesize($file_path));
        header('Cache-Control: no-cache, must-revalidate');
        header('Pragma: no-cache');
        
        // Output file
        readfile($file_path);
        exit;
    }
}

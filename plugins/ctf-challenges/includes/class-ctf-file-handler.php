<?php
/**
 * CTF File Handler
 */

if (!defined('ABSPATH')) {
    exit;
}

class CTF_File_Handler {
    
    private static $allowed_types = array('txt', 'pdf', 'zip', 'png', 'jpg', 'jpeg', 'gif', 'doc', 'docx', 'csv', 'json');
    private static $max_file_size = 10 * 1024 * 1024; // 10MB
    
    /**
     * Upload challenge file
     */
    public static function upload_challenge_file($challenge_id, $file) {
        // Validate file
        $validation = self::validate_file($file);
        if (!$validation['success']) {
            return $validation;
        }
        
        // Create upload directory if it doesn't exist
        $upload_dir = CTF_CHALLENGES_PLUGIN_PATH . 'uploads';
        if (!file_exists($upload_dir)) {
            wp_mkdir_p($upload_dir);
        }
        
        // Generate unique filename
        $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = uniqid('ctf_' . $challenge_id . '_') . '.' . $file_extension;
        $file_path = $upload_dir . '/' . $filename;
        
        // Move uploaded file
        if (!move_uploaded_file($file['tmp_name'], $file_path)) {
            return array(
                'success' => false,
                'message' => __('Failed to upload file.', 'ctf-challenges')
            );
        }
        
        // Save to database
        global $wpdb;
        $table_files = $wpdb->prefix . 'ctf_challenge_files';
        
        $result = $wpdb->insert($table_files, array(
            'challenge_id' => $challenge_id,
            'file_name' => sanitize_file_name($file['name']),
            'file_path' => $filename,
            'file_type' => $file_extension,
            'file_size' => $file['size']
        ));
        
        if ($result === false) {
            // Remove uploaded file if database insert failed
            unlink($file_path);
            return array(
                'success' => false,
                'message' => __('Failed to save file information.', 'ctf-challenges')
            );
        }
        
        return array(
            'success' => true,
            'file_id' => $wpdb->insert_id,
            'message' => __('File uploaded successfully.', 'ctf-challenges')
        );
    }
    
    /**
     * Delete challenge file
     */
    public static function delete_challenge_file($file_id) {
        global $wpdb;
        $table_files = $wpdb->prefix . 'ctf_challenge_files';
        
        // Get file info
        $file = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table_files WHERE id = %d",
            $file_id
        ));
        
        if (!$file) {
            return array(
                'success' => false,
                'message' => __('File not found.', 'ctf-challenges')
            );
        }
        
        // Delete physical file
        $file_path = CTF_CHALLENGES_PLUGIN_PATH . 'uploads/' . $file->file_path;
        if (file_exists($file_path)) {
            unlink($file_path);
        }
        
        // Delete from database
        $deleted = $wpdb->delete($table_files, array('id' => $file_id));
        
        if ($deleted === false) {
            return array(
                'success' => false,
                'message' => __('Failed to delete file record.', 'ctf-challenges')
            );
        }
        
        return array(
            'success' => true,
            'message' => __('File deleted successfully.', 'ctf-challenges')
        );
    }
    
    /**
     * Validate uploaded file
     */
    private static function validate_file($file) {
        // Check for upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return array(
                'success' => false,
                'message' => self::get_upload_error_message($file['error'])
            );
        }
        
        // Check file size
        if ($file['size'] > self::$max_file_size) {
            return array(
                'success' => false,
                'message' => sprintf(__('File size exceeds maximum allowed size of %s.', 'ctf-challenges'), size_format(self::$max_file_size))
            );
        }
        
        // Check file type
        $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($file_extension, self::$allowed_types)) {
            return array(
                'success' => false,
                'message' => sprintf(__('File type not allowed. Allowed types: %s', 'ctf-challenges'), implode(', ', self::$allowed_types))
            );
        }
        
        // Additional security check - verify MIME type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        $allowed_mimes = array(
            'text/plain',
            'application/pdf',
            'application/zip',
            'application/x-zip-compressed',
            'image/png',
            'image/jpeg',
            'image/gif',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'text/csv',
            'application/json'
        );
        
        if (!in_array($mime_type, $allowed_mimes)) {
            return array(
                'success' => false,
                'message' => __('File type validation failed. File may be corrupted or not allowed.', 'ctf-challenges')
            );
        }
        
        return array('success' => true);
    }
    
    /**
     * Get upload error message
     */
    private static function get_upload_error_message($error_code) {
        switch ($error_code) {
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                return __('File is too large.', 'ctf-challenges');
            case UPLOAD_ERR_PARTIAL:
                return __('File was only partially uploaded.', 'ctf-challenges');
            case UPLOAD_ERR_NO_FILE:
                return __('No file was uploaded.', 'ctf-challenges');
            case UPLOAD_ERR_NO_TMP_DIR:
                return __('Missing temporary folder.', 'ctf-challenges');
            case UPLOAD_ERR_CANT_WRITE:
                return __('Failed to write file to disk.', 'ctf-challenges');
            case UPLOAD_ERR_EXTENSION:
                return __('File upload stopped by extension.', 'ctf-challenges');
            default:
                return __('Unknown upload error.', 'ctf-challenges');
        }
    }
    
    /**
     * Get file icon based on file type
     */
    public static function get_file_icon($file_type) {
        $icons = array(
            'pdf' => 'fas fa-file-pdf',
            'txt' => 'fas fa-file-alt',
            'zip' => 'fas fa-file-archive',
            'png' => 'fas fa-file-image',
            'jpg' => 'fas fa-file-image',
            'jpeg' => 'fas fa-file-image',
            'gif' => 'fas fa-file-image',
            'doc' => 'fas fa-file-word',
            'docx' => 'fas fa-file-word',
            'csv' => 'fas fa-file-excel',
            'json' => 'fas fa-file-code'
        );
        
        return isset($icons[$file_type]) ? $icons[$file_type] : 'fas fa-file';
    }
    
    /**
     * Format file size
     */
    public static function format_file_size($bytes) {
        $units = array('B', 'KB', 'MB', 'GB', 'TB');
        
        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }
    
    /**
     * Clean up orphaned files
     */
    public static function cleanup_orphaned_files() {
        global $wpdb;
        
        $table_files = $wpdb->prefix . 'ctf_challenge_files';
        $table_challenges = $wpdb->prefix . 'ctf_challenges';
        
        // Find orphaned files
        $orphaned_files = $wpdb->get_results("
            SELECT f.* 
            FROM $table_files f 
            LEFT JOIN $table_challenges c ON f.challenge_id = c.id 
            WHERE c.id IS NULL
        ");
        
        foreach ($orphaned_files as $file) {
            // Delete physical file
            $file_path = CTF_CHALLENGES_PLUGIN_PATH . 'uploads/' . $file->file_path;
            if (file_exists($file_path)) {
                unlink($file_path);
            }
            
            // Delete from database
            $wpdb->delete($table_files, array('id' => $file->id));
        }
        
        return count($orphaned_files);
    }
}

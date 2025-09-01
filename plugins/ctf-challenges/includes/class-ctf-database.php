<?php
/**
 * CTF Database Handler
 */

if (!defined('ABSPATH')) {
    exit;
}

class CTF_Database {
    
    /**
     * Create database tables
     */
    public static function create_tables() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        
        // Categories table
        $table_categories = $wpdb->prefix . 'ctf_categories';
        $sql_categories = "CREATE TABLE $table_categories (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            name varchar(100) NOT NULL,
            description text,
            icon varchar(50) DEFAULT 'fas fa-flag',
            display_order int(11) DEFAULT 0,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY name (name)
        ) $charset_collate;";
        
        // Challenges table
        $table_challenges = $wpdb->prefix . 'ctf_challenges';
        $sql_challenges = "CREATE TABLE $table_challenges (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            category_id mediumint(9) NOT NULL,
            title varchar(200) NOT NULL,
            description longtext,
            difficulty enum('Easy','Medium','Hard','Expert') DEFAULT 'Easy',
            points int(11) DEFAULT 100,
            flag_answer text NOT NULL,
            files longtext,
            status enum('active','inactive') DEFAULT 'active',
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY category_id (category_id)
        ) $charset_collate;";
        
        // User progress table
        $table_progress = $wpdb->prefix . 'ctf_user_progress';
        $sql_progress = "CREATE TABLE $table_progress (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            user_id bigint(20) NOT NULL,
            challenge_id mediumint(9) NOT NULL,
            completed_at datetime DEFAULT CURRENT_TIMESTAMP,
            flag_submitted text,
            points_earned int(11) DEFAULT 0,
            PRIMARY KEY (id),
            UNIQUE KEY user_challenge (user_id, challenge_id),
            KEY user_id (user_id),
            KEY challenge_id (challenge_id)
        ) $charset_collate;";
        
        // Challenge files table
        $table_files = $wpdb->prefix . 'ctf_challenge_files';
        $sql_files = "CREATE TABLE $table_files (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            challenge_id mediumint(9) NOT NULL,
            file_name varchar(255) NOT NULL,
            file_path varchar(500) NOT NULL,
            file_type varchar(10),
            file_size bigint(20) DEFAULT 0,
            upload_date datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY challenge_id (challenge_id)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql_categories);
        dbDelta($sql_challenges);
        dbDelta($sql_progress);
        dbDelta($sql_files);
        
        // Insert default categories
        self::insert_default_categories();
    }
    
    /**
     * Insert default categories
     */
    private static function insert_default_categories() {
        global $wpdb;
        
        $table_categories = $wpdb->prefix . 'ctf_categories';
        
        $default_categories = array(
            array('name' => 'Web Security', 'description' => 'Web application security challenges', 'icon' => 'fas fa-globe', 'display_order' => 1),
            array('name' => 'Cryptography', 'description' => 'Encryption and decryption challenges', 'icon' => 'fas fa-key', 'display_order' => 2),
            array('name' => 'Reverse Engineering', 'description' => 'Binary analysis and reverse engineering', 'icon' => 'fas fa-cogs', 'display_order' => 3),
            array('name' => 'Forensics', 'description' => 'Digital forensics and investigation', 'icon' => 'fas fa-search', 'display_order' => 4),
            array('name' => 'Network Security', 'description' => 'Network protocols and security', 'icon' => 'fas fa-network-wired', 'display_order' => 5),
            array('name' => 'Steganography', 'description' => 'Hidden data and steganography', 'icon' => 'fas fa-eye-slash', 'display_order' => 6)
        );
        
        foreach ($default_categories as $category) {
            $exists = $wpdb->get_var($wpdb->prepare(
                "SELECT id FROM $table_categories WHERE name = %s",
                $category['name']
            ));
            
            if (!$exists) {
                $wpdb->insert($table_categories, $category);
            }
        }
    }
    
    /**
     * Get all categories
     */
    public static function get_categories($order_by = 'display_order', $order = 'ASC') {
        global $wpdb;
        
        $table_categories = $wpdb->prefix . 'ctf_categories';
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table_categories ORDER BY $order_by $order"
        ));
    }
    
    /**
     * Get category by ID
     */
    public static function get_category($id) {
        global $wpdb;
        
        $table_categories = $wpdb->prefix . 'ctf_categories';
        
        return $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table_categories WHERE id = %d",
            $id
        ));
    }
    
    /**
     * Get challenges by category
     */
    public static function get_challenges_by_category($category_id, $status = 'active') {
        global $wpdb;
        
        $table_challenges = $wpdb->prefix . 'ctf_challenges';
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table_challenges WHERE category_id = %d AND status = %s ORDER BY points ASC",
            $category_id,
            $status
        ));
    }
    
    /**
     * Get challenge by ID
     */
    public static function get_challenge($id) {
        global $wpdb;
        
        $table_challenges = $wpdb->prefix . 'ctf_challenges';
        
        return $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table_challenges WHERE id = %d",
            $id
        ));
    }
    
    /**
     * Check if user completed challenge
     */
    public static function is_challenge_completed($user_id, $challenge_id) {
        global $wpdb;
        
        $table_progress = $wpdb->prefix . 'ctf_user_progress';
        
        return (bool) $wpdb->get_var($wpdb->prepare(
            "SELECT id FROM $table_progress WHERE user_id = %d AND challenge_id = %d",
            $user_id,
            $challenge_id
        ));
    }
    
    /**
     * Mark challenge as completed
     */
    public static function complete_challenge($user_id, $challenge_id, $flag_submitted, $points_earned) {
        global $wpdb;
        
        $table_progress = $wpdb->prefix . 'ctf_user_progress';
        
        return $wpdb->replace($table_progress, array(
            'user_id' => $user_id,
            'challenge_id' => $challenge_id,
            'flag_submitted' => $flag_submitted,
            'points_earned' => $points_earned,
            'completed_at' => current_time('mysql')
        ));
    }
    
    /**
     * Get user progress
     */
    public static function get_user_progress($user_id) {
        global $wpdb;
        
        $table_progress = $wpdb->prefix . 'ctf_user_progress';
        $table_challenges = $wpdb->prefix . 'ctf_challenges';
        $table_categories = $wpdb->prefix . 'ctf_categories';
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT p.*, c.title, c.points as challenge_points, cat.name as category_name
            FROM $table_progress p
            LEFT JOIN $table_challenges c ON p.challenge_id = c.id
            LEFT JOIN $table_categories cat ON c.category_id = cat.id
            WHERE p.user_id = %d
            ORDER BY p.completed_at DESC",
            $user_id
        ));
    }
    
    /**
     * Get user total score
     */
    public static function get_user_total_score($user_id) {
        global $wpdb;
        
        $table_progress = $wpdb->prefix . 'ctf_user_progress';
        
        return (int) $wpdb->get_var($wpdb->prepare(
            "SELECT SUM(points_earned) FROM $table_progress WHERE user_id = %d",
            $user_id
        ));
    }
    
    /**
     * Get leaderboard
     */
    public static function get_leaderboard($limit = 10) {
        global $wpdb;
        
        $table_progress = $wpdb->prefix . 'ctf_user_progress';
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT 
                u.user_id,
                u.display_name,
                u.user_login,
                SUM(p.points_earned) as total_points,
                COUNT(p.challenge_id) as challenges_completed,
                MAX(p.completed_at) as last_activity
            FROM $table_progress p
            LEFT JOIN {$wpdb->users} u ON p.user_id = u.ID
            GROUP BY p.user_id
            ORDER BY total_points DESC, challenges_completed DESC
            LIMIT %d",
            $limit
        ));
    }
    
    /**
     * Get challenge files
     */
    public static function get_challenge_files($challenge_id) {
        global $wpdb;
        
        $table_files = $wpdb->prefix . 'ctf_challenge_files';
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table_files WHERE challenge_id = %d ORDER BY upload_date ASC",
            $challenge_id
        ));
    }
}

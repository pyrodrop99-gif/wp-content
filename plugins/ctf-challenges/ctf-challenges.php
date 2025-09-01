<?php
/**
 * Plugin Name: CTF Challenges Pro
 * Plugin URI: https://cybersecpro.com/ctf-challenges-pro
 * Description: Complete CTF (Capture The Flag) challenges management system with categories, points, file attachments, and user progress tracking
 * Version: 1.0.0
 * Author: CyberSec Pro Team
 * Author URI: https://cybersecpro.com
 * License: GPL v2 or later
 * Text Domain: ctf-challenges
 * Requires at least: 5.0
 * Tested up to: 6.4
 * Requires PHP: 7.4
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('CTF_CHALLENGES_VERSION', '1.0.0');
define('CTF_CHALLENGES_PLUGIN_URL', plugin_dir_url(__FILE__));
define('CTF_CHALLENGES_PLUGIN_PATH', plugin_dir_path(__FILE__));

/**
 * Main CTF Challenges Pro Class
 */
class CTF_Challenges_Pro {
    
    public function __construct() {
        add_action('plugins_loaded', array($this, 'init'));
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
    }
    
    public function init() {
        // Check for database updates
        $db_version = get_option('ctf_challenges_db_version', '0.0.0');
        if (version_compare($db_version, CTF_CHALLENGES_VERSION, '<')) {
            add_action('admin_notices', array($this, 'database_update_notice'));
        }
        
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_assets'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
        add_action('wp_ajax_ctf_update_database', array($this, 'ajax_update_database'));
        
        // Initialize shortcodes
        $this->init_shortcodes();
        
        // Initialize AJAX
        $this->init_ajax();
    }
    
    /**
     * Plugin activation
     */
    public function activate() {
        $this->create_tables();
        $this->update_database_structure();
        flush_rewrite_rules();
    }
    
    /**
     * Plugin deactivation
     */
    public function deactivate() {
        flush_rewrite_rules();
    }
    
    /**
     * Create database tables
     */
    private function create_tables() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        
        // Categories table
        $table_categories = $wpdb->prefix . 'ctf_categories';
        $sql_categories = "CREATE TABLE $table_categories (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            name varchar(100) NOT NULL,
            description text,
            icon varchar(50) DEFAULT 'fas fa-flag',
            page_url varchar(500),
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
            difficulty enum('beginner','easy','medium','hard','expert') DEFAULT 'easy',
            points int(11) DEFAULT 100,
            flag_answer text NOT NULL,
            flag_format varchar(100) DEFAULT 'exact',
            page_url varchar(500),
            files text,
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
        
        // Files table
        $table_files = $wpdb->prefix . 'ctf_files';
        $sql_files = "CREATE TABLE $table_files (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            challenge_id mediumint(9) NOT NULL,
            file_name varchar(255) NOT NULL,
            file_path varchar(500) NOT NULL,
            file_size int(11) DEFAULT 0,
            file_type varchar(50) DEFAULT '',
            uploaded_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY challenge_id (challenge_id)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql_categories);
        dbDelta($sql_challenges);
        dbDelta($sql_progress);
        dbDelta($sql_files);
    }
    
    /**
     * Update database structure for existing installations
     */
    private function update_database_structure() {
        global $wpdb;
        
        // Check if page_url column exists in categories table
        $table_categories = $wpdb->prefix . 'ctf_categories';
        $column_exists = $wpdb->get_results("SHOW COLUMNS FROM $table_categories LIKE 'page_url'");
        
        if (empty($column_exists)) {
            // Add page_url column
            $wpdb->query("ALTER TABLE $table_categories ADD COLUMN page_url varchar(500) AFTER icon");
        }
        
        // Check if page_url column exists in challenges table
        $table_challenges = $wpdb->prefix . 'ctf_challenges';
        $column_exists_challenges = $wpdb->get_results("SHOW COLUMNS FROM $table_challenges LIKE 'page_url'");
        
        if (empty($column_exists_challenges)) {
            // Add page_url column to challenges
            $wpdb->query("ALTER TABLE $table_challenges ADD COLUMN page_url varchar(500) AFTER flag_format");
        }
        
        // Update version number
        update_option('ctf_challenges_db_version', CTF_CHALLENGES_VERSION);
    }
    
    /**
     * Show database update notice
     */
    public function database_update_notice() {
        ?>
        <div class="notice notice-warning is-dismissible">
            <p>
                <strong>CTF Challenges Pro:</strong> Database update required. 
                <button type="button" class="button button-primary" onclick="ctfUpdateDatabase()" id="ctf-update-btn">
                    Update Database
                </button>
            </p>
        </div>
        
        <script>
        function ctfUpdateDatabase() {
            document.getElementById('ctf-update-btn').disabled = true;
            document.getElementById('ctf-update-btn').innerText = 'Updating...';
            
            fetch(ajaxurl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'action=ctf_update_database&nonce=<?php echo wp_create_nonce('ctf_update_db'); ?>'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.querySelector('.notice-warning').style.display = 'none';
                    alert('Database updated successfully!');
                    location.reload();
                } else {
                    alert('Error: ' + data.data.message);
                }
            });
        }
        </script>
        <?php
    }
    
    /**
     * AJAX database update handler
     */
    public function ajax_update_database() {
        if (!wp_verify_nonce($_POST['nonce'], 'ctf_update_db') || !current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Permission denied'));
        }
        
        $this->update_database_structure();
        wp_send_json_success(array('message' => 'Database updated successfully'));
    }
    
    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_menu_page(
            'CTF Challenges',
            'CTF Challenges',
            'manage_options',
            'ctf-challenges',
            array($this, 'admin_dashboard'),
            'dashicons-flag',
            30
        );
        
        add_submenu_page(
            'ctf-challenges',
            'Categories',
            'Categories',
            'manage_options',
            'ctf-categories',
            array($this, 'admin_categories')
        );
        
        add_submenu_page(
            'ctf-challenges',
            'Challenges',
            'Challenges',
            'manage_options',
            'ctf-challenges-list',
            array($this, 'admin_challenges')
        );
        
        add_submenu_page(
            'ctf-challenges',
            'User Progress',
            'User Progress',
            'manage_options',
            'ctf-user-progress',
            array($this, 'admin_user_progress')
        );
        
        add_submenu_page(
            'ctf-challenges',
            'Settings',
            'Settings',
            'manage_options',
            'ctf-settings',
            array($this, 'admin_settings')
        );
    }
    
    /**
     * Admin dashboard page
     */
    public function admin_dashboard() {
        global $wpdb;
        
        $categories_count = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}ctf_categories");
        $challenges_count = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}ctf_challenges");
        $users_count = $wpdb->get_var("SELECT COUNT(DISTINCT user_id) FROM {$wpdb->prefix}ctf_user_progress");
        $completed_count = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}ctf_user_progress");
        ?>
        
        <div class="wrap">
            <h1><i class="dashicons dashicons-flag"></i> CTF Challenges Pro Dashboard</h1>
            
            <div class="ctf-dashboard">
                <div class="ctf-stats-grid">
                    <div class="ctf-stat-card">
                        <div class="stat-icon"><i class="dashicons dashicons-category"></i></div>
                        <div class="stat-content">
                            <h3><?php echo $categories_count; ?></h3>
                            <p>Categories</p>
                        </div>
                    </div>
                    
                    <div class="ctf-stat-card">
                        <div class="stat-icon"><i class="dashicons dashicons-flag"></i></div>
                        <div class="stat-content">
                            <h3><?php echo $challenges_count; ?></h3>
                            <p>Challenges</p>
                        </div>
                    </div>
                    
                    <div class="ctf-stat-card">
                        <div class="stat-icon"><i class="dashicons dashicons-groups"></i></div>
                        <div class="stat-content">
                            <h3><?php echo $users_count; ?></h3>
                            <p>Active Users</p>
                        </div>
                    </div>
                    
                    <div class="ctf-stat-card">
                        <div class="stat-icon"><i class="dashicons dashicons-yes-alt"></i></div>
                        <div class="stat-content">
                            <h3><?php echo $completed_count; ?></h3>
                            <p>Completions</p>
                        </div>
                    </div>
                </div>
                
                <div class="ctf-quick-actions">
                    <h2>Quick Actions</h2>
                    <div class="action-buttons">
                        <a href="<?php echo admin_url('admin.php?page=ctf-categories'); ?>" class="button button-primary button-large">
                            <i class="dashicons dashicons-plus-alt"></i> Add Category
                        </a>
                        <a href="<?php echo admin_url('admin.php?page=ctf-challenges-list'); ?>" class="button button-primary button-large">
                            <i class="dashicons dashicons-plus-alt"></i> Add Challenge
                        </a>
                        <a href="<?php echo admin_url('admin.php?page=ctf-user-progress'); ?>" class="button button-secondary button-large">
                            <i class="dashicons dashicons-chart-bar"></i> View Progress
                        </a>
                    </div>
                </div>
                
                <div class="ctf-documentation">
                    <h2>Getting Started</h2>
                    <div class="doc-tabs">
                        <div class="tab-nav">
                            <button class="tab-btn active" data-tab="quick-start">Quick Start</button>
                            <button class="tab-btn" data-tab="shortcodes">Shortcodes</button>
                            <button class="tab-btn" data-tab="examples">Examples</button>
                        </div>
                        
                        <div class="tab-content active" id="quick-start">
                            <h3>🚀 Quick Start Guide</h3>
                            <ol class="setup-steps">
                                <li>
                                    <strong>Create Categories</strong>
                                    <p>Go to <em>CTF Challenges → Categories</em> and create categories like "Web Security", "Forensics", "Cryptography"</p>
                                </li>
                                <li>
                                    <strong>Add Challenges</strong>
                                    <p>Go to <em>CTF Challenges → Challenges</em> and create challenges under each category</p>
                                </li>
                                <li>
                                    <strong>Display on Frontend</strong>
                                    <p>Use shortcodes like <code>[ctf_categories]</code> to display categories on your pages</p>
                                </li>
                                <li>
                                    <strong>Monitor Progress</strong>
                                    <p>Track user completions in <em>User Progress</em> section</p>
                                </li>
                            </ol>
                        </div>
                        
                        <div class="tab-content" id="shortcodes">
                            <h3>📝 Available Shortcodes</h3>
                            
                            <div class="shortcode-example">
                                <h4>1. Display Categories - [ctf_categories]</h4>
                                <pre><code>[ctf_categories display="cards" layout="grid" columns="3" card_size="medium" show_border="true" border_text="CTF Categories" border_size="medium" text_align="center" show_id="false" limit="6"]</code></pre>
                                <p><strong>Parameters:</strong></p>
                                <ul>
                                    <li><code>display</code>: cards, list (default: cards)</li>
                                    <li><code>layout</code>: grid, horizontal, vertical, flex (default: grid)</li>
                                    <li><code>columns</code>: 1, 2, 3, 4, 5 (default: 3) - for grid layout</li>
                                    <li><code>card_size</code>: small, medium, large (default: medium)</li>
                                    <li><code>show_border</code>: true, false (default: true)</li>
                                    <li><code>border_text</code>: Any text (default: "CTF Categories")</li>
                                    <li><code>border_size</code>: small, medium, large (default: medium)</li>
                                    <li><code>text_align</code>: left, center, right (default: center)</li>
                                    <li><code>show_id</code>: true, false (default: false)</li>
                                    <li><code>limit</code>: Number or -1 for all (default: -1)</li>
                                </ul>
                            </div>
                            
                            <div class="shortcode-example">
                                <h4>2. Display Challenges - [ctf_challenges]</h4>
                                <pre><code>[ctf_challenges category="5" difficulty="easy" limit="10" solved="false" layout="grid" card_size="medium" show_files="true"]</code></pre>
                                <p><strong>Parameters:</strong></p>
                                <ul>
                                    <li><code>category</code>: Category ID or name (detects URL #categoryID automatically)</li>
                                    <li><code>difficulty</code>: beginner, easy, medium, hard, expert</li>
                                    <li><code>limit</code>: Number of challenges to show</li>
                                    <li><code>solved</code>: true, false, all (filter by completion status)</li>
                                    <li><code>layout</code>: grid, list, minimal</li>
                                    <li><code>card_size</code>: small, medium, large</li>
                                    <li><code>show_files</code>: true, false (show/hide file downloads)</li>
                                </ul>
                            </div>
                            
                            <div class="shortcode-example">
                                <h4>3. Leaderboard - [ctf_leaderboard]</h4>
                                <pre><code>[ctf_leaderboard limit="10" show_current_user="true" title="Top CTF Players"]</code></pre>
                                <p><strong>Parameters:</strong></p>
                                <ul>
                                    <li><code>limit</code>: Number of users to show (default: 10)</li>
                                    <li><code>show_current_user</code>: true, false (highlight current user)</li>
                                    <li><code>title</code>: Custom title (default: "Leaderboard")</li>
                                </ul>
                            </div>
                            
                            <div class="shortcode-example">
                                <h4>4. User Stats - [ctf_user_stats]</h4>
                                <pre><code>[ctf_user_stats user_id="current" show_progress="true" show_recent="true" recent_limit="5"]</code></pre>
                                <p><strong>Parameters:</strong></p>
                                <ul>
                                    <li><code>user_id</code>: "current" or specific user ID</li>
                                    <li><code>show_progress</code>: true, false (show category progress)</li>
                                    <li><code>show_recent</code>: true, false (show recent achievements)</li>
                                    <li><code>recent_limit</code>: Number of recent items (default: 5)</li>
                                </ul>
                            </div>
                            
                            <div class="shortcode-example">
                                <h4>5. Challenge Filter - [ctf_challenge_filter]</h4>
                                <pre><code>[ctf_challenge_filter show_categories="true" show_difficulty="true" show_solved="true"]</code></pre>
                                <p><strong>Parameters:</strong></p>
                                <ul>
                                    <li><code>show_categories</code>: true, false (show category filter)</li>
                                    <li><code>show_difficulty</code>: true, false (show difficulty filter)</li>
                                    <li><code>show_solved</code>: true, false (show solved status filter)</li>
                                </ul>
                            </div>
                            
                            <div class="shortcode-example">
                                <h4>6. CTF Map - [ctf_map]</h4>
                                <pre><code>[ctf_map interactive="true" show_progress="true" style="cybersec"]</code></pre>
                                <p><strong>Parameters:</strong></p>
                                <ul>
                                    <li><code>interactive</code>: true, false (enable hover effects)</li>
                                    <li><code>show_progress</code>: true, false (show user progress)</li>
                                    <li><code>style</code>: cybersec, minimal, professional</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="tab-content" id="examples">
                            <h3>💡 Usage Examples</h3>
                            
                            <div class="example-section">
                                <h4>🏠 Main CTF Hub Page</h4>
                                <p>Create a main CTF page with all categories:</p>
                                <pre><code>&lt;h1&gt;🛡️ CyberSec Challenge Platform&lt;/h1&gt;
[ctf_categories display="cards" layout="grid" columns="3" border_text="Challenge Categories" card_size="large"]

&lt;h2&gt;🏆 Top Players&lt;/h2&gt;
[ctf_leaderboard limit="5" show_current_user="true"]

&lt;h2&gt;📊 Your Stats&lt;/h2&gt;
[ctf_user_stats show_progress="true" show_recent="true"]</code></pre>
                            </div>
                            
                            <div class="example-section">
                                <h4>🎯 Category-Specific Challenge Page</h4>
                                <p>Create individual pages for each category (set URL in category settings):</p>
                                <pre><code>&lt;h1&gt;🌐 Web Security Challenges&lt;/h1&gt;
&lt;p&gt;Test your web application security skills with these challenges.&lt;/p&gt;

[ctf_challenges category="5" show_files="true" layout="grid"]

&lt;h2&gt;Filter Challenges&lt;/h2&gt;
[ctf_challenge_filter show_difficulty="true" show_solved="true"]</code></pre>
                            </div>
                            
                            <div class="example-section">
                                <h4>📱 Compact Mobile Layout</h4>
                                <p>Optimized for mobile devices:</p>
                                <pre><code>[ctf_categories layout="vertical" card_size="small" show_border="false"]

[ctf_challenges layout="list" card_size="small"]</code></pre>
                            </div>
                            
                            <div class="example-section">
                                <h4>🎨 Custom Styling Examples</h4>
                                <p>Different visual configurations:</p>
                                <pre><code>&lt;!-- Large grid with custom border --&gt;
[ctf_categories layout="grid" columns="2" card_size="large" border_text="🔥 Hot Categories" border_size="large" text_align="left"]

&lt;!-- Horizontal scroll on mobile --&gt;
[ctf_categories layout="flex" card_size="medium" show_id="true"]

&lt;!-- Minimal list view --&gt;
[ctf_categories display="list" layout="vertical" show_border="false"]</code></pre>
                            </div>
                            
                            <div class="example-section">
                                <h4>🔗 URL Filtering Setup</h4>
                                <p>Set up automatic category filtering:</p>
                                <ol>
                                    <li>In admin, set category page URL to: <code>https://yoursite.com/challenges</code></li>
                                    <li>On the challenges page, add: <code>[ctf_challenges]</code></li>
                                    <li>When users click category cards, they'll go to: <code>https://yoursite.com/challenges#5</code></li>
                                    <li>The shortcode automatically detects #5 and shows category 5 challenges</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <style>
        .ctf-dashboard {
            max-width: 1200px;
        }
        
        .ctf-stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }
        
        .ctf-stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 15px;
            border-left: 4px solid #0073aa;
        }
        
        .stat-icon {
            font-size: 40px;
            color: #0073aa;
        }
        
        .stat-content h3 {
            margin: 0;
            font-size: 2rem;
            color: #23282d;
        }
        
        .stat-content p {
            margin: 5px 0 0 0;
            color: #666;
        }
        
        .ctf-quick-actions {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 15px;
        }
        
        .action-buttons .button {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .ctf-documentation {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .doc-tabs .tab-nav {
            display: flex;
            border-bottom: 2px solid #ddd;
            margin-bottom: 20px;
        }
        
        .doc-tabs .tab-btn {
            padding: 12px 20px;
            background: none;
            border: none;
            cursor: pointer;
            border-bottom: 3px solid transparent;
            transition: all 0.3s ease;
            font-weight: 600;
        }
        
        .doc-tabs .tab-btn.active {
            border-bottom-color: #0073aa;
            color: #0073aa;
        }
        
        .doc-tabs .tab-content {
            display: none;
        }
        
        .doc-tabs .tab-content.active {
            display: block;
        }
        
        .setup-steps {
            counter-reset: step-counter;
        }
        
        .setup-steps li {
            margin-bottom: 20px;
            padding-left: 20px;
            position: relative;
        }
        
        .setup-steps li::before {
            counter-increment: step-counter;
            content: counter(step-counter);
            position: absolute;
            left: -10px;
            top: 0;
            background: #0073aa;
            color: white;
            width: 25px;
            height: 25px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 12px;
        }
        
        .shortcode-example,
        .example-section {
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-left: 4px solid #0073aa;
            border-radius: 4px;
        }
        
        .shortcode-example pre,
        .example-section pre {
            background: #2d3748;
            color: #68d391;
            padding: 15px;
            border-radius: 4px;
            overflow-x: auto;
            margin: 10px 0;
        }
        
        .shortcode-example code,
        .example-section code {
            font-family: 'Courier New', monospace;
            font-size: 13px;
        }
        </style>
        
        <script>
        jQuery(document).ready(function($) {
            $('.tab-btn').click(function() {
                const tabId = $(this).data('tab');
                
                $('.tab-btn').removeClass('active');
                $('.tab-content').removeClass('active');
                
                $(this).addClass('active');
                $('#' + tabId).addClass('active');
            });
        });
        </script>
        <?php
    }
    
    /**
     * Admin categories page
     */
    public function admin_categories() {
        global $wpdb;
        
        // Handle delete
        if (isset($_POST['action']) && $_POST['action'] === 'delete_category' && wp_verify_nonce($_POST['ctf_nonce'], 'ctf_delete_category')) {
            $category_id = intval($_POST['category_id']);
            
            // Check if category has challenges
            $challenge_count = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM {$wpdb->prefix}ctf_challenges WHERE category_id = %d",
                $category_id
            ));
            
            if ($challenge_count > 0) {
                echo '<div class="notice notice-error"><p>Cannot delete category with existing challenges. Please delete or move challenges first.</p></div>';
            } else {
                $wpdb->delete($wpdb->prefix . 'ctf_categories', array('id' => $category_id), array('%d'));
                echo '<div class="notice notice-success"><p>Category deleted successfully!</p></div>';
            }
        }
        
        // Handle edit
        if (isset($_POST['action']) && $_POST['action'] === 'edit_category' && wp_verify_nonce($_POST['ctf_nonce'], 'ctf_edit_category')) {
            $category_id = intval($_POST['category_id']);
            $name = sanitize_text_field($_POST['name']);
            $description = sanitize_textarea_field($_POST['description']);
            $icon = sanitize_text_field($_POST['icon']);
            $page_url = esc_url_raw($_POST['page_url']);
            $display_order = intval($_POST['display_order']);
            
            $result = $wpdb->update(
                $wpdb->prefix . 'ctf_categories',
                array(
                    'name' => $name,
                    'description' => $description,
                    'icon' => $icon,
                    'page_url' => $page_url,
                    'display_order' => $display_order
                ),
                array('id' => $category_id),
                array('%s', '%s', '%s', '%s', '%d'),
                array('%d')
            );
            
            if ($result === false) {
                echo '<div class="notice notice-error"><p>Error updating category: ' . esc_html($wpdb->last_error) . '</p></div>';
            } else {
                echo '<div class="notice notice-success"><p>Category updated successfully!</p></div>';
            }
        }
        
        // Handle add
        if (isset($_POST['action']) && $_POST['action'] === 'add_category' && wp_verify_nonce($_POST['ctf_nonce'], 'ctf_add_category')) {
            $name = sanitize_text_field($_POST['name']);
            $description = sanitize_textarea_field($_POST['description']);
            $icon = sanitize_text_field($_POST['icon']);
            $page_url = esc_url_raw($_POST['page_url']);
            $display_order = intval($_POST['display_order']);
            
            $result = $wpdb->insert(
                $wpdb->prefix . 'ctf_categories',
                array(
                    'name' => $name,
                    'description' => $description,
                    'icon' => $icon,
                    'page_url' => $page_url,
                    'display_order' => $display_order
                ),
                array('%s', '%s', '%s', '%s', '%d')
            );
            
            if ($result === false) {
                echo '<div class="notice notice-error"><p>Error adding category: ' . esc_html($wpdb->last_error) . '</p></div>';
            } else {
                echo '<div class="notice notice-success"><p>Category added successfully!</p></div>';
            }
        }
        
        $categories = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}ctf_categories ORDER BY display_order ASC");
        $editing = isset($_GET['edit']) ? intval($_GET['edit']) : 0;
        $edit_category = $editing ? $wpdb->get_row($wpdb->prepare("SELECT * FROM {$wpdb->prefix}ctf_categories WHERE id = %d", $editing)) : null;
        ?>
        
        <div class="wrap">
            <h1>CTF Categories</h1>
            
            <div class="ctf-admin-container">
                <div class="ctf-form-section">
                    <h2><?php echo $edit_category ? 'Edit Category' : 'Add New Category'; ?></h2>
                    <form method="post" class="ctf-form">
                        <?php if ($edit_category): ?>
                            <?php wp_nonce_field('ctf_edit_category', 'ctf_nonce'); ?>
                            <input type="hidden" name="action" value="edit_category">
                            <input type="hidden" name="category_id" value="<?php echo $edit_category->id; ?>">
                        <?php else: ?>
                            <?php wp_nonce_field('ctf_add_category', 'ctf_nonce'); ?>
                            <input type="hidden" name="action" value="add_category">
                        <?php endif; ?>
                        
                        <table class="form-table">
                            <tr>
                                <th scope="row"><label for="name">Category Name</label></th>
                                <td><input type="text" id="name" name="name" value="<?php echo $edit_category ? esc_attr($edit_category->name) : ''; ?>" required class="regular-text"></td>
                            </tr>
                            <tr>
                                <th scope="row"><label for="description">Description</label></th>
                                <td><textarea id="description" name="description" rows="3" class="large-text"><?php echo $edit_category ? esc_textarea($edit_category->description) : ''; ?></textarea></td>
                            </tr>
                            <tr>
                                <th scope="row"><label for="icon">FontAwesome Icon</label></th>
                                <td>
                                    <input type="text" id="icon" name="icon" value="<?php echo $edit_category ? esc_attr($edit_category->icon) : 'fas fa-flag'; ?>" class="regular-text">
                                    <p class="description">FontAwesome class (e.g., fas fa-flag, fas fa-shield-alt)</p>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><label for="page_url">Challenge Page URL</label></th>
                                <td>
                                    <input type="url" id="page_url" name="page_url" value="<?php echo $edit_category ? esc_url($edit_category->page_url) : ''; ?>" class="regular-text">
                                    <p class="description">URL where challenges for this category will be displayed. Use #categoryID to filter challenges dynamically.</p>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><label for="display_order">Display Order</label></th>
                                <td><input type="number" id="display_order" name="display_order" value="<?php echo $edit_category ? $edit_category->display_order : '0'; ?>" class="small-text"></td>
                            </tr>
                        </table>
                        
                        <div class="ctf-form-actions">
                            <?php submit_button($edit_category ? 'Update Category' : 'Add Category'); ?>
                            <?php if ($edit_category): ?>
                                <a href="<?php echo admin_url('admin.php?page=ctf-categories'); ?>" class="button">Cancel</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
                
                <div class="ctf-list-section">
                    <h2>Existing Categories</h2>
                    <?php if ($categories): ?>
                        <table class="wp-list-table widefat fixed striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Icon</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Page URL</th>
                                    <th>Order</th>
                                    <th>Challenges</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($categories as $category): ?>
                                    <?php
                                    $challenge_count = $wpdb->get_var($wpdb->prepare(
                                        "SELECT COUNT(*) FROM {$wpdb->prefix}ctf_challenges WHERE category_id = %d",
                                        $category->id
                                    ));
                                    ?>
                                    <tr>
                                        <td><strong>#<?php echo $category->id; ?></strong></td>
                                        <td><i class="<?php echo esc_attr($category->icon); ?>"></i></td>
                                        <td><strong><?php echo esc_html($category->name); ?></strong></td>
                                        <td><?php echo esc_html($category->description); ?></td>
                                        <td>
                                            <?php if ($category->page_url): ?>
                                                <a href="<?php echo esc_url($category->page_url); ?>" target="_blank">
                                                    <?php echo esc_url($category->page_url); ?>
                                                </a>
                                            <?php else: ?>
                                                <em>Not set</em>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $category->display_order; ?></td>
                                        <td><?php echo $challenge_count; ?></td>
                                        <td class="ctf-actions">
                                            <a href="<?php echo admin_url('admin.php?page=ctf-challenges-list&category=' . $category->id); ?>" class="button button-small">View Challenges</a>
                                            <a href="<?php echo admin_url('admin.php?page=ctf-categories&edit=' . $category->id); ?>" class="button button-small">Edit</a>
                                            <form method="post" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                                <?php wp_nonce_field('ctf_delete_category', 'ctf_nonce'); ?>
                                                <input type="hidden" name="action" value="delete_category">
                                                <input type="hidden" name="category_id" value="<?php echo $category->id; ?>">
                                                <button type="submit" class="button button-small button-link-delete">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p>No categories found. Add your first category above!</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <style>
        .ctf-admin-container {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 30px;
            margin-top: 20px;
        }
        
        .ctf-form-section,
        .ctf-list-section {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .ctf-form-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .ctf-actions {
            white-space: nowrap;
        }
        
        .ctf-actions form {
            margin: 0;
        }
        
        .ctf-actions .button {
            margin-right: 5px;
        }
        
        .wp-list-table td:first-child {
            font-weight: bold;
            color: #0073aa;
        }
        
        .wp-list-table .ctf-actions {
            min-width: 200px;
        }
        
        .notice {
            margin: 15px 0;
        }
        
        @media (max-width: 768px) {
            .ctf-admin-container {
                grid-template-columns: 1fr;
            }
            
            .ctf-actions {
                display: flex;
                flex-direction: column;
                gap: 5px;
            }
        }
        </style>
        <?php
    }
    
    /**
     * Admin challenges page
     */
    public function admin_challenges() {
        global $wpdb;
        
        // Handle form submissions
        if (isset($_POST['ctf_add_challenge']) && wp_verify_nonce($_POST['ctf_nonce'], 'ctf_admin_nonce')) {
            $this->handle_add_challenge();
        }
        
        if (isset($_POST['ctf_edit_challenge']) && wp_verify_nonce($_POST['ctf_nonce'], 'ctf_admin_nonce')) {
            $this->handle_edit_challenge();
        }
        
        // Handle delete action
        if (isset($_GET['action']) && $_GET['action'] === 'delete_challenge' && isset($_GET['id']) && isset($_GET['nonce'])) {
            if (wp_verify_nonce($_GET['nonce'], 'ctf_admin_nonce')) {
                $this->handle_delete_challenge(intval($_GET['id']));
            }
        }
        
        // Get categories
        $categories = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}ctf_categories ORDER BY display_order ASC");
        
        // Get filter parameters
        $selected_category = isset($_GET['category']) ? intval($_GET['category']) : '';
        $selected_difficulty = isset($_GET['difficulty']) ? sanitize_text_field($_GET['difficulty']) : '';
        
        // Get challenges with filters
        $challenges = $this->get_challenges_with_filters($selected_category, $selected_difficulty);
        
        // Handle edit mode
        $editing_challenge = null;
        if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
            $editing_challenge = $wpdb->get_row($wpdb->prepare(
                "SELECT * FROM {$wpdb->prefix}ctf_challenges WHERE id = %d",
                intval($_GET['id'])
            ));
        }
        
        include plugin_dir_path(__FILE__) . 'admin/views/challenges.php';
    }
    
    /**
     * Admin user progress page
     */
    public function admin_user_progress() {
        global $wpdb;
        
        // Get comprehensive user statistics
        $user_stats = $wpdb->get_results("
            SELECT 
                u.ID,
                u.display_name,
                u.user_email,
                COUNT(DISTINCT p.challenge_id) as challenges_completed,
                SUM(p.points_earned) as total_points,
                MAX(p.completed_at) as last_activity,
                COUNT(DISTINCT c.category_id) as categories_touched
            FROM {$wpdb->users} u
            LEFT JOIN {$wpdb->prefix}ctf_user_progress p ON u.ID = p.user_id
            LEFT JOIN {$wpdb->prefix}ctf_challenges c ON p.challenge_id = c.id
            WHERE u.ID IN (SELECT DISTINCT user_id FROM {$wpdb->prefix}ctf_user_progress)
            GROUP BY u.ID
            ORDER BY total_points DESC, challenges_completed DESC
        ");
        
        // Get category progress statistics
        $category_stats = $wpdb->get_results("
            SELECT 
                cat.name as category_name,
                cat.icon,
                COUNT(DISTINCT c.id) as total_challenges,
                COUNT(DISTINCT p.user_id) as users_attempted,
                COUNT(p.id) as total_completions
            FROM {$wpdb->prefix}ctf_categories cat
            LEFT JOIN {$wpdb->prefix}ctf_challenges c ON cat.id = c.category_id AND c.status = 'active'
            LEFT JOIN {$wpdb->prefix}ctf_user_progress p ON c.id = p.challenge_id
            GROUP BY cat.id
            ORDER BY cat.display_order ASC
        ");
        
        // Get recent activity
        $recent_activity = $wpdb->get_results("
            SELECT 
                p.completed_at,
                u.display_name,
                c.title as challenge_title,
                cat.name as category_name,
                p.points_earned,
                c.difficulty
            FROM {$wpdb->prefix}ctf_user_progress p
            LEFT JOIN {$wpdb->users} u ON p.user_id = u.ID
            LEFT JOIN {$wpdb->prefix}ctf_challenges c ON p.challenge_id = c.id
            LEFT JOIN {$wpdb->prefix}ctf_categories cat ON c.category_id = cat.id
            ORDER BY p.completed_at DESC
            LIMIT 20
        ");
        
        // Get overall statistics
        $total_users_with_progress = count($user_stats);
        $total_points_awarded = array_sum(array_column($user_stats, 'total_points'));
        $total_challenge_completions = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}ctf_user_progress");
        $total_active_challenges = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}ctf_challenges WHERE status = 'active'");
        
        include plugin_dir_path(__FILE__) . 'admin/views/user-progress.php';
    }
    
    /**
     * Admin settings page
     */
    public function admin_settings() {
        // Handle form submission
        if (isset($_POST['submit']) && wp_verify_nonce($_POST['ctf_settings_nonce'], 'ctf_save_settings')) {
            $settings = array(
                'points_enabled' => isset($_POST['points_enabled']) ? 1 : 0,
                'leaderboard_enabled' => isset($_POST['leaderboard_enabled']) ? 1 : 0,
                'file_uploads_enabled' => isset($_POST['file_uploads_enabled']) ? 1 : 0,
                'max_file_size' => intval($_POST['max_file_size']),
                'allowed_file_types' => sanitize_text_field($_POST['allowed_file_types']),
                'flag_format_regex' => sanitize_text_field($_POST['flag_format_regex']),
                'default_points' => intval($_POST['default_points']),
                'enable_hints' => isset($_POST['enable_hints']) ? 1 : 0,
                'time_limit_enabled' => isset($_POST['time_limit_enabled']) ? 1 : 0,
                'default_time_limit' => intval($_POST['default_time_limit']),
                'email_notifications' => isset($_POST['email_notifications']) ? 1 : 0,
                'auto_approve_users' => isset($_POST['auto_approve_users']) ? 1 : 0
            );
            
            update_option('ctf_challenges_settings', $settings);
            echo '<div class="notice notice-success"><p>' . __('Settings saved successfully!', 'ctf-challenges') . '</p></div>';
        }
        
        // Get current settings
        $settings = get_option('ctf_challenges_settings', array());
        
        include plugin_dir_path(__FILE__) . 'admin/views/settings.php';
    }
    
    /**
     * Handle add challenge form submission
     */
    private function handle_add_challenge() {
        global $wpdb;
        
        $category_id = intval($_POST['category_id']);
        $title = sanitize_text_field($_POST['title']);
        $description = wp_kses_post($_POST['description']);
        $difficulty = sanitize_text_field($_POST['difficulty']);
        $points = intval($_POST['points']);
        $flag_answer = sanitize_text_field($_POST['flag_answer']);
        $status = sanitize_text_field($_POST['status']);
        
        $result = $wpdb->insert(
            $wpdb->prefix . 'ctf_challenges',
            array(
                'category_id' => $category_id,
                'title' => $title,
                'description' => $description,
                'difficulty' => $difficulty,
                'points' => $points,
                'flag_answer' => $flag_answer,
                'status' => $status
            ),
            array('%d', '%s', '%s', '%s', '%d', '%s', '%s')
        );
        
        if ($result) {
            $challenge_id = $wpdb->insert_id;
            $this->handle_file_uploads($challenge_id);
            echo '<div class="notice notice-success"><p>' . __('Challenge added successfully!', 'ctf-challenges') . '</p></div>';
        } else {
            echo '<div class="notice notice-error"><p>' . __('Error adding challenge.', 'ctf-challenges') . '</p></div>';
        }
    }
    
    /**
     * Handle edit challenge form submission
     */
    private function handle_edit_challenge() {
        global $wpdb;
        
        $challenge_id = intval($_POST['challenge_id']);
        $category_id = intval($_POST['category_id']);
        $title = sanitize_text_field($_POST['title']);
        $description = wp_kses_post($_POST['description']);
        $difficulty = sanitize_text_field($_POST['difficulty']);
        $points = intval($_POST['points']);
        $flag_answer = sanitize_text_field($_POST['flag_answer']);
        $status = sanitize_text_field($_POST['status']);
        
        $result = $wpdb->update(
            $wpdb->prefix . 'ctf_challenges',
            array(
                'category_id' => $category_id,
                'title' => $title,
                'description' => $description,
                'difficulty' => $difficulty,
                'points' => $points,
                'flag_answer' => $flag_answer,
                'status' => $status,
                'updated_at' => current_time('mysql')
            ),
            array('id' => $challenge_id),
            array('%d', '%s', '%s', '%s', '%d', '%s', '%s', '%s'),
            array('%d')
        );
        
        if ($result !== false) {
            $this->handle_file_uploads($challenge_id);
            echo '<div class="notice notice-success"><p>' . __('Challenge updated successfully!', 'ctf-challenges') . '</p></div>';
        } else {
            echo '<div class="notice notice-error"><p>' . __('Error updating challenge.', 'ctf-challenges') . '</p></div>';
        }
    }
    
    /**
     * Handle delete challenge
     */
    private function handle_delete_challenge($challenge_id) {
        global $wpdb;
        
        // Delete associated files first
        $wpdb->delete(
            $wpdb->prefix . 'ctf_files',
            array('challenge_id' => $challenge_id),
            array('%d')
        );
        
        // Delete user progress
        $wpdb->delete(
            $wpdb->prefix . 'ctf_user_progress',
            array('challenge_id' => $challenge_id),
            array('%d')
        );
        
        // Delete challenge
        $result = $wpdb->delete(
            $wpdb->prefix . 'ctf_challenges',
            array('id' => $challenge_id),
            array('%d')
        );
        
        if ($result) {
            echo '<div class="notice notice-success"><p>' . __('Challenge deleted successfully!', 'ctf-challenges') . '</p></div>';
        } else {
            echo '<div class="notice notice-error"><p>' . __('Error deleting challenge.', 'ctf-challenges') . '</p></div>';
        }
    }
    
    /**
     * Get challenges with filters
     */
    private function get_challenges_with_filters($category_id = '', $difficulty = '') {
        global $wpdb;
        
        $where_clauses = array("c.status != 'deleted'");
        $params = array();
        
        if ($category_id) {
            $where_clauses[] = "c.category_id = %d";
            $params[] = $category_id;
        }
        
        if ($difficulty) {
            $where_clauses[] = "c.difficulty = %s";
            $params[] = $difficulty;
        }
        
        $where_sql = implode(' AND ', $where_clauses);
        
        $query = "
            SELECT c.*, cat.name as category_name 
            FROM {$wpdb->prefix}ctf_challenges c 
            LEFT JOIN {$wpdb->prefix}ctf_categories cat ON c.category_id = cat.id 
            WHERE $where_sql 
            ORDER BY cat.display_order ASC, c.points ASC
        ";
        
        if (!empty($params)) {
            return $wpdb->get_results($wpdb->prepare($query, $params));
        } else {
            return $wpdb->get_results($query);
        }
    }
    
    /**
     * Handle file uploads for challenges
     */
    private function handle_file_uploads($challenge_id) {
        if (empty($_FILES['challenge_files']['name'][0])) {
            return;
        }
        
        $upload_dir = wp_upload_dir();
        $ctf_upload_dir = $upload_dir['basedir'] . '/ctf-challenges/';
        
        if (!file_exists($ctf_upload_dir)) {
            wp_mkdir_p($ctf_upload_dir);
        }
        
        foreach ($_FILES['challenge_files']['name'] as $key => $filename) {
            if ($_FILES['challenge_files']['error'][$key] !== UPLOAD_ERR_OK) {
                continue;
            }
            
            $file_tmp = $_FILES['challenge_files']['tmp_name'][$key];
            $file_size = $_FILES['challenge_files']['size'][$key];
            $file_ext = pathinfo($filename, PATHINFO_EXTENSION);
            
            // Validate file
            $allowed_types = array('txt', 'pdf', 'zip', 'png', 'jpg', 'jpeg', 'gif', 'doc', 'docx', 'csv', 'json');
            if (!in_array(strtolower($file_ext), $allowed_types)) {
                continue;
            }
            
            if ($file_size > 10485760) { // 10MB limit
                continue;
            }
            
            // Generate unique filename
            $new_filename = 'challenge_' . $challenge_id . '_' . uniqid() . '.' . $file_ext;
            $target_path = $ctf_upload_dir . $new_filename;
            
            if (move_uploaded_file($file_tmp, $target_path)) {
                // Save file record to database
                global $wpdb;
                $wpdb->insert(
                    $wpdb->prefix . 'ctf_files',
                    array(
                        'challenge_id' => $challenge_id,
                        'file_name' => $filename,
                        'file_path' => $new_filename,
                        'file_size' => $file_size,
                        'file_type' => $file_ext
                    ),
                    array('%d', '%s', '%s', '%d', '%s')
                );
            }
        }
    }
    
    /**
     * Initialize shortcodes
     */
    private function init_shortcodes() {
        add_shortcode('ctf_categories', array($this, 'shortcode_categories'));
        add_shortcode('ctf_challenges', array($this, 'shortcode_challenges'));
        add_shortcode('ctf_leaderboard', array($this, 'shortcode_leaderboard'));
        add_shortcode('ctf_user_stats', array($this, 'shortcode_user_stats'));
    }
    
    /**
     * Categories shortcode
     */
    public function shortcode_categories($atts) {
        $atts = shortcode_atts(array(
            'display' => 'cards',
            'layout' => 'grid',
            'limit' => -1,
            'show_border' => 'true',
            'border_text' => 'CTF Categories',
            'border_size' => 'medium',
            'text_align' => 'center',
            'card_size' => 'medium',
            'columns' => '3',
            'show_id' => 'false'
        ), $atts);
        
        global $wpdb;
        $categories = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}ctf_categories ORDER BY display_order ASC");
        
        if (!$categories) {
            return '<p>No categories found.</p>';
        }
        
        // Apply limit
        if ($atts['limit'] > 0) {
            $categories = array_slice($categories, 0, intval($atts['limit']));
        }
        
        ob_start();
        ?>
        <div class="ctf-categories-wrapper">
            <?php if ($atts['show_border'] === 'true' && $atts['border_text']): ?>
                <div class="ctf-section-border ctf-border-<?php echo esc_attr($atts['border_size']); ?> ctf-text-<?php echo esc_attr($atts['text_align']); ?>">
                    <h2 class="ctf-border-title"><?php echo esc_html($atts['border_text']); ?></h2>
                </div>
            <?php endif; ?>
            
            <div class="ctf-categories-container ctf-layout-<?php echo esc_attr($atts['layout']); ?> ctf-size-<?php echo esc_attr($atts['card_size']); ?> ctf-cols-<?php echo esc_attr($atts['columns']); ?>">
                <?php foreach ($categories as $category): ?>
                    <?php
                    $challenge_count = $wpdb->get_var($wpdb->prepare(
                        "SELECT COUNT(*) FROM {$wpdb->prefix}ctf_challenges WHERE category_id = %d AND status = 'active'",
                        $category->id
                    ));
                    
                    // Determine click URL
                    $click_url = '#';
                    if ($category->page_url) {
                        $click_url = $category->page_url;
                        // Add category ID as hash if not already present
                        if (strpos($click_url, '#') === false) {
                            $click_url .= '#' . $category->id;
                        }
                    }
                    ?>
                    <div class="ctf-category-card" data-category="<?php echo $category->id; ?>" onclick="window.location.href='<?php echo esc_url($click_url); ?>'">
                        <div class="category-icon">
                            <i class="<?php echo esc_attr($category->icon); ?>"></i>
                        </div>
                        <div class="category-content">
                            <?php if ($atts['show_id'] === 'true'): ?>
                                <span class="category-id">ID: <?php echo $category->id; ?></span>
                            <?php endif; ?>
                            <h3><?php echo esc_html($category->name); ?></h3>
                            <p><?php echo esc_html($category->description); ?></p>
                            <div class="category-meta">
                                <span class="challenge-count"><?php echo $challenge_count; ?> challenges</span>
                                <?php if ($category->page_url): ?>
                                    <span class="category-url">📱 Has page</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <style>
        /* CTF Categories Wrapper */
        .ctf-categories-wrapper {
            margin: 20px 0;
        }
        
        /* Section Border Styles */
        .ctf-section-border {
            position: relative;
            margin-bottom: 30px;
        }
        
        .ctf-section-border.ctf-border-small .ctf-border-title {
            font-size: 1.2rem;
            padding: 8px 15px;
        }
        
        .ctf-section-border.ctf-border-medium .ctf-border-title {
            font-size: 1.5rem;
            padding: 12px 20px;
        }
        
        .ctf-section-border.ctf-border-large .ctf-border-title {
            font-size: 2rem;
            padding: 16px 25px;
        }
        
        .ctf-border-title {
            background: linear-gradient(135deg, rgba(0, 212, 255, 0.2), rgba(233, 69, 96, 0.2));
            border: 2px solid rgba(0, 212, 255, 0.5);
            border-radius: 15px;
            color: var(--primary-color, #00d4ff);
            margin: 0;
            display: inline-block;
            font-weight: bold;
        }
        
        .ctf-text-left .ctf-border-title { text-align: left; }
        .ctf-text-center .ctf-border-title { 
            text-align: center;
            display: block;
            margin: 0 auto;
        }
        .ctf-text-right .ctf-border-title { 
            text-align: right;
            float: right;
        }
        
        /* Categories Container */
        .ctf-categories-container {
            display: grid;
            gap: 20px;
            margin: 20px 0;
        }
        
        /* Layout Options */
        .ctf-categories-container.ctf-layout-grid.ctf-cols-1 { grid-template-columns: 1fr; }
        .ctf-categories-container.ctf-layout-grid.ctf-cols-2 { grid-template-columns: repeat(2, 1fr); }
        .ctf-categories-container.ctf-layout-grid.ctf-cols-3 { grid-template-columns: repeat(3, 1fr); }
        .ctf-categories-container.ctf-layout-grid.ctf-cols-4 { grid-template-columns: repeat(4, 1fr); }
        .ctf-categories-container.ctf-layout-grid.ctf-cols-5 { grid-template-columns: repeat(5, 1fr); }
        
        .ctf-categories-container.ctf-layout-horizontal {
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        }
        
        .ctf-categories-container.ctf-layout-vertical {
            grid-template-columns: 1fr;
        }
        
        .ctf-categories-container.ctf-layout-flex {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        /* Card Size Options */
        .ctf-category-card {
            background: linear-gradient(135deg, var(--secondary-color, #1a1a2e) 0%, #16213e 100%);
            border: 2px solid rgba(0, 212, 255, 0.3);
            border-radius: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            color: white;
            position: relative;
            overflow: hidden;
            text-align: center;
        }
        
        .ctf-size-small .ctf-category-card {
            padding: 15px;
            min-height: 150px;
        }
        
        .ctf-size-medium .ctf-category-card {
            padding: 25px;
            min-height: 200px;
        }
        
        .ctf-size-large .ctf-category-card {
            padding: 35px;
            min-height: 250px;
        }
        
        .ctf-category-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-color, #00d4ff) 0%, var(--accent-color, #e94560) 100%);
        }
        
        .ctf-category-card:hover {
            transform: translateY(-8px) scale(1.02);
            border-color: var(--primary-color, #00d4ff);
            box-shadow: 0 15px 40px rgba(0, 212, 255, 0.4);
        }
        
        .category-id {
            position: absolute;
            top: 8px;
            right: 8px;
            background: rgba(0, 0, 0, 0.7);
            color: var(--primary-color, #00d4ff);
            padding: 4px 8px;
            border-radius: 10px;
            font-size: 0.7rem;
            font-weight: bold;
        }
        
        .category-icon {
            color: var(--primary-color, #00d4ff);
            margin-bottom: 15px;
            animation: pulse 2s infinite;
        }
        
        .ctf-size-small .category-icon { font-size: 2rem; }
        .ctf-size-medium .category-icon { font-size: 3rem; }
        .ctf-size-large .category-icon { font-size: 4rem; }
        
        .category-content h3 {
            margin: 0 0 10px 0;
            color: #ffffff;
        }
        
        .ctf-size-small .category-content h3 { font-size: 1.2rem; }
        .ctf-size-medium .category-content h3 { font-size: 1.5rem; }
        .ctf-size-large .category-content h3 { font-size: 1.8rem; }
        
        .category-content p {
            color: var(--gray-text, #a0a0a0);
            margin-bottom: 15px;
            line-height: 1.6;
        }
        
        .ctf-size-small .category-content p { font-size: 0.8rem; }
        .ctf-size-medium .category-content p { font-size: 0.9rem; }
        .ctf-size-large .category-content p { font-size: 1rem; }
        
        .category-meta {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .challenge-count {
            background: rgba(0, 212, 255, 0.2);
            color: var(--primary-color, #00d4ff);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .category-url {
            background: rgba(0, 255, 136, 0.2);
            color: var(--success-color, #00ff88);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .ctf-categories-container.ctf-layout-grid {
                grid-template-columns: 1fr !important;
            }
            
            .ctf-categories-container.ctf-layout-horizontal {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 480px) {
            .ctf-section-border .ctf-border-title {
                font-size: 1.2rem !important;
                padding: 10px 15px !important;
            }
        }
        </style>
        <?php
        return ob_get_clean();
    }
    
    /**
     * Challenges shortcode
     */
    public function shortcode_challenges($atts) {
        $atts = shortcode_atts(array(
            'category' => '',
            'difficulty' => '',
            'limit' => -1,
            'solved' => '',
            'layout' => 'grid',
            'show_border' => 'false',
            'border_text' => 'CTF Challenges',
            'border_size' => 'medium',
            'text_align' => 'center',
            'card_size' => 'medium',
            'show_files' => 'true'
        ), $atts);
        
        global $wpdb;
        
        // Detect category from URL hash or parameter
        $category_id = null;
        if (!empty($atts['category'])) {
            if (is_numeric($atts['category'])) {
                $category_id = intval($atts['category']);
            } else {
                $category = $wpdb->get_row($wpdb->prepare(
                    "SELECT id FROM {$wpdb->prefix}ctf_categories WHERE name = %s",
                    $atts['category']
                ));
                $category_id = $category ? $category->id : null;
            }
        }
        
        // If no category specified, show hash detection interface
        if (!$category_id) {
            ob_start();
            ?>
            <div class="ctf-challenges-wrapper">
                <?php if ($atts['show_border'] === 'true' && $atts['border_text']): ?>
                    <div class="ctf-section-border ctf-border-<?php echo esc_attr($atts['border_size']); ?> ctf-text-<?php echo esc_attr($atts['text_align']); ?>">
                        <h2 class="ctf-border-title"><?php echo esc_html($atts['border_text']); ?></h2>
                    </div>
                <?php endif; ?>
                
                <div id="ctf-challenges-container" class="ctf-hash-detector">
                    <div class="ctf-no-category">
                        <h3>🎯 Select a Category</h3>
                        <p>Choose a challenge category to view available challenges, or add category ID to URL (e.g., #5)</p>
                    </div>
                </div>
            </div>
            
            <script>
            function loadChallengesByHash() {
                const hash = window.location.hash.substring(1);
                if (hash && !isNaN(hash)) {
                    const categoryId = parseInt(hash);
                    loadCategoryData(categoryId);
                }
            }
            
            function loadCategoryData(categoryId) {
                const container = document.getElementById('ctf-challenges-container');
                container.innerHTML = '<div class="ctf-loading"><p>🔄 Loading challenges...</p></div>';
                
                // Generate new shortcode with category
                const shortcodeAtts = {
                    category: categoryId,
                    <?php foreach ($atts as $key => $value): ?>
                    <?php echo $key; ?>: '<?php echo esc_js($value); ?>',
                    <?php endforeach; ?>
                };
                
                fetch(ctf_ajax.ajax_url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'action=ctf_get_category_challenges&category_id=' + categoryId + '&nonce=' + ctf_ajax.nonce + '&atts=' + encodeURIComponent(JSON.stringify(shortcodeAtts))
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        container.innerHTML = data.data.html;
                    } else {
                        container.innerHTML = '<div class="ctf-error"><p>❌ Error loading challenges: ' + data.data.message + '</p></div>';
                    }
                })
                .catch(error => {
                    container.innerHTML = '<div class="ctf-error"><p>❌ Network error loading challenges</p></div>';
                });
            }
            
            // Load challenges on page load and hash change
            document.addEventListener('DOMContentLoaded', loadChallengesByHash);
            window.addEventListener('hashchange', loadChallengesByHash);
            </script>
            
            <style>
            .ctf-no-category, .ctf-loading, .ctf-error {
                text-align: center;
                padding: 3rem;
                background: rgba(26, 26, 46, 0.8);
                border: 2px dashed rgba(0, 212, 255, 0.3);
                border-radius: 15px;
                margin: 2rem 0;
            }
            
            .ctf-no-category h3 {
                color: var(--primary-color, #00d4ff);
                margin-bottom: 1rem;
            }
            
            .ctf-no-category p, .ctf-loading p {
                color: var(--gray-text, #a0a0a0);
                font-size: 1.1rem;
            }
            
            .ctf-error p {
                color: var(--accent-color, #e94560);
                font-size: 1.1rem;
            }
            </style>
            <?php
            return ob_get_clean();
        }
        
        // Build query for specific category
        $where_conditions = array("c.status = 'active'", "c.category_id = %d");
        $query_params = array($category_id);
        
        if ($atts['difficulty']) {
            $where_conditions[] = "c.difficulty = %s";
            $query_params[] = $atts['difficulty'];
        }
        
        $where_clause = implode(' AND ', $where_conditions);
        $limit_clause = ($atts['limit'] > 0) ? "LIMIT " . intval($atts['limit']) : "";
        
        $sql = "
            SELECT 
                c.*,
                cat.name as category_name,
                cat.icon as category_icon
            FROM {$wpdb->prefix}ctf_challenges c
            LEFT JOIN {$wpdb->prefix}ctf_categories cat ON c.category_id = cat.id
            WHERE {$where_clause}
            ORDER BY c.points ASC, c.title ASC
            {$limit_clause}
        ";
        
        if (!empty($query_params)) {
            $challenges = $wpdb->get_results($wpdb->prepare($sql, $query_params));
        } else {
            $challenges = $wpdb->get_results($sql);
        }
        
        if (!$challenges) {
            return '<p class="ctf-no-challenges">لا توجد تحديات متاحة في الوقت الحالي - No challenges available at the moment.</p>';
        }
        
        // Get user's solved challenges
        $solved_challenges = array();
        if (is_user_logged_in()) {
            $user_id = get_current_user_id();
            $solved_challenges = $wpdb->get_col($wpdb->prepare(
                "SELECT challenge_id FROM {$wpdb->prefix}ctf_user_progress WHERE user_id = %d",
                $user_id
            ));
        }
        
        // Get challenge files
        $challenge_files = array();
        $file_results = $wpdb->get_results("
            SELECT challenge_id, file_name, file_path, file_size, file_type 
            FROM {$wpdb->prefix}ctf_files 
            WHERE challenge_id IN (" . implode(',', array_column($challenges, 'id')) . ")
        ");
        
        foreach ($file_results as $file) {
            $challenge_files[$file->challenge_id][] = $file;
        }
        
        ob_start();
        
        // Get category info
        $category = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}ctf_categories WHERE id = %d",
            $category_id
        ));
        ?>
        <div class="ctf-challenges-wrapper">
            <?php if ($atts['show_border'] === 'true' && $atts['border_text']): ?>
                <div class="ctf-section-border ctf-border-<?php echo esc_attr($atts['border_size']); ?> ctf-text-<?php echo esc_attr($atts['text_align']); ?>">
                    <h2 class="ctf-border-title">
                        <?php if ($category): ?>
                            <i class="<?php echo esc_attr($category->icon); ?>"></i> 
                        <?php endif; ?>
                        <?php echo esc_html($atts['border_text']); ?>
                        <?php if ($category): ?>
                            - <?php echo esc_html($category->name); ?>
                        <?php endif; ?>
                    </h2>
                </div>
            <?php endif; ?>
            
            <div class="ctf-challenges-container ctf-layout-<?php echo esc_attr($atts['layout']); ?> ctf-size-<?php echo esc_attr($atts['card_size']); ?>">
            <?php foreach ($challenges as $challenge): ?>
                <?php
                $is_solved = in_array($challenge->id, $solved_challenges);
                $files = isset($challenge_files[$challenge->id]) ? $challenge_files[$challenge->id] : array();
                ?>
                <div class="ctf-challenge-card <?php echo $is_solved ? 'solved' : ''; ?>" 
                     data-challenge-id="<?php echo $challenge->id; ?>">
                    
                    <?php if ($is_solved): ?>
                        <div class="solved-ribbon">
                            <span>✓ SOLVED</span>
                        </div>
                    <?php endif; ?>
                    
                    <div class="challenge-header">
                        <div class="challenge-info">
                            <h3 class="challenge-title">
                                <i class="<?php echo esc_attr($challenge->category_icon); ?>"></i>
                                <?php echo esc_html($challenge->title); ?>
                            </h3>
                            <span class="challenge-category"><?php echo esc_html($challenge->category_name); ?></span>
                        </div>
                        <div class="challenge-meta">
                            <span class="challenge-difficulty <?php echo strtolower($challenge->difficulty); ?>">
                                <?php echo esc_html($challenge->difficulty); ?>
                            </span>
                            <span class="challenge-points"><?php echo $challenge->points; ?> XP</span>
                        </div>
                    </div>
                    
                    <div class="challenge-content">
                        <div class="challenge-description">
                            <?php echo wp_kses_post($challenge->description); ?>
                        </div>
                        
                        <?php if (!empty($files)): ?>
                        <div class="challenge-files">
                            <h4><i class="fas fa-download"></i> ملفات التحدي - Challenge Files</h4>
                            <div class="file-list">
                                <?php foreach ($files as $file): ?>
                                    <a href="<?php echo wp_upload_dir()['baseurl'] . '/ctf-challenges/' . $file->file_path; ?>" 
                                       class="file-link" 
                                       data-file-id="<?php echo $file->challenge_id; ?>"
                                       download>
                                        <i class="fas fa-file-<?php echo $this->get_file_icon($file->file_type); ?>"></i>
                                        <?php echo esc_html($file->file_name); ?>
                                        <span class="file-size">(<?php echo size_format($file->file_size); ?>)</span>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (!$is_solved && is_user_logged_in()): ?>
                        <div class="flag-submission">
                            <h4><i class="fas fa-flag"></i> إرسال العلم - Submit Flag</h4>
                            <form class="flag-form" data-challenge-id="<?php echo $challenge->id; ?>">
                                <div class="flag-input-group">
                                    <input type="text" 
                                           class="flag-input" 
                                           placeholder="أدخل العلم هنا... / Enter flag here..." 
                                           required
                                           autocomplete="off">
                                    <button type="submit" class="flag-submit">
                                        <i class="fas fa-paper-plane"></i> إرسال
                                    </button>
                                </div>
                                <div class="flag-result"></div>
                            </form>
                        </div>
                        <?php elseif (!is_user_logged_in()): ?>
                        <div class="login-required">
                            <p><i class="fas fa-lock"></i> يجب تسجيل الدخول لحل التحديات - Please login to solve challenges</p>
                            <a href="<?php echo wp_login_url(get_permalink()); ?>" class="login-link">تسجيل الدخول - Login</a>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($is_solved): ?>
                        <div class="challenge-solved">
                            <i class="fas fa-check-circle"></i>
                            <span>تم الحل! - Solved!</span>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Challenge page button -->
                        <?php if ($challenge->page_url): ?>
                        <div class="challenge-actions">
                            <a href="<?php echo esc_url($challenge->page_url . '#' . $challenge->id); ?>" 
                               class="challenge-page-btn" 
                               target="_blank">
                                <i class="fas fa-external-link-alt"></i> 
                                صفحة التحدي - Challenge Page
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
            </div>
        </div>
        
        <style>
        .ctf-challenges-container {
            margin: 2rem 0;
        }
        
        .ctf-challenges-container.grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 2rem;
        }
        
        .ctf-challenges-container.list .ctf-challenge-card {
            margin-bottom: 2rem;
        }
        
        .ctf-no-challenges {
            text-align: center;
            padding: 3rem;
            color: var(--gray-text, #a0a0a0);
            font-size: 1.2rem;
            background: rgba(26, 26, 46, 0.8);
            border: 2px dashed rgba(0, 212, 255, 0.3);
            border-radius: 12px;
        }
        
        .challenge-category {
            color: var(--primary-color, #00d4ff);
            font-size: 0.9rem;
            opacity: 0.8;
            margin-left: 0.5rem;
        }
        
        .file-size {
            color: var(--gray-text, #a0a0a0);
            font-size: 0.8rem;
            margin-left: 0.5rem;
        }
        
        .login-required {
            background: rgba(233, 69, 96, 0.1);
            border: 1px solid rgba(233, 69, 96, 0.3);
            border-radius: 8px;
            padding: 1.5rem;
            text-align: center;
        }
        
        .login-required p {
            color: var(--accent-color, #e94560);
            margin-bottom: 1rem;
        }
        
        .login-link {
            background: var(--accent-color, #e94560);
            color: white;
            padding: 0.5rem 1.5rem;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        
        .login-link:hover {
            background: #cc1144;
            transform: translateY(-2px);
        }
        
        .challenge-solved {
            background: rgba(0, 255, 136, 0.1);
            border: 1px solid var(--success-color, #00ff88);
            border-radius: 8px;
            padding: 1rem;
            text-align: center;
            color: var(--success-color, #00ff88);
            font-weight: bold;
        }
        
        .challenge-solved i {
            margin-right: 0.5rem;
            font-size: 1.2rem;
        }
        
        @media (max-width: 768px) {
            .ctf-challenges-container.grid {
                grid-template-columns: 1fr;
            }
        }
        </style>
        <?php
        return ob_get_clean();
    }
    
    /**
     * Leaderboard shortcode
     */
    public function shortcode_leaderboard($atts) {
        $atts = shortcode_atts(array(
            'limit' => 10,
            'show_current_user' => true,
            'title' => 'لوحة الصدارة - Leaderboard'
        ), $atts);
        
        global $wpdb;
        
        // Get top users with their total points and challenge counts
        $leaderboard = $wpdb->get_results($wpdb->prepare("
            SELECT 
                u.ID as user_id,
                u.display_name,
                u.user_email,
                SUM(p.points_earned) as total_points,
                COUNT(p.id) as challenges_solved,
                MAX(p.completed_at) as last_activity
            FROM {$wpdb->users} u
            INNER JOIN {$wpdb->prefix}ctf_user_progress p ON u.ID = p.user_id
            GROUP BY u.ID
            ORDER BY total_points DESC, challenges_solved DESC, last_activity DESC
            LIMIT %d
        ", intval($atts['limit'])));
        
        // Get current user's position if logged in and requested
        $current_user_data = null;
        if (is_user_logged_in() && $atts['show_current_user']) {
            $current_user_id = get_current_user_id();
            
            // Get current user's stats
            $current_user_stats = $wpdb->get_row($wpdb->prepare("
                SELECT 
                    SUM(p.points_earned) as total_points,
                    COUNT(p.id) as challenges_solved,
                    MAX(p.completed_at) as last_activity
                FROM {$wpdb->prefix}ctf_user_progress p
                WHERE p.user_id = %d
            ", $current_user_id));
            
            if ($current_user_stats && $current_user_stats->total_points > 0) {
                // Get current user's rank
                $rank = $wpdb->get_var($wpdb->prepare("
                    SELECT COUNT(*) + 1
                    FROM (
                        SELECT 
                            SUM(p.points_earned) as total_points,
                            COUNT(p.id) as challenges_solved,
                            MAX(p.completed_at) as last_activity
                        FROM {$wpdb->prefix}ctf_user_progress p
                        GROUP BY p.user_id
                        HAVING total_points > %d 
                            OR (total_points = %d AND challenges_solved > %d)
                            OR (total_points = %d AND challenges_solved = %d AND last_activity < %s)
                    ) as ranked_users
                ", 
                $current_user_stats->total_points,
                $current_user_stats->total_points,
                $current_user_stats->challenges_solved,
                $current_user_stats->total_points,
                $current_user_stats->challenges_solved,
                $current_user_stats->last_activity
                ));
                
                $current_user_data = array(
                    'rank' => $rank,
                    'display_name' => wp_get_current_user()->display_name,
                    'total_points' => $current_user_stats->total_points,
                    'challenges_solved' => $current_user_stats->challenges_solved
                );
            }
        }
        
        if (!$leaderboard && !$current_user_data) {
            return '<p class="ctf-no-data">لا توجد بيانات متاحة حاليًا - No data available yet.</p>';
        }
        
        ob_start();
        ?>
        <div class="ctf-leaderboard-container">
            <div class="ctf-leaderboard">
                <div class="leaderboard-header">
                    <h3><i class="fas fa-trophy"></i> <?php echo esc_html($atts['title']); ?></h3>
                    <p>أفضل المتسابقين في حل التحديات - Top challenge solvers</p>
                </div>
                
                <?php if ($leaderboard): ?>
                <div class="leaderboard-list">
                    <?php foreach ($leaderboard as $index => $user): ?>
                        <?php
                        $rank = $index + 1;
                        $rank_class = '';
                        if ($rank == 1) $rank_class = 'first';
                        elseif ($rank == 2) $rank_class = 'second';
                        elseif ($rank == 3) $rank_class = 'third';
                        
                        $is_current_user = is_user_logged_in() && $user->user_id == get_current_user_id();
                        ?>
                        <div class="leaderboard-item <?php echo $rank_class; ?> <?php echo $is_current_user ? 'current-user' : ''; ?>">
                            <div class="rank-section">
                                <span class="leaderboard-rank <?php echo $rank_class; ?>">
                                    <?php if ($rank <= 3): ?>
                                        <?php if ($rank == 1): ?><i class="fas fa-crown"></i><?php endif; ?>
                                        <?php if ($rank == 2): ?><i class="fas fa-medal"></i><?php endif; ?>
                                        <?php if ($rank == 3): ?><i class="fas fa-award"></i><?php endif; ?>
                                        #<?php echo $rank; ?>
                                    <?php else: ?>
                                        #<?php echo $rank; ?>
                                    <?php endif; ?>
                                </span>
                            </div>
                            
                            <div class="user-section">
                                <div class="user-info">
                                    <span class="leaderboard-user">
                                        <?php echo esc_html($user->display_name); ?>
                                        <?php if ($is_current_user): ?>
                                            <span class="you-indicator">أنت - You</span>
                                        <?php endif; ?>
                                    </span>
                                    <div class="user-stats">
                                        <span class="challenges-count">
                                            <i class="fas fa-flag"></i> <?php echo $user->challenges_solved; ?> تحدي
                                        </span>
                                        <span class="last-activity">
                                            <i class="fas fa-clock"></i> 
                                            <?php echo human_time_diff(strtotime($user->last_activity), current_time('timestamp')); ?> مضت
                                        </span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="points-section">
                                <span class="leaderboard-points">
                                    <span class="points-value"><?php echo number_format($user->total_points); ?></span>
                                    <span class="points-label">XP</span>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                
                <?php if ($current_user_data && $current_user_data['rank'] > intval($atts['limit'])): ?>
                <div class="current-user-rank">
                    <div class="divider">
                        <span>موقعك الحالي - Your Position</span>
                    </div>
                    <div class="leaderboard-item current-user">
                        <div class="rank-section">
                            <span class="leaderboard-rank">#<?php echo $current_user_data['rank']; ?></span>
                        </div>
                        <div class="user-section">
                            <div class="user-info">
                                <span class="leaderboard-user">
                                    <?php echo esc_html($current_user_data['display_name']); ?>
                                    <span class="you-indicator">أنت - You</span>
                                </span>
                                <div class="user-stats">
                                    <span class="challenges-count">
                                        <i class="fas fa-flag"></i> <?php echo $current_user_data['challenges_solved']; ?> تحدي
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="points-section">
                            <span class="leaderboard-points">
                                <span class="points-value"><?php echo number_format($current_user_data['total_points']); ?></span>
                                <span class="points-label">XP</span>
                            </span>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <style>
        .ctf-leaderboard-container {
            margin: 2rem 0;
        }
        
        .ctf-leaderboard {
            background: linear-gradient(135deg, var(--dark-bg, #1a1a2e) 0%, var(--secondary-color, #16213e) 100%);
            border: 1px solid rgba(0, 212, 255, 0.3);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 212, 255, 0.2);
        }
        
        .leaderboard-header {
            background: linear-gradient(90deg, var(--primary-color, #00d4ff), var(--accent-color, #e94560));
            color: var(--dark-bg, #1a1a2e);
            padding: 2rem;
            text-align: center;
        }
        
        .leaderboard-header h3 {
            margin: 0 0 0.5rem 0;
            font-size: 1.8rem;
            font-weight: bold;
        }
        
        .leaderboard-header p {
            margin: 0;
            opacity: 0.9;
            font-size: 1rem;
        }
        
        .leaderboard-list {
            padding: 1rem 0;
        }
        
        .leaderboard-item {
            display: flex;
            align-items: center;
            padding: 1rem 2rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--light-text, #ffffff);
            transition: all 0.3s ease;
            position: relative;
        }
        
        .leaderboard-item:last-child {
            border-bottom: none;
        }
        
        .leaderboard-item:hover {
            background: rgba(0, 212, 255, 0.05);
            transform: translateX(5px);
        }
        
        .leaderboard-item.current-user {
            background: rgba(0, 212, 255, 0.1);
            border-left: 4px solid var(--primary-color, #00d4ff);
        }
        
        .rank-section {
            width: 80px;
            text-align: center;
        }
        
        .leaderboard-rank {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary-color, #00d4ff);
        }
        
        .leaderboard-rank.first { 
            color: #ffd700; 
            text-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
        }
        .leaderboard-rank.second { 
            color: #c0c0c0; 
            text-shadow: 0 0 10px rgba(192, 192, 192, 0.5);
        }
        .leaderboard-rank.third { 
            color: #cd7f32; 
            text-shadow: 0 0 10px rgba(205, 127, 50, 0.5);
        }
        
        .user-section {
            flex: 1;
            margin-left: 1rem;
        }
        
        .user-info {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .leaderboard-user {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--light-text, #ffffff);
        }
        
        .you-indicator {
            background: var(--success-color, #00ff88);
            color: var(--dark-bg, #1a1a2e);
            padding: 0.2rem 0.5rem;
            border-radius: 10px;
            font-size: 0.8rem;
            font-weight: bold;
            margin-left: 0.5rem;
        }
        
        .user-stats {
            display: flex;
            gap: 1rem;
            font-size: 0.9rem;
            color: var(--gray-text, #a0a0a0);
        }
        
        .user-stats span {
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }
        
        .points-section {
            text-align: right;
            min-width: 100px;
        }
        
        .leaderboard-points {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
        }
        
        .points-value {
            font-size: 1.4rem;
            font-weight: bold;
            color: var(--success-color, #00ff88);
        }
        
        .points-label {
            font-size: 0.8rem;
            color: var(--gray-text, #a0a0a0);
            margin-top: -0.2rem;
        }
        
        .current-user-rank {
            margin-top: 1rem;
            padding-top: 1rem;
        }
        
        .divider {
            text-align: center;
            margin: 1rem 0;
            position: relative;
        }
        
        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(0, 212, 255, 0.5), transparent);
        }
        
        .divider span {
            background: var(--dark-bg, #1a1a2e);
            color: var(--primary-color, #00d4ff);
            padding: 0 1rem;
            font-size: 0.9rem;
            font-weight: 600;
        }
        
        .ctf-no-data {
            text-align: center;
            padding: 3rem;
            color: var(--gray-text, #a0a0a0);
            font-size: 1.2rem;
            background: rgba(26, 26, 46, 0.8);
            border: 2px dashed rgba(0, 212, 255, 0.3);
            border-radius: 12px;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .leaderboard-item {
                padding: 1rem;
                flex-wrap: wrap;
            }
            
            .rank-section {
                width: 60px;
            }
            
            .leaderboard-rank {
                font-size: 1.2rem;
            }
            
            .user-section {
                margin-left: 0.5rem;
            }
            
            .user-stats {
                flex-direction: column;
                gap: 0.3rem;
            }
            
            .points-section {
                width: 100%;
                text-align: center;
                margin-top: 0.5rem;
            }
            
            .leaderboard-points {
                align-items: center;
            }
        }
        
        /* Animation for rank changes */
        @keyframes rankUp {
            0% { transform: translateY(20px); opacity: 0; }
            100% { transform: translateY(0); opacity: 1; }
        }
        
        .leaderboard-item {
            animation: rankUp 0.5s ease forwards;
        }
        
        .leaderboard-item:nth-child(1) { animation-delay: 0.1s; }
        .leaderboard-item:nth-child(2) { animation-delay: 0.2s; }
        .leaderboard-item:nth-child(3) { animation-delay: 0.3s; }
        </style>
        <?php
        return ob_get_clean();
    }
    
    /**
     * User stats shortcode
     */
    public function shortcode_user_stats($atts) {
        $atts = shortcode_atts(array(
            'user_id' => '',
            'show_progress' => true,
            'show_recent' => true,
            'recent_limit' => 5
        ), $atts);
        
        // Determine user ID
        $user_id = '';
        if ($atts['user_id']) {
            $user_id = intval($atts['user_id']);
        } elseif (is_user_logged_in()) {
            $user_id = get_current_user_id();
        } else {
            return '<p class="ctf-login-required">يجب تسجيل الدخول لعرض الإحصائيات - Please login to view statistics</p>';
        }
        
        $user = get_userdata($user_id);
        if (!$user) {
            return '<p class="ctf-error">المستخدم غير موجود - User not found</p>';
        }
        
        global $wpdb;
        
        // Get user's progress statistics
        $stats = $wpdb->get_row($wpdb->prepare("
            SELECT 
                COUNT(*) as challenges_solved,
                SUM(points_earned) as total_points,
                MIN(completed_at) as first_solve,
                MAX(completed_at) as last_solve
            FROM {$wpdb->prefix}ctf_user_progress 
            WHERE user_id = %d
        ", $user_id));
        
        // Get total available challenges and points
        $totals = $wpdb->get_row("
            SELECT 
                COUNT(*) as total_challenges,
                SUM(points) as total_points_available
            FROM {$wpdb->prefix}ctf_challenges 
            WHERE status = 'active'
        ");
        
        // Get user's rank
        $rank = $wpdb->get_var($wpdb->prepare("
            SELECT COUNT(*) + 1
            FROM (
                SELECT 
                    SUM(points_earned) as user_points,
                    COUNT(*) as user_solved,
                    MAX(completed_at) as user_last_activity
                FROM {$wpdb->prefix}ctf_user_progress 
                GROUP BY user_id
                HAVING user_points > %d 
                    OR (user_points = %d AND user_solved > %d)
                    OR (user_points = %d AND user_solved = %d AND user_last_activity < %s)
            ) as ranked_users
        ", 
        $stats->total_points ?: 0,
        $stats->total_points ?: 0,
        $stats->challenges_solved ?: 0,
        $stats->total_points ?: 0,
        $stats->challenges_solved ?: 0,
        $stats->last_solve ?: '1970-01-01'
        ));
        
        // Get category-wise progress
        $category_progress = $wpdb->get_results($wpdb->prepare("
            SELECT 
                cat.name as category_name,
                cat.icon as category_icon,
                COUNT(DISTINCT c.id) as total_challenges,
                COUNT(DISTINCT p.challenge_id) as solved_challenges,
                SUM(DISTINCT p.points_earned) as category_points
            FROM {$wpdb->prefix}ctf_categories cat
            LEFT JOIN {$wpdb->prefix}ctf_challenges c ON cat.id = c.category_id AND c.status = 'active'
            LEFT JOIN {$wpdb->prefix}ctf_user_progress p ON c.id = p.challenge_id AND p.user_id = %d
            GROUP BY cat.id, cat.name, cat.icon
            ORDER BY category_points DESC, solved_challenges DESC
        ", $user_id));
        
        // Get recent achievements
        $recent_achievements = array();
        if ($atts['show_recent'] && $stats->challenges_solved > 0) {
            $recent_achievements = $wpdb->get_results($wpdb->prepare("
                SELECT 
                    c.title,
                    c.difficulty,
                    c.points,
                    p.points_earned,
                    p.completed_at,
                    cat.name as category_name,
                    cat.icon as category_icon
                FROM {$wpdb->prefix}ctf_user_progress p
                JOIN {$wpdb->prefix}ctf_challenges c ON p.challenge_id = c.id
                JOIN {$wpdb->prefix}ctf_categories cat ON c.category_id = cat.id
                WHERE p.user_id = %d
                ORDER BY p.completed_at DESC
                LIMIT %d
            ", $user_id, intval($atts['recent_limit'])));
        }
        
        ob_start();
        ?>
        <div class="ctf-user-stats-container">
            <div class="user-stats-header">
                <div class="user-avatar">
                    <?php echo get_avatar($user_id, 80); ?>
                </div>
                <div class="user-info">
                    <h3><?php echo esc_html($user->display_name); ?></h3>
                    <p class="user-title">CTF المتسابق - CTF Challenger</p>
                    <?php if ($rank): ?>
                    <div class="user-rank">
                        <i class="fas fa-medal"></i>
                        المرتبة #<?php echo $rank; ?> - Rank #<?php echo $rank; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="ctf-user-stats">
                <div class="stat-card total-points">
                    <div class="stat-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-value"><?php echo number_format($stats->total_points ?: 0); ?></span>
                        <span class="stat-label">إجمالي النقاط - Total XP</span>
                        <?php if ($totals->total_points_available): ?>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?php echo min(100, (($stats->total_points ?: 0) / $totals->total_points_available) * 100); ?>%"></div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="stat-card solved-challenges">
                    <div class="stat-icon">
                        <i class="fas fa-flag"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-value"><?php echo $stats->challenges_solved ?: 0; ?></span>
                        <span class="stat-sub"><?php echo $totals->total_challenges; ?> من</span>
                        <span class="stat-label">تحدي منجز - Challenges</span>
                        <?php if ($totals->total_challenges): ?>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?php echo (($stats->challenges_solved ?: 0) / $totals->total_challenges) * 100; ?>%"></div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="stat-card completion-rate">
                    <div class="stat-icon">
                        <i class="fas fa-percentage"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-value">
                            <?php echo $totals->total_challenges ? number_format((($stats->challenges_solved ?: 0) / $totals->total_challenges) * 100, 1) : 0; ?>%
                        </span>
                        <span class="stat-label">معدل الإنجاز - Completion</span>
                    </div>
                </div>
                
                <div class="stat-card activity-streak">
                    <div class="stat-icon">
                        <i class="fas fa-fire"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-value">
                            <?php 
                            if ($stats->last_solve) {
                                $days_since = floor((current_time('timestamp') - strtotime($stats->last_solve)) / DAY_IN_SECONDS);
                                echo $days_since == 0 ? 'اليوم' : ($days_since == 1 ? 'أمس' : $days_since . ' أيام');
                            } else {
                                echo 'لا يوجد';
                            }
                            ?>
                        </span>
                        <span class="stat-label">آخر نشاط - Last Active</span>
                    </div>
                </div>
            </div>
            
            <?php if ($atts['show_progress'] && $category_progress): ?>
            <div class="category-progress-section">
                <h4><i class="fas fa-chart-pie"></i> التقدم حسب القسم - Progress by Category</h4>
                <div class="category-progress-grid">
                    <?php foreach ($category_progress as $category): ?>
                        <?php
                        $progress_percentage = $category->total_challenges > 0 ? 
                            ($category->solved_challenges / $category->total_challenges) * 100 : 0;
                        ?>
                        <div class="category-progress-item">
                            <div class="category-header">
                                <div class="category-icon">
                                    <i class="<?php echo esc_attr($category->category_icon); ?>"></i>
                                </div>
                                <div class="category-info">
                                    <h5><?php echo esc_html($category->category_name); ?></h5>
                                    <span class="category-stats">
                                        <?php echo $category->solved_challenges; ?>/<?php echo $category->total_challenges; ?> تحدي
                                    </span>
                                </div>
                                <div class="category-points">
                                    <?php echo number_format($category->category_points ?: 0); ?> XP
                                </div>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: <?php echo $progress_percentage; ?>%"></div>
                            </div>
                            <div class="progress-text">
                                <?php echo number_format($progress_percentage, 1); ?>% مكتمل
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if ($atts['show_recent'] && $recent_achievements): ?>
            <div class="recent-achievements-section">
                <h4><i class="fas fa-trophy"></i> الإنجازات الأخيرة - Recent Achievements</h4>
                <div class="achievements-list">
                    <?php foreach ($recent_achievements as $achievement): ?>
                        <div class="achievement-item">
                            <div class="achievement-icon">
                                <i class="<?php echo esc_attr($achievement->category_icon); ?>"></i>
                            </div>
                            <div class="achievement-content">
                                <h5><?php echo esc_html($achievement->title); ?></h5>
                                <div class="achievement-meta">
                                    <span class="category"><?php echo esc_html($achievement->category_name); ?></span>
                                    <span class="difficulty <?php echo strtolower($achievement->difficulty); ?>">
                                        <?php echo esc_html($achievement->difficulty); ?>
                                    </span>
                                </div>
                            </div>
                            <div class="achievement-reward">
                                <span class="points">+<?php echo $achievement->points_earned; ?> XP</span>
                                <span class="date">
                                    <?php echo human_time_diff(strtotime($achievement->completed_at), current_time('timestamp')); ?> مضت
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <style>
        .ctf-user-stats-container {
            margin: 2rem 0;
        }
        
        .user-stats-header {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            padding: 2rem;
            background: linear-gradient(135deg, var(--dark-bg, #1a1a2e) 0%, var(--secondary-color, #16213e) 100%);
            border: 1px solid rgba(0, 212, 255, 0.3);
            border-radius: 15px;
            margin-bottom: 2rem;
            color: var(--light-text, #ffffff);
        }
        
        .user-avatar img {
            border-radius: 50%;
            border: 3px solid var(--primary-color, #00d4ff);
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.3);
        }
        
        .user-info h3 {
            margin: 0 0 0.5rem 0;
            color: var(--primary-color, #00d4ff);
            font-size: 1.5rem;
        }
        
        .user-title {
            color: var(--gray-text, #a0a0a0);
            margin: 0 0 0.5rem 0;
            font-style: italic;
        }
        
        .user-rank {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--success-color, #00ff88);
            font-weight: bold;
        }
        
        .ctf-user-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: linear-gradient(135deg, var(--dark-bg, #1a1a2e) 0%, var(--secondary-color, #16213e) 100%);
            border: 1px solid rgba(0, 212, 255, 0.3);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            color: var(--light-text, #ffffff);
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary-color, #00d4ff);
            box-shadow: 0 10px 30px rgba(0, 212, 255, 0.2);
        }
        
        .stat-icon {
            font-size: 2rem;
            color: var(--primary-color, #00d4ff);
            margin-bottom: 1rem;
        }
        
        .stat-value {
            display: block;
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--success-color, #00ff88);
            margin-bottom: 0.5rem;
        }
        
        .stat-sub {
            font-size: 0.9rem;
            color: var(--gray-text, #a0a0a0);
            margin-left: 0.5rem;
        }
        
        .stat-label {
            color: var(--gray-text, #a0a0a0);
            font-size: 0.9rem;
            display: block;
            margin-top: 0.5rem;
        }
        
        .progress-bar {
            background: rgba(0, 0, 0, 0.3);
            height: 8px;
            border-radius: 4px;
            overflow: hidden;
            margin: 10px 0;
        }
        
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary-color, #00d4ff), var(--success-color, #00ff88));
            border-radius: 4px;
            transition: width 1s ease;
        }
        
        .category-progress-section,
        .recent-achievements-section {
            margin-top: 2rem;
        }
        
        .category-progress-section h4,
        .recent-achievements-section h4 {
            color: var(--primary-color, #00d4ff);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .category-progress-grid {
            display: grid;
            gap: 1rem;
        }
        
        .category-progress-item {
            background: rgba(26, 26, 46, 0.8);
            border: 1px solid rgba(0, 212, 255, 0.2);
            border-radius: 10px;
            padding: 1.5rem;
            color: var(--light-text, #ffffff);
        }
        
        .category-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .category-icon {
            font-size: 1.5rem;
            color: var(--primary-color, #00d4ff);
            width: 40px;
            text-align: center;
        }
        
        .category-info {
            flex: 1;
        }
        
        .category-info h5 {
            margin: 0 0 0.3rem 0;
            color: var(--light-text, #ffffff);
        }
        
        .category-stats {
            color: var(--gray-text, #a0a0a0);
            font-size: 0.9rem;
        }
        
        .category-points {
            color: var(--success-color, #00ff88);
            font-weight: bold;
            font-size: 1.1rem;
        }
        
        .progress-text {
            text-align: center;
            color: var(--gray-text, #a0a0a0);
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }
        
        .achievements-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .achievement-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            background: rgba(26, 26, 46, 0.8);
            border: 1px solid rgba(0, 212, 255, 0.2);
            border-radius: 10px;
            color: var(--light-text, #ffffff);
            transition: all 0.3s ease;
        }
        
        .achievement-item:hover {
            border-color: var(--primary-color, #00d4ff);
            transform: translateX(5px);
        }
        
        .achievement-icon {
            font-size: 1.5rem;
            color: var(--success-color, #00ff88);
            width: 40px;
            text-align: center;
        }
        
        .achievement-content {
            flex: 1;
        }
        
        .achievement-content h5 {
            margin: 0 0 0.5rem 0;
            color: var(--light-text, #ffffff);
        }
        
        .achievement-meta {
            display: flex;
            gap: 1rem;
            font-size: 0.9rem;
        }
        
        .achievement-meta .category {
            color: var(--primary-color, #00d4ff);
        }
        
        .achievement-meta .difficulty {
            padding: 0.2rem 0.5rem;
            border-radius: 10px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .difficulty.beginner { background: #4caf50; color: white; }
        .difficulty.easy { background: #8bc34a; color: white; }
        .difficulty.medium { background: #ff9800; color: white; }
        .difficulty.hard { background: #f44336; color: white; }
        .difficulty.expert { background: #9c27b0; color: white; }
        
        .achievement-reward {
            text-align: right;
        }
        
        .achievement-reward .points {
            display: block;
            color: var(--success-color, #00ff88);
            font-weight: bold;
            font-size: 1.1rem;
        }
        
        .achievement-reward .date {
            display: block;
            color: var(--gray-text, #a0a0a0);
            font-size: 0.8rem;
            margin-top: 0.2rem;
        }
        
        .ctf-login-required,
        .ctf-error {
            text-align: center;
            padding: 3rem;
            color: var(--accent-color, #e94560);
            font-size: 1.2rem;
            background: rgba(233, 69, 96, 0.1);
            border: 2px dashed rgba(233, 69, 96, 0.3);
            border-radius: 12px;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .user-stats-header {
                flex-direction: column;
                text-align: center;
            }
            
            .ctf-user-stats {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            }
            
            .category-header {
                flex-wrap: wrap;
            }
            
            .achievement-item {
                flex-direction: column;
                text-align: center;
            }
            
            .achievement-reward {
                text-align: center;
            }
        }
        </style>
        <?php
        return ob_get_clean();
    }
    
    /**
     * Get file icon based on file type
     */
    private function get_file_icon($file_type) {
        $file_type = strtolower($file_type);
        
        $icon_map = array(
            'pdf' => 'pdf',
            'txt' => 'text',
            'doc' => 'word',
            'docx' => 'word',
            'zip' => 'archive',
            'rar' => 'archive',
            '7z' => 'archive',
            'tar' => 'archive',
            'gz' => 'archive',
            'png' => 'image',
            'jpg' => 'image',
            'jpeg' => 'image',
            'gif' => 'image',
            'bmp' => 'image',
            'csv' => 'csv',
            'xls' => 'excel',
            'xlsx' => 'excel',
            'json' => 'code',
            'xml' => 'code',
            'sql' => 'code',
            'py' => 'code',
            'js' => 'code',
            'html' => 'code',
            'php' => 'code',
            'cpp' => 'code',
            'c' => 'code',
            'java' => 'code'
        );
        
        return isset($icon_map[$file_type]) ? $icon_map[$file_type] : 'file';
    }
    
    /**
     * Initialize AJAX handlers
     */
    private function init_ajax() {
        add_action('wp_ajax_ctf_submit_flag', array($this, 'ajax_submit_flag'));
        add_action('wp_ajax_nopriv_ctf_submit_flag', array($this, 'ajax_submit_flag'));
        add_action('wp_ajax_ctf_delete_challenge_file', array($this, 'ajax_delete_challenge_file'));
        add_action('wp_ajax_ctf_get_user_details', array($this, 'ajax_get_user_details'));
        add_action('wp_ajax_ctf_export_data', array($this, 'ajax_export_data'));
        
        // Additional frontend AJAX handlers
        add_action('wp_ajax_ctf_get_challenge_details', array($this, 'ajax_get_challenge_details'));
        add_action('wp_ajax_nopriv_ctf_get_challenge_details', array($this, 'ajax_get_challenge_details'));
        add_action('wp_ajax_ctf_get_user_progress', array($this, 'ajax_get_user_progress'));
        add_action('wp_ajax_nopriv_ctf_get_user_progress', array($this, 'ajax_get_user_progress'));
        add_action('wp_ajax_ctf_track_download', array($this, 'ajax_track_download'));
        add_action('wp_ajax_nopriv_ctf_track_download', array($this, 'ajax_track_download'));
        add_action('wp_ajax_ctf_get_category_challenges', array($this, 'ajax_get_category_challenges'));
        add_action('wp_ajax_nopriv_ctf_get_category_challenges', array($this, 'ajax_get_category_challenges'));
    }
    
    /**
     * AJAX flag submission handler
     */
    public function ajax_submit_flag() {
        // Check nonce
        if (!wp_verify_nonce($_POST['nonce'], 'ctf_ajax_nonce')) {
            wp_send_json_error(array('message' => 'Invalid nonce'));
        }
        
        // Check if user is logged in
        if (!is_user_logged_in()) {
            wp_send_json_error(array('message' => 'You must be logged in to submit flags'));
        }
        
        $challenge_id = intval($_POST['challenge_id']);
        $submitted_flag = trim(sanitize_text_field($_POST['flag']));
        $user_id = get_current_user_id();
        
        global $wpdb;
        
        // Get challenge details
        $challenge = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}ctf_challenges WHERE id = %d AND status = 'active'",
            $challenge_id
        ));
        
        if (!$challenge) {
            wp_send_json_error(array('message' => 'Challenge not found or inactive'));
        }
        
        // Check if user already completed this challenge
        $existing_progress = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}ctf_user_progress WHERE user_id = %d AND challenge_id = %d",
            $user_id,
            $challenge_id
        ));
        
        if ($existing_progress) {
            wp_send_json_error(array('message' => 'You have already completed this challenge'));
        }
        
        // Check flag answer
        $is_correct = false;
        
        // Support multiple flag formats
        if (strtolower($challenge->flag_format) === 'exact') {
            $is_correct = ($submitted_flag === $challenge->flag_answer);
        } else if (strtolower($challenge->flag_format) === 'case_insensitive') {
            $is_correct = (strtolower($submitted_flag) === strtolower($challenge->flag_answer));
        } else {
            // Default to exact match
            $is_correct = ($submitted_flag === $challenge->flag_answer);
        }
        
        if ($is_correct) {
            // Record successful completion
            $result = $wpdb->insert(
                $wpdb->prefix . 'ctf_user_progress',
                array(
                    'user_id' => $user_id,
                    'challenge_id' => $challenge_id,
                    'flag_submitted' => $submitted_flag,
                    'points_earned' => $challenge->points,
                    'completed_at' => current_time('mysql')
                ),
                array('%d', '%d', '%s', '%d', '%s')
            );
            
            if ($result) {
                wp_send_json_success(array(
                    'correct' => true,
                    'message' => 'Correct! Challenge completed successfully!',
                    'points' => $challenge->points,
                    'challenge_title' => $challenge->title
                ));
            } else {
                wp_send_json_error(array('message' => 'Error recording progress'));
            }
        } else {
            wp_send_json_success(array(
                'correct' => false,
                'message' => 'Incorrect flag. Try again!'
            ));
        }
    }
    
    /**
     * AJAX delete challenge file handler
     */
    public function ajax_delete_challenge_file() {
        if (!wp_verify_nonce($_POST['nonce'], 'ctf_admin_nonce') || !current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Permission denied'));
        }
        
        $file_id = intval($_POST['file_id']);
        
        global $wpdb;
        
        // Get file info
        $file = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}ctf_files WHERE id = %d",
            $file_id
        ));
        
        if (!$file) {
            wp_send_json_error(array('message' => 'File not found'));
        }
        
        // Delete physical file
        $upload_dir = wp_upload_dir();
        $file_path = $upload_dir['basedir'] . '/ctf-challenges/' . $file->file_path;
        if (file_exists($file_path)) {
            unlink($file_path);
        }
        
        // Delete from database
        $result = $wpdb->delete(
            $wpdb->prefix . 'ctf_files',
            array('id' => $file_id),
            array('%d')
        );
        
        if ($result) {
            wp_send_json_success(array('message' => 'File deleted successfully'));
        } else {
            wp_send_json_error(array('message' => 'Failed to delete file from database'));
        }
    }
    
    /**
     * AJAX get user details handler
     */
    public function ajax_get_user_details() {
        if (!wp_verify_nonce($_POST['nonce'], 'ctf_admin_nonce') || !current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Permission denied'));
        }
        
        $user_id = intval($_POST['user_id']);
        $user = get_userdata($user_id);
        
        if (!$user) {
            wp_send_json_error(array('message' => 'User not found'));
        }
        
        global $wpdb;
        
        // Get user's completed challenges
        $user_progress = $wpdb->get_results($wpdb->prepare("
            SELECT 
                p.*,
                c.title as challenge_title,
                c.difficulty,
                c.points,
                cat.name as category_name
            FROM {$wpdb->prefix}ctf_user_progress p
            LEFT JOIN {$wpdb->prefix}ctf_challenges c ON p.challenge_id = c.id
            LEFT JOIN {$wpdb->prefix}ctf_categories cat ON c.category_id = cat.id
            WHERE p.user_id = %d
            ORDER BY p.completed_at DESC
        ", $user_id));
        
        $html = '<div class="ctf-user-details">';
        $html .= '<div class="ctf-user-header">';
        $html .= '<h3>' . esc_html($user->display_name) . '</h3>';
        $html .= '<p>Email: ' . esc_html($user->user_email) . '</p>';
        $html .= '</div>';
        
        if (!empty($user_progress)) {
            $html .= '<h4>Completed Challenges (' . count($user_progress) . ')</h4>';
            $html .= '<div class="ctf-user-challenges">';
            
            foreach ($user_progress as $progress) {
                $html .= '<div class="ctf-challenge-item">';
                $html .= '<strong>' . esc_html($progress->challenge_title) . '</strong>';
                $html .= '<span class="ctf-category">' . esc_html($progress->category_name) . '</span>';
                $html .= '<span class="ctf-difficulty ctf-difficulty-' . strtolower($progress->difficulty) . '">' . $progress->difficulty . '</span>';
                $html .= '<span class="ctf-points">+' . $progress->points_earned . ' XP</span>';
                $html .= '<span class="ctf-date">' . date('M j, Y g:i A', strtotime($progress->completed_at)) . '</span>';
                $html .= '</div>';
            }
            
            $html .= '</div>';
        } else {
            $html .= '<p>No challenges completed yet.</p>';
        }
        
        $html .= '</div>';
        
        wp_send_json_success(array('html' => $html));
    }
    
    /**
     * AJAX export data handler
     */
    public function ajax_export_data() {
        if (!wp_verify_nonce($_POST['nonce'], 'ctf_admin_nonce') || !current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Permission denied'));
        }
        
        $export_type = sanitize_text_field($_POST['export_type']);
        
        global $wpdb;
        $data = array();
        
        switch ($export_type) {
            case 'all':
                $data['categories'] = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}ctf_categories ORDER BY display_order");
                $data['challenges'] = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}ctf_challenges ORDER BY category_id, id");
                $data['files'] = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}ctf_files ORDER BY challenge_id");
                $data['progress'] = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}ctf_user_progress ORDER BY completed_at DESC");
                break;
                
            case 'categories':
                $data['categories'] = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}ctf_categories ORDER BY display_order");
                break;
                
            case 'challenges':
                $data['challenges'] = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}ctf_challenges ORDER BY category_id, id");
                $data['files'] = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}ctf_files ORDER BY challenge_id");
                break;
                
            case 'progress':
                $data['progress'] = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}ctf_user_progress ORDER BY completed_at DESC");
                break;
        }
        
        $filename = 'ctf-' . $export_type . '-' . date('Y-m-d') . '.json';
        
        wp_send_json_success(array(
            'data' => $data,
            'filename' => $filename
        ));
    }
    
    /**
     * AJAX get challenge details handler
     */
    public function ajax_get_challenge_details() {
        if (!wp_verify_nonce($_POST['nonce'], 'ctf_ajax_nonce')) {
            wp_send_json_error(array('message' => 'Invalid nonce'));
        }
        
        $challenge_id = intval($_POST['challenge_id']);
        
        global $wpdb;
        
        $challenge = $wpdb->get_row($wpdb->prepare(
            "SELECT c.*, cat.name as category_name, cat.icon as category_icon 
             FROM {$wpdb->prefix}ctf_challenges c
             LEFT JOIN {$wpdb->prefix}ctf_categories cat ON c.category_id = cat.id
             WHERE c.id = %d AND c.status = 'active'",
            $challenge_id
        ));
        
        if (!$challenge) {
            wp_send_json_error(array('message' => 'Challenge not found'));
        }
        
        // Get challenge files
        $files = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}ctf_files WHERE challenge_id = %d",
            $challenge_id
        ));
        
        $file_data = array();
        if ($files) {
            foreach ($files as $file) {
                $file_data[] = array(
                    'id' => $file->id,
                    'name' => $file->file_name,
                    'size' => size_format($file->file_size),
                    'type' => $file->file_type,
                    'url' => wp_upload_dir()['baseurl'] . '/ctf-challenges/' . $file->file_path
                );
            }
        }
        
        wp_send_json_success(array(
            'id' => $challenge->id,
            'title' => $challenge->title,
            'description' => $challenge->description,
            'difficulty' => $challenge->difficulty,
            'points' => $challenge->points,
            'category' => $challenge->category_name,
            'files' => $file_data
        ));
    }
    
    /**
     * AJAX get user progress handler
     */
    public function ajax_get_user_progress() {
        if (!wp_verify_nonce($_POST['nonce'], 'ctf_ajax_nonce')) {
            wp_send_json_error(array('message' => 'Invalid nonce'));
        }
        
        if (!is_user_logged_in()) {
            wp_send_json_error(array('message' => 'Not logged in'));
        }
        
        $user_id = get_current_user_id();
        
        global $wpdb;
        
        $solved_challenges = $wpdb->get_col($wpdb->prepare(
            "SELECT challenge_id FROM {$wpdb->prefix}ctf_user_progress WHERE user_id = %d",
            $user_id
        ));
        
        wp_send_json_success(array(
            'solved' => $solved_challenges,
            'user_id' => $user_id
        ));
    }
    
    /**
     * AJAX track download handler
     */
    public function ajax_track_download() {
        if (!wp_verify_nonce($_POST['nonce'], 'ctf_ajax_nonce')) {
            wp_send_json_error(array('message' => 'Invalid nonce'));
        }
        
        $file_id = intval($_POST['file_id']);
        $file_name = sanitize_text_field($_POST['file_name']);
        
        // Log download (you can extend this to save to database if needed)
        error_log("CTF File Download: File ID {$file_id}, Name: {$file_name}, User: " . (is_user_logged_in() ? get_current_user_id() : 'Anonymous'));
        
        wp_send_json_success(array('message' => 'Download tracked'));
    }
    
    /**
     * AJAX get category challenges handler
     */
    public function ajax_get_category_challenges() {
        if (!wp_verify_nonce($_POST['nonce'], 'ctf_ajax_nonce')) {
            wp_send_json_error(array('message' => 'Invalid nonce'));
        }
        
        $category_id = intval($_POST['category_id']);
        
        if (!$category_id) {
            wp_send_json_error(array('message' => 'Invalid category ID'));
        }
        
        // Get attributes if provided
        $atts = isset($_POST['atts']) ? json_decode(stripslashes($_POST['atts']), true) : array();
        $atts['category'] = $category_id;
        
        // Build shortcode string
        $shortcode_string = '[ctf_challenges';
        foreach ($atts as $key => $value) {
            $shortcode_string .= ' ' . $key . '="' . esc_attr($value) . '"';
        }
        $shortcode_string .= ']';
        
        // Generate challenges shortcode output
        $shortcode_output = do_shortcode($shortcode_string);
        
        wp_send_json_success(array('html' => $shortcode_output));
    }
    

    
    /**
     * Enqueue frontend assets
     */
    public function enqueue_frontend_assets() {
        wp_enqueue_style(
            'ctf-challenges-frontend',
            CTF_CHALLENGES_PLUGIN_URL . 'assets/css/frontend.css',
            array(),
            CTF_CHALLENGES_VERSION
        );
        
        wp_enqueue_script(
            'ctf-challenges-frontend',
            CTF_CHALLENGES_PLUGIN_URL . 'assets/js/frontend.js',
            array('jquery'),
            CTF_CHALLENGES_VERSION,
            true
        );
        
        wp_localize_script('ctf-challenges-frontend', 'ctf_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('ctf_ajax_nonce'),
            'user_id' => is_user_logged_in() ? get_current_user_id() : 0,
            'is_logged_in' => is_user_logged_in()
        ));
    }
    
    /**
     * Enqueue admin assets
     */
    public function enqueue_admin_assets($hook) {
        if (strpos($hook, 'ctf') === false) {
            return;
        }
        
        wp_enqueue_style(
            'ctf-challenges-admin',
            CTF_CHALLENGES_PLUGIN_URL . 'assets/css/admin.css',
            array(),
            CTF_CHALLENGES_VERSION
        );
        
        wp_enqueue_script(
            'ctf-challenges-admin',
            CTF_CHALLENGES_PLUGIN_URL . 'assets/js/admin.js',
            array('jquery'),
            CTF_CHALLENGES_VERSION,
            true
        );
    }
}

// Initialize the plugin
new CTF_Challenges_Pro();

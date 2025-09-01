<?php
/**
 * Plugin Name: CyberSec Experience System
 * Plugin URI: https://cybersecpro.com
 * Description: نظام نقاط الخبرة المتقدم للمنصة مع تتبع الوقت والمستويات
 * Version: 1.0.0
 * Author: CyberSec Team
 * License: GPL v2 or later
 */

// منع الوصول المباشر
if (!defined('ABSPATH')) {
    exit;
}

// تعريف الثوابت
define('CYBERSEC_EXP_PLUGIN_URL', plugin_dir_url(__FILE__));
define('CYBERSEC_EXP_PLUGIN_PATH', plugin_dir_path(__FILE__));

/**
 * فئة نظام الخبرة الرئيسية
 */
class CyberSecExperienceSystem {
    
    public function __construct() {
        add_action('init', array($this, 'init'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('wp_ajax_start_reading_session', array($this, 'start_reading_session'));
        add_action('wp_ajax_end_reading_session', array($this, 'end_reading_session'));
        add_action('wp_ajax_get_user_stats', array($this, 'get_user_stats'));
        add_action('wp_ajax_complete_challenge', array($this, 'complete_challenge'));
        
        // Shortcodes
        add_shortcode('experience_dashboard', array($this, 'experience_dashboard_shortcode'));
        add_shortcode('reading_timer', array($this, 'reading_timer_shortcode'));
        add_shortcode('user_achievements', array($this, 'user_achievements_shortcode'));
        
        // إنشاء الجداول عند التفعيل
        register_activation_hook(__FILE__, array($this, 'create_tables'));
    }
    
    public function init() {
        // إضافة قوائم إدارية
        add_action('admin_menu', array($this, 'add_admin_menu'));
        
        // إضافة أعمدة مخصصة لجدول المستخدمين
        add_filter('manage_users_columns', array($this, 'add_user_columns'));
        add_filter('manage_users_custom_column', array($this, 'show_user_column_content'), 10, 3);
    }
    
    public function enqueue_scripts() {
        wp_enqueue_script('cybersec-experience', CYBERSEC_EXP_PLUGIN_URL . 'js/experience.js', array('jquery'), '1.0.0', true);
        wp_enqueue_style('cybersec-experience', CYBERSEC_EXP_PLUGIN_URL . 'css/experience.css', array(), '1.0.0');
        
        wp_localize_script('cybersec-experience', 'cybersec_exp_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('cybersec_exp_nonce'),
            'user_id' => get_current_user_id(),
        ));
    }
    
    /**
     * إنشاء جداول قاعدة البيانات
     */
    public function create_tables() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        
        // جدول جلسات القراءة
        $table_sessions = $wpdb->prefix . 'reading_sessions';
        $sql_sessions = "CREATE TABLE $table_sessions (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            user_id bigint(20) NOT NULL,
            start_time datetime NOT NULL,
            end_time datetime DEFAULT NULL,
            duration int(11) DEFAULT 0,
            points_earned int(11) DEFAULT 0,
            page_url varchar(255) DEFAULT '',
            session_type varchar(50) DEFAULT 'reading',
            PRIMARY KEY (id),
            KEY user_id (user_id),
            KEY start_time (start_time)
        ) $charset_collate;";
        
        // جدول الإنجازات
        $table_achievements = $wpdb->prefix . 'user_achievements';
        $sql_achievements = "CREATE TABLE $table_achievements (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            user_id bigint(20) NOT NULL,
            achievement_id varchar(100) NOT NULL,
            achievement_name varchar(255) NOT NULL,
            description text,
            points_reward int(11) DEFAULT 0,
            earned_date datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY user_achievement (user_id, achievement_id)
        ) $charset_collate;";
        
        // جدول التحديات اليومية
        $table_daily_challenges = $wpdb->prefix . 'daily_challenges';
        $sql_daily_challenges = "CREATE TABLE $table_daily_challenges (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            challenge_date date NOT NULL,
            challenge_type varchar(50) NOT NULL,
            challenge_title varchar(255) NOT NULL,
            challenge_description text,
            points_reward int(11) DEFAULT 50,
            required_action varchar(100) NOT NULL,
            target_value int(11) DEFAULT 1,
            PRIMARY KEY (id),
            UNIQUE KEY date_type (challenge_date, challenge_type)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql_sessions);
        dbDelta($sql_achievements);
        dbDelta($sql_daily_challenges);
        
        // إنشاء التحديات اليومية الأولى
        $this->create_daily_challenges();
    }
    
    /**
     * إنشاء التحديات اليومية
     */
    public function create_daily_challenges() {
        global $wpdb;
        $table_daily_challenges = $wpdb->prefix . 'daily_challenges';
        
        $today = date('Y-m-d');
        
        $challenges = array(
            array(
                'challenge_date' => $today,
                'challenge_type' => 'reading_time',
                'challenge_title' => 'قارئ نشط',
                'challenge_description' => 'اقرأ لمدة 30 دقيقة متواصلة',
                'points_reward' => 100,
                'required_action' => 'read_minutes',
                'target_value' => 30
            ),
            array(
                'challenge_date' => $today,
                'challenge_type' => 'article_read',
                'challenge_title' => 'مستكشف المعرفة',
                'challenge_description' => 'اقرأ 3 مقالات مختلفة',
                'points_reward' => 75,
                'required_action' => 'read_articles',
                'target_value' => 3
            ),
            array(
                'challenge_date' => $today,
                'challenge_type' => 'login_streak',
                'challenge_title' => 'الالتزام اليومي',
                'challenge_description' => 'سجل دخول لمدة 7 أيام متتالية',
                'points_reward' => 200,
                'required_action' => 'daily_login',
                'target_value' => 7
            )
        );
        
        foreach ($challenges as $challenge) {
            $wpdb->replace($table_daily_challenges, $challenge);
        }
    }
    
    /**
     * بدء جلسة قراءة
     */
    public function start_reading_session() {
        if (!wp_verify_nonce($_POST['nonce'], 'cybersec_exp_nonce')) {
            wp_send_json_error('خطأ في الأمان');
            return;
        }
        
        if (!is_user_logged_in()) {
            wp_send_json_error('يجب تسجيل الدخول');
            return;
        }
        
        $user_id = get_current_user_id();
        $page_url = sanitize_url($_POST['page_url'] ?? '');
        
        global $wpdb;
        $table_sessions = $wpdb->prefix . 'reading_sessions';
        
        // إنهاء أي جلسة مفتوحة
        $wpdb->update(
            $table_sessions,
            array(
                'end_time' => current_time('mysql'),
                'duration' => 0
            ),
            array(
                'user_id' => $user_id,
                'end_time' => null
            ),
            array('%s', '%d'),
            array('%d', '%s')
        );
        
        // بدء جلسة جديدة
        $session_id = $wpdb->insert(
            $table_sessions,
            array(
                'user_id' => $user_id,
                'start_time' => current_time('mysql'),
                'page_url' => $page_url,
                'session_type' => 'reading'
            ),
            array('%d', '%s', '%s', '%s')
        );
        
        if ($session_id) {
            wp_send_json_success(array(
                'session_id' => $wpdb->insert_id,
                'start_time' => current_time('timestamp')
            ));
        } else {
            wp_send_json_error('فشل في بدء الجلسة');
        }
    }
    
    /**
     * إنهاء جلسة قراءة
     */
    public function end_reading_session() {
        if (!wp_verify_nonce($_POST['nonce'], 'cybersec_exp_nonce')) {
            wp_send_json_error('خطأ في الأمان');
            return;
        }
        
        if (!is_user_logged_in()) {
            wp_send_json_error('يجب تسجيل الدخول');
            return;
        }
        
        $user_id = get_current_user_id();
        $session_id = intval($_POST['session_id'] ?? 0);
        
        global $wpdb;
        $table_sessions = $wpdb->prefix . 'reading_sessions';
        $table_experience = $wpdb->prefix . 'user_experience';
        
        // الحصول على بيانات الجلسة
        $session = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table_sessions WHERE id = %d AND user_id = %d AND end_time IS NULL",
            $session_id, $user_id
        ));
        
        if (!$session) {
            wp_send_json_error('جلسة غير صحيحة');
            return;
        }
        
        // حساب المدة بالدقائق
        $start_time = strtotime($session->start_time);
        $end_time = current_time('timestamp');
        $duration = round(($end_time - $start_time) / 60);
        
        // حساب النقاط (50 نقطة لكل ساعة)
        $base_points = floor($duration / 60 * 50);
        
        // تطبيق المضاعف اليومي
        $multiplier = $this->get_daily_multiplier($user_id);
        $final_points = $base_points * $multiplier;
        
        // تحديث الجلسة
        $wpdb->update(
            $table_sessions,
            array(
                'end_time' => current_time('mysql'),
                'duration' => $duration,
                'points_earned' => $final_points
            ),
            array('id' => $session_id),
            array('%s', '%d', '%d'),
            array('%d')
        );
        
        // إضافة النقاط للمستخدم
        if ($final_points > 0) {
            $this->add_experience_points($user_id, $final_points, 'reading_session');
        }
        
        // التحقق من الإنجازات
        $this->check_achievements($user_id);
        
        // التحقق من التحديات اليومية
        $this->check_daily_challenges($user_id);
        
        wp_send_json_success(array(
            'duration' => $duration,
            'points_earned' => $final_points,
            'multiplier' => $multiplier,
            'total_points' => $this->get_user_total_points($user_id)
        ));
    }
    
    /**
     * حساب المضاعف اليومي
     */
    private function get_daily_multiplier($user_id) {
        global $wpdb;
        $table_sessions = $wpdb->prefix . 'reading_sessions';
        
        // عدد الأيام المتتالية للنشاط
        $streak = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(DISTINCT DATE(start_time)) 
             FROM $table_sessions 
             WHERE user_id = %d 
             AND start_time >= DATE_SUB(NOW(), INTERVAL 30 DAY)
             AND duration > 0",
            $user_id
        ));
        
        // المضاعف يزيد تدريجياً (أقصى 3x)
        return min(1 + ($streak * 0.1), 3);
    }
    
    /**
     * إضافة نقاط الخبرة
     */
    private function add_experience_points($user_id, $points, $activity_type = 'general') {
        global $wpdb;
        $table_experience = $wpdb->prefix . 'user_experience';
        $table_activities = $wpdb->prefix . 'user_activities';
        
        // الحصول على النقاط الحالية
        $current_data = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table_experience WHERE user_id = %d",
            $user_id
        ));
        
        if (!$current_data) {
            // إنشاء سجل جديد
            $wpdb->insert(
                $table_experience,
                array(
                    'user_id' => $user_id,
                    'points' => $points,
                    'level' => $this->calculate_level($points),
                    'last_activity' => current_time('mysql')
                ),
                array('%d', '%d', '%d', '%s')
            );
        } else {
            // تحديث النقاط الموجودة
            $new_points = $current_data->points + $points;
            $new_level = $this->calculate_level($new_points);
            
            $wpdb->update(
                $table_experience,
                array(
                    'points' => $new_points,
                    'level' => $new_level,
                    'last_activity' => current_time('mysql')
                ),
                array('user_id' => $user_id),
                array('%d', '%d', '%s'),
                array('%d')
            );
        }
        
        // تسجيل النشاط
        $wpdb->insert(
            $table_activities,
            array(
                'user_id' => $user_id,
                'activity_type' => $activity_type,
                'points_earned' => $points,
                'description' => $this->get_activity_description($activity_type, $points)
            ),
            array('%d', '%s', '%d', '%s')
        );
    }
    
    /**
     * حساب المستوى من النقاط
     */
    private function calculate_level($points) {
        return floor($points / 1000) + 1;
    }
    
    /**
     * وصف النشاط
     */
    private function get_activity_description($activity_type, $points) {
        $descriptions = array(
            'reading_session' => "جلسة قراءة - حصلت على {$points} نقطة",
            'challenge_complete' => "إكمال تحدي - حصلت على {$points} نقطة",
            'achievement_unlock' => "فتح إنجاز - حصلت على {$points} نقطة",
            'daily_login' => "تسجيل دخول يومي - حصلت على {$points} نقطة"
        );
        
        return $descriptions[$activity_type] ?? "نشاط عام - حصلت على {$points} نقطة";
    }
    
    /**
     * الحصول على إجمالي نقاط المستخدم
     */
    private function get_user_total_points($user_id) {
        global $wpdb;
        $table_experience = $wpdb->prefix . 'user_experience';
        
        return $wpdb->get_var($wpdb->prepare(
            "SELECT points FROM $table_experience WHERE user_id = %d",
            $user_id
        )) ?: 0;
    }
    
    /**
     * التحقق من الإنجازات
     */
    private function check_achievements($user_id) {
        $achievements = array(
            'first_session' => array(
                'name' => 'الجلسة الأولى',
                'description' => 'أكمل أول جلسة قراءة',
                'points' => 50,
                'condition' => 'reading_sessions_count >= 1'
            ),
            'reading_master' => array(
                'name' => 'سيد القراءة',
                'description' => 'اقرأ لمدة 10 ساعات إجمالية',
                'points' => 500,
                'condition' => 'total_reading_minutes >= 600'
            ),
            'streak_warrior' => array(
                'name' => 'محارب الالتزام',
                'description' => 'سجل دخول لمدة 30 يوم متتالي',
                'points' => 1000,
                'condition' => 'login_streak >= 30'
            )
        );
        
        foreach ($achievements as $achievement_id => $achievement) {
            if (!$this->user_has_achievement($user_id, $achievement_id)) {
                if ($this->check_achievement_condition($user_id, $achievement['condition'])) {
                    $this->award_achievement($user_id, $achievement_id, $achievement);
                }
            }
        }
    }
    
    /**
     * التحقق من شرط الإنجاز
     */
    private function check_achievement_condition($user_id, $condition) {
        global $wpdb;
        
        // هذه دالة مبسطة - يمكن توسيعها لشروط أكثر تعقيداً
        if (strpos($condition, 'reading_sessions_count') !== false) {
            $table_sessions = $wpdb->prefix . 'reading_sessions';
            $count = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM $table_sessions WHERE user_id = %d AND duration > 0",
                $user_id
            ));
            
            preg_match('/(\d+)/', $condition, $matches);
            $required = intval($matches[0]);
            
            return $count >= $required;
        }
        
        return false;
    }
    
    /**
     * التحقق من وجود إنجاز للمستخدم
     */
    private function user_has_achievement($user_id, $achievement_id) {
        global $wpdb;
        $table_achievements = $wpdb->prefix . 'user_achievements';
        
        return $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_achievements WHERE user_id = %d AND achievement_id = %s",
            $user_id, $achievement_id
        )) > 0;
    }
    
    /**
     * منح إنجاز للمستخدم
     */
    private function award_achievement($user_id, $achievement_id, $achievement) {
        global $wpdb;
        $table_achievements = $wpdb->prefix . 'user_achievements';
        
        $wpdb->insert(
            $table_achievements,
            array(
                'user_id' => $user_id,
                'achievement_id' => $achievement_id,
                'achievement_name' => $achievement['name'],
                'description' => $achievement['description'],
                'points_reward' => $achievement['points']
            ),
            array('%d', '%s', '%s', '%s', '%d')
        );
        
        // إضافة نقاط الإنجاز
        $this->add_experience_points($user_id, $achievement['points'], 'achievement_unlock');
    }
    
    /**
     * التحقق من التحديات اليومية
     */
    private function check_daily_challenges($user_id) {
        // يمكن إضافة منطق التحقق من التحديات اليومية هنا
    }
    
    /**
     * Shortcode لوحة تحكم الخبرة
     */
    public function experience_dashboard_shortcode($atts) {
        if (!is_user_logged_in()) {
            return '<p>يجب تسجيل الدخول لعرض لوحة التحكم.</p>';
        }
        
        $user_id = get_current_user_id();
        
        ob_start();
        ?>
        <div class="experience-dashboard">
            <div class="dashboard-header">
                <h2>لوحة تحكم الخبرة</h2>
            </div>
            
            <div class="dashboard-stats">
                <div class="stat-card">
                    <h3>النقاط الإجمالية</h3>
                    <div class="stat-value" id="total-points"><?php echo $this->get_user_total_points($user_id); ?></div>
                </div>
                
                <div class="stat-card">
                    <h3>المستوى الحالي</h3>
                    <div class="stat-value" id="current-level"><?php echo $this->calculate_level($this->get_user_total_points($user_id)); ?></div>
                </div>
                
                <div class="stat-card">
                    <h3>جلسات القراءة</h3>
                    <div class="stat-value" id="reading-sessions"><?php echo $this->get_user_reading_sessions($user_id); ?></div>
                </div>
            </div>
            
            <div class="reading-timer-section">
                <?php echo $this->reading_timer_shortcode(); ?>
            </div>
            
            <div class="achievements-section">
                <?php echo $this->user_achievements_shortcode(); ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
    
    /**
     * Shortcode مؤقت القراءة
     */
    public function reading_timer_shortcode($atts) {
        if (!is_user_logged_in()) {
            return '<p>يجب تسجيل الدخول لاستخدام مؤقت القراءة.</p>';
        }
        
        ob_start();
        ?>
        <div class="reading-timer">
            <h3>مؤقت القراءة</h3>
            <div class="timer-display">
                <span id="timer-minutes">00</span>:<span id="timer-seconds">00</span>
            </div>
            <div class="timer-controls">
                <button id="start-timer" class="btn-primary">بدء القراءة</button>
                <button id="stop-timer" class="btn-secondary" style="display: none;">إيقاف القراءة</button>
            </div>
            <div class="timer-stats">
                <p>الجلسة الحالية: <span id="current-session-points">0</span> نقطة</p>
                <p>المضاعف اليومي: <span id="daily-multiplier">1.0</span>x</p>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
    
    /**
     * Shortcode إنجازات المستخدم
     */
    public function user_achievements_shortcode($atts) {
        if (!is_user_logged_in()) {
            return '<p>يجب تسجيل الدخول لعرض الإنجازات.</p>';
        }
        
        $user_id = get_current_user_id();
        $achievements = $this->get_user_achievements($user_id);
        
        ob_start();
        ?>
        <div class="user-achievements">
            <h3>الإنجازات</h3>
            <div class="achievements-grid">
                <?php if (empty($achievements)): ?>
                    <p>لم تحصل على أي إنجازات بعد. ابدأ القراءة لفتح إنجازاتك الأولى!</p>
                <?php else: ?>
                    <?php foreach ($achievements as $achievement): ?>
                    <div class="achievement-card">
                        <div class="achievement-icon">🏆</div>
                        <h4><?php echo esc_html($achievement->achievement_name); ?></h4>
                        <p><?php echo esc_html($achievement->description); ?></p>
                        <div class="achievement-points">+<?php echo $achievement->points_reward; ?> نقطة</div>
                        <div class="achievement-date"><?php echo date('Y-m-d', strtotime($achievement->earned_date)); ?></div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
    
    /**
     * الحصول على إنجازات المستخدم
     */
    private function get_user_achievements($user_id) {
        global $wpdb;
        $table_achievements = $wpdb->prefix . 'user_achievements';
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table_achievements WHERE user_id = %d ORDER BY earned_date DESC",
            $user_id
        ));
    }
    
    /**
     * الحصول على عدد جلسات القراءة
     */
    private function get_user_reading_sessions($user_id) {
        global $wpdb;
        $table_sessions = $wpdb->prefix . 'reading_sessions';
        
        return $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_sessions WHERE user_id = %d AND duration > 0",
            $user_id
        )) ?: 0;
    }
    
    /**
     * إضافة قائمة إدارية
     */
    public function add_admin_menu() {
        add_menu_page(
            'نظام الخبرة',
            'نظام الخبرة',
            'manage_options',
            'cybersec-experience',
            array($this, 'admin_page'),
            'dashicons-chart-line',
            30
        );
    }
    
    /**
     * صفحة الإدارة
     */
    public function admin_page() {
        ?>
        <div class="wrap">
            <h1>نظام الخبرة - CyberSec</h1>
            <div class="admin-stats">
                <h2>إحصائيات عامة</h2>
                <?php
                global $wpdb;
                $total_users = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}user_experience");
                $total_sessions = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}reading_sessions WHERE duration > 0");
                $total_points = $wpdb->get_var("SELECT SUM(points) FROM {$wpdb->prefix}user_experience");
                ?>
                <p>إجمالي المستخدمين النشطين: <?php echo $total_users; ?></p>
                <p>إجمالي جلسات القراءة: <?php echo $total_sessions; ?></p>
                <p>إجمالي النقاط الممنوحة: <?php echo number_format($total_points); ?></p>
            </div>
        </div>
        <?php
    }
    
    /**
     * إضافة أعمدة للمستخدمين
     */
    public function add_user_columns($columns) {
        $columns['experience_points'] = 'نقاط الخبرة';
        $columns['user_level'] = 'المستوى';
        return $columns;
    }
    
    /**
     * عرض محتوى الأعمدة المخصصة
     */
    public function show_user_column_content($value, $column_name, $user_id) {
        if ($column_name == 'experience_points') {
            return $this->get_user_total_points($user_id);
        }
        
        if ($column_name == 'user_level') {
            return $this->calculate_level($this->get_user_total_points($user_id));
        }
        
        return $value;
    }
}

// تشغيل الإضافة
new CyberSecExperienceSystem();

?>


<?php
/**
 * CyberSec Pro Platform Theme Functions
 * وظائف القالب الأساسية ونظام النقاط
 */

// منع الوصول المباشر
if (!defined('ABSPATH')) {
    exit;
}

/**
 * إعداد القالب
 */
function cybersec_theme_setup() {
    // دعم العنوان الديناميكي
    add_theme_support('title-tag');
    
    // دعم الصور المميزة
    add_theme_support('post-thumbnails');
    
    // دعم القوائم المخصصة
    add_theme_support('menus');
    
    // دعم HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    
    // تسجيل القوائم
    register_nav_menus(array(
        'primary' => 'القائمة الرئيسية',
        'footer' => 'قائمة التذييل',
    ));
    
    // أحجام الصور المخصصة
    add_image_size('ctf-card', 400, 250, true);
    add_image_size('hero-bg', 1920, 1080, true);
}
add_action('after_setup_theme', 'cybersec_theme_setup');

/**
 * تحميل الأنماط والسكريبتات
 */
function cybersec_enqueue_scripts() {
    // تحميل ملف CSS الرئيسي
    wp_enqueue_style('cybersec-style', get_stylesheet_uri(), array(), '1.0.0');
    
    // تحميل ملف التأثيرات المتقدمة
    wp_enqueue_style('cybersec-advanced-effects', get_template_directory_uri() . '/css/advanced-effects.css', array('cybersec-style'), '1.0.0');
    
    // تحميل jQuery
    wp_enqueue_script('jquery');
    
    // تحميل سكريبت مخصص
    wp_enqueue_script('cybersec-main', get_template_directory_uri() . '/js/main.js', array('jquery'), '1.0.0', true);
    
    // تحميل نظام الخلفية المتقدم
    wp_enqueue_script('cybersec-advanced-bg', get_template_directory_uri() . '/js/advanced-background.js', array(), '1.0.0', true);
    
    // تحميل نظام العناصر التفاعلية
    wp_enqueue_script('cybersec-interactive', get_template_directory_uri() . '/js/interactive-elements.js', array('jquery'), '1.0.0', true);
    
    // تمرير متغيرات PHP إلى JavaScript
    wp_localize_script('cybersec-main', 'cybersec_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('cybersec_nonce'),
        'user_id' => get_current_user_id(),
    ));
}
add_action('wp_enqueue_scripts', 'cybersec_enqueue_scripts');

/**
 * إنشاء جداول قاعدة البيانات المخصصة
 */
function cybersec_create_tables() {
    global $wpdb;
    
    $charset_collate = $wpdb->get_charset_collate();
    
    // جدول نقاط الخبرة
    $table_experience = $wpdb->prefix . 'user_experience';
    $sql_experience = "CREATE TABLE $table_experience (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        user_id bigint(20) NOT NULL,
        points int(11) DEFAULT 0,
        level int(11) DEFAULT 1,
        total_reading_time int(11) DEFAULT 0,
        last_activity datetime DEFAULT CURRENT_TIMESTAMP,
        daily_streak int(11) DEFAULT 0,
        achievements text,
        PRIMARY KEY (id),
        UNIQUE KEY user_id (user_id)
    ) $charset_collate;";
    
    // جدول سجل النشاطات
    $table_activities = $wpdb->prefix . 'user_activities';
    $sql_activities = "CREATE TABLE $table_activities (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        user_id bigint(20) NOT NULL,
        activity_type varchar(50) NOT NULL,
        points_earned int(11) DEFAULT 0,
        description text,
        activity_date datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY user_id (user_id)
    ) $charset_collate;";
    
    // جدول التحديات المكتملة
    $table_challenges = $wpdb->prefix . 'user_challenges';
    $sql_challenges = "CREATE TABLE $table_challenges (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        user_id bigint(20) NOT NULL,
        challenge_id varchar(100) NOT NULL,
        challenge_type varchar(50) NOT NULL,
        completed_date datetime DEFAULT CURRENT_TIMESTAMP,
        score int(11) DEFAULT 0,
        PRIMARY KEY (id),
        UNIQUE KEY user_challenge (user_id, challenge_id)
    ) $charset_collate;";
    
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql_experience);
    dbDelta($sql_activities);
    dbDelta($sql_challenges);
}
register_activation_hook(__FILE__, 'cybersec_create_tables');

/**
 * إضافة حقول مخصصة لملف المستخدم
 */
function cybersec_user_profile_fields($user) {
    ?>
    <h3>معلومات الأمن السيبراني</h3>
    <table class="form-table">
        <tr>
            <th><label for="university">الجامعة</label></th>
            <td>
                <input type="text" name="university" id="university" 
                       value="<?php echo esc_attr(get_user_meta($user->ID, 'university', true)); ?>" 
                       class="regular-text" />
            </td>
        </tr>
        <tr>
            <th><label for="department">القسم</label></th>
            <td>
                <input type="text" name="department" id="department" 
                       value="<?php echo esc_attr(get_user_meta($user->ID, 'department', true)); ?>" 
                       class="regular-text" />
            </td>
        </tr>
        <tr>
            <th><label for="academic_level">المرحلة الدراسية</label></th>
            <td>
                <select name="academic_level" id="academic_level">
                    <option value="">اختر المرحلة</option>
                    <option value="bachelor" <?php selected(get_user_meta($user->ID, 'academic_level', true), 'bachelor'); ?>>بكالوريوس</option>
                    <option value="master" <?php selected(get_user_meta($user->ID, 'academic_level', true), 'master'); ?>>ماجستير</option>
                    <option value="phd" <?php selected(get_user_meta($user->ID, 'academic_level', true), 'phd'); ?>>دكتوراه</option>
                    <option value="other" <?php selected(get_user_meta($user->ID, 'academic_level', true), 'other'); ?>>أخرى</option>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="specialization">التخصص المفضل</label></th>
            <td>
                <select name="specialization" id="specialization">
                    <option value="">اختر التخصص</option>
                    <option value="digital_forensics" <?php selected(get_user_meta($user->ID, 'specialization', true), 'digital_forensics'); ?>>Digital Forensics</option>
                    <option value="osint" <?php selected(get_user_meta($user->ID, 'specialization', true), 'osint'); ?>>OSINT</option>
                    <option value="pwn" <?php selected(get_user_meta($user->ID, 'specialization', true), 'pwn'); ?>>PWN</option>
                    <option value="web_security" <?php selected(get_user_meta($user->ID, 'specialization', true), 'web_security'); ?>>Web Security</option>
                    <option value="cryptography" <?php selected(get_user_meta($user->ID, 'specialization', true), 'cryptography'); ?>>Cryptography</option>
                    <option value="blockchain" <?php selected(get_user_meta($user->ID, 'specialization', true), 'blockchain'); ?>>Blockchain</option>
                </select>
            </td>
        </tr>
    </table>
    <?php
}
add_action('show_user_profile', 'cybersec_user_profile_fields');
add_action('edit_user_profile', 'cybersec_user_profile_fields');

/**
 * حفظ حقول الملف الشخصي المخصصة
 */
function cybersec_save_user_profile_fields($user_id) {
    if (!current_user_can('edit_user', $user_id)) {
        return false;
    }
    
    $fields = array('university', 'department', 'academic_level', 'specialization');
    
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_user_meta($user_id, $field, sanitize_text_field($_POST[$field]));
        }
    }
}
add_action('personal_options_update', 'cybersec_save_user_profile_fields');
add_action('edit_user_profile_update', 'cybersec_save_user_profile_fields');

/**
 * إنشاء سجل خبرة للمستخدم الجديد
 */
function cybersec_create_user_experience($user_id) {
    global $wpdb;
    
    $table_experience = $wpdb->prefix . 'user_experience';
    
    $wpdb->insert(
        $table_experience,
        array(
            'user_id' => $user_id,
            'points' => 0,
            'level' => 1,
            'total_reading_time' => 0,
            'daily_streak' => 0,
            'achievements' => ''
        ),
        array('%d', '%d', '%d', '%d', '%d', '%s')
    );
}
add_action('user_register', 'cybersec_create_user_experience');

/**
 * إضافة نقاط الخبرة
 */
function cybersec_add_experience_points() {
    // التحقق من الأمان
    if (!wp_verify_nonce($_POST['nonce'], 'experience_points')) {
        wp_die('خطأ في الأمان');
    }
    
    if (!is_user_logged_in()) {
        wp_send_json_error('يجب تسجيل الدخول أولاً');
        return;
    }
    
    $user_id = get_current_user_id();
    $points = intval($_POST['points']);
    
    if ($points <= 0) {
        wp_send_json_error('نقاط غير صحيحة');
        return;
    }
    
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
        cybersec_create_user_experience($user_id);
        $current_points = 0;
        $current_level = 1;
    } else {
        $current_points = $current_data->points;
        $current_level = $current_data->level;
    }
    
    // حساب المضاعف اليومي
    $daily_multiplier = cybersec_get_daily_multiplier($user_id);
    $final_points = $points * $daily_multiplier;
    
    // إضافة النقاط
    $new_points = $current_points + $final_points;
    $new_level = cybersec_calculate_level($new_points);
    
    // تحديث قاعدة البيانات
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
    
    // تسجيل النشاط
    $wpdb->insert(
        $table_activities,
        array(
            'user_id' => $user_id,
            'activity_type' => 'reading_session',
            'points_earned' => $final_points,
            'description' => "جلسة قراءة - مضاعف x{$daily_multiplier}"
        ),
        array('%d', '%s', '%d', '%s')
    );
    
    wp_send_json_success(array(
        'total_points' => $new_points,
        'points_earned' => $final_points,
        'current_level' => $new_level,
        'multiplier' => $daily_multiplier
    ));
}
add_action('wp_ajax_add_experience_points', 'cybersec_add_experience_points');

/**
 * حساب المضاعف اليومي
 */
function cybersec_get_daily_multiplier($user_id) {
    global $wpdb;
    $table_activities = $wpdb->prefix . 'user_activities';
    
    // عدد الأيام المتتالية للنشاط
    $streak = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(DISTINCT DATE(activity_date)) 
         FROM $table_activities 
         WHERE user_id = %d 
         AND activity_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)",
        $user_id
    ));
    
    // المضاعف يزيد كل يوم (أقصى 5x)
    return min(1 + ($streak * 0.1), 5);
}

/**
 * حساب المستوى من النقاط
 */
function cybersec_calculate_level($points) {
    // كل 1000 نقطة = مستوى واحد
    return floor($points / 1000) + 1;
}

/**
 * حساب تقدم المستوى
 */
function calculate_level_progress() {
    if (!is_user_logged_in()) return 0;
    
    $user_id = get_current_user_id();
    global $wpdb;
    $table_experience = $wpdb->prefix . 'user_experience';
    
    $user_data = $wpdb->get_row($wpdb->prepare(
        "SELECT points FROM $table_experience WHERE user_id = %d",
        $user_id
    ));
    
    if (!$user_data) return 0;
    
    $points = $user_data->points;
    $current_level_points = ($points % 1000);
    
    return ($current_level_points / 1000) * 100;
}

/**
 * حساب مستوى المستخدم
 */
function calculate_user_level() {
    if (!is_user_logged_in()) return 1;
    
    $user_id = get_current_user_id();
    global $wpdb;
    $table_experience = $wpdb->prefix . 'user_experience';
    
    $user_data = $wpdb->get_row($wpdb->prepare(
        "SELECT points FROM $table_experience WHERE user_id = %d",
        $user_id
    ));
    
    if (!$user_data) return 1;
    
    return cybersec_calculate_level($user_data->points);
}

/**
 * الحصول على المتصدرين
 */
function cybersec_get_leaderboard($limit = 10) {
    global $wpdb;
    $table_experience = $wpdb->prefix . 'user_experience';
    
    $results = $wpdb->get_results($wpdb->prepare(
        "SELECT ue.*, u.display_name, u.user_email 
         FROM $table_experience ue 
         JOIN {$wpdb->users} u ON ue.user_id = u.ID 
         ORDER BY ue.points DESC 
         LIMIT %d",
        $limit
    ));
    
    return $results;
}

/**
 * إضافة صفحات مخصصة عند تفعيل القالب
 */
function cybersec_create_pages() {
    $pages = array(
        'ctf-map' => array(
            'title' => 'خريطة CTF',
            'content' => '[ctf_map_shortcode]'
        ),
        'profile' => array(
            'title' => 'الملف الشخصي',
            'content' => '[user_profile_shortcode]'
        ),
        'leaderboard' => array(
            'title' => 'المتصدرين',
            'content' => '[leaderboard_shortcode]'
        ),
        'resources' => array(
            'title' => 'الموارد التعليمية',
            'content' => '[resources_shortcode]'
        )
    );
    
    foreach ($pages as $slug => $page_data) {
        $existing_page = get_page_by_path($slug);
        
        if (!$existing_page) {
            wp_insert_post(array(
                'post_title' => $page_data['title'],
                'post_content' => $page_data['content'],
                'post_status' => 'publish',
                'post_type' => 'page',
                'post_name' => $slug
            ));
        }
    }
}
add_action('after_switch_theme', 'cybersec_create_pages');

/**
 * Shortcode لعرض ملف المستخدم
 */
function cybersec_user_profile_shortcode() {
    if (!is_user_logged_in()) {
        return '<p>يجب تسجيل الدخول لعرض الملف الشخصي.</p>';
    }
    
    $user_id = get_current_user_id();
    $user = get_userdata($user_id);
    
    global $wpdb;
    $table_experience = $wpdb->prefix . 'user_experience';
    
    $experience_data = $wpdb->get_row($wpdb->prepare(
        "SELECT * FROM $table_experience WHERE user_id = %d",
        $user_id
    ));
    
    if (!$experience_data) {
        cybersec_create_user_experience($user_id);
        $experience_data = (object) array(
            'points' => 0,
            'level' => 1,
            'total_reading_time' => 0,
            'daily_streak' => 0
        );
    }
    
    ob_start();
    ?>
    <div class="user-profile-container">
        <div class="profile-header">
            <div class="profile-avatar">
                <?php echo get_avatar($user_id, 120); ?>
            </div>
            <div class="profile-info">
                <h2><?php echo $user->display_name; ?></h2>
                <p class="user-email"><?php echo $user->user_email; ?></p>
                <div class="user-level">
                    <span class="level-badge">المستوى <?php echo $experience_data->level; ?></span>
                    <span class="points-badge"><?php echo number_format($experience_data->points); ?> نقطة</span>
                </div>
            </div>
        </div>
        
        <div class="profile-stats">
            <div class="stat-card">
                <h3>معلومات أكاديمية</h3>
                <p><strong>الجامعة:</strong> <?php echo get_user_meta($user_id, 'university', true) ?: 'غير محدد'; ?></p>
                <p><strong>القسم:</strong> <?php echo get_user_meta($user_id, 'department', true) ?: 'غير محدد'; ?></p>
                <p><strong>المرحلة:</strong> <?php echo get_user_meta($user_id, 'academic_level', true) ?: 'غير محدد'; ?></p>
                <p><strong>التخصص:</strong> <?php echo get_user_meta($user_id, 'specialization', true) ?: 'غير محدد'; ?></p>
            </div>
            
            <div class="stat-card">
                <h3>إحصائيات النشاط</h3>
                <p><strong>إجمالي وقت القراءة:</strong> <?php echo $experience_data->total_reading_time; ?> دقيقة</p>
                <p><strong>الأيام المتتالية:</strong> <?php echo $experience_data->daily_streak; ?> يوم</p>
                <p><strong>تاريخ التسجيل:</strong> <?php echo date('Y-m-d', strtotime($user->user_registered)); ?></p>
            </div>
        </div>
    </div>
    
    <style>
    .user-profile-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 2rem;
    }
    
    .profile-header {
        display: flex;
        align-items: center;
        gap: 2rem;
        margin-bottom: 2rem;
        padding: 2rem;
        background: rgba(26, 26, 46, 0.8);
        border-radius: 15px;
        border: 1px solid rgba(0, 212, 255, 0.2);
    }
    
    .profile-avatar img {
        border-radius: 50%;
        border: 3px solid var(--primary-color);
    }
    
    .profile-info h2 {
        color: var(--primary-color);
        margin-bottom: 0.5rem;
    }
    
    .user-email {
        color: var(--gray-text);
        margin-bottom: 1rem;
    }
    
    .user-level {
        display: flex;
        gap: 1rem;
    }
    
    .level-badge, .points-badge {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: bold;
        font-size: 0.9rem;
    }
    
    .level-badge {
        background: var(--gradient-primary);
        color: white;
    }
    
    .points-badge {
        background: var(--gradient-secondary);
        color: white;
    }
    
    .profile-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 2rem;
    }
    
    .stat-card {
        background: rgba(26, 26, 46, 0.8);
        padding: 2rem;
        border-radius: 15px;
        border: 1px solid rgba(0, 212, 255, 0.2);
    }
    
    .stat-card h3 {
        color: var(--primary-color);
        margin-bottom: 1rem;
        border-bottom: 2px solid rgba(0, 212, 255, 0.3);
        padding-bottom: 0.5rem;
    }
    
    .stat-card p {
        margin-bottom: 0.7rem;
        color: var(--gray-text);
    }
    
    .stat-card strong {
        color: var(--light-text);
    }
    </style>
    <?php
    return ob_get_clean();
}
add_shortcode('user_profile_shortcode', 'cybersec_user_profile_shortcode');

/**
 * Shortcode لعرض المتصدرين
 */
function cybersec_leaderboard_shortcode() {
    $leaderboard = cybersec_get_leaderboard(20);
    
    ob_start();
    ?>
    <div class="leaderboard-container">
        <h2 class="leaderboard-title">🏆 قائمة المتصدرين</h2>
        
        <div class="leaderboard-list">
            <?php foreach ($leaderboard as $index => $user): ?>
            <div class="leaderboard-item <?php echo $index < 3 ? 'top-three' : ''; ?>">
                <div class="rank">
                    <?php if ($index == 0): ?>
                        <i class="fas fa-crown" style="color: gold;"></i>
                    <?php elseif ($index == 1): ?>
                        <i class="fas fa-medal" style="color: silver;"></i>
                    <?php elseif ($index == 2): ?>
                        <i class="fas fa-medal" style="color: #cd7f32;"></i>
                    <?php else: ?>
                        <span class="rank-number"><?php echo $index + 1; ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="user-info">
                    <div class="user-avatar">
                        <?php echo get_avatar($user->user_id, 50); ?>
                    </div>
                    <div class="user-details">
                        <h4><?php echo $user->display_name; ?></h4>
                        <p>المستوى <?php echo $user->level; ?></p>
                    </div>
                </div>
                
                <div class="user-points">
                    <span class="points"><?php echo number_format($user->points); ?></span>
                    <span class="points-label">نقطة</span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <style>
    .leaderboard-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 2rem;
    }
    
    .leaderboard-title {
        text-align: center;
        color: var(--primary-color);
        margin-bottom: 2rem;
        font-size: 2.5rem;
    }
    
    .leaderboard-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    
    .leaderboard-item {
        display: flex;
        align-items: center;
        padding: 1.5rem;
        background: rgba(26, 26, 46, 0.8);
        border-radius: 15px;
        border: 1px solid rgba(0, 212, 255, 0.2);
        transition: all 0.3s ease;
    }
    
    .leaderboard-item:hover {
        transform: translateY(-5px);
        border-color: var(--primary-color);
        box-shadow: var(--box-shadow);
    }
    
    .leaderboard-item.top-three {
        background: linear-gradient(135deg, rgba(0, 212, 255, 0.1), rgba(233, 69, 96, 0.1));
        border-color: var(--primary-color);
    }
    
    .rank {
        width: 60px;
        text-align: center;
        font-size: 1.5rem;
    }
    
    .rank-number {
        font-weight: bold;
        color: var(--primary-color);
    }
    
    .user-info {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex: 1;
    }
    
    .user-avatar img {
        border-radius: 50%;
        border: 2px solid var(--primary-color);
    }
    
    .user-details h4 {
        color: var(--light-text);
        margin: 0;
        margin-bottom: 0.3rem;
    }
    
    .user-details p {
        color: var(--gray-text);
        margin: 0;
        font-size: 0.9rem;
    }
    
    .user-points {
        text-align: right;
    }
    
    .points {
        display: block;
        font-size: 1.5rem;
        font-weight: bold;
        color: var(--success-color);
    }
    
    .points-label {
        font-size: 0.8rem;
        color: var(--gray-text);
    }
    </style>
    <?php
    return ob_get_clean();
}
add_shortcode('leaderboard_shortcode', 'cybersec_leaderboard_shortcode');

/**
 * تخصيص صفحة تسجيل الدخول
 */
function cybersec_login_styles() {
    ?>
    <style>
    body.login {
        background: var(--dark-bg) !important;
        background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="%23ffffff" stroke-width="0.1" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>') !important;
    }
    
    .login h1 a {
        background-image: none !important;
        color: var(--primary-color) !important;
        font-size: 2rem !important;
        font-weight: bold !important;
        text-decoration: none !important;
        width: auto !important;
        height: auto !important;
    }
    
    .login h1 a:before {
        content: "🛡️ CyberSec Pro";
    }
    
    .login form {
        background: rgba(26, 26, 46, 0.9) !important;
        border: 1px solid rgba(0, 212, 255, 0.3) !important;
        border-radius: 15px !important;
        box-shadow: var(--box-shadow) !important;
    }
    
    .login form .input {
        background: rgba(0, 0, 0, 0.3) !important;
        border: 1px solid rgba(0, 212, 255, 0.3) !important;
        border-radius: 8px !important;
        color: white !important;
    }
    
    .login form .input:focus {
        border-color: var(--primary-color) !important;
        box-shadow: 0 0 10px rgba(0, 212, 255, 0.3) !important;
    }
    
    .wp-core-ui .button-primary {
        background: var(--gradient-primary) !important;
        border: none !important;
        border-radius: 25px !important;
        text-shadow: none !important;
        box-shadow: var(--box-shadow) !important;
    }
    
    .wp-core-ui .button-primary:hover {
        background: var(--gradient-primary) !important;
        transform: translateY(-2px) !important;
    }
    
    .login label {
        color: var(--light-text) !important;
    }
    
    .login a {
        color: var(--primary-color) !important;
    }
    
    .login a:hover {
        color: var(--light-text) !important;
    }
    </style>
    <?php
}
add_action('login_head', 'cybersec_login_styles');

/**
 * تخصيص رابط الشعار في صفحة تسجيل الدخول
 */
function cybersec_login_logo_url() {
    return home_url();
}
add_filter('login_headerurl', 'cybersec_login_logo_url');

function cybersec_login_logo_url_title() {
    return 'CyberSec Pro Platform';
}
add_filter('login_headertitle', 'cybersec_login_logo_url_title');

/**
 * إضافة متغيرات CSS
 */
function cybersec_add_css_variables() {
    ?>
    <style>
    :root {
        --primary-color: #00d4ff;
        --secondary-color: #1a1a2e;
        --accent-color: #e94560;
        --dark-bg: #0f0f23;
        --light-text: #ffffff;
        --gray-text: #a0a0a0;
        --success-color: #00ff88;
        --warning-color: #ffaa00;
        --gradient-primary: linear-gradient(135deg, #00d4ff, #0099cc);
        --gradient-secondary: linear-gradient(135deg, #e94560, #cc1144);
        --box-shadow: 0 10px 30px rgba(0, 212, 255, 0.3);
    }
    </style>
    <?php
}
add_action('wp_head', 'cybersec_add_css_variables');
add_action('login_head', 'cybersec_add_css_variables');

/**
 * تفعيل التسجيل للمستخدمين
 */
function cybersec_enable_user_registration() {
    if (!get_option('users_can_register')) {
        update_option('users_can_register', 1);
    }
}
add_action('init', 'cybersec_enable_user_registration');

/**
 * دوال احتياطية للقوائم
 */
function cybersec_fallback_menu() {
    echo '<ul class="nav-menu">';
    echo '<li><a href="' . home_url() . '"><i class="fas fa-home"></i> الرئيسية</a></li>';
    echo '<li><a href="' . home_url('/ctf-map') . '"><i class="fas fa-map"></i> خريطة CTF</a></li>';
    echo '<li><a href="' . home_url('/resources') . '"><i class="fas fa-book"></i> الموارد</a></li>';
    echo '<li><a href="' . home_url('/articles') . '"><i class="fas fa-newspaper"></i> المقالات</a></li>';
    echo '<li><a href="' . home_url('/leaderboard') . '"><i class="fas fa-trophy"></i> المتصدرين</a></li>';
    
    if (is_user_logged_in()) {
        echo '<li><a href="' . home_url('/profile') . '"><i class="fas fa-user"></i> الملف الشخصي</a></li>';
        echo '<li><a href="' . wp_logout_url(home_url()) . '"><i class="fas fa-sign-out-alt"></i> تسجيل خروج</a></li>';
    } else {
        echo '<li><a href="' . wp_login_url() . '"><i class="fas fa-sign-in-alt"></i> تسجيل دخول</a></li>';
        echo '<li><a href="' . wp_registration_url() . '"><i class="fas fa-user-plus"></i> إنشاء حساب</a></li>';
    }
    echo '</ul>';
}

function cybersec_fallback_mobile_menu() {
    echo '<ul class="mobile-nav-menu">';
    echo '<li><a href="' . home_url() . '"><i class="fas fa-home"></i> الرئيسية</a></li>';
    echo '<li><a href="' . home_url('/ctf-map') . '"><i class="fas fa-map"></i> خريطة CTF</a></li>';
    echo '<li><a href="' . home_url('/resources') . '"><i class="fas fa-book"></i> الموارد</a></li>';
    echo '<li><a href="' . home_url('/articles') . '"><i class="fas fa-newspaper"></i> المقالات</a></li>';
    echo '<li><a href="' . home_url('/leaderboard') . '"><i class="fas fa-trophy"></i> المتصدرين</a></li>';
    
    if (is_user_logged_in()) {
        echo '<li><a href="' . home_url('/profile') . '"><i class="fas fa-user"></i> الملف الشخصي</a></li>';
        echo '<li><a href="' . wp_logout_url(home_url()) . '"><i class="fas fa-sign-out-alt"></i> تسجيل خروج</a></li>';
    } else {
        echo '<li><a href="' . wp_login_url() . '"><i class="fas fa-sign-in-alt"></i> تسجيل دخول</a></li>';
        echo '<li><a href="' . wp_registration_url() . '"><i class="fas fa-user-plus"></i> إنشاء حساب</a></li>';
    }
    echo '</ul>';
}

function cybersec_fallback_footer_menu() {
    echo '<ul class="footer-links">';
    echo '<li><a href="' . home_url('/ctf-map') . '"><i class="fas fa-map"></i> خريطة CTF</a></li>';
    echo '<li><a href="' . home_url('/resources') . '"><i class="fas fa-book"></i> الموارد</a></li>';
    echo '<li><a href="' . home_url('/articles') . '"><i class="fas fa-newspaper"></i> المقالات</a></li>';
    echo '<li><a href="' . home_url('/leaderboard') . '"><i class="fas fa-trophy"></i> المتصدرين</a></li>';
    echo '</ul>';
}

?>


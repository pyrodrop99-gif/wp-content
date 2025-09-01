<?php
/**
 * Page Template: profile  
 * صفحة الملف الشخصي للمستخدم
 */

// التحقق من تسجيل الدخول
if (!is_user_logged_in()) {
    wp_redirect(wp_login_url(get_permalink()));
    exit;
}

$user_id = get_current_user_id();
$user = get_userdata($user_id);

get_header(); ?>

<main>
    <!-- خلفية ديناميكية -->
    <div class="dynamic-background"></div>
    
    <div class="container">
        <!-- رأس الملف الشخصي -->
        <section class="profile-header-section">
            <div class="profile-banner">
                <div class="profile-avatar-container">
                    <?php echo get_avatar($user_id, 150, '', '', array('class' => 'profile-avatar')); ?>
                    <div class="avatar-status online"></div>
                </div>
                
                <div class="profile-info">
                    <h1 class="profile-name"><?php echo $user->display_name; ?></h1>
                    <p class="profile-email"><?php echo $user->user_email; ?></p>
                    <p class="profile-joined">عضو منذ <?php echo date('Y-m-d', strtotime($user->user_registered)); ?></p>
                    
                    <div class="profile-badges">
                        <span class="badge level-badge">المستوى <?php echo calculate_user_level(); ?></span>
                        <span class="badge points-badge"><?php echo number_format(get_user_meta($user_id, 'experience_points', true) ?: 0); ?> نقطة</span>
                        <?php if (get_user_meta($user_id, 'specialization', true)): ?>
                            <span class="badge specialization-badge"><?php echo get_user_meta($user_id, 'specialization', true); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="profile-actions">
                    <button class="btn-primary" onclick="editProfile()">
                        <i class="fas fa-edit"></i> تعديل الملف الشخصي
                    </button>
                    <button class="btn-secondary" onclick="shareProfile()">
                        <i class="fas fa-share"></i> مشاركة
                    </button>
                </div>
            </div>
        </section>

        <!-- إحصائيات المستخدم -->
        <section class="user-stats-section">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">🏆</div>
                    <div class="stat-value" id="total-points"><?php echo number_format(get_user_meta($user_id, 'experience_points', true) ?: 0); ?></div>
                    <div class="stat-label">إجمالي النقاط</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">📊</div>
                    <div class="stat-value" id="current-level"><?php echo calculate_user_level(); ?></div>
                    <div class="stat-label">المستوى الحالي</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">🎯</div>
                    <div class="stat-value" id="challenges-completed">
                        <?php 
                        global $wpdb;
                        echo $wpdb->get_var($wpdb->prepare(
                            "SELECT COUNT(*) FROM {$wpdb->prefix}user_challenges WHERE user_id = %d",
                            $user_id
                        )) ?: 0;
                        ?>
                    </div>
                    <div class="stat-label">التحديات المكتملة</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">📚</div>
                    <div class="stat-value" id="reading-sessions">
                        <?php 
                        echo $wpdb->get_var($wpdb->prepare(
                            "SELECT COUNT(*) FROM {$wpdb->prefix}reading_sessions WHERE user_id = %d AND duration > 0",
                            $user_id
                        )) ?: 0;
                        ?>
                    </div>
                    <div class="stat-label">جلسات القراءة</div>
                </div>
            </div>
        </section>

        <!-- شريط التقدم للمستوى -->
        <section class="level-progress-section">
            <h3>تقدم المستوى</h3>
            <div class="level-progress-container">
                <div class="level-info">
                    <span>المستوى <?php echo calculate_user_level(); ?></span>
                    <span>المستوى <?php echo calculate_user_level() + 1; ?></span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?php echo calculate_level_progress(); ?>%"></div>
                </div>
                <div class="progress-text">
                    <?php 
                    $current_points = get_user_meta($user_id, 'experience_points', true) ?: 0;
                    $current_level_points = $current_points % 1000;
                    $needed_points = 1000 - $current_level_points;
                    ?>
                    تحتاج <?php echo $needed_points; ?> نقطة للمستوى التالي
                </div>
            </div>
        </section>

        <!-- معلومات أكاديمية -->
        <section class="academic-info-section">
            <h3>المعلومات الأكاديمية</h3>
            <div class="info-grid">
                <div class="info-card">
                    <div class="info-icon">🏫</div>
                    <div class="info-content">
                        <h4>الجامعة</h4>
                        <p><?php echo get_user_meta($user_id, 'university', true) ?: 'غير محدد'; ?></p>
                    </div>
                </div>
                
                <div class="info-card">
                    <div class="info-icon">📖</div>
                    <div class="info-content">
                        <h4>القسم</h4>
                        <p><?php echo get_user_meta($user_id, 'department', true) ?: 'غير محدد'; ?></p>
                    </div>
                </div>
                
                <div class="info-card">
                    <div class="info-icon">🎓</div>
                    <div class="info-content">
                        <h4>المرحلة الدراسية</h4>
                        <p><?php echo get_user_meta($user_id, 'academic_level', true) ?: 'غير محدد'; ?></p>
                    </div>
                </div>
                
                <div class="info-card">
                    <div class="info-icon">🔧</div>
                    <div class="info-content">
                        <h4>التخصص المفضل</h4>
                        <p><?php echo get_user_meta($user_id, 'specialization', true) ?: 'غير محدد'; ?></p>
                    </div>
                </div>
            </div>
        </section>

        <!-- الإنجازات -->
        <section class="achievements-section">
            <h3>الإنجازات</h3>
            <?php echo do_shortcode('[user_achievements_shortcode]'); ?>
        </section>

        <!-- نشاط حديث -->
        <section class="recent-activity-section">
            <h3>النشاط الأخير</h3>
            <div class="activity-timeline">
                <?php
                $activities = $wpdb->get_results($wpdb->prepare(
                    "SELECT * FROM {$wpdb->prefix}user_activities 
                     WHERE user_id = %d 
                     ORDER BY activity_date DESC 
                     LIMIT 10",
                    $user_id
                ));
                
                if ($activities): ?>
                    <?php foreach ($activities as $activity): ?>
                    <div class="activity-item">
                        <div class="activity-icon">
                            <?php
                            $icons = [
                                'reading_session' => '📚',
                                'challenge_complete' => '🎯',
                                'achievement_unlock' => '🏆',
                                'daily_login' => '🔑'
                            ];
                            echo $icons[$activity->activity_type] ?? '⚡';
                            ?>
                        </div>
                        <div class="activity-content">
                            <p><?php echo esc_html($activity->description); ?></p>
                            <span class="activity-date"><?php echo date('Y-m-d H:i', strtotime($activity->activity_date)); ?></span>
                        </div>
                        <div class="activity-points">+<?php echo $activity->points_earned; ?></div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="no-activity">لا يوجد نشاط حديث. ابدأ بقراءة المقالات أو حل التحديات!</p>
                <?php endif; ?>
            </div>
        </section>

        <!-- مؤقت القراءة -->
        <section class="reading-timer-section">
            <h3>مؤقت القراءة</h3>
            <?php echo do_shortcode('[reading_timer_shortcode]'); ?>
        </section>
    </div>
</main>

<style>
/* أنماط صفحة الملف الشخصي */
.profile-header-section {
    margin: 2rem 0 4rem;
}

.profile-banner {
    background: linear-gradient(135deg, rgba(26, 26, 46, 0.9), rgba(15, 15, 35, 0.9));
    border-radius: 20px;
    padding: 3rem;
    border: 2px solid rgba(0, 212, 255, 0.3);
    display: flex;
    align-items: center;
    gap: 2rem;
    flex-wrap: wrap;
    position: relative;
    overflow: hidden;
}

.profile-banner::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, rgba(0, 212, 255, 0.05), rgba(233, 69, 96, 0.05));
    z-index: -1;
}

.profile-avatar-container {
    position: relative;
    flex-shrink: 0;
}

.profile-avatar {
    border-radius: 50%;
    border: 4px solid var(--primary-color);
    box-shadow: 0 0 30px rgba(0, 212, 255, 0.5);
}

.avatar-status {
    position: absolute;
    bottom: 10px;
    right: 10px;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    border: 3px solid white;
}

.avatar-status.online {
    background: var(--success-color);
    animation: pulse 2s infinite;
}

.profile-info {
    flex: 1;
    min-width: 300px;
}

.profile-name {
    font-size: 2.5rem;
    color: var(--light-text);
    margin-bottom: 0.5rem;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.profile-email {
    color: var(--gray-text);
    font-size: 1.1rem;
    margin-bottom: 0.5rem;
}

.profile-joined {
    color: var(--gray-text);
    font-size: 0.9rem;
    margin-bottom: 1.5rem;
}

.profile-badges {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
    margin-bottom: 1rem;
}

.badge {
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: bold;
}

.level-badge {
    background: var(--gradient-primary);
    color: white;
}

.points-badge {
    background: var(--gradient-secondary);
    color: white;
}

.specialization-badge {
    background: rgba(0, 255, 136, 0.2);
    color: var(--success-color);
    border: 1px solid var(--success-color);
}

.profile-actions {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    flex-shrink: 0;
}

.profile-actions button {
    padding: 1rem 2rem;
    border-radius: 10px;
    border: none;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    justify-content: center;
}

.btn-primary {
    background: var(--gradient-primary);
    color: white;
    box-shadow: var(--box-shadow);
}

.btn-secondary {
    background: rgba(255, 255, 255, 0.1);
    color: var(--light-text);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.btn-primary:hover, .btn-secondary:hover {
    transform: translateY(-2px);
}

/* إحصائيات المستخدم */
.user-stats-section {
    margin: 3rem 0;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 2rem;
}

.stat-card {
    background: rgba(26, 26, 46, 0.8);
    padding: 2rem;
    border-radius: 15px;
    border: 1px solid rgba(0, 212, 255, 0.2);
    text-align: center;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(0, 212, 255, 0.1), transparent);
    transition: left 0.5s ease;
}

.stat-card:hover::before {
    left: 100%;
}

.stat-card:hover {
    transform: translateY(-5px);
    border-color: var(--primary-color);
    box-shadow: var(--box-shadow);
}

.stat-icon {
    font-size: 2.5rem;
    margin-bottom: 1rem;
}

.stat-value {
    font-size: 2.5rem;
    font-weight: bold;
    color: var(--success-color);
    margin-bottom: 0.5rem;
    text-shadow: 0 0 20px rgba(0, 255, 136, 0.5);
}

.stat-label {
    color: var(--gray-text);
    font-size: 0.9rem;
}

/* شريط التقدم */
.level-progress-section {
    margin: 3rem 0;
    text-align: center;
}

.level-progress-section h3 {
    color: var(--primary-color);
    margin-bottom: 2rem;
    font-size: 1.8rem;
}

.level-progress-container {
    background: rgba(26, 26, 46, 0.8);
    padding: 2rem;
    border-radius: 15px;
    border: 1px solid rgba(0, 212, 255, 0.2);
    max-width: 600px;
    margin: 0 auto;
}

.level-info {
    display: flex;
    justify-content: space-between;
    margin-bottom: 1rem;
    color: var(--light-text);
    font-weight: bold;
}

.progress-bar {
    width: 100%;
    height: 20px;
    background: rgba(0, 0, 0, 0.3);
    border-radius: 10px;
    overflow: hidden;
    margin-bottom: 1rem;
}

.progress-fill {
    height: 100%;
    background: var(--gradient-primary);
    border-radius: 10px;
    transition: width 0.5s ease;
    animation: progressGlow 2s ease-in-out infinite alternate;
}

.progress-text {
    color: var(--gray-text);
    font-size: 0.9rem;
}

/* المعلومات الأكاديمية */
.academic-info-section {
    margin: 3rem 0;
}

.academic-info-section h3 {
    color: var(--primary-color);
    margin-bottom: 2rem;
    font-size: 1.8rem;
    text-align: center;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
}

.info-card {
    background: rgba(26, 26, 46, 0.8);
    padding: 2rem;
    border-radius: 15px;
    border: 1px solid rgba(0, 212, 255, 0.2);
    display: flex;
    align-items: center;
    gap: 1.5rem;
    transition: all 0.3s ease;
}

.info-card:hover {
    transform: translateY(-5px);
    border-color: var(--primary-color);
    box-shadow: var(--box-shadow);
}

.info-icon {
    font-size: 2.5rem;
    flex-shrink: 0;
}

.info-content h4 {
    color: var(--primary-color);
    margin-bottom: 0.5rem;
    font-size: 1.1rem;
}

.info-content p {
    color: var(--light-text);
    margin: 0;
    font-weight: bold;
}

/* الإنجازات */
.achievements-section {
    margin: 3rem 0;
}

.achievements-section h3 {
    color: var(--primary-color);
    margin-bottom: 2rem;
    font-size: 1.8rem;
    text-align: center;
}

/* النشاط الأخير */
.recent-activity-section {
    margin: 3rem 0;
}

.recent-activity-section h3 {
    color: var(--primary-color);
    margin-bottom: 2rem;
    font-size: 1.8rem;
    text-align: center;
}

.activity-timeline {
    max-width: 800px;
    margin: 0 auto;
}

.activity-item {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    background: rgba(26, 26, 46, 0.8);
    padding: 1.5rem;
    border-radius: 15px;
    border: 1px solid rgba(0, 212, 255, 0.2);
    margin-bottom: 1rem;
    transition: all 0.3s ease;
}

.activity-item:hover {
    transform: translateX(5px);
    border-color: var(--primary-color);
    box-shadow: var(--box-shadow);
}

.activity-icon {
    font-size: 2rem;
    flex-shrink: 0;
}

.activity-content {
    flex: 1;
}

.activity-content p {
    color: var(--light-text);
    margin-bottom: 0.5rem;
}

.activity-date {
    color: var(--gray-text);
    font-size: 0.8rem;
}

.activity-points {
    color: var(--success-color);
    font-weight: bold;
    font-size: 1.1rem;
}

.no-activity {
    text-align: center;
    color: var(--gray-text);
    font-style: italic;
    padding: 2rem;
}

/* مؤقت القراءة */
.reading-timer-section {
    margin: 3rem 0;
}

.reading-timer-section h3 {
    color: var(--primary-color);
    margin-bottom: 2rem;
    font-size: 1.8rem;
    text-align: center;
}

/* تصميم متجاوب */
@media (max-width: 768px) {
    .profile-banner {
        flex-direction: column;
        text-align: center;
        padding: 2rem;
    }
    
    .profile-info {
        min-width: auto;
    }
    
    .profile-name {
        font-size: 2rem;
    }
    
    .profile-actions {
        flex-direction: row;
        width: 100%;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .info-grid {
        grid-template-columns: 1fr;
    }
    
    .activity-item {
        flex-direction: column;
        text-align: center;
    }
}
</style>

<script>
function editProfile() {
    // توجيه إلى صفحة تعديل الملف الشخصي
    window.location.href = '<?php echo admin_url('profile.php'); ?>';
}

function shareProfile() {
    // مشاركة الملف الشخصي
    if (navigator.share) {
        navigator.share({
            title: 'ملفي الشخصي - CyberSec Pro',
            text: 'شاهد ملفي الشخصي في منصة الأمن السيبراني',
            url: window.location.href
        });
    } else {
        // نسخ الرابط
        navigator.clipboard.writeText(window.location.href).then(() => {
            alert('تم نسخ رابط الملف الشخصي!');
        });
    }
}

// تحديث الإحصائيات بشكل دوري
setInterval(function() {
    // يمكن إضافة AJAX لتحديث الإحصائيات
}, 30000);
</script>

<?php get_footer(); ?>


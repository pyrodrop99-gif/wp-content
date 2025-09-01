<?php
/**
 * Admin Dashboard View
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap ctf-admin">
    <h1><?php _e('CTF Challenges Pro - Dashboard', 'ctf-challenges'); ?></h1>
    
    <!-- Statistics Cards -->
    <div class="ctf-stats-grid">
        <div class="ctf-stat-card">
            <div class="ctf-stat-icon">
                <i class="fas fa-layer-group"></i>
            </div>
            <div class="ctf-stat-content">
                <h3><?php echo number_format($total_categories); ?></h3>
                <p><?php _e('Categories', 'ctf-challenges'); ?></p>
            </div>
        </div>
        
        <div class="ctf-stat-card">
            <div class="ctf-stat-icon">
                <i class="fas fa-flag"></i>
            </div>
            <div class="ctf-stat-content">
                <h3><?php echo number_format($total_challenges); ?></h3>
                <p><?php _e('Active Challenges', 'ctf-challenges'); ?></p>
            </div>
        </div>
        
        <div class="ctf-stat-card">
            <div class="ctf-stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="ctf-stat-content">
                <h3><?php echo number_format($total_completed); ?></h3>
                <p><?php _e('Completions', 'ctf-challenges'); ?></p>
            </div>
        </div>
        
        <div class="ctf-stat-card">
            <div class="ctf-stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="ctf-stat-content">
                <h3><?php echo number_format($active_users); ?></h3>
                <p><?php _e('Active Users', 'ctf-challenges'); ?></p>
            </div>
        </div>
    </div>
    
    <div class="ctf-dashboard-grid">
        <!-- Recent Activity -->
        <div class="ctf-dashboard-card">
            <h2><?php _e('Recent Activity', 'ctf-challenges'); ?></h2>
            
            <?php if (!empty($recent_completions)): ?>
                <div class="ctf-activity-list">
                    <?php foreach ($recent_completions as $completion): ?>
                        <div class="ctf-activity-item">
                            <div class="ctf-activity-icon">
                                <i class="fas fa-trophy"></i>
                            </div>
                            <div class="ctf-activity-content">
                                <strong><?php echo esc_html($completion->display_name); ?></strong>
                                <?php _e('completed', 'ctf-challenges'); ?>
                                <em><?php echo esc_html($completion->challenge_title); ?></em>
                                <span class="ctf-category-badge"><?php echo esc_html($completion->category_name); ?></span>
                                <div class="ctf-activity-meta">
                                    <span class="ctf-points">+<?php echo $completion->points_earned; ?> XP</span>
                                    <span class="ctf-time"><?php echo human_time_diff(strtotime($completion->completed_at)) . ' ' . __('ago', 'ctf-challenges'); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p><?php _e('No recent activity.', 'ctf-challenges'); ?></p>
            <?php endif; ?>
        </div>
        
        <!-- Quick Actions -->
        <div class="ctf-dashboard-card">
            <h2><?php _e('Quick Actions', 'ctf-challenges'); ?></h2>
            
            <div class="ctf-quick-actions">
                <a href="<?php echo admin_url('admin.php?page=ctf-categories'); ?>" class="ctf-quick-action">
                    <i class="fas fa-layer-group"></i>
                    <?php _e('Manage Categories', 'ctf-challenges'); ?>
                </a>
                
                <a href="<?php echo admin_url('admin.php?page=ctf-challenges-manage'); ?>" class="ctf-quick-action">
                    <i class="fas fa-flag"></i>
                    <?php _e('Add Challenge', 'ctf-challenges'); ?>
                </a>
                
                <a href="<?php echo admin_url('admin.php?page=ctf-user-progress'); ?>" class="ctf-quick-action">
                    <i class="fas fa-chart-line"></i>
                    <?php _e('View Progress', 'ctf-challenges'); ?>
                </a>
                
                <a href="<?php echo admin_url('admin.php?page=ctf-settings'); ?>" class="ctf-quick-action">
                    <i class="fas fa-cog"></i>
                    <?php _e('Settings', 'ctf-challenges'); ?>
                </a>
            </div>
        </div>
        
        <!-- Shortcode Guide -->
        <div class="ctf-dashboard-card">
            <h2><?php _e('Shortcode Quick Reference', 'ctf-challenges'); ?></h2>
            
            <div class="ctf-shortcode-examples">
                <div class="ctf-shortcode-item">
                    <code>[ctf_categories display="grid" title="CTF Categories" card_size="large"]</code>
                    <p><?php _e('Display categories with custom title and styling', 'ctf-challenges'); ?></p>
                </div>
                
                <div class="ctf-shortcode-item">
                    <code>[ctf_challenges category_id="1" title="Web Security Challenges"]</code>
                    <p><?php _e('Show challenges with custom title', 'ctf-challenges'); ?></p>
                </div>
                
                <div class="ctf-shortcode-item">
                    <code>[ctf_leaderboard limit="10"]</code>
                    <p><?php _e('Display top 10 users leaderboard', 'ctf-challenges'); ?></p>
                </div>
                
                <div class="ctf-shortcode-item">
                    <code>[ctf_user_stats]</code>
                    <p><?php _e('Show current user progress', 'ctf-challenges'); ?></p>
                </div>
            </div>
            
            <a href="<?php echo admin_url('admin.php?page=ctf-documentation'); ?>" class="button">
                <?php _e('View Full Documentation', 'ctf-challenges'); ?>
            </a>
        </div>
    </div>
    
    <!-- System Info -->
    <div class="ctf-system-info">
        <h3><?php _e('System Information', 'ctf-challenges'); ?></h3>
        <table class="widefat">
            <tr>
                <td><strong><?php _e('Plugin Version', 'ctf-challenges'); ?></strong></td>
                <td><?php echo CTF_CHALLENGES_VERSION; ?></td>
            </tr>
            <tr>
                <td><strong><?php _e('WordPress Version', 'ctf-challenges'); ?></strong></td>
                <td><?php echo get_bloginfo('version'); ?></td>
            </tr>
            <tr>
                <td><strong><?php _e('PHP Version', 'ctf-challenges'); ?></strong></td>
                <td><?php echo PHP_VERSION; ?></td>
            </tr>
            <tr>
                <td><strong><?php _e('Database Tables', 'ctf-challenges'); ?></strong></td>
                <td>
                    <?php
                    global $wpdb;
                    $tables = array(
                        $wpdb->prefix . 'ctf_categories',
                        $wpdb->prefix . 'ctf_challenges', 
                        $wpdb->prefix . 'ctf_user_progress',
                        $wpdb->prefix . 'ctf_challenge_files'
                    );
                    
                    $all_exist = true;
                    foreach ($tables as $table) {
                        if ($wpdb->get_var("SHOW TABLES LIKE '$table'") != $table) {
                            $all_exist = false;
                            break;
                        }
                    }
                    
                    if ($all_exist) {
                        echo '<span style="color: green;">✓ ' . __('All tables exist', 'ctf-challenges') . '</span>';
                    } else {
                        echo '<span style="color: red;">✗ ' . __('Some tables missing', 'ctf-challenges') . '</span>';
                    }
                    ?>
                </td>
            </tr>
        </table>
    </div>
</div>

<style>
/* Admin Dashboard Styles */
.ctf-admin {
    background: #f1f1f1;
    margin: 0 -20px -20px -20px;
    padding: 20px;
    min-height: calc(100vh - 160px);
}

.ctf-stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin: 20px 0 30px;
}

.ctf-stat-card {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    gap: 15px;
    border-left: 4px solid #00d4ff;
}

.ctf-stat-icon {
    font-size: 32px;
    color: #00d4ff;
    width: 50px;
    text-align: center;
}

.ctf-stat-content h3 {
    margin: 0;
    font-size: 24px;
    font-weight: bold;
    color: #333;
}

.ctf-stat-content p {
    margin: 5px 0 0;
    color: #666;
    font-size: 14px;
}

.ctf-dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    margin: 30px 0;
}

.ctf-dashboard-card {
    background: white;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.ctf-dashboard-card h2 {
    margin: 0 0 20px;
    color: #333;
    border-bottom: 2px solid #00d4ff;
    padding-bottom: 10px;
}

.ctf-activity-list {
    max-height: 400px;
    overflow-y: auto;
}

.ctf-activity-item {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    padding: 15px 0;
    border-bottom: 1px solid #eee;
}

.ctf-activity-item:last-child {
    border-bottom: none;
}

.ctf-activity-icon {
    color: #00d4ff;
    font-size: 16px;
    margin-top: 2px;
}

.ctf-activity-content {
    flex: 1;
    line-height: 1.5;
}

.ctf-category-badge {
    background: #00d4ff;
    color: white;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 11px;
    text-transform: uppercase;
    font-weight: bold;
}

.ctf-activity-meta {
    margin-top: 5px;
    font-size: 12px;
}

.ctf-points {
    color: #28a745;
    font-weight: bold;
}

.ctf-time {
    color: #666;
    margin-left: 10px;
}

.ctf-quick-actions {
    display: grid;
    gap: 10px;
}

.ctf-quick-action {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 15px;
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 6px;
    text-decoration: none;
    color: #333;
    transition: all 0.3s ease;
}

.ctf-quick-action:hover {
    background: #00d4ff;
    color: white;
    text-decoration: none;
    transform: translateX(5px);
}

.ctf-shortcode-examples {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.ctf-shortcode-item code {
    background: #1a1a2e;
    color: #00d4ff;
    padding: 8px 12px;
    border-radius: 4px;
    font-family: 'Courier New', monospace;
    display: block;
    margin-bottom: 5px;
}

.ctf-shortcode-item p {
    margin: 0;
    color: #666;
    font-size: 13px;
}

.ctf-system-info {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-top: 20px;
}

.ctf-system-info h3 {
    margin: 0 0 15px;
    color: #333;
}

.ctf-system-info table {
    margin: 0;
}

.ctf-system-info td {
    padding: 8px 12px;
}
</style>

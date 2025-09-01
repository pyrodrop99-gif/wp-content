<?php
/**
 * Admin User Progress View
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap ctf-admin">
    <h1><?php _e('User Progress & Analytics', 'ctf-challenges'); ?></h1>
    
    <!-- Statistics -->
    <div class="ctf-stats-grid">
        <div class="ctf-stat-card">
            <div class="ctf-stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="ctf-stat-content">
                <h3><?php echo number_format($total_users_with_progress); ?></h3>
                <p><?php _e('Active Users', 'ctf-challenges'); ?></p>
            </div>
        </div>
        
        <div class="ctf-stat-card">
            <div class="ctf-stat-icon">
                <i class="fas fa-trophy"></i>
            </div>
            <div class="ctf-stat-content">
                <h3><?php echo number_format($total_challenge_completions); ?></h3>
                <p><?php _e('Total Completions', 'ctf-challenges'); ?></p>
            </div>
        </div>
        
        <div class="ctf-stat-card">
            <div class="ctf-stat-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="ctf-stat-content">
                <h3><?php echo number_format($total_points_awarded); ?></h3>
                <p><?php _e('Total Points Awarded', 'ctf-challenges'); ?></p>
            </div>
        </div>
        
        <div class="ctf-stat-card">
            <div class="ctf-stat-icon">
                <i class="fas fa-flag"></i>
            </div>
            <div class="ctf-stat-content">
                <h3><?php echo number_format($total_active_challenges); ?></h3>
                <p><?php _e('Active Challenges', 'ctf-challenges'); ?></p>
            </div>
        </div>
    </div>
    
    <div class="ctf-progress-grid">
        <!-- Leaderboard -->
        <div class="ctf-admin-card">
            <div class="ctf-card-header">
                <h2><?php _e('Top Users Leaderboard', 'ctf-challenges'); ?></h2>
                <div class="ctf-card-actions">
                    <button type="button" class="button ctf-export-btn" data-export="leaderboard">
                        <i class="fas fa-download"></i> <?php _e('Export', 'ctf-challenges'); ?>
                    </button>
                </div>
            </div>
            
            <?php if (!empty($user_stats)): ?>
                <div class="ctf-leaderboard-table-container">
                    <table class="ctf-admin-table">
                        <thead>
                            <tr>
                                <th><?php _e('Rank', 'ctf-challenges'); ?></th>
                                <th><?php _e('User', 'ctf-challenges'); ?></th>
                                <th><?php _e('Score', 'ctf-challenges'); ?></th>
                                <th><?php _e('Challenges', 'ctf-challenges'); ?></th>
                                <th><?php _e('Categories', 'ctf-challenges'); ?></th>
                                <th><?php _e('Last Activity', 'ctf-challenges'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $rank = 1;
                            foreach ($user_stats as $user): 
                                $rank_class = '';
                                if ($rank <= 3) {
                                    $rank_class = 'ctf-rank-' . $rank;
                                }
                            ?>
                                <tr class="<?php echo $rank_class; ?>">
                                    <td class="ctf-rank-cell">
                                        <?php if ($rank <= 3): ?>
                                            <i class="fas fa-medal ctf-medal-<?php echo $rank; ?>"></i>
                                        <?php endif; ?>
                                        #<?php echo $rank; ?>
                                    </td>
                                    <td>
                                        <div class="ctf-user-info">
                                            <strong><?php echo esc_html($user->display_name); ?></strong>
                                            <span class="ctf-user-email"><?php echo esc_html($user->user_email); ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="ctf-score-badge">
                                            <?php echo number_format($user->total_points ?: 0); ?> XP
                                        </span>
                                    </td>
                                    <td><?php echo $user->challenges_completed; ?></td>
                                    <td><?php echo $user->categories_touched; ?></td>
                                    <td>
                                        <?php 
                                        if ($user->last_activity) {
                                            echo human_time_diff(strtotime($user->last_activity)) . ' ' . __('ago', 'ctf-challenges');
                                        } else {
                                            echo __('Never', 'ctf-challenges');
                                        }
                                        ?>
                                    </td>
                                </tr>
                            <?php 
                            $rank++;
                            endforeach; 
                            ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="ctf-empty-state">
                    <i class="fas fa-chart-bar"></i>
                    <h3><?php _e('No Progress Data Yet', 'ctf-challenges'); ?></h3>
                    <p><?php _e('User progress will appear here once challenges are completed.', 'ctf-challenges'); ?></p>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Recent Activity -->
        <div class="ctf-admin-card">
            <div class="ctf-card-header">
                <h2><?php _e('Recent Completions', 'ctf-challenges'); ?></h2>
                <div class="ctf-card-actions">
                    <button type="button" class="button ctf-export-btn" data-export="recent">
                        <i class="fas fa-download"></i> <?php _e('Export', 'ctf-challenges'); ?>
                    </button>
                </div>
            </div>
            
            <?php if (!empty($recent_activity)): ?>
                <div class="ctf-recent-activity">
                    <?php foreach ($recent_activity as $completion): ?>
                        <div class="ctf-activity-item">
                            <div class="ctf-activity-avatar">
                                <?php echo get_avatar($completion->user_id, 32); ?>
                            </div>
                            
                            <div class="ctf-activity-content">
                                <div class="ctf-activity-header">
                                    <strong><?php echo esc_html($completion->display_name); ?></strong>
                                    <span class="ctf-activity-action"><?php _e('completed', 'ctf-challenges'); ?></span>
                                    <em class="ctf-challenge-title"><?php echo esc_html($completion->challenge_title); ?></em>
                                </div>
                                
                                <div class="ctf-activity-meta">
                                    <span class="ctf-category-badge"><?php echo esc_html($completion->category_name); ?></span>
                                    <span class="ctf-difficulty-badge ctf-difficulty-<?php echo strtolower($completion->difficulty); ?>">
                                        <?php echo $completion->difficulty; ?>
                                    </span>
                                    <span class="ctf-points-earned">+<?php echo $completion->points_earned; ?> XP</span>
                                    <span class="ctf-time-ago"><?php echo human_time_diff(strtotime($completion->completed_at)) . ' ' . __('ago', 'ctf-challenges'); ?></span>
                                </div>
                                
                                <?php if ($completion->flag_submitted): ?>
                                    <div class="ctf-submitted-flag">
                                        <small><?php _e('Flag submitted:', 'ctf-challenges'); ?> 
                                        <code><?php echo esc_html(substr($completion->flag_submitted, 0, 20) . (strlen($completion->flag_submitted) > 20 ? '...' : '')); ?></code>
                                        </small>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="ctf-empty-state">
                    <i class="fas fa-history"></i>
                    <h3><?php _e('No Recent Activity', 'ctf-challenges'); ?></h3>
                    <p><?php _e('Recent challenge completions will appear here.', 'ctf-challenges'); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Category Performance -->
    <div class="ctf-admin-card">
        <div class="ctf-card-header">
            <h2><?php _e('Category Performance', 'ctf-challenges'); ?></h2>
        </div>
        
        <?php if (!empty($category_stats)): ?>
            <div class="ctf-category-performance">
                <?php foreach ($category_stats as $stat): ?>
                    <div class="ctf-performance-item">
                        <div class="ctf-performance-icon">
                            <i class="<?php echo esc_attr($stat->icon); ?>"></i>
                        </div>
                        
                        <div class="ctf-performance-info">
                            <h4><?php echo esc_html($stat->category_name); ?></h4>
                            <div class="ctf-performance-stats">
                                <span><?php echo $stat->total_challenges; ?> <?php _e('challenges', 'ctf-challenges'); ?></span>
                                <span><?php echo $stat->total_completions; ?> <?php _e('completions', 'ctf-challenges'); ?></span>
                                <span><?php echo $stat->users_attempted; ?> <?php _e('users', 'ctf-challenges'); ?></span>
                            </div>
                        </div>
                        
                        <div class="ctf-performance-chart">
                            <?php 
                            $completion_rate = $stat->total_challenges > 0 ? ($stat->total_completions / $stat->total_challenges) * 10 : 0;
                            ?>
                            <div class="ctf-progress-circle" data-percent="<?php echo min(100, $completion_rate); ?>">
                                <span><?php echo number_format($completion_rate, 1); ?>%</span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    // Export data
    $('.ctf-export-btn').on('click', function() {
        var exportType = $(this).data('export');
        
        var exportData = {
            type: exportType,
            timestamp: new Date().toISOString(),
            data: null
        };
        
        if (exportType === 'leaderboard') {
            exportData.data = <?php echo json_encode($user_stats); ?>;
        } else if (exportType === 'recent') {
            exportData.data = <?php echo json_encode($recent_activity); ?>;
        }
        
        // Create download
        var dataStr = "data:text/json;charset=utf-8," + encodeURIComponent(JSON.stringify(exportData, null, 2));
        var downloadAnchor = document.createElement('a');
        downloadAnchor.setAttribute("href", dataStr);
        downloadAnchor.setAttribute("download", "ctf-progress-" + exportType + "-" + new Date().toISOString().split('T')[0] + ".json");
        downloadAnchor.click();
    });
    
    // Progress circles
    $('.ctf-progress-circle').each(function() {
        var percent = $(this).data('percent');
        var color = percent > 75 ? '#28a745' : percent > 50 ? '#ffc107' : percent > 25 ? '#fd7e14' : '#dc3545';
        $(this).css({
            'background': 'conic-gradient(' + color + ' ' + (percent * 3.6) + 'deg, #e9ecef 0deg)',
            'border-radius': '50%',
            'width': '60px',
            'height': '60px',
            'display': 'flex',
            'align-items': 'center',
            'justify-content': 'center',
            'font-size': '12px',
            'font-weight': 'bold',
            'color': '#333'
        });
    });
});
</script>

<style>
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
    border-left: 4px solid #00d4ff;
}

.ctf-stat-icon {
    font-size: 40px;
    color: #00d4ff;
}

.ctf-stat-content h3 {
    margin: 0;
    font-size: 2rem;
    color: #23282d;
}

.ctf-stat-content p {
    margin: 5px 0 0 0;
    color: #666;
}

.ctf-progress-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin: 20px 0;
}

.ctf-admin-card {
    background: white;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.ctf-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    border-bottom: 1px solid #eee;
    padding-bottom: 15px;
}

.ctf-card-header h2 {
    margin: 0;
    color: #333;
}

.ctf-card-actions {
    display: flex;
    gap: 10px;
}

.ctf-leaderboard-table-container {
    overflow-x: auto;
}

.ctf-admin-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

.ctf-admin-table th,
.ctf-admin-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

.ctf-admin-table th {
    background: #f8f9fa;
    font-weight: 600;
    color: #333;
    border-top: 1px solid #eee;
}

.ctf-admin-table tr:hover {
    background: #f8f9fa;
}

.ctf-rank-1 { background: linear-gradient(90deg, rgba(255, 215, 0, 0.1), transparent); }
.ctf-rank-2 { background: linear-gradient(90deg, rgba(192, 192, 192, 0.1), transparent); }
.ctf-rank-3 { background: linear-gradient(90deg, rgba(205, 127, 50, 0.1), transparent); }

.ctf-rank-cell {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: bold;
}

.ctf-medal-1 { color: #ffd700; }
.ctf-medal-2 { color: #c0c0c0; }
.ctf-medal-3 { color: #cd7f32; }

.ctf-user-info strong {
    display: block;
    color: #333;
}

.ctf-user-email {
    color: #666;
    font-size: 12px;
}

.ctf-score-badge {
    background: #00d4ff;
    color: white;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: bold;
}

.ctf-recent-activity {
    max-height: 600px;
    overflow-y: auto;
}

.ctf-activity-item {
    display: flex;
    gap: 12px;
    padding: 15px 0;
    border-bottom: 1px solid #f0f0f0;
}

.ctf-activity-item:last-child {
    border-bottom: none;
}

.ctf-activity-avatar {
    flex-shrink: 0;
}

.ctf-activity-avatar img {
    border-radius: 50%;
}

.ctf-activity-content {
    flex: 1;
}

.ctf-activity-header {
    margin-bottom: 8px;
    line-height: 1.4;
}

.ctf-activity-action {
    color: #666;
    margin: 0 5px;
}

.ctf-challenge-title {
    color: #00d4ff;
    font-style: normal;
    font-weight: 500;
}

.ctf-activity-meta {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    align-items: center;
    margin-bottom: 5px;
}

.ctf-category-badge {
    background: #6c757d;
    color: white;
    padding: 2px 6px;
    border-radius: 10px;
    font-size: 10px;
    text-transform: uppercase;
    font-weight: bold;
}

.ctf-difficulty-badge {
    padding: 2px 6px;
    border-radius: 10px;
    font-size: 10px;
    text-transform: uppercase;
    font-weight: bold;
}

.ctf-difficulty-easy { background: #28a745; color: white; }
.ctf-difficulty-medium { background: #ffc107; color: black; }
.ctf-difficulty-hard { background: #fd7e14; color: white; }
.ctf-difficulty-expert { background: #dc3545; color: white; }

.ctf-points-earned {
    color: #28a745;
    font-weight: bold;
    font-size: 12px;
}

.ctf-time-ago {
    color: #999;
    font-size: 11px;
}

.ctf-submitted-flag {
    margin-top: 5px;
}

.ctf-submitted-flag code {
    background: #f8f9fa;
    padding: 2px 4px;
    border-radius: 3px;
    font-size: 11px;
}

.ctf-category-performance {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
}

.ctf-performance-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 4px solid #00d4ff;
}

.ctf-performance-icon {
    font-size: 28px;
    color: #00d4ff;
    width: 50px;
    text-align: center;
}

.ctf-performance-info {
    flex: 1;
}

.ctf-performance-info h4 {
    margin: 0 0 8px;
    color: #333;
}

.ctf-performance-stats {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
    font-size: 12px;
    color: #666;
}

.ctf-performance-chart {
    display: flex;
    align-items: center;
}

.ctf-empty-state {
    text-align: center;
    padding: 50px;
    color: #666;
}

.ctf-empty-state i {
    font-size: 48px;
    margin-bottom: 20px;
    color: #ccc;
}

.ctf-empty-state h3 {
    color: #333;
    margin-bottom: 10px;
}

@media (max-width: 1200px) {
    .ctf-progress-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .ctf-stats-grid {
        grid-template-columns: 1fr;
    }
    
    .ctf-activity-meta {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .ctf-performance-item {
        flex-direction: column;
        text-align: center;
    }
    
    .ctf-performance-stats {
        justify-content: center;
    }
}
</style>

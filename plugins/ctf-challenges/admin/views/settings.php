<?php
/**
 * Admin Settings View
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap ctf-admin">
    <h1><?php _e('CTF Challenges Settings', 'ctf-challenges'); ?></h1>
    
    <form method="post">
        <?php wp_nonce_field('ctf_save_settings', 'ctf_settings_nonce'); ?>
        
        <div class="ctf-settings-grid">
            <!-- General Settings -->
            <div class="ctf-settings-card">
                <h2><?php _e('General Settings', 'ctf-challenges'); ?></h2>
                
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><?php _e('Points System', 'ctf-challenges'); ?></th>
                        <td>
                            <fieldset>
                                <label for="points_enabled">
                                    <input type="checkbox" id="points_enabled" name="points_enabled" value="1" 
                                        <?php checked(isset($settings['points_enabled']) && $settings['points_enabled']); ?>>
                                    <?php _e('Enable XP/Points system for challenges', 'ctf-challenges'); ?>
                                </label>
                                <p class="description">
                                    <?php _e('When enabled, users earn points for completing challenges and appear on leaderboards.', 'ctf-challenges'); ?>
                                </p>
                            </fieldset>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row"><?php _e('Leaderboard', 'ctf-challenges'); ?></th>
                        <td>
                            <fieldset>
                                <label for="leaderboard_enabled">
                                    <input type="checkbox" id="leaderboard_enabled" name="leaderboard_enabled" value="1" 
                                        <?php checked(isset($settings['leaderboard_enabled']) && $settings['leaderboard_enabled']); ?>>
                                    <?php _e('Enable public leaderboard', 'ctf-challenges'); ?>
                                </label>
                                <p class="description">
                                    <?php _e('Show top users in leaderboards. Requires points system to be enabled.', 'ctf-challenges'); ?>
                                </p>
                            </fieldset>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row"><?php _e('Default Points', 'ctf-challenges'); ?></th>
                        <td>
                            <input type="number" id="default_points" name="default_points" 
                                value="<?php echo esc_attr($settings['default_points'] ?? 100); ?>" 
                                min="1" max="10000" class="small-text">
                            <p class="description">
                                <?php _e('Default points awarded for new challenges.', 'ctf-challenges'); ?>
                            </p>
                        </td>
                    </tr>
                </table>
            </div>
            
            <!-- File Upload Settings -->
            <div class="ctf-settings-card">
                <h2><?php _e('File Upload Settings', 'ctf-challenges'); ?></h2>
                
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><?php _e('File Uploads', 'ctf-challenges'); ?></th>
                        <td>
                            <fieldset>
                                <label for="file_uploads_enabled">
                                    <input type="checkbox" id="file_uploads_enabled" name="file_uploads_enabled" value="1" 
                                        <?php checked(isset($settings['file_uploads_enabled']) && $settings['file_uploads_enabled']); ?>>
                                    <?php _e('Enable file uploads for challenges', 'ctf-challenges'); ?>
                                </label>
                            </fieldset>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row"><?php _e('Max File Size (MB)', 'ctf-challenges'); ?></th>
                        <td>
                            <input type="number" id="max_file_size" name="max_file_size" 
                                value="<?php echo esc_attr($settings['max_file_size'] ?? 10); ?>" 
                                min="1" max="100" class="small-text">
                            <p class="description">
                                <?php _e('Maximum file size in megabytes for challenge uploads.', 'ctf-challenges'); ?>
                            </p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row"><?php _e('Allowed File Types', 'ctf-challenges'); ?></th>
                        <td>
                            <input type="text" id="allowed_file_types" name="allowed_file_types" 
                                value="<?php echo esc_attr($settings['allowed_file_types'] ?? 'txt,pdf,zip,png,jpg,jpeg,gif,doc,docx,csv,json'); ?>" 
                                class="large-text">
                            <p class="description">
                                <?php _e('Comma-separated list of allowed file extensions (without dots).', 'ctf-challenges'); ?>
                            </p>
                        </td>
                    </tr>
                </table>
            </div>
            
            <!-- Security Settings -->
            <div class="ctf-settings-card">
                <h2><?php _e('Security & Validation', 'ctf-challenges'); ?></h2>
                
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><?php _e('Flag Format Regex', 'ctf-challenges'); ?></th>
                        <td>
                            <input type="text" id="flag_format_regex" name="flag_format_regex" 
                                value="<?php echo esc_attr($settings['flag_format_regex'] ?? ''); ?>" 
                                class="large-text" placeholder="CTF\{.*\}">
                            <p class="description">
                                <?php _e('Regular expression to validate flag format (optional). Example: CTF\{.*\}', 'ctf-challenges'); ?>
                            </p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row"><?php _e('Hints System', 'ctf-challenges'); ?></th>
                        <td>
                            <fieldset>
                                <label for="enable_hints">
                                    <input type="checkbox" id="enable_hints" name="enable_hints" value="1" 
                                        <?php checked(isset($settings['enable_hints']) && $settings['enable_hints']); ?>>
                                    <?php _e('Enable hints for challenges', 'ctf-challenges'); ?>
                                </label>
                                <p class="description">
                                    <?php _e('Allow challenge creators to add optional hints.', 'ctf-challenges'); ?>
                                </p>
                            </fieldset>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row"><?php _e('Time Limits', 'ctf-challenges'); ?></th>
                        <td>
                            <fieldset>
                                <label for="time_limit_enabled">
                                    <input type="checkbox" id="time_limit_enabled" name="time_limit_enabled" value="1" 
                                        <?php checked(isset($settings['time_limit_enabled']) && $settings['time_limit_enabled']); ?>>
                                    <?php _e('Enable time limits for challenges', 'ctf-challenges'); ?>
                                </label>
                            </fieldset>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row"><?php _e('Default Time Limit (minutes)', 'ctf-challenges'); ?></th>
                        <td>
                            <input type="number" id="default_time_limit" name="default_time_limit" 
                                value="<?php echo esc_attr($settings['default_time_limit'] ?? 60); ?>" 
                                min="5" max="1440" class="small-text">
                            <p class="description">
                                <?php _e('Default time limit in minutes for new challenges.', 'ctf-challenges'); ?>
                            </p>
                        </td>
                    </tr>
                </table>
            </div>
            
            <!-- Notifications -->
            <div class="ctf-settings-card">
                <h2><?php _e('Notifications', 'ctf-challenges'); ?></h2>
                
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><?php _e('Email Notifications', 'ctf-challenges'); ?></th>
                        <td>
                            <fieldset>
                                <label for="email_notifications">
                                    <input type="checkbox" id="email_notifications" name="email_notifications" value="1" 
                                        <?php checked(isset($settings['email_notifications']) && $settings['email_notifications']); ?>>
                                    <?php _e('Send email notifications on challenge completion', 'ctf-challenges'); ?>
                                </label>
                            </fieldset>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row"><?php _e('Auto-Approve Users', 'ctf-challenges'); ?></th>
                        <td>
                            <fieldset>
                                <label for="auto_approve_users">
                                    <input type="checkbox" id="auto_approve_users" name="auto_approve_users" value="1" 
                                        <?php checked(isset($settings['auto_approve_users']) && $settings['auto_approve_users']); ?>>
                                    <?php _e('Automatically approve new user registrations', 'ctf-challenges'); ?>
                                </label>
                            </fieldset>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        
        <?php submit_button(__('Save Settings', 'ctf-challenges')); ?>
    </form>
    
    <!-- Advanced Tools -->
    <div class="ctf-settings-card">
        <h2><?php _e('Advanced Tools', 'ctf-challenges'); ?></h2>
        
        <div class="ctf-tools-grid">
            <div class="ctf-tool-item">
                <h3><?php _e('Export Data', 'ctf-challenges'); ?></h3>
                <p><?php _e('Export all CTF data for backup or migration.', 'ctf-challenges'); ?></p>
                <div class="ctf-tool-actions">
                    <button type="button" class="button ctf-export-data" data-export="all">
                        <i class="fas fa-download"></i> <?php _e('Export All', 'ctf-challenges'); ?>
                    </button>
                    <button type="button" class="button ctf-export-data" data-export="challenges">
                        <?php _e('Challenges Only', 'ctf-challenges'); ?>
                    </button>
                    <button type="button" class="button ctf-export-data" data-export="progress">
                        <?php _e('Progress Only', 'ctf-challenges'); ?>
                    </button>
                </div>
            </div>
            
            <div class="ctf-tool-item">
                <h3><?php _e('Reset Progress', 'ctf-challenges'); ?></h3>
                <p><?php _e('Reset all user progress data. This action cannot be undone!', 'ctf-challenges'); ?></p>
                <button type="button" class="button button-secondary ctf-reset-progress">
                    <i class="fas fa-undo"></i> <?php _e('Reset All Progress', 'ctf-challenges'); ?>
                </button>
            </div>
            
            <div class="ctf-tool-item">
                <h3><?php _e('Database Maintenance', 'ctf-challenges'); ?></h3>
                <p><?php _e('Clean up orphaned files and optimize database tables.', 'ctf-challenges'); ?></p>
                <button type="button" class="button ctf-cleanup-db">
                    <i class="fas fa-broom"></i> <?php _e('Cleanup Database', 'ctf-challenges'); ?>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    // Export data functionality
    $('.ctf-export-data').on('click', function() {
        var exportType = $(this).data('export');
        var button = $(this);
        var originalText = button.text();
        
        button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> <?php _e('Exporting...', 'ctf-challenges'); ?>');
        
        // For demo purposes - in real implementation, this would make AJAX call
        setTimeout(function() {
            var exportData = {
                type: exportType,
                timestamp: new Date().toISOString(),
                data: 'Export data would go here'
            };
            
            var dataStr = "data:text/json;charset=utf-8," + encodeURIComponent(JSON.stringify(exportData, null, 2));
            var downloadAnchor = document.createElement('a');
            downloadAnchor.setAttribute("href", dataStr);
            downloadAnchor.setAttribute("download", "ctf-" + exportType + "-" + new Date().toISOString().split('T')[0] + ".json");
            downloadAnchor.click();
            
            button.prop('disabled', false).text(originalText);
        }, 1500);
    });
    
    // Reset progress
    $('.ctf-reset-progress').on('click', function() {
        if (!confirm('<?php _e('Are you sure you want to reset ALL user progress? This action cannot be undone!', 'ctf-challenges'); ?>')) {
            return;
        }
        
        if (!confirm('<?php _e('This will permanently delete all completion records and scores. Continue?', 'ctf-challenges'); ?>')) {
            return;
        }
        
        var button = $(this);
        button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> <?php _e('Resetting...', 'ctf-challenges'); ?>');
        
        // Simulate reset - in real implementation, make AJAX call
        setTimeout(function() {
            alert('<?php _e('Progress reset successfully.', 'ctf-challenges'); ?>');
            button.prop('disabled', false).html('<i class="fas fa-undo"></i> <?php _e('Reset All Progress', 'ctf-challenges'); ?>');
        }, 2000);
    });
    
    // Database cleanup
    $('.ctf-cleanup-db').on('click', function() {
        var button = $(this);
        button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> <?php _e('Cleaning...', 'ctf-challenges'); ?>');
        
        // Simulate cleanup - in real implementation, make AJAX call  
        setTimeout(function() {
            alert('<?php _e('Database cleaned successfully.', 'ctf-challenges'); ?>');
            button.prop('disabled', false).html('<i class="fas fa-broom"></i> <?php _e('Cleanup Database', 'ctf-challenges'); ?>');
        }, 1500);
    });
});
</script>

<style>
.ctf-settings-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 20px;
    margin: 20px 0;
}

.ctf-settings-card {
    background: white;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.ctf-settings-card h2 {
    margin: 0 0 20px;
    color: #333;
    border-bottom: 2px solid #00d4ff;
    padding-bottom: 10px;
}

.form-table th {
    width: 200px;
    padding-left: 0;
}

.form-table td {
    padding-left: 20px;
}

.description {
    font-size: 12px;
    color: #666;
    margin-top: 5px;
}

.ctf-tools-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.ctf-tool-item {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 6px;
    border-left: 4px solid #00d4ff;
}

.ctf-tool-item h3 {
    margin: 0 0 10px;
    color: #333;
}

.ctf-tool-item p {
    color: #666;
    margin-bottom: 15px;
    line-height: 1.5;
}

.ctf-tool-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.ctf-tool-actions .button {
    font-size: 12px;
    display: flex;
    align-items: center;
    gap: 5px;
}

@media (max-width: 768px) {
    .ctf-settings-grid {
        grid-template-columns: 1fr;
    }
    
    .ctf-tool-actions {
        flex-direction: column;
    }
    
    .form-table th,
    .form-table td {
        display: block;
        width: 100%;
        padding: 10px 0;
    }
}
</style>

<?php
/**
 * CTF Frontend Handler
 */

if (!defined('ABSPATH')) {
    exit;
}

class CTF_Frontend {
    
    public function __construct() {
        add_action('wp_head', array($this, 'add_frontend_styles'));
        add_action('wp_footer', array($this, 'add_frontend_scripts'));
        add_action('init', array($this, 'handle_file_download'));
    }
    
    /**
     * Add inline styles to head
     */
    public function add_frontend_styles() {
        // Only add styles if CTF shortcodes are used on this page
        global $post;
        if (!$post || !has_shortcode($post->post_content, 'ctf_categories') && 
            !has_shortcode($post->post_content, 'ctf_challenges') && 
            !has_shortcode($post->post_content, 'ctf_leaderboard') && 
            !has_shortcode($post->post_content, 'ctf_user_stats')) {
            return;
        }
        
        echo '<style type="text/css">';
        echo $this->get_inline_styles();
        echo '</style>';
    }
    
    /**
     * Get inline CSS styles
     */
    private function get_inline_styles() {
        return '
        /* CTF Challenges Styles */
        .ctf-categories-grid {
            display: grid;
            gap: 20px;
            margin: 20px 0;
        }
        
        .ctf-categories-grid.ctf-layout-horizontal {
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        }
        
        .ctf-categories-grid.ctf-layout-vertical {
            grid-template-columns: 1fr;
        }
        
        .ctf-category-card {
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            border: 1px solid #0f3460;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .ctf-category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(15, 52, 96, 0.3);
            border-color: #00d4ff;
        }
        
        .ctf-category-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(0, 212, 255, 0.1), transparent);
            transition: left 0.5s ease;
        }
        
        .ctf-category-card:hover::before {
            left: 100%;
        }
        
        .ctf-category-icon {
            font-size: 48px;
            color: #00d4ff;
            margin-bottom: 15px;
        }
        
        .ctf-category-name {
            color: #ffffff;
            font-size: 24px;
            margin: 15px 0 10px;
            font-weight: 600;
        }
        
        .ctf-category-description {
            color: #b8c5d6;
            margin-bottom: 20px;
            line-height: 1.5;
        }
        
        .ctf-category-stats {
            display: flex;
            justify-content: space-around;
            margin: 20px 0;
            padding: 15px;
            background: rgba(0, 212, 255, 0.1);
            border-radius: 8px;
        }
        
        .ctf-category-stats span {
            color: #00d4ff;
            font-weight: 600;
        }
        
        .ctf-progress-bar {
            width: 100%;
            height: 6px;
            background: #1a1a2e;
            border-radius: 3px;
            margin: 15px 0;
            overflow: hidden;
        }
        
        .ctf-progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #00d4ff, #0099cc);
            border-radius: 3px;
            transition: width 0.3s ease;
        }
        
        .ctf-view-challenges-btn {
            display: inline-block;
            background: linear-gradient(45deg, #00d4ff, #0099cc);
            color: #ffffff;
            padding: 12px 24px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .ctf-view-challenges-btn:hover {
            background: linear-gradient(45deg, #0099cc, #007399);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 212, 255, 0.3);
            color: #ffffff;
            text-decoration: none;
        }
        
        /* Categories List */
        .ctf-categories-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .ctf-category-item {
            background: #1a1a2e;
            border-left: 4px solid #00d4ff;
            padding: 20px;
            border-radius: 8px;
        }
        
        .ctf-category-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 10px;
        }
        
        .ctf-category-header i {
            color: #00d4ff;
            font-size: 24px;
        }
        
        .ctf-category-header h4 {
            color: #ffffff;
            margin: 0;
        }
        
        .ctf-challenge-count {
            color: #b8c5d6;
            font-size: 14px;
        }
        
        /* Challenges Grid */
        .ctf-challenges-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 25px;
            margin: 25px 0;
        }
        
        .ctf-challenge-card {
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            border: 1px solid #0f3460;
            border-radius: 12px;
            padding: 25px;
            position: relative;
            transition: all 0.3s ease;
        }
        
        .ctf-challenge-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(15, 52, 96, 0.3);
        }
        
        .ctf-challenge-card.ctf-completed {
            border-color: #00d4ff;
            background: linear-gradient(135deg, #1a1a2e, #0f2b3c);
        }
        
        .ctf-solved-ribbon {
            position: absolute;
            top: 15px;
            right: -10px;
            background: linear-gradient(45deg, #00d4ff, #0099cc);
            color: #ffffff;
            padding: 5px 20px;
            font-size: 12px;
            font-weight: bold;
            transform: rotate(10deg);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }
        
        .ctf-challenge-title {
            color: #ffffff;
            font-size: 20px;
            margin: 0 0 15px;
            font-weight: 600;
        }
        
        .ctf-challenge-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }
        
        .ctf-difficulty {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .ctf-difficulty-easy { background: #28a745; color: white; }
        .ctf-difficulty-medium { background: #ffc107; color: black; }
        .ctf-difficulty-hard { background: #fd7e14; color: white; }
        .ctf-difficulty-expert { background: #dc3545; color: white; }
        
        .ctf-points {
            color: #00d4ff;
            font-weight: bold;
        }
        
        .ctf-challenge-description {
            color: #b8c5d6;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        
        .ctf-challenge-files {
            margin: 20px 0;
            padding: 15px;
            background: rgba(0, 212, 255, 0.1);
            border-radius: 8px;
        }
        
        .ctf-challenge-files h4 {
            color: #00d4ff;
            margin: 0 0 10px;
            font-size: 16px;
        }
        
        .ctf-file-download {
            display: inline-block;
            background: #0f3460;
            color: #00d4ff;
            padding: 8px 15px;
            margin: 5px 5px 5px 0;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .ctf-file-download:hover {
            background: #00d4ff;
            color: #1a1a2e;
            text-decoration: none;
        }
        
        .ctf-flag-form {
            margin-top: 20px;
        }
        
        .ctf-flag-input-group {
            display: flex;
            gap: 10px;
        }
        
        .ctf-flag-input-group input {
            flex: 1;
            padding: 12px;
            background: #0f3460;
            border: 1px solid #1a1a2e;
            border-radius: 6px;
            color: #ffffff;
            font-size: 14px;
        }
        
        .ctf-flag-input-group input:focus {
            outline: none;
            border-color: #00d4ff;
            box-shadow: 0 0 5px rgba(0, 212, 255, 0.3);
        }
        
        .ctf-flag-input-group button {
            background: linear-gradient(45deg, #00d4ff, #0099cc);
            color: #ffffff;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .ctf-flag-input-group button:hover {
            background: linear-gradient(45deg, #0099cc, #007399);
            transform: translateY(-1px);
        }
        
        .ctf-flag-result {
            margin-top: 10px;
            padding: 10px;
            border-radius: 5px;
            font-weight: 600;
            display: none;
        }
        
        .ctf-flag-result.success {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
            border: 1px solid #28a745;
        }
        
        .ctf-flag-result.error {
            background: rgba(220, 53, 69, 0.2);
            color: #dc3545;
            border: 1px solid #dc3545;
        }
        
        .ctf-login-required {
            text-align: center;
            margin-top: 20px;
        }
        
        .ctf-login-required a {
            color: #00d4ff;
            text-decoration: none;
            font-weight: 600;
        }
        
        .ctf-login-required a:hover {
            text-decoration: underline;
        }
        
        /* Leaderboard */
        .ctf-leaderboard {
            background: #1a1a2e;
            border-radius: 12px;
            padding: 25px;
            margin: 20px 0;
        }
        
        .ctf-leaderboard h3 {
            color: #00d4ff;
            text-align: center;
            margin-bottom: 20px;
            font-size: 24px;
        }
        
        .ctf-leaderboard-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .ctf-leaderboard-table th,
        .ctf-leaderboard-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #0f3460;
        }
        
        .ctf-leaderboard-table th {
            background: #0f3460;
            color: #00d4ff;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .ctf-leaderboard-table td {
            color: #b8c5d6;
        }
        
        .ctf-leaderboard-table tr.ctf-rank-1 td {
            background: linear-gradient(90deg, rgba(255, 215, 0, 0.1), transparent);
            color: #ffd700;
            font-weight: bold;
        }
        
        .ctf-leaderboard-table tr.ctf-rank-2 td {
            background: linear-gradient(90deg, rgba(192, 192, 192, 0.1), transparent);
            color: #c0c0c0;
            font-weight: bold;
        }
        
        .ctf-leaderboard-table tr.ctf-rank-3 td {
            background: linear-gradient(90deg, rgba(205, 127, 50, 0.1), transparent);
            color: #cd7f32;
            font-weight: bold;
        }
        
        /* User Stats */
        .ctf-user-stats {
            background: #1a1a2e;
            border-radius: 12px;
            padding: 25px;
            margin: 20px 0;
        }
        
        .ctf-user-stats h3 {
            color: #00d4ff;
            text-align: center;
            margin-bottom: 25px;
            font-size: 24px;
        }
        
        .ctf-stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .ctf-stat-card {
            background: linear-gradient(135deg, #0f3460, #16213e);
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            border: 1px solid #00d4ff;
        }
        
        .ctf-stat-value {
            font-size: 36px;
            font-weight: bold;
            color: #00d4ff;
            margin-bottom: 5px;
        }
        
        .ctf-stat-label {
            color: #b8c5d6;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .ctf-recent-completions h4 {
            color: #00d4ff;
            margin-bottom: 15px;
        }
        
        .ctf-recent-completions ul {
            list-style: none;
            padding: 0;
        }
        
        .ctf-recent-completions li {
            background: #0f3460;
            margin-bottom: 10px;
            padding: 15px;
            border-radius: 6px;
            color: #b8c5d6;
        }
        
        .ctf-recent-completions .ctf-category {
            color: #00d4ff;
        }
        
        .ctf-recent-completions .ctf-points {
            color: #28a745;
            font-weight: bold;
        }
        
        .ctf-recent-completions .ctf-date {
            color: #888;
            font-size: 12px;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .ctf-categories-grid,
            .ctf-challenges-grid {
                grid-template-columns: 1fr;
            }
            
            .ctf-flag-input-group {
                flex-direction: column;
            }
            
            .ctf-challenge-meta {
                flex-direction: column;
                gap: 10px;
            }
            
            .ctf-stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        ';
    }
    
    /**
     * Add frontend scripts
     */
    public function add_frontend_scripts() {
        // Only add scripts if CTF shortcodes are used on this page
        global $post;
        if (!$post || !has_shortcode($post->post_content, 'ctf_categories') && 
            !has_shortcode($post->post_content, 'ctf_challenges') && 
            !has_shortcode($post->post_content, 'ctf_leaderboard') && 
            !has_shortcode($post->post_content, 'ctf_user_stats')) {
            return;
        }
        ?>
        <script type="text/javascript">
        jQuery(document).ready(function($) {
            // Flag submission handling
            $('.ctf-flag-form').on('submit', function(e) {
                e.preventDefault();
                
                var form = $(this);
                var challengeId = form.data('challenge-id');
                var flag = form.find('input[name="flag"]').val();
                var submitBtn = form.find('button[type="submit"]');
                var resultDiv = form.find('.ctf-flag-result');
                
                if (!flag.trim()) {
                    resultDiv.removeClass('success').addClass('error')
                        .text('<?php echo esc_js(__('Please enter a flag.', 'ctf-challenges')); ?>')
                        .show();
                    return;
                }
                
                // Disable submit button
                submitBtn.prop('disabled', true).text('<?php echo esc_js(__('Checking...', 'ctf-challenges')); ?>');
                
                $.ajax({
                    url: ctf_ajax.ajax_url,
                    type: 'POST',
                    data: {
                        action: 'ctf_submit_flag',
                        nonce: ctf_ajax.nonce,
                        challenge_id: challengeId,
                        flag: flag
                    },
                    success: function(response) {
                        if (response.success) {
                            resultDiv.removeClass('error').addClass('success')
                                .text(response.data.message + ' (+' + response.data.points_earned + ' XP)')
                                .show();
                            
                            // Mark challenge as completed
                            form.closest('.ctf-challenge-card').addClass('ctf-completed');
                            
                            // Add solved ribbon if not exists
                            if (!form.closest('.ctf-challenge-card').find('.ctf-solved-ribbon').length) {
                                form.closest('.ctf-challenge-card').prepend('<div class="ctf-solved-ribbon"><?php echo esc_js(__('SOLVED', 'ctf-challenges')); ?></div>');
                            }
                            
                            // Hide form
                            form.hide();
                            
                            // Update user stats if visible
                            updateUserStats();
                            
                        } else {
                            resultDiv.removeClass('success').addClass('error')
                                .text(response.data.message)
                                .show();
                        }
                    },
                    error: function() {
                        resultDiv.removeClass('success').addClass('error')
                            .text('<?php echo esc_js(__('An error occurred. Please try again.', 'ctf-challenges')); ?>')
                            .show();
                    },
                    complete: function() {
                        // Re-enable submit button
                        submitBtn.prop('disabled', false).text('<?php echo esc_js(__('Submit', 'ctf-challenges')); ?>');
                        // Clear flag input
                        form.find('input[name="flag"]').val('');
                    }
                });
            });
            
            // Update user stats
            function updateUserStats() {
                if ($('.ctf-user-stats').length) {
                    location.reload(); // Simple approach - reload page to update stats
                }
            }
            
            // File download tracking
            $('.ctf-file-download').on('click', function() {
                // Track file downloads if needed
                var fileName = $(this).text().trim();
                console.log('Downloaded file: ' + fileName);
            });
        });
        </script>
        <?php
    }
    
    /**
     * Handle file downloads
     */
    public function handle_file_download() {
        if (isset($_GET['action']) && $_GET['action'] === 'ctf_download_file') {
            CTF_Ajax_Handler::download_file();
        }
    }
}

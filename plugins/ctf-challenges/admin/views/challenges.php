<?php
/**
 * Admin Challenges View
 */

if (!defined('ABSPATH')) {
    exit;
}

// Get categories for dropdown
global $wpdb;
$categories = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}ctf_categories ORDER BY display_order ASC");

// Get filter parameters
$selected_category = isset($_GET['category']) ? intval($_GET['category']) : '';
$selected_difficulty = isset($_GET['difficulty']) ? sanitize_text_field($_GET['difficulty']) : '';

// Get challenges
$challenges = array();
$table_challenges = $wpdb->prefix . 'ctf_challenges';
$table_categories = $wpdb->prefix . 'ctf_categories';

$where_clauses = array("c.status != 'deleted'");
$params = array();

if ($selected_category) {
    $where_clauses[] = "c.category_id = %d";
    $params[] = $selected_category;
}

if ($selected_difficulty) {
    $where_clauses[] = "c.difficulty = %s";
    $params[] = $selected_difficulty;
}

$where_sql = implode(' AND ', $where_clauses);

$query = "
    SELECT c.*, cat.name as category_name 
    FROM $table_challenges c 
    LEFT JOIN $table_categories cat ON c.category_id = cat.id 
    WHERE $where_sql 
    ORDER BY cat.display_order ASC, c.points ASC
";

if (!empty($params)) {
    $challenges = $wpdb->get_results($wpdb->prepare($query, $params));
} else {
    $challenges = $wpdb->get_results($query);
}

// Handle edit mode
$editing_challenge = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $editing_challenge = $wpdb->get_row($wpdb->prepare(
        "SELECT * FROM {$wpdb->prefix}ctf_challenges WHERE id = %d",
        intval($_GET['id'])
    ));
}
?>

<div class="wrap ctf-admin">
    <h1><?php _e('CTF Challenges Management', 'ctf-challenges'); ?></h1>
    
    <?php if (empty($categories)): ?>
        <div class="notice notice-warning">
            <p>
                <?php _e('You need to create at least one category before adding challenges.', 'ctf-challenges'); ?>
                <a href="<?php echo admin_url('admin.php?page=ctf-categories'); ?>" class="button">
                    <?php _e('Create Category', 'ctf-challenges'); ?>
                </a>
            </p>
        </div>
    <?php endif; ?>
    
    <!-- Challenge Form -->
    <div class="ctf-challenge-form-container">
        <h2>
            <?php echo $editing_challenge ? __('Edit Challenge', 'ctf-challenges') : __('Add New Challenge', 'ctf-challenges'); ?>
        </h2>
        
        <form method="post" enctype="multipart/form-data" class="ctf-challenge-form">
            <?php wp_nonce_field('ctf_admin_nonce', 'ctf_nonce'); ?>
            
            <?php if ($editing_challenge): ?>
                <input type="hidden" name="challenge_id" value="<?php echo $editing_challenge->id; ?>">
            <?php endif; ?>
            
            <div class="ctf-form-grid">
                <div class="ctf-form-left">
                    <div class="ctf-form-row">
                        <label for="challenge_category"><?php _e('Category', 'ctf-challenges'); ?></label>
                        <select id="challenge_category" name="category_id" required>
                            <option value=""><?php _e('Select Category', 'ctf-challenges'); ?></option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category->id; ?>"
                                    <?php echo ($editing_challenge && $editing_challenge->category_id == $category->id) || 
                                              (!$editing_challenge && $selected_category == $category->id) ? 'selected' : ''; ?>>
                                    <?php echo esc_html($category->name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="ctf-form-row">
                        <label for="challenge_title"><?php _e('Challenge Title', 'ctf-challenges'); ?></label>
                        <input type="text" id="challenge_title" name="title" 
                               value="<?php echo $editing_challenge ? esc_attr($editing_challenge->title) : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="ctf-form-row">
                        <label for="challenge_description"><?php _e('Description', 'ctf-challenges'); ?></label>
                        <?php
                        $content = $editing_challenge ? $editing_challenge->description : '';
                        wp_editor($content, 'challenge_description', array(
                            'textarea_name' => 'description',
                            'media_buttons' => false,
                            'textarea_rows' => 8,
                            'teeny' => true,
                            'quicktags' => true
                        ));
                        ?>
                    </div>
                    
                    <div class="ctf-form-row-group">
                        <div class="ctf-form-row">
                            <label for="challenge_difficulty"><?php _e('Difficulty', 'ctf-challenges'); ?></label>
                            <select id="challenge_difficulty" name="difficulty">
                                <?php
                                $difficulties = array('Easy', 'Medium', 'Hard', 'Expert');
                                $current_difficulty = $editing_challenge ? $editing_challenge->difficulty : 'Easy';
                                foreach ($difficulties as $difficulty):
                                ?>
                                    <option value="<?php echo $difficulty; ?>" 
                                        <?php selected($current_difficulty, $difficulty); ?>>
                                        <?php echo $difficulty; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="ctf-form-row">
                            <label for="challenge_points"><?php _e('Points/XP', 'ctf-challenges'); ?></label>
                            <input type="number" id="challenge_points" name="points" 
                                   value="<?php echo $editing_challenge ? $editing_challenge->points : '100'; ?>"
                                   min="1" max="10000">
                        </div>
                        
                        <div class="ctf-form-row">
                            <label for="challenge_status"><?php _e('Status', 'ctf-challenges'); ?></label>
                            <select id="challenge_status" name="status">
                                <option value="active" <?php echo ($editing_challenge && $editing_challenge->status == 'active') || !$editing_challenge ? 'selected' : ''; ?>>
                                    <?php _e('Active', 'ctf-challenges'); ?>
                                </option>
                                <option value="inactive" <?php echo ($editing_challenge && $editing_challenge->status == 'inactive') ? 'selected' : ''; ?>>
                                    <?php _e('Inactive', 'ctf-challenges'); ?>
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="ctf-form-right">
                    <div class="ctf-form-row">
                        <label for="challenge_flag"><?php _e('Flag Answer', 'ctf-challenges'); ?></label>
                        <input type="text" id="challenge_flag" name="flag_answer" 
                               value="<?php echo $editing_challenge ? esc_attr($editing_challenge->flag_answer) : ''; ?>" 
                               required placeholder="CTF{example_flag}">
                        <small><?php _e('The correct flag that users need to submit. Supports multiple formats.', 'ctf-challenges'); ?></small>
                    </div>
                    
                    <div class="ctf-form-row">
                        <label for="challenge_files"><?php _e('Challenge Files', 'ctf-challenges'); ?></label>
                        <input type="file" id="challenge_files" name="challenge_files[]" multiple 
                               accept=".txt,.pdf,.zip,.png,.jpg,.jpeg,.gif,.doc,.docx,.csv,.json">
                        <small>
                            <?php _e('Upload files for this challenge (max 10MB each).', 'ctf-challenges'); ?><br>
                            <?php _e('Allowed: TXT, PDF, ZIP, PNG, JPG, GIF, DOC, DOCX, CSV, JSON', 'ctf-challenges'); ?>
                        </small>
                        
                        <?php if ($editing_challenge): ?>
                            <?php 
                            $files = $wpdb->get_results($wpdb->prepare(
                                "SELECT * FROM {$wpdb->prefix}ctf_files WHERE challenge_id = %d ORDER BY uploaded_at",
                                $editing_challenge->id
                            ));
                            ?>
                            <?php if (!empty($files)): ?>
                                <div class="ctf-existing-files">
                                    <h4><?php _e('Existing Files', 'ctf-challenges'); ?></h4>
                                    <?php foreach ($files as $file): ?>
                                        <div class="ctf-file-item" data-file-id="<?php echo $file->id; ?>">
                                            <i class="fas fa-file"></i>
                                            <span class="file-name"><?php echo esc_html($file->file_name); ?></span>
                                            <span class="file-size">(<?php echo size_format($file->file_size); ?>)</span>
                                            <button type="button" class="button-link-delete ctf-delete-file" 
                                                    data-file-id="<?php echo $file->id; ?>">
                                                <?php _e('Delete', 'ctf-challenges'); ?>
                                            </button>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="ctf-form-actions">
                <?php if ($editing_challenge): ?>
                    <button type="submit" name="ctf_edit_challenge" class="button-primary">
                        <?php _e('Update Challenge', 'ctf-challenges'); ?>
                    </button>
                    <a href="<?php echo admin_url('admin.php?page=ctf-challenges-manage'); ?>" class="button">
                        <?php _e('Cancel', 'ctf-challenges'); ?>
                    </a>
                <?php else: ?>
                    <button type="submit" name="ctf_add_challenge" class="button-primary">
                        <?php _e('Add Challenge', 'ctf-challenges'); ?>
                    </button>
                <?php endif; ?>
            </div>
        </form>
    </div>
    
    <!-- Challenges List -->
    <div class="ctf-challenges-container">
        <div class="ctf-challenges-header">
            <h2><?php _e('Existing Challenges', 'ctf-challenges'); ?></h2>
            
            <!-- Filters -->
            <div class="ctf-challenges-filters">
                <form method="get" class="ctf-filter-form">
                    <input type="hidden" name="page" value="ctf-challenges-manage">
                    
                    <select name="category" onchange="this.form.submit()">
                        <option value=""><?php _e('All Categories', 'ctf-challenges'); ?></option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category->id; ?>" <?php selected($selected_category, $category->id); ?>>
                                <?php echo esc_html($category->name); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    
                    <select name="difficulty" onchange="this.form.submit()">
                        <option value=""><?php _e('All Difficulties', 'ctf-challenges'); ?></option>
                        <option value="Easy" <?php selected($selected_difficulty, 'Easy'); ?>><?php _e('Easy', 'ctf-challenges'); ?></option>
                        <option value="Medium" <?php selected($selected_difficulty, 'Medium'); ?>><?php _e('Medium', 'ctf-challenges'); ?></option>
                        <option value="Hard" <?php selected($selected_difficulty, 'Hard'); ?>><?php _e('Hard', 'ctf-challenges'); ?></option>
                        <option value="Expert" <?php selected($selected_difficulty, 'Expert'); ?>><?php _e('Expert', 'ctf-challenges'); ?></option>
                    </select>
                    
                    <?php if ($selected_category || $selected_difficulty): ?>
                        <a href="<?php echo admin_url('admin.php?page=ctf-challenges-manage'); ?>" class="button">
                            <?php _e('Clear Filters', 'ctf-challenges'); ?>
                        </a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
        
        <?php if (!empty($challenges)): ?>
            <div class="ctf-challenges-grid">
                <?php foreach ($challenges as $challenge): ?>
                    <div class="ctf-challenge-card">
                        <div class="ctf-challenge-header">
                            <h3><?php echo esc_html($challenge->title); ?></h3>
                            <div class="ctf-challenge-badges">
                                <span class="ctf-difficulty-badge ctf-difficulty-<?php echo strtolower($challenge->difficulty); ?>">
                                    <?php echo $challenge->difficulty; ?>
                                </span>
                                <span class="ctf-points-badge"><?php echo $challenge->points; ?> XP</span>
                                <span class="ctf-status-badge ctf-status-<?php echo $challenge->status; ?>">
                                    <?php echo ucfirst($challenge->status); ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="ctf-challenge-meta">
                            <span class="ctf-category">
                                <i class="fas fa-layer-group"></i>
                                <?php echo esc_html($challenge->category_name); ?>
                            </span>
                            <span class="ctf-created">
                                <i class="fas fa-calendar"></i>
                                <?php echo human_time_diff(strtotime($challenge->created_at)) . ' ' . __('ago', 'ctf-challenges'); ?>
                            </span>
                        </div>
                        
                        <div class="ctf-challenge-description">
                            <?php echo wp_trim_words(strip_tags($challenge->description), 20); ?>
                        </div>
                        
                        <div class="ctf-challenge-stats">
                            <?php
                            global $wpdb;
                            $table_progress = $wpdb->prefix . 'ctf_user_progress';
                            $completion_count = $wpdb->get_var($wpdb->prepare(
                                "SELECT COUNT(*) FROM $table_progress WHERE challenge_id = %d",
                                $challenge->id
                            ));
                            
                            $file_count = $wpdb->get_var($wpdb->prepare(
                                "SELECT COUNT(*) FROM {$wpdb->prefix}ctf_files WHERE challenge_id = %d",
                                $challenge->id
                            ));
                            ?>
                            <span><i class="fas fa-users"></i> <?php echo $completion_count; ?> <?php _e('completions', 'ctf-challenges'); ?></span>
                            <span><i class="fas fa-file"></i> <?php echo $file_count; ?> <?php _e('files', 'ctf-challenges'); ?></span>
                        </div>
                        
                        <div class="ctf-challenge-actions">
                            <a href="<?php echo admin_url('admin.php?page=ctf-challenges-manage&action=edit&id=' . $challenge->id); ?>" 
                               class="button button-primary button-small">
                                <i class="fas fa-edit"></i> <?php _e('Edit', 'ctf-challenges'); ?>
                            </a>
                            
                            <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=ctf-challenges-manage&action=delete_challenge&id=' . $challenge->id), 'ctf_admin_nonce', 'nonce'); ?>" 
                               class="button button-small button-delete"
                               onclick="return confirm('<?php _e('Are you sure you want to delete this challenge? This will also remove all user progress for this challenge.', 'ctf-challenges'); ?>')">
                                <i class="fas fa-trash"></i> <?php _e('Delete', 'ctf-challenges'); ?>
                            </a>
                            
                            <button type="button" class="button button-small ctf-view-flag" 
                                    data-flag="<?php echo esc_attr($challenge->flag_answer); ?>">
                                <i class="fas fa-eye"></i> <?php _e('View Flag', 'ctf-challenges'); ?>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="ctf-empty-state">
                <i class="fas fa-flag"></i>
                <h3><?php _e('No Challenges Yet', 'ctf-challenges'); ?></h3>
                <p><?php _e('Create your first challenge to get started.', 'ctf-challenges'); ?></p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Flag Modal -->
<div id="ctf-flag-modal" class="ctf-modal" style="display: none;">
    <div class="ctf-modal-content">
        <div class="ctf-modal-header">
            <h3><?php _e('Challenge Flag', 'ctf-challenges'); ?></h3>
            <span class="ctf-modal-close">&times;</span>
        </div>
        <div class="ctf-modal-body">
            <div class="ctf-flag-display">
                <code id="ctf-flag-text"></code>
                <button type="button" class="button ctf-copy-flag" data-clipboard-target="#ctf-flag-text">
                    <i class="fas fa-copy"></i> <?php _e('Copy', 'ctf-challenges'); ?>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    // File deletion
    $('.ctf-delete-file').on('click', function(e) {
        e.preventDefault();
        
        if (!confirm('<?php _e('Are you sure you want to delete this file?', 'ctf-challenges'); ?>')) {
            return;
        }
        
        var fileId = $(this).data('file-id');
        var fileItem = $(this).closest('.ctf-file-item');
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'ctf_delete_challenge_file',
                nonce: '<?php echo wp_create_nonce('ctf_admin_nonce'); ?>',
                file_id: fileId
            },
            success: function(response) {
                if (response.success) {
                    fileItem.fadeOut(300, function() {
                        $(this).remove();
                    });
                } else {
                    alert(response.data.message || '<?php _e('Failed to delete file.', 'ctf-challenges'); ?>');
                }
            }
        });
    });
    
    // Flag modal
    $('.ctf-view-flag').on('click', function() {
        var flag = $(this).data('flag');
        $('#ctf-flag-text').text(flag);
        $('#ctf-flag-modal').show();
    });
    
    $('.ctf-modal-close').on('click', function() {
        $('#ctf-flag-modal').hide();
    });
    
    // Copy flag
    $('.ctf-copy-flag').on('click', function() {
        var text = $('#ctf-flag-text').text();
        navigator.clipboard.writeText(text).then(function() {
            $(this).html('<i class="fas fa-check"></i> <?php _e('Copied!', 'ctf-challenges'); ?>');
            setTimeout(function() {
                $('.ctf-copy-flag').html('<i class="fas fa-copy"></i> <?php _e('Copy', 'ctf-challenges'); ?>');
            }, 2000);
        });
    });
    
    // Close modal on outside click
    $(window).on('click', function(e) {
        if (e.target.id === 'ctf-flag-modal') {
            $('#ctf-flag-modal').hide();
        }
    });
});
</script>

<style>
.ctf-challenge-form-container {
    background: white;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin: 20px 0;
}

.ctf-form-grid {
    display: grid;
    grid-template-columns: 1fr 300px;
    gap: 30px;
    margin: 20px 0;
}

.ctf-form-row {
    margin-bottom: 20px;
}

.ctf-form-row-group {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 15px;
    margin-bottom: 20px;
}

.ctf-form-row label {
    display: block;
    margin-bottom: 5px;
    font-weight: 600;
    color: #333;
}

.ctf-form-row input,
.ctf-form-row select,
.ctf-form-row textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
}

.ctf-form-row small {
    color: #666;
    font-size: 12px;
    display: block;
    margin-top: 5px;
    line-height: 1.4;
}

.ctf-existing-files {
    margin-top: 15px;
    padding-top: 15px;
    border-top: 1px solid #eee;
}

.ctf-file-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 0;
    border-bottom: 1px solid #f0f0f0;
}

.ctf-file-item i {
    color: #666;
    font-size: 16px;
}

.ctf-file-item .file-name {
    flex: 1;
    font-weight: 500;
}

.ctf-file-item .file-size {
    color: #999;
    font-size: 12px;
}

.button-link-delete {
    color: #dc3545;
    text-decoration: none;
    font-size: 12px;
    background: none;
    border: none;
    cursor: pointer;
}

.button-link-delete:hover {
    text-decoration: underline;
}

.ctf-form-actions {
    display: flex;
    gap: 15px;
    align-items: center;
    padding-top: 20px;
    border-top: 1px solid #eee;
}

.ctf-challenges-container {
    background: white;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin: 20px 0;
}

.ctf-challenges-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 15px;
}

.ctf-challenges-filters {
    display: flex;
    gap: 10px;
    align-items: center;
}

.ctf-challenges-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 20px;
}

.ctf-challenge-card {
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 20px;
    transition: all 0.3s ease;
}

.ctf-challenge-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.ctf-challenge-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 15px;
    gap: 15px;
}

.ctf-challenge-header h3 {
    margin: 0;
    color: #333;
    flex: 1;
}

.ctf-challenge-badges {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.ctf-difficulty-badge,
.ctf-points-badge,
.ctf-status-badge {
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: bold;
    text-transform: uppercase;
    text-align: center;
}

.ctf-difficulty-easy { background: #28a745; color: white; }
.ctf-difficulty-medium { background: #ffc107; color: black; }
.ctf-difficulty-hard { background: #fd7e14; color: white; }
.ctf-difficulty-expert { background: #dc3545; color: white; }

.ctf-points-badge { background: #00d4ff; color: white; }
.ctf-status-active { background: #28a745; color: white; }
.ctf-status-inactive { background: #6c757d; color: white; }

.ctf-challenge-meta {
    display: flex;
    gap: 15px;
    margin-bottom: 10px;
    font-size: 12px;
    color: #666;
}

.ctf-challenge-meta i {
    margin-right: 5px;
}

.ctf-challenge-description {
    color: #555;
    line-height: 1.5;
    margin-bottom: 15px;
}

.ctf-challenge-stats {
    display: flex;
    gap: 15px;
    margin-bottom: 15px;
    font-size: 12px;
    color: #888;
}

.ctf-challenge-stats i {
    margin-right: 5px;
}

.ctf-challenge-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.ctf-challenge-actions .button {
    font-size: 12px;
    padding: 6px 12px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.button-delete {
    background: #dc3545;
    border-color: #dc3545;
    color: white;
}

.button-delete:hover {
    background: #c82333;
    border-color: #bd2130;
    color: white;
}

.ctf-modal {
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
}

.ctf-modal-content {
    background-color: white;
    margin: 10% auto;
    padding: 0;
    border-radius: 8px;
    width: 80%;
    max-width: 500px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.3);
}

.ctf-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 25px;
    border-bottom: 1px solid #eee;
}

.ctf-modal-header h3 {
    margin: 0;
}

.ctf-modal-close {
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
    color: #999;
}

.ctf-modal-close:hover {
    color: #333;
}

.ctf-modal-body {
    padding: 25px;
}

.ctf-flag-display {
    display: flex;
    gap: 15px;
    align-items: center;
}

.ctf-flag-display code {
    background: #1a1a2e;
    color: #00d4ff;
    padding: 15px;
    border-radius: 6px;
    font-size: 16px;
    font-family: 'Courier New', monospace;
    flex: 1;
    word-break: break-all;
}

@media (max-width: 1200px) {
    .ctf-form-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .ctf-challenges-header {
        flex-direction: column;
        align-items: stretch;
    }
    
    .ctf-challenges-filters {
        justify-content: center;
    }
    
    .ctf-challenges-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php
/**
 * Admin Categories View
 */

if (!defined('ABSPATH')) {
    exit;
}

// Get categories
$categories = CTF_Database::get_categories();

// Handle edit mode
$editing_category = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $editing_category = CTF_Database::get_category(intval($_GET['id']));
}
?>

<div class="wrap ctf-admin">
    <h1><?php _e('CTF Categories', 'ctf-challenges'); ?></h1>
    
    <div class="ctf-admin-grid">
        <!-- Add/Edit Category Form -->
        <div class="ctf-admin-card">
            <h2>
                <?php echo $editing_category ? __('Edit Category', 'ctf-challenges') : __('Add New Category', 'ctf-challenges'); ?>
            </h2>
            
            <form method="post" class="ctf-category-form">
                <?php wp_nonce_field('ctf_admin_nonce', 'ctf_nonce'); ?>
                
                <?php if ($editing_category): ?>
                    <input type="hidden" name="category_id" value="<?php echo $editing_category->id; ?>">
                <?php endif; ?>
                
                <div class="ctf-form-row">
                    <label for="category_name"><?php _e('Category Name', 'ctf-challenges'); ?></label>
                    <input type="text" id="category_name" name="name" 
                           value="<?php echo $editing_category ? esc_attr($editing_category->name) : ''; ?>" 
                           required>
                </div>
                
                <div class="ctf-form-row">
                    <label for="category_description"><?php _e('Description', 'ctf-challenges'); ?></label>
                    <textarea id="category_description" name="description" rows="3"><?php 
                        echo $editing_category ? esc_textarea($editing_category->description) : ''; 
                    ?></textarea>
                </div>
                
                <div class="ctf-form-row">
                    <label for="category_icon"><?php _e('Icon Class (FontAwesome)', 'ctf-challenges'); ?></label>
                    <input type="text" id="category_icon" name="icon" 
                           value="<?php echo $editing_category ? esc_attr($editing_category->icon) : 'fas fa-flag'; ?>"
                           placeholder="fas fa-flag">
                    <small><?php _e('Use FontAwesome icon classes (e.g., fas fa-globe, fas fa-key)', 'ctf-challenges'); ?></small>
                </div>
                
                <div class="ctf-form-row">
                    <label for="category_order"><?php _e('Display Order', 'ctf-challenges'); ?></label>
                    <input type="number" id="category_order" name="display_order" 
                           value="<?php echo $editing_category ? $editing_category->display_order : 999; ?>"
                           min="0">
                </div>
                
                <div class="ctf-form-row">
                    <label for="category_page_url"><?php _e('Challenges Page URL', 'ctf-challenges'); ?></label>
                    <input type="url" id="category_page_url" name="page_url" 
                           value="<?php echo $editing_category ? esc_url($editing_category->page_url) : ''; ?>"
                           placeholder="https://yoursite.com/challenges-page">
                    <small><?php _e('URL of the page where challenges will be displayed. Use #category_id to filter by this category.', 'ctf-challenges'); ?></small>
                </div>
                
                <div class="ctf-form-actions">
                    <?php if ($editing_category): ?>
                        <button type="submit" name="ctf_edit_category" class="button-primary">
                            <?php _e('Update Category', 'ctf-challenges'); ?>
                        </button>
                        <a href="<?php echo admin_url('admin.php?page=ctf-categories'); ?>" class="button">
                            <?php _e('Cancel', 'ctf-challenges'); ?>
                        </a>
                    <?php else: ?>
                        <button type="submit" name="ctf_add_category" class="button-primary">
                            <?php _e('Add Category', 'ctf-challenges'); ?>
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
        
        <!-- Categories List -->
        <div class="ctf-admin-card">
            <div class="ctf-card-header">
                <h2><?php _e('Existing Categories', 'ctf-challenges'); ?></h2>
                <p><?php _e('Drag and drop to reorder categories', 'ctf-challenges'); ?></p>
            </div>
            
            <?php if (!empty($categories)): ?>
                <div id="ctf-categories-sortable" class="ctf-categories-list">
                    <?php foreach ($categories as $category): ?>
                        <div class="ctf-category-item" data-id="<?php echo $category->id; ?>">
                            <div class="ctf-category-handle">
                                <i class="fas fa-grip-vertical"></i>
                            </div>
                            
                            <div class="ctf-category-icon">
                                <i class="<?php echo esc_attr($category->icon); ?>"></i>
                            </div>
                            
                            <div class="ctf-category-info">
                                <h4><?php echo esc_html($category->name); ?></h4>
                                <p><?php echo esc_html($category->description); ?></p>
                                <div class="ctf-category-meta">
                                    <span><?php 
                                        $challenge_count = count(CTF_Database::get_challenges_by_category($category->id));
                                        printf(_n('%d challenge', '%d challenges', $challenge_count, 'ctf-challenges'), $challenge_count);
                                    ?></span>
                                    <span><?php _e('Order:', 'ctf-challenges'); ?> <?php echo $category->display_order; ?></span>
                                    <?php if (!empty($category->page_url)): ?>
                                        <span class="ctf-page-url">
                                            <i class="fas fa-link"></i> 
                                            <a href="<?php echo esc_url($category->page_url); ?>" target="_blank">
                                                <?php _e('View Page', 'ctf-challenges'); ?>
                                            </a>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="ctf-category-actions">
                                <a href="<?php echo admin_url('admin.php?page=ctf-categories&action=edit&id=' . $category->id); ?>" 
                                   class="button button-small">
                                    <i class="fas fa-edit"></i> <?php _e('Edit', 'ctf-challenges'); ?>
                                </a>
                                
                                <?php 
                                $challenge_count = count(CTF_Database::get_challenges_by_category($category->id));
                                if ($challenge_count === 0): 
                                ?>
                                    <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=ctf-categories&action=delete_category&id=' . $category->id), 'ctf_admin_nonce', 'nonce'); ?>" 
                                       class="button button-small button-delete"
                                       onclick="return confirm('<?php _e('Are you sure you want to delete this category?', 'ctf-challenges'); ?>')">
                                        <i class="fas fa-trash"></i> <?php _e('Delete', 'ctf-challenges'); ?>
                                    </a>
                                <?php else: ?>
                                    <span class="button button-small button-disabled" title="<?php _e('Cannot delete category with challenges', 'ctf-challenges'); ?>">
                                        <i class="fas fa-lock"></i> <?php _e('Delete', 'ctf-challenges'); ?>
                                    </span>
                                <?php endif; ?>
                                
                                <a href="<?php echo admin_url('admin.php?page=ctf-challenges-manage&category=' . $category->id); ?>" 
                                   class="button button-small">
                                    <i class="fas fa-flag"></i> <?php _e('View Challenges', 'ctf-challenges'); ?>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="ctf-empty-state">
                    <i class="fas fa-layer-group"></i>
                    <h3><?php _e('No Categories Yet', 'ctf-challenges'); ?></h3>
                    <p><?php _e('Create your first category to start organizing challenges.', 'ctf-challenges'); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Icon Reference -->
    <div class="ctf-admin-card">
        <h3><?php _e('Popular Icon Examples', 'ctf-challenges'); ?></h3>
        <div class="ctf-icon-examples">
            <div class="ctf-icon-item">
                <i class="fas fa-globe"></i>
                <code>fas fa-globe</code>
                <span><?php _e('Web Security', 'ctf-challenges'); ?></span>
            </div>
            <div class="ctf-icon-item">
                <i class="fas fa-key"></i>
                <code>fas fa-key</code>
                <span><?php _e('Cryptography', 'ctf-challenges'); ?></span>
            </div>
            <div class="ctf-icon-item">
                <i class="fas fa-cogs"></i>
                <code>fas fa-cogs</code>
                <span><?php _e('Reverse Engineering', 'ctf-challenges'); ?></span>
            </div>
            <div class="ctf-icon-item">
                <i class="fas fa-search"></i>
                <code>fas fa-search</code>
                <span><?php _e('Forensics', 'ctf-challenges'); ?></span>
            </div>
            <div class="ctf-icon-item">
                <i class="fas fa-network-wired"></i>
                <code>fas fa-network-wired</code>
                <span><?php _e('Network Security', 'ctf-challenges'); ?></span>
            </div>
            <div class="ctf-icon-item">
                <i class="fas fa-eye-slash"></i>
                <code>fas fa-eye-slash</code>
                <span><?php _e('Steganography', 'ctf-challenges'); ?></span>
            </div>
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    // Make categories sortable
    if ($('#ctf-categories-sortable').length) {
        $('#ctf-categories-sortable').sortable({
            handle: '.ctf-category-handle',
            placeholder: 'ctf-category-placeholder',
            update: function(event, ui) {
                var categoryOrder = [];
                $('#ctf-categories-sortable .ctf-category-item').each(function(index) {
                    categoryOrder.push($(this).data('id'));
                });
                
                // Save order via AJAX
                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'ctf_update_category_order',
                        nonce: '<?php echo wp_create_nonce('ctf_admin_nonce'); ?>',
                        category_order: categoryOrder
                    },
                    success: function(response) {
                        if (response.success) {
                            // Show success message
                            $('<div class="notice notice-success is-dismissible"><p>' + 
                              '<?php _e('Category order updated successfully!', 'ctf-challenges'); ?>' + 
                              '</p></div>').insertAfter('.wrap h1').delay(3000).fadeOut();
                        }
                    }
                });
            }
        });
    }
});
</script>

<style>
.ctf-admin-grid {
    display: grid;
    grid-template-columns: 400px 1fr;
    gap: 20px;
    margin: 20px 0;
}

.ctf-admin-card {
    background: white;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.ctf-card-header {
    border-bottom: 2px solid #00d4ff;
    padding-bottom: 15px;
    margin-bottom: 20px;
}

.ctf-card-header h2 {
    margin: 0 0 5px;
    color: #333;
}

.ctf-card-header p {
    margin: 0;
    color: #666;
    font-style: italic;
}

.ctf-category-form .ctf-form-row {
    margin-bottom: 20px;
}

.ctf-category-form label {
    display: block;
    margin-bottom: 5px;
    font-weight: 600;
    color: #333;
}

.ctf-category-form input,
.ctf-category-form textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
}

.ctf-category-form small {
    color: #666;
    font-size: 12px;
    display: block;
    margin-top: 5px;
}

.ctf-form-actions {
    display: flex;
    gap: 10px;
    align-items: center;
}

.ctf-categories-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.ctf-category-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px;
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 6px;
    transition: all 0.3s ease;
}

.ctf-category-item:hover {
    background: #e9ecef;
    transform: translateX(3px);
}

.ctf-category-handle {
    color: #666;
    cursor: grab;
    font-size: 16px;
}

.ctf-category-handle:active {
    cursor: grabbing;
}

.ctf-category-icon {
    font-size: 24px;
    color: #00d4ff;
    width: 40px;
    text-align: center;
}

.ctf-category-info {
    flex: 1;
}

.ctf-category-info h4 {
    margin: 0 0 5px;
    color: #333;
}

.ctf-category-info p {
    margin: 0 0 8px;
    color: #666;
    font-size: 13px;
    line-height: 1.4;
}

.ctf-category-meta {
    font-size: 12px;
    color: #888;
}

.ctf-category-meta span {
    margin-right: 15px;
}

.ctf-category-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.ctf-category-actions .button {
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

.button-disabled {
    background: #e9ecef;
    color: #6c757d;
    cursor: not-allowed;
    pointer-events: none;
}

.ctf-category-placeholder {
    height: 80px;
    background: #e3f2fd;
    border: 2px dashed #00d4ff;
    border-radius: 6px;
    margin-bottom: 15px;
}

.ctf-empty-state {
    text-align: center;
    padding: 50px 20px;
    color: #666;
}

.ctf-empty-state i {
    font-size: 64px;
    color: #ddd;
    margin-bottom: 20px;
}

.ctf-empty-state h3 {
    color: #333;
    margin-bottom: 10px;
}

.ctf-icon-examples {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
}

.ctf-icon-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 6px;
    gap: 8px;
}

.ctf-icon-item i {
    font-size: 24px;
    color: #00d4ff;
}

.ctf-icon-item code {
    background: #1a1a2e;
    color: #00d4ff;
    padding: 4px 8px;
    border-radius: 3px;
    font-size: 12px;
}

.ctf-icon-item span {
    font-size: 12px;
    color: #666;
}

@media (max-width: 1200px) {
    .ctf-admin-grid {
        grid-template-columns: 1fr;
    }
}
</style>

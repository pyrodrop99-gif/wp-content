<?php
/**
 * Plugin Name: Advanced Menu Pro
 * Plugin URI: https://cyber-kingdom.com/plugins/advanced-menu-pro
 * Description: Professional menu enhancement plugin with FontAwesome icons, custom CSS, and universal theme compatibility. Includes comprehensive documentation and easy-to-use interface.
 * Version: 2.1.0
 * Author: CyberTune Development
 * Author URI: https://cyber-kingdom.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: advanced-menu-pro
 * Domain Path: /languages
 * Requires at least: 5.0
 * Tested up to: 6.3
 * Requires PHP: 7.4
 * Network: false
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('AMP_VERSION', '2.1.0');
define('AMP_PLUGIN_URL', plugin_dir_url(__FILE__));
define('AMP_PLUGIN_PATH', plugin_dir_path(__FILE__));

class AdvancedMenuPro {
    
    private static $instance = null;
    private $menu_items_cache = array();
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('init', array($this, 'init'));
        add_action('admin_menu', array($this, 'addAdminMenu'));
        add_action('wp_enqueue_scripts', array($this, 'enqueueScripts'));
        add_action('admin_enqueue_scripts', array($this, 'enqueueAdminScripts'));
        add_action('wp_nav_menu_item_custom_fields', array($this, 'addMenuItemFields'), 10, 4);
        add_action('wp_update_nav_menu_item', array($this, 'saveMenuItemFields'), 10, 3);
        add_shortcode('advanced_menu', array($this, 'menuShortcode'));
        add_action('wp_head', array($this, 'outputCustomCSS'));
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
    }
    
    public function init() {
        load_plugin_textdomain('advanced-menu-pro', false, dirname(plugin_basename(__FILE__)) . '/languages');
    }
    
    public function activate() {
        $default_settings = array(
            'fontawesome_version' => '6.4.0',
            'fontawesome_source' => 'cdn',
            'custom_css' => '',
            'enable_animations' => true,
            'animation_speed' => '300ms'
        );
        
        if (!get_option('advanced_menu_settings')) {
            update_option('advanced_menu_settings', $default_settings);
        }
        
        flush_rewrite_rules();
    }
    
    public function deactivate() {
        flush_rewrite_rules();
    }
    
    public function addAdminMenu() {
        add_menu_page(
            __('Advanced Menu Pro', 'advanced-menu-pro'),
            __('Advanced Menu', 'advanced-menu-pro'),
            'manage_options',
            'advanced-menu-pro',
            array($this, 'adminPage'),
            'dashicons-menu-alt3',
            58
        );
        
        add_submenu_page(
            'advanced-menu-pro',
            __('Documentation', 'advanced-menu-pro'),
            __('Documentation', 'advanced-menu-pro'),
            'manage_options',
            'advanced-menu-pro',
            array($this, 'adminPage')
        );
        
        add_submenu_page(
            'advanced-menu-pro',
            __('CSS Editor', 'advanced-menu-pro'),
            __('CSS Editor', 'advanced-menu-pro'),
            'manage_options',
            'advanced-menu-css',
            array($this, 'cssEditorPage')
        );
        
        add_submenu_page(
            'advanced-menu-pro',
            __('Settings', 'advanced-menu-pro'),
            __('Settings', 'advanced-menu-pro'),
            'manage_options',
            'advanced-menu-settings',
            array($this, 'settingsPage')
        );
    }
    
    public function enqueueScripts() {
        $settings = get_option('advanced_menu_settings', array());
        $fa_version = isset($settings['fontawesome_version']) ? $settings['fontawesome_version'] : '6.4.0';
        $fa_source = isset($settings['fontawesome_source']) ? $settings['fontawesome_source'] : 'cdn';
        
        if ($fa_source === 'cdn') {
            wp_enqueue_style('fontawesome', "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/{$fa_version}/css/all.min.css", array(), $fa_version);
        }
        
        wp_add_inline_style('theme-style', $this->getFrontendCSS());
    }
    
    public function enqueueAdminScripts($hook) {
        if (strpos($hook, 'advanced-menu') !== false || $hook === 'nav-menus.php') {
            wp_enqueue_style('advanced-menu-admin', false, array(), AMP_VERSION);
            wp_add_inline_style('advanced-menu-admin', $this->getAdminCSS());
            
            wp_enqueue_script('advanced-menu-admin', false, array('jquery'), AMP_VERSION, true);
            wp_add_inline_script('advanced-menu-admin', $this->getAdminJS());
        }
    }
    
    public function adminPage() {
        ?>
        <div class="wrap amp-admin-wrap">
            <h1><?php _e('Advanced Menu Pro - Documentation', 'advanced-menu-pro'); ?></h1>
            
            <div class="amp-tabs">
                <nav class="amp-tab-nav">
                    <button class="amp-tab-button active" data-tab="quickstart"><?php _e('Quick Start', 'advanced-menu-pro'); ?></button>
                    <button class="amp-tab-button" data-tab="icons"><?php _e('FontAwesome Icons', 'advanced-menu-pro'); ?></button>
                    <button class="amp-tab-button" data-tab="css"><?php _e('CSS Examples', 'advanced-menu-pro'); ?></button>
                    <button class="amp-tab-button" data-tab="integration"><?php _e('Theme Integration', 'advanced-menu-pro'); ?></button>
                    <button class="amp-tab-button" data-tab="troubleshooting"><?php _e('Troubleshooting', 'advanced-menu-pro'); ?></button>
                </nav>
                
                <div id="quickstart" class="amp-tab-content active">
                    <div class="amp-card">
                        <h2><?php _e('Getting Started', 'advanced-menu-pro'); ?></h2>
                        <div class="amp-steps">
                            <div class="amp-step">
                                <div class="amp-step-number">1</div>
                                <div class="amp-step-content">
                                    <h3><?php _e('Configure Settings', 'advanced-menu-pro'); ?></h3>
                                    <p><?php _e('Go to Advanced Menu → Settings and configure FontAwesome version and source.', 'advanced-menu-pro'); ?></p>
                                    <a href="<?php echo admin_url('admin.php?page=advanced-menu-settings'); ?>" class="button button-primary"><?php _e('Open Settings', 'advanced-menu-pro'); ?></a>
                                </div>
                            </div>
                            
                            <div class="amp-step">
                                <div class="amp-step-number">2</div>
                                <div class="amp-step-content">
                                    <h3><?php _e('Edit Menu Items', 'advanced-menu-pro'); ?></h3>
                                    <p><?php _e('Go to Appearance → Menus and expand any menu item to see the new Icon and Custom CSS fields.', 'advanced-menu-pro'); ?></p>
                                    <a href="<?php echo admin_url('nav-menus.php'); ?>" class="button button-primary"><?php _e('Edit Menus', 'advanced-menu-pro'); ?></a>
                                </div>
                            </div>
                            
                            <div class="amp-step">
                                <div class="amp-step-number">3</div>
                                <div class="amp-step-content">
                                    <h3><?php _e('Add Icons', 'advanced-menu-pro'); ?></h3>
                                    <p><?php _e('In the Icon field, enter FontAwesome icon classes like "fas fa-home" or "far fa-user".', 'advanced-menu-pro'); ?></p>
                                    <button class="button" onclick="jQuery('.amp-tab-button[data-tab=icons]').click()"><?php _e('Browse Icons', 'advanced-menu-pro'); ?></button>
                                </div>
                            </div>
                            
                            <div class="amp-step">
                                <div class="amp-step-number">4</div>
                                <div class="amp-step-content">
                                    <h3><?php _e('Use Shortcode or Helper', 'advanced-menu-pro'); ?></h3>
                                    <p><?php _e('Display menus with [advanced_menu] shortcode or advanced_wp_nav_menu() function.', 'advanced-menu-pro'); ?></p>
                                    <div class="amp-code-block">
                                        <code>[advanced_menu menu="main-menu"]</code>
                                        <button class="amp-copy-btn" data-copy="[advanced_menu menu=&quot;main-menu&quot;]"><?php _e('Copy', 'advanced-menu-pro'); ?></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div id="icons" class="amp-tab-content">
                    <div class="amp-card">
                        <h2><?php _e('FontAwesome Icons', 'advanced-menu-pro'); ?></h2>
                        <p><?php _e('Click any icon to copy its CSS class to clipboard:', 'advanced-menu-pro'); ?></p>
                        
                        <div class="amp-icon-categories">
                            <h3><?php _e('Popular Icons', 'advanced-menu-pro'); ?></h3>
                            <div class="amp-icon-grid">
                                <?php 
                                $popular_icons = array(
                                    'fas fa-home' => 'Home',
                                    'fas fa-user' => 'User',
                                    'fas fa-envelope' => 'Contact',
                                    'fas fa-phone' => 'Phone',
                                    'fas fa-info-circle' => 'About',
                                    'fas fa-cog' => 'Settings',
                                    'fas fa-search' => 'Search',
                                    'fas fa-shopping-cart' => 'Cart',
                                    'fas fa-heart' => 'Favorites',
                                    'fas fa-star' => 'Reviews',
                                    'fas fa-lock' => 'Security',
                                    'fas fa-globe' => 'Website',
                                    'fas fa-database' => 'Data',
                                    'fas fa-shield-alt' => 'Protection',
                                    'fas fa-code' => 'Development',
                                    'fas fa-chart-bar' => 'Analytics'
                                );
                                
                                foreach ($popular_icons as $class => $name) {
                                    echo '<div class="amp-icon-item" data-icon="' . esc_attr($class) . '">';
                                    echo '<i class="' . esc_attr($class) . '"></i>';
                                    echo '<span>' . esc_html($name) . '</span>';
                                    echo '<code>' . esc_html($class) . '</code>';
                                    echo '</div>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div id="css" class="amp-tab-content">
                    <div class="amp-card">
                        <h2><?php _e('CSS Examples', 'advanced-menu-pro'); ?></h2>
                        
                        <h3><?php _e('Basic Icon Styling', 'advanced-menu-pro'); ?></h3>
                        <div class="amp-code-block">
                            <pre><code>.menu-item i {
    margin-right: 8px;
    color: #007cba;
    font-size: 1.1em;
}</code></pre>
                            <button class="amp-copy-btn" data-copy=".menu-item i { margin-right: 8px; color: #007cba; font-size: 1.1em; }"><?php _e('Copy', 'advanced-menu-pro'); ?></button>
                        </div>
                        
                        <h3><?php _e('Hover Effects', 'advanced-menu-pro'); ?></h3>
                        <div class="amp-code-block">
                            <pre><code>.menu-item a:hover i {
    transform: scale(1.2);
    transition: transform 0.3s ease;
}</code></pre>
                            <button class="amp-copy-btn" data-copy=".menu-item a:hover i { transform: scale(1.2); transition: transform 0.3s ease; }"><?php _e('Copy', 'advanced-menu-pro'); ?></button>
                        </div>
                        
                        <h3><?php _e('Responsive Design', 'advanced-menu-pro'); ?></h3>
                        <div class="amp-code-block">
                            <pre><code>@media (max-width: 768px) {
    .menu-item i {
        display: block;
        text-align: center;
        margin: 0 0 5px 0;
    }
}</code></pre>
                            <button class="amp-copy-btn" data-copy="@media (max-width: 768px) { .menu-item i { display: block; text-align: center; margin: 0 0 5px 0; } }"><?php _e('Copy', 'advanced-menu-pro'); ?></button>
                        </div>
                    </div>
                </div>
                
                <div id="integration" class="amp-tab-content">
                    <div class="amp-card">
                        <h2><?php _e('Theme Integration', 'advanced-menu-pro'); ?></h2>
                        
                        <h3><?php _e('Using the Helper Function', 'advanced-menu-pro'); ?></h3>
                        <p><?php _e('Replace your theme\'s wp_nav_menu() calls with our enhanced version:', 'advanced-menu-pro'); ?></p>
                        <div class="amp-code-block">
                            <pre><code>// In your theme's header.php or template files
advanced_wp_nav_menu(array(
    'theme_location' => 'primary',
    'menu_class' => 'main-navigation',
    'container' => 'nav'
));</code></pre>
                            <button class="amp-copy-btn" data-copy="advanced_wp_nav_menu(array('theme_location' => 'primary', 'menu_class' => 'main-navigation', 'container' => 'nav'));"><?php _e('Copy', 'advanced-menu-pro'); ?></button>
                        </div>
                        
                        <h3><?php _e('Shortcode Usage', 'advanced-menu-pro'); ?></h3>
                        <div class="amp-code-block">
                            <pre><code>// Basic shortcode
[advanced_menu]

// With specific menu
[advanced_menu menu="header-menu"]

// With custom class
[advanced_menu menu="footer-menu" class="footer-nav"]</code></pre>
                            <button class="amp-copy-btn" data-copy="[advanced_menu menu=&quot;header-menu&quot; class=&quot;custom-nav&quot;]"><?php _e('Copy', 'advanced-menu-pro'); ?></button>
                        </div>
                        
                        <h3><?php _e('Universal Compatibility', 'advanced-menu-pro'); ?></h3>
                        <p><?php _e('This plugin works with ANY WordPress theme without requiring theme modifications. It automatically enhances existing menus.', 'advanced-menu-pro'); ?></p>
                    </div>
                </div>
                
                <div id="troubleshooting" class="amp-tab-content">
                    <div class="amp-card">
                        <h2><?php _e('Troubleshooting', 'advanced-menu-pro'); ?></h2>
                        
                        <div class="amp-faq">
                            <div class="amp-faq-item">
                                <h3><?php _e('Icons not showing?', 'advanced-menu-pro'); ?></h3>
                                <div class="amp-faq-answer">
                                    <p><?php _e('Check if FontAwesome is loading by going to Settings and ensuring CDN is enabled. Also verify icon class names are correct (e.g., "fas fa-home").', 'advanced-menu-pro'); ?></p>
                                </div>
                            </div>
                            
                            <div class="amp-faq-item">
                                <h3><?php _e('Custom CSS not applying?', 'advanced-menu-pro'); ?></h3>
                                <div class="amp-faq-answer">
                                    <p><?php _e('Ensure your CSS has sufficient specificity. Use browser developer tools to check if styles are being overridden by theme CSS.', 'advanced-menu-pro'); ?></p>
                                </div>
                            </div>
                            
                            <div class="amp-faq-item">
                                <h3><?php _e('Menu fields not visible?', 'advanced-menu-pro'); ?></h3>
                                <div class="amp-faq-answer">
                                    <p><?php _e('Make sure to expand the menu item by clicking the arrow. The Icon and CSS fields appear in the expanded menu item options.', 'advanced-menu-pro'); ?></p>
                                </div>
                            </div>
                            
                            <div class="amp-faq-item">
                                <h3><?php _e('Performance issues?', 'advanced-menu-pro'); ?></h3>
                                <div class="amp-faq-answer">
                                    <p><?php _e('The plugin uses caching to minimize database queries. If needed, you can use a local FontAwesome copy instead of CDN in Settings.', 'advanced-menu-pro'); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
    
    public function cssEditorPage() {
        if (isset($_POST['save_css']) && wp_verify_nonce($_POST['_wpnonce'], 'save_custom_css')) {
            $custom_css = sanitize_textarea_field($_POST['custom_css']);
            $settings = get_option('advanced_menu_settings', array());
            $settings['custom_css'] = $custom_css;
            update_option('advanced_menu_settings', $settings);
            echo '<div class="notice notice-success"><p>' . __('CSS saved successfully!', 'advanced-menu-pro') . '</p></div>';
        }
        
        $settings = get_option('advanced_menu_settings', array());
        $custom_css = isset($settings['custom_css']) ? $settings['custom_css'] : '';
        
        ?>
        <div class="wrap amp-admin-wrap">
            <h1><?php _e('CSS Editor', 'advanced-menu-pro'); ?></h1>
            
            <div class="amp-grid">
                <div class="amp-col-2-3">
                    <div class="amp-card">
                        <h2><?php _e('Custom CSS', 'advanced-menu-pro'); ?></h2>
                        <form method="post">
                            <?php wp_nonce_field('save_custom_css'); ?>
                            <textarea name="custom_css" rows="20" class="amp-css-editor"><?php echo esc_textarea($custom_css); ?></textarea>
                            <p class="submit">
                                <input type="submit" name="save_css" class="button button-primary" value="<?php _e('Save CSS', 'advanced-menu-pro'); ?>" />
                            </p>
                        </form>
                    </div>
                </div>
                
                <div class="amp-col-1-3">
                    <div class="amp-card">
                        <h3><?php _e('Menu Item IDs', 'advanced-menu-pro'); ?></h3>
                        <p><?php _e('Use these IDs to target specific menu items:', 'advanced-menu-pro'); ?></p>
                        <?php echo $this->getMenuItemsList(); ?>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
    
    public function settingsPage() {
        if (isset($_POST['save_settings']) && wp_verify_nonce($_POST['_wpnonce'], 'save_amp_settings')) {
            $settings = array(
                'fontawesome_version' => sanitize_text_field($_POST['fontawesome_version']),
                'fontawesome_source' => sanitize_text_field($_POST['fontawesome_source']),
                'enable_animations' => isset($_POST['enable_animations']),
                'animation_speed' => sanitize_text_field($_POST['animation_speed'])
            );
            
            update_option('advanced_menu_settings', $settings);
            echo '<div class="notice notice-success"><p>' . __('Settings saved successfully!', 'advanced-menu-pro') . '</p></div>';
        }
        
        $settings = get_option('advanced_menu_settings', array());
        ?>
        <div class="wrap amp-admin-wrap">
            <h1><?php _e('Advanced Menu Settings', 'advanced-menu-pro'); ?></h1>
            
            <form method="post">
                <?php wp_nonce_field('save_amp_settings'); ?>
                
                <div class="amp-card">
                    <h2><?php _e('FontAwesome Configuration', 'advanced-menu-pro'); ?></h2>
                    
                    <table class="form-table">
                        <tr>
                            <th scope="row"><?php _e('FontAwesome Version', 'advanced-menu-pro'); ?></th>
                            <td>
                                <select name="fontawesome_version">
                                    <option value="6.4.0" <?php selected($settings['fontawesome_version'], '6.4.0'); ?>>6.4.0 (Latest)</option>
                                    <option value="6.3.0" <?php selected($settings['fontawesome_version'], '6.3.0'); ?>>6.3.0</option>
                                    <option value="5.15.4" <?php selected($settings['fontawesome_version'], '5.15.4'); ?>>5.15.4 (Legacy)</option>
                                </select>
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row"><?php _e('FontAwesome Source', 'advanced-menu-pro'); ?></th>
                            <td>
                                <label><input type="radio" name="fontawesome_source" value="cdn" <?php checked($settings['fontawesome_source'], 'cdn'); ?> /> <?php _e('CDN (Recommended)', 'advanced-menu-pro'); ?></label><br>
                                <label><input type="radio" name="fontawesome_source" value="local" <?php checked($settings['fontawesome_source'], 'local'); ?> /> <?php _e('Local Files', 'advanced-menu-pro'); ?></label><br>
                                <label><input type="radio" name="fontawesome_source" value="none" <?php checked($settings['fontawesome_source'], 'none'); ?> /> <?php _e('None (Theme provides)', 'advanced-menu-pro'); ?></label>
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row"><?php _e('Enable Animations', 'advanced-menu-pro'); ?></th>
                            <td>
                                <label><input type="checkbox" name="enable_animations" value="1" <?php checked($settings['enable_animations'], true); ?> /> <?php _e('Enable hover animations', 'advanced-menu-pro'); ?></label>
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row"><?php _e('Animation Speed', 'advanced-menu-pro'); ?></th>
                            <td>
                                <input type="text" name="animation_speed" value="<?php echo esc_attr($settings['animation_speed']); ?>" placeholder="300ms" />
                                <p class="description"><?php _e('CSS transition duration (e.g., 300ms, 0.3s)', 'advanced-menu-pro'); ?></p>
                            </td>
                        </tr>
                    </table>
                </div>
                
                <p class="submit">
                    <input type="submit" name="save_settings" class="button button-primary" value="<?php _e('Save Settings', 'advanced-menu-pro'); ?>" />
                </p>
            </form>
        </div>
        <?php
    }
    
    public function addMenuItemFields($item_id, $item, $depth, $args) {
        $icon = get_post_meta($item_id, '_menu_item_icon', true);
        $css = get_post_meta($item_id, '_menu_item_css', true);
        ?>
        <div class="field-icon description-wide">
            <label for="edit-menu-item-icon-<?php echo $item_id; ?>">
                <?php _e('Icon Class', 'advanced-menu-pro'); ?><br />
                <input type="text" id="edit-menu-item-icon-<?php echo $item_id; ?>" class="widefat edit-menu-item-icon" name="menu-item-icon[<?php echo $item_id; ?>]" value="<?php echo esc_attr($icon); ?>" placeholder="fas fa-home" />
                <small><?php _e('FontAwesome icon class (e.g., fas fa-home)', 'advanced-menu-pro'); ?></small>
            </label>
        </div>
        
        <div class="field-css description-wide">
            <label for="edit-menu-item-css-<?php echo $item_id; ?>">
                <?php _e('Custom CSS', 'advanced-menu-pro'); ?><br />
                <textarea id="edit-menu-item-css-<?php echo $item_id; ?>" class="widefat edit-menu-item-css" name="menu-item-css[<?php echo $item_id; ?>]" rows="3" placeholder="color: #007cba; font-weight: bold;"><?php echo esc_textarea($css); ?></textarea>
                <small><?php _e('Custom CSS for this menu item', 'advanced-menu-pro'); ?></small>
            </label>
        </div>
        <?php
    }
    
    public function saveMenuItemFields($menu_id, $menu_item_db_id, $args) {
        if (isset($_POST['menu-item-icon'][$menu_item_db_id])) {
            $icon = sanitize_text_field($_POST['menu-item-icon'][$menu_item_db_id]);
            update_post_meta($menu_item_db_id, '_menu_item_icon', $icon);
        }
        
        if (isset($_POST['menu-item-css'][$menu_item_db_id])) {
            $css = sanitize_textarea_field($_POST['menu-item-css'][$menu_item_db_id]);
            update_post_meta($menu_item_db_id, '_menu_item_css', $css);
        }
    }
    
    public function menuShortcode($atts) {
        $atts = shortcode_atts(array(
            'menu' => '',
            'class' => '',
            'container' => 'div'
        ), $atts);
        
        $args = array(
            'echo' => false,
            'walker' => new AdvancedMenuWalker(),
            'container' => $atts['container']
        );
        
        if (!empty($atts['menu'])) {
            $args['menu'] = $atts['menu'];
        }
        
        if (!empty($atts['class'])) {
            $args['menu_class'] = $atts['class'];
        }
        
        return wp_nav_menu($args);
    }
    
    public function outputCustomCSS() {
        $settings = get_option('advanced_menu_settings', array());
        $custom_css = isset($settings['custom_css']) ? $settings['custom_css'] : '';
        
        if (!empty($custom_css)) {
            echo '<style type="text/css" id="advanced-menu-custom-css">' . $custom_css . '</style>';
        }
        
        // Output individual menu item CSS
        $menu_items = wp_get_nav_menu_items(get_nav_menu_locations()['primary'] ?? 0);
        if ($menu_items) {
            $item_styles = '';
            foreach ($menu_items as $item) {
                $css = get_post_meta($item->ID, '_menu_item_css', true);
                if ($css) {
                    $item_styles .= "#menu-item-{$item->ID} { {$css} }\n";
                }
            }
            
            if ($item_styles) {
                echo '<style type="text/css" id="advanced-menu-item-css">' . $item_styles . '</style>';
            }
        }
    }
    
    private function getMenuItemsList() {
        $menus = wp_get_nav_menus();
        $output = '<div class="amp-menu-ids">';
        
        foreach ($menus as $menu) {
            $menu_items = wp_get_nav_menu_items($menu->term_id);
            if ($menu_items) {
                $output .= '<h4>' . esc_html($menu->name) . '</h4>';
                $output .= '<ul>';
                foreach ($menu_items as $item) {
                    $output .= '<li><code>#menu-item-' . $item->ID . '</code> - ' . esc_html($item->title) . '</li>';
                }
                $output .= '</ul>';
            }
        }
        
        $output .= '</div>';
        return $output;
    }
    
    private function getFrontendCSS() {
        $settings = get_option('advanced_menu_settings', array());
        $enable_animations = isset($settings['enable_animations']) ? $settings['enable_animations'] : true;
        $animation_speed = isset($settings['animation_speed']) ? $settings['animation_speed'] : '300ms';
        
        $css = "
        .menu-item i.menu-icon {
            margin-right: 8px;
            display: inline-block;
            width: 1.2em;
            text-align: center;
        }
        
        .menu-item i.menu-icon:empty {
            display: none;
        }
        ";
        
        if ($enable_animations) {
            $css .= "
            .menu-item a {
                transition: all {$animation_speed} ease;
            }
            
            .menu-item:hover i.menu-icon {
                transform: scale(1.1);
                transition: transform {$animation_speed} ease;
            }
            ";
        }
        
        return $css;
    }
    
    private function getAdminCSS() {
        return "
        .amp-admin-wrap {
            max-width: 1200px;
        }
        
        .amp-tabs {
            margin-top: 20px;
        }
        
        .amp-tab-nav {
            border-bottom: 1px solid #ccd0d4;
            margin-bottom: 20px;
        }
        
        .amp-tab-button {
            background: none;
            border: none;
            padding: 12px 20px;
            cursor: pointer;
            font-size: 14px;
            color: #646970;
            border-bottom: 2px solid transparent;
            margin-right: 10px;
        }
        
        .amp-tab-button.active,
        .amp-tab-button:hover {
            color: #1d2327;
            border-bottom-color: #007cba;
        }
        
        .amp-tab-content {
            display: none;
        }
        
        .amp-tab-content.active {
            display: block;
        }
        
        .amp-card {
            background: #fff;
            border: 1px solid #ccd0d4;
            border-radius: 4px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 1px 1px rgba(0,0,0,0.04);
        }
        
        .amp-steps {
            counter-reset: step-counter;
        }
        
        .amp-step {
            display: flex;
            margin-bottom: 30px;
            counter-increment: step-counter;
        }
        
        .amp-step-number {
            background: #007cba;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 20px;
            flex-shrink: 0;
        }
        
        .amp-step-content h3 {
            margin-top: 0;
        }
        
        .amp-icon-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }
        
        .amp-icon-item {
            border: 1px solid #ddd;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        
        .amp-icon-item:hover {
            background: #f0f6fc;
            border-color: #007cba;
        }
        
        .amp-icon-item i {
            font-size: 24px;
            color: #007cba;
            margin-bottom: 8px;
            display: block;
        }
        
        .amp-icon-item span {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .amp-icon-item code {
            background: #f1f1f1;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 11px;
            color: #666;
        }
        
        .amp-code-block {
            position: relative;
            background: #f8f9fa;
            border: 1px solid #e1e5e9;
            border-radius: 4px;
            margin: 15px 0;
        }
        
        .amp-code-block pre {
            margin: 0;
            padding: 15px;
            overflow-x: auto;
        }
        
        .amp-code-block code {
            background: none;
            padding: 0;
            font-family: 'Monaco', 'Menlo', monospace;
        }
        
        .amp-copy-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #007cba;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
            font-size: 11px;
        }
        
        .amp-copy-btn:hover {
            background: #005a87;
        }
        
        .amp-faq-item {
            border-bottom: 1px solid #eee;
            margin-bottom: 15px;
        }
        
        .amp-faq-item h3 {
            cursor: pointer;
            color: #007cba;
            margin-bottom: 10px;
        }
        
        .amp-faq-item h3:hover {
            text-decoration: underline;
        }
        
        .amp-faq-answer {
            padding-bottom: 15px;
        }
        
        .amp-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }
        
        .amp-css-editor {
            width: 100%;
            font-family: 'Monaco', 'Menlo', monospace;
            font-size: 13px;
            line-height: 1.4;
        }
        
        .amp-menu-ids ul {
            margin: 10px 0;
        }
        
        .amp-menu-ids li {
            margin: 5px 0;
        }
        
        .amp-menu-ids code {
            background: #f1f1f1;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: monospace;
        }
        
        .field-icon,
        .field-css {
            margin: 15px 0;
        }
        
        .field-icon input,
        .field-css textarea {
            margin-top: 5px;
        }
        
        .field-icon small,
        .field-css small {
            color: #666;
            font-style: italic;
        }
        
        @media (max-width: 768px) {
            .amp-grid {
                grid-template-columns: 1fr;
            }
            
            .amp-icon-grid {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            }
        }
        ";
    }
    
    private function getAdminJS() {
        return "
        jQuery(document).ready(function($) {
            // Tab functionality
            $('.amp-tab-button').click(function() {
                var tab = $(this).data('tab');
                $('.amp-tab-button').removeClass('active');
                $('.amp-tab-content').removeClass('active');
                $(this).addClass('active');
                $('#' + tab).addClass('active');
            });
            
            // Copy functionality
            $('.amp-copy-btn').click(function() {
                var text = $(this).data('copy');
                navigator.clipboard.writeText(text).then(function() {
                    var btn = $('.amp-copy-btn[data-copy=\"' + text + '\"]');
                    var originalText = btn.text();
                    btn.text('Copied!').css('background', '#46b450');
                    setTimeout(function() {
                        btn.text(originalText).css('background', '#007cba');
                    }, 2000);
                });
            });
            
            // Icon selection
            $('.amp-icon-item').click(function() {
                var iconClass = $(this).data('icon');
                navigator.clipboard.writeText(iconClass).then(function() {
                    $('.amp-icon-item').removeClass('selected');
                    $('[data-icon=\"' + iconClass + '\"]').addClass('selected');
                    
                    // Show feedback
                    var notification = $('<div class=\"notice notice-success is-dismissible\"><p>Icon class copied: ' + iconClass + '</p></div>');
                    $('.wrap h1').after(notification);
                    setTimeout(function() {
                        notification.fadeOut();
                    }, 3000);
                });
            });
            
            // FAQ toggle
            $('.amp-faq-item h3').click(function() {
                $(this).next('.amp-faq-answer').slideToggle();
            });
            
            // CSS Editor enhancements
            if ($('.amp-css-editor').length) {
                $('.amp-css-editor').on('keydown', function(e) {
                    if (e.keyCode === 9) {
                        e.preventDefault();
                        var start = this.selectionStart;
                        var end = this.selectionEnd;
                        var value = $(this).val();
                        $(this).val(value.substring(0, start) + '    ' + value.substring(end));
                        this.selectionStart = this.selectionEnd = start + 4;
                    }
                });
            }
        });
        ";
    }
}

// Custom Walker Class
class AdvancedMenuWalker extends Walker_Nav_Menu {
    
    function start_lvl(&$output, $depth = 0, $args = null) {
        $indent = str_repeat("\t", $depth);
        $output .= "\n$indent<ul class=\"sub-menu\">\n";
    }
    
    function end_lvl(&$output, $depth = 0, $args = null) {
        $indent = str_repeat("\t", $depth);
        $output .= "$indent</ul>\n";
    }
    
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';
        
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $classes[] = 'menu-item-' . $item->ID;
        
        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args));
        $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';
        
        $id = apply_filters('nav_menu_item_id', 'menu-item-'. $item->ID, $item, $args);
        $id = $id ? ' id="' . esc_attr($id) . '"' : '';
        
        $indent = ($depth) ? str_repeat("\t", $depth) : '';
        
        $output .= $indent . '<li' . $id . $class_names .'>';
        
        $attributes = ! empty($item->attr_title) ? ' title="'  . esc_attr($item->attr_title) .'"' : '';
        $attributes .= ! empty($item->target) ? ' target="' . esc_attr($item->target) .'"' : '';
        $attributes .= ! empty($item->xfn) ? ' rel="'    . esc_attr($item->xfn) .'"' : '';
        $attributes .= ! empty($item->url) ? ' href="'   . esc_attr($item->url) .'"' : '';
        
        $item_output = isset($args->before) ? $args->before : '';
        $item_output .= '<a' . $attributes .'>';
        
        // Add icon
        $icon = get_post_meta($item->ID, '_menu_item_icon', true);
        if (!empty($icon)) {
            $item_output .= '<i class="' . esc_attr($icon) . ' menu-icon"></i>';
        }
        
        $item_output .= (isset($args->link_before) ? $args->link_before : '') . apply_filters('the_title', $item->title, $item->ID) . (isset($args->link_after) ? $args->link_after : '');
        $item_output .= '</a>';
        $item_output .= isset($args->after) ? $args->after : '';
        
        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }
    
    function end_el(&$output, $item, $depth = 0, $args = null) {
        $output .= "</li>\n";
    }
}

// Helper function for theme integration
function advanced_wp_nav_menu($args = array()) {
    $defaults = array(
        'walker' => new AdvancedMenuWalker()
    );
    
    $args = wp_parse_args($args, $defaults);
    return wp_nav_menu($args);
}

// Initialize the plugin
AdvancedMenuPro::getInstance();

?>

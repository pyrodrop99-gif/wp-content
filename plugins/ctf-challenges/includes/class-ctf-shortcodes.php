<?php
/**
 * CTF Shortcodes
 */

if (!defined('ABSPATH')) {
    exit;
}

class CTF_Shortcodes {
    
    public function __construct() {
        add_shortcode('ctf_categories', array($this, 'categories_shortcode'));
        add_shortcode('ctf_challenges', array($this, 'challenges_shortcode'));
        add_shortcode('ctf_leaderboard', array($this, 'leaderboard_shortcode'));
        add_shortcode('ctf_user_stats', array($this, 'user_stats_shortcode'));
    }
    
    /**
     * Categories shortcode
     * [ctf_categories display="cards|list|grid" layout="horizontal|vertical|grid" 
     *  title="CTF Categories" title_size="h2" title_align="center" 
     *  card_size="medium" show_progress="true" show_stats="true"]
     */
    public function categories_shortcode($atts) {
        $atts = shortcode_atts(array(
            'display' => 'cards',
            'layout' => 'horizontal',
            'title' => 'CTF Categories',
            'title_size' => 'h2',
            'title_align' => 'center',
            'card_size' => 'medium',
            'show_progress' => 'true',
            'show_stats' => 'true',
            'border_style' => 'solid',
            'border_color' => '#00d4ff'
        ), $atts, 'ctf_categories');
        
        $categories = CTF_Database::get_categories();
        
        if (empty($categories)) {
            return '<p>' . __('No categories found.', 'ctf-challenges') . '</p>';
        }
        
        ob_start();
        
        // Add custom styles based on shortcode parameters
        $this->add_categories_styles($atts);
        
        // Render title if provided
        if (!empty($atts['title'])) {
            echo '<' . esc_attr($atts['title_size']) . ' class="ctf-categories-title" style="text-align: ' . esc_attr($atts['title_align']) . ';">';
            echo esc_html($atts['title']);
            echo '</' . esc_attr($atts['title_size']) . '>';
        }
        
        if ($atts['display'] === 'cards') {
            $this->render_categories_cards($categories, $atts);
        } elseif ($atts['display'] === 'grid') {
            $this->render_categories_grid($categories, $atts);
        } else {
            $this->render_categories_list($categories, $atts);
        }
        
        return ob_get_clean();
    }
    
    /**
     * Add custom styles for categories
     */
    private function add_categories_styles($atts) {
        echo '<style>
        .ctf-categories-title {
            margin-bottom: 2rem;
            color: var(--primary-color, #00d4ff);
        }
        .ctf-categories-grid.ctf-layout-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }
        .ctf-categories-grid.ctf-layout-horizontal {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
        }
        .ctf-categories-grid.ctf-layout-vertical {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        .ctf-category-card.ctf-size-small {
            padding: 1rem;
            min-height: 150px;
        }
        .ctf-category-card.ctf-size-medium {
            padding: 1.5rem;
            min-height: 200px;
        }
        .ctf-category-card.ctf-size-large {
            padding: 2rem;
            min-height: 250px;
        }
        .ctf-category-card {
            border: 2px ' . esc_attr($atts['border_style']) . ' ' . esc_attr($atts['border_color']) . ';
            border-radius: 15px;
            background: rgba(26, 26, 46, 0.8);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .ctf-category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 212, 255, 0.3);
        }
        </style>';
    }
    
    /**
     * Render categories as cards
     */
    private function render_categories_cards($categories, $atts) {
        $user_id = get_current_user_id();
        
        echo '<div class="ctf-categories-grid ctf-layout-' . esc_attr($atts['layout']) . '">';
        
        foreach ($categories as $category) {
            $challenges = CTF_Database::get_challenges_by_category($category->id);
            $total_challenges = count($challenges);
            $completed_challenges = 0;
            
            if ($user_id && $atts['show_progress'] === 'true') {
                foreach ($challenges as $challenge) {
                    if (CTF_Database::is_challenge_completed($user_id, $challenge->id)) {
                        $completed_challenges++;
                    }
                }
            }
            
            $progress_percentage = $total_challenges > 0 ? ($completed_challenges / $total_challenges) * 100 : 0;
            
            // Determine link URL
            $link_url = '?ctf_category=' . $category->id;
            if (!empty($category->page_url)) {
                $link_url = $category->page_url . '#category_' . $category->id;
            }
            
            echo '<div class="ctf-category-card ctf-size-' . esc_attr($atts['card_size']) . '">';
            echo '<div class="ctf-category-icon"><i class="' . esc_attr($category->icon) . '"></i></div>';
            echo '<div class="ctf-category-content">';
            echo '<h3 class="ctf-category-name">' . esc_html($category->name) . '</h3>';
            echo '<p class="ctf-category-description">' . esc_html($category->description) . '</p>';
            
            if ($atts['show_stats'] === 'true') {
                echo '<div class="ctf-category-stats">';
                echo '<span class="ctf-challenges-count">' . $total_challenges . ' ' . __('Challenges', 'ctf-challenges') . '</span>';
                if ($user_id && $atts['show_progress'] === 'true') {
                    echo '<span class="ctf-completed-count">' . $completed_challenges . ' ' . __('Completed', 'ctf-challenges') . '</span>';
                }
                echo '</div>';
            }
            
            if ($user_id && $total_challenges > 0 && $atts['show_progress'] === 'true') {
                echo '<div class="ctf-progress-bar">';
                echo '<div class="ctf-progress-fill" style="width: ' . $progress_percentage . '%"></div>';
                echo '</div>';
            }
            
            echo '<a href="' . esc_url($link_url) . '" class="ctf-view-challenges-btn">' . __('View Challenges', 'ctf-challenges') . '</a>';
            echo '</div>';
            echo '</div>';
        }
        
        echo '</div>';
    }
    
    /**
     * Render categories as grid
     */
    private function render_categories_grid($categories, $atts) {
        $user_id = get_current_user_id();
        
        echo '<div class="ctf-categories-grid ctf-layout-grid">';
        
        foreach ($categories as $category) {
            $challenges = CTF_Database::get_challenges_by_category($category->id);
            $total_challenges = count($challenges);
            $completed_challenges = 0;
            
            if ($user_id && $atts['show_progress'] === 'true') {
                foreach ($challenges as $challenge) {
                    if (CTF_Database::is_challenge_completed($user_id, $challenge->id)) {
                        $completed_challenges++;
                    }
                }
            }
            
            $progress_percentage = $total_challenges > 0 ? ($completed_challenges / $total_challenges) * 100 : 0;
            
            // Determine link URL
            $link_url = '?ctf_category=' . $category->id;
            if (!empty($category->page_url)) {
                $link_url = $category->page_url . '#category_' . $category->id;
            }
            
            echo '<div class="ctf-category-card ctf-size-' . esc_attr($atts['card_size']) . '">';
            echo '<div class="ctf-category-header">';
            echo '<div class="ctf-category-icon"><i class="' . esc_attr($category->icon) . '"></i></div>';
            echo '<h3 class="ctf-category-name">' . esc_html($category->name) . '</h3>';
            echo '</div>';
            echo '<p class="ctf-category-description">' . esc_html($category->description) . '</p>';
            
            if ($atts['show_stats'] === 'true') {
                echo '<div class="ctf-category-stats">';
                echo '<span class="ctf-challenges-count">' . $total_challenges . ' ' . __('Challenges', 'ctf-challenges') . '</span>';
                if ($user_id && $atts['show_progress'] === 'true') {
                    echo '<span class="ctf-completed-count">' . $completed_challenges . ' ' . __('Completed', 'ctf-challenges') . '</span>';
                }
                echo '</div>';
            }
            
            if ($user_id && $total_challenges > 0 && $atts['show_progress'] === 'true') {
                echo '<div class="ctf-progress-bar">';
                echo '<div class="ctf-progress-fill" style="width: ' . $progress_percentage . '%"></div>';
                echo '</div>';
            }
            
            echo '<a href="' . esc_url($link_url) . '" class="ctf-view-challenges-btn">' . __('View Challenges', 'ctf-challenges') . '</a>';
            echo '</div>';
        }
        
        echo '</div>';
    }
    
    /**
     * Render categories as list
     */
    private function render_categories_list($categories, $atts) {
        echo '<div class="ctf-categories-list ctf-layout-' . esc_attr($atts['layout']) . '">';
        
        foreach ($categories as $category) {
            $challenges = CTF_Database::get_challenges_by_category($category->id);
            $total_challenges = count($challenges);
            
            // Determine link URL
            $link_url = '?ctf_category=' . $category->id;
            if (!empty($category->page_url)) {
                $link_url = $category->page_url . '#category_' . $category->id;
            }
            
            echo '<div class="ctf-category-item">';
            echo '<div class="ctf-category-header">';
            echo '<i class="' . esc_attr($category->icon) . '"></i>';
            echo '<h4>' . esc_html($category->name) . '</h4>';
            if ($atts['show_stats'] === 'true') {
                echo '<span class="ctf-challenge-count">(' . $total_challenges . ')</span>';
            }
            echo '</div>';
            echo '<p>' . esc_html($category->description) . '</p>';
            echo '<a href="' . esc_url($link_url) . '">' . __('View Challenges', 'ctf-challenges') . ' →</a>';
            echo '</div>';
        }
        
        echo '</div>';
    }
    
    /**
     * Challenges shortcode
     * [ctf_challenges category="web-security" category_id="1" difficulty="medium" limit="10"
     *  title="Challenges" title_size="h2" title_align="center" show_category_header="true"]
     */
    public function challenges_shortcode($atts) {
        $atts = shortcode_atts(array(
            'category' => '',
            'category_id' => '',
            'difficulty' => '',
            'limit' => -1,
            'show_category_header' => 'true',
            'title' => '',
            'title_size' => 'h2',
            'title_align' => 'center'
        ), $atts, 'ctf_challenges');
        
        // Get category ID from various sources
        $category_id = null;
        if (!empty($atts['category_id'])) {
            $category_id = intval($atts['category_id']);
        } elseif (!empty($atts['category'])) {
            global $wpdb;
            $table_categories = $wpdb->prefix . 'ctf_categories';
            $category = $wpdb->get_row($wpdb->prepare(
                "SELECT * FROM $table_categories WHERE name = %s OR id = %d",
                $atts['category'],
                intval($atts['category'])
            ));
            $category_id = $category ? $category->id : null;
        } elseif (isset($_GET['ctf_category'])) {
            $category_id = intval($_GET['ctf_category']);
        }
        
        // Check for URL hash parameter (e.g., #category_1)
        if (!$category_id && isset($_SERVER['REQUEST_URI'])) {
            $url_parts = parse_url($_SERVER['REQUEST_URI']);
            if (isset($url_parts['fragment']) && preg_match('/category_(\d+)/', $url_parts['fragment'], $matches)) {
                $category_id = intval($matches[1]);
            }
        }
        
        if (!$category_id) {
            return '<p>' . __('Category not specified or not found.', 'ctf-challenges') . '</p>';
        }
        
        $challenges = CTF_Database::get_challenges_by_category($category_id);
        
        if (empty($challenges)) {
            return '<p>' . __('No challenges found in this category.', 'ctf-challenges') . '</p>';
        }
        
        // Filter by difficulty if specified
        if (!empty($atts['difficulty'])) {
            $challenges = array_filter($challenges, function($challenge) use ($atts) {
                return strtolower($challenge->difficulty) === strtolower($atts['difficulty']);
            });
        }
        
        // Apply limit
        if ($atts['limit'] > 0) {
            $challenges = array_slice($challenges, 0, intval($atts['limit']));
        }
        
        ob_start();
        
        // Add custom styles for challenges
        $this->add_challenges_styles($atts);
        
        // Render custom title if provided
        if (!empty($atts['title'])) {
            echo '<' . esc_attr($atts['title_size']) . ' class="ctf-challenges-title" style="text-align: ' . esc_attr($atts['title_align']) . ';">';
            echo esc_html($atts['title']);
            echo '</' . esc_attr($atts['title_size']) . '>';
        }
        
        $this->render_challenges_grid($challenges, $category_id, $atts);
        return ob_get_clean();
    }
    
    /**
     * Add custom styles for challenges
     */
    private function add_challenges_styles($atts) {
        echo '<style>
        .ctf-challenges-title {
            margin-bottom: 2rem;
            color: var(--primary-color, #00d4ff);
            font-weight: bold;
        }
        .ctf-category-header {
            background: rgba(26, 26, 46, 0.8);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid rgba(0, 212, 255, 0.2);
            text-align: center;
        }
        .ctf-category-header h2 {
            color: var(--primary-color, #00d4ff);
            margin-bottom: 1rem;
            font-size: 2rem;
        }
        .ctf-category-header p {
            color: var(--gray-text, #888);
            font-size: 1.1rem;
            margin: 0;
        }
        .ctf-challenges-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
        }
        </style>';
    }
    
    /**
     * Render challenges grid
     */
    private function render_challenges_grid($challenges, $category_id = null, $atts = array()) {
        $user_id = get_current_user_id();
        
        if ($category_id && $atts['show_category_header'] === 'true') {
            $category = CTF_Database::get_category($category_id);
            if ($category) {
                echo '<div class="ctf-category-header" id="category_' . $category_id . '">';
                echo '<h2><i class="' . esc_attr($category->icon) . '"></i> ' . esc_html($category->name) . '</h2>';
                echo '<p>' . esc_html($category->description) . '</p>';
                echo '</div>';
            }
        }
        
        echo '<div class="ctf-challenges-grid">';
        
        foreach ($challenges as $challenge) {
            $is_completed = $user_id ? CTF_Database::is_challenge_completed($user_id, $challenge->id) : false;
            $difficulty_class = 'ctf-difficulty-' . strtolower($challenge->difficulty);
            
            echo '<div class="ctf-challenge-card ' . ($is_completed ? 'ctf-completed' : '') . ' ' . $difficulty_class . '">';
            
            if ($is_completed) {
                echo '<div class="ctf-solved-ribbon">' . __('SOLVED', 'ctf-challenges') . '</div>';
            }
            
            echo '<div class="ctf-challenge-header">';
            echo '<h3 class="ctf-challenge-title">' . esc_html($challenge->title) . '</h3>';
            echo '<div class="ctf-challenge-meta">';
            echo '<span class="ctf-difficulty ctf-difficulty-' . strtolower($challenge->difficulty) . '">' . esc_html($challenge->difficulty) . '</span>';
            echo '<span class="ctf-points">' . intval($challenge->points) . ' XP</span>';
            echo '</div>';
            echo '</div>';
            
            echo '<div class="ctf-challenge-description">' . wp_kses_post($challenge->description) . '</div>';
            
            // Challenge files
            $files = CTF_Database::get_challenge_files($challenge->id);
            if (!empty($files)) {
                echo '<div class="ctf-challenge-files">';
                echo '<h4>' . __('Files:', 'ctf-challenges') . '</h4>';
                foreach ($files as $file) {
                    $download_url = admin_url('admin-ajax.php') . '?action=ctf_download_file&file_id=' . $file->id . '&nonce=' . wp_create_nonce('ctf_file_nonce');
                    echo '<a href="' . esc_url($download_url) . '" class="ctf-file-download" target="_blank">';
                    echo '<i class="fas fa-download"></i> ' . esc_html($file->file_name);
                    echo '</a>';
                }
                echo '</div>';
            }
            
            // Flag submission form
            if ($user_id && !$is_completed) {
                echo '<form class="ctf-flag-form" data-challenge-id="' . $challenge->id . '">';
                echo '<div class="ctf-flag-input-group">';
                echo '<input type="text" name="flag" placeholder="' . __('Enter flag...', 'ctf-challenges') . '" required>';
                echo '<button type="submit">' . __('Submit', 'ctf-challenges') . '</button>';
                echo '</div>';
                echo '<div class="ctf-flag-result"></div>';
                echo '</form>';
            } elseif (!$user_id) {
                echo '<div class="ctf-login-required">';
                echo '<a href="' . wp_login_url(get_permalink()) . '">' . __('Login to submit flags', 'ctf-challenges') . '</a>';
                echo '</div>';
            }
            
            echo '</div>';
        }
        
        echo '</div>';
    }
    
    /**
     * Leaderboard shortcode
     * [ctf_leaderboard limit="10"]
     */
    public function leaderboard_shortcode($atts) {
        $atts = shortcode_atts(array(
            'limit' => 10
        ), $atts, 'ctf_leaderboard');
        
        $leaderboard = CTF_Database::get_leaderboard(intval($atts['limit']));
        
        if (empty($leaderboard)) {
            return '<p>' . __('No leaderboard data available.', 'ctf-challenges') . '</p>';
        }
        
        ob_start();
        
        echo '<div class="ctf-leaderboard">';
        echo '<h3>' . __('Leaderboard', 'ctf-challenges') . '</h3>';
        echo '<table class="ctf-leaderboard-table">';
        echo '<thead>';
        echo '<tr>';
        echo '<th>' . __('Rank', 'ctf-challenges') . '</th>';
        echo '<th>' . __('Player', 'ctf-challenges') . '</th>';
        echo '<th>' . __('Score', 'ctf-challenges') . '</th>';
        echo '<th>' . __('Challenges', 'ctf-challenges') . '</th>';
        echo '</tr>';
        echo '</thead>';
        echo '<tbody>';
        
        $rank = 1;
        foreach ($leaderboard as $entry) {
            $rank_class = '';
            if ($rank <= 3) {
                $rank_class = 'ctf-rank-' . $rank;
            }
            
            echo '<tr class="' . $rank_class . '">';
            echo '<td class="ctf-rank">' . $rank . '</td>';
            echo '<td class="ctf-player">' . esc_html($entry->display_name) . '</td>';
            echo '<td class="ctf-score">' . number_format($entry->total_points) . ' XP</td>';
            echo '<td class="ctf-challenges">' . $entry->challenges_completed . '</td>';
            echo '</tr>';
            
            $rank++;
        }
        
        echo '</tbody>';
        echo '</table>';
        echo '</div>';
        
        return ob_get_clean();
    }
    
    /**
     * User stats shortcode
     * [ctf_user_stats]
     */
    public function user_stats_shortcode($atts) {
        if (!is_user_logged_in()) {
            return '<p>' . __('Please log in to view your stats.', 'ctf-challenges') . '</p>';
        }
        
        $user_id = get_current_user_id();
        $user_progress = CTF_Database::get_user_progress($user_id);
        $total_score = CTF_Database::get_user_total_score($user_id);
        $completed_challenges = count($user_progress);
        
        // Get total challenges available
        global $wpdb;
        $table_challenges = $wpdb->prefix . 'ctf_challenges';
        $total_challenges = $wpdb->get_var("SELECT COUNT(*) FROM $table_challenges WHERE status = 'active'");
        
        ob_start();
        
        echo '<div class="ctf-user-stats">';
        echo '<h3>' . __('Your Progress', 'ctf-challenges') . '</h3>';
        
        echo '<div class="ctf-stats-grid">';
        
        echo '<div class="ctf-stat-card">';
        echo '<div class="ctf-stat-value">' . number_format($total_score) . '</div>';
        echo '<div class="ctf-stat-label">' . __('Total XP', 'ctf-challenges') . '</div>';
        echo '</div>';
        
        echo '<div class="ctf-stat-card">';
        echo '<div class="ctf-stat-value">' . $completed_challenges . '</div>';
        echo '<div class="ctf-stat-label">' . __('Completed', 'ctf-challenges') . '</div>';
        echo '</div>';
        
        echo '<div class="ctf-stat-card">';
        echo '<div class="ctf-stat-value">' . $total_challenges . '</div>';
        echo '<div class="ctf-stat-label">' . __('Total Challenges', 'ctf-challenges') . '</div>';
        echo '</div>';
        
        $completion_percentage = $total_challenges > 0 ? ($completed_challenges / $total_challenges) * 100 : 0;
        echo '<div class="ctf-stat-card">';
        echo '<div class="ctf-stat-value">' . number_format($completion_percentage, 1) . '%</div>';
        echo '<div class="ctf-stat-label">' . __('Completion', 'ctf-challenges') . '</div>';
        echo '</div>';
        
        echo '</div>';
        
        if (!empty($user_progress)) {
            echo '<div class="ctf-recent-completions">';
            echo '<h4>' . __('Recent Completions', 'ctf-challenges') . '</h4>';
            echo '<ul>';
            
            $recent = array_slice($user_progress, 0, 5);
            foreach ($recent as $completion) {
                echo '<li>';
                echo '<strong>' . esc_html($completion->title) . '</strong>';
                echo ' <span class="ctf-category">(' . esc_html($completion->category_name) . ')</span>';
                echo ' - <span class="ctf-points">' . $completion->points_earned . ' XP</span>';
                echo ' <span class="ctf-date">' . human_time_diff(strtotime($completion->completed_at)) . ' ' . __('ago', 'ctf-challenges') . '</span>';
                echo '</li>';
            }
            
            echo '</ul>';
            echo '</div>';
        }
        
        echo '</div>';
        
        return ob_get_clean();
    }
}

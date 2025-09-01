<?php
/**
 * Admin Documentation View
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap ctf-admin">
    <h1><?php _e('CTF Challenges Pro - Documentation', 'ctf-challenges'); ?></h1>
    
    <div class="ctf-doc-navigation">
        <ul class="ctf-doc-tabs">
            <li><a href="#quick-start" class="active"><?php _e('Quick Start', 'ctf-challenges'); ?></a></li>
            <li><a href="#shortcodes"><?php _e('Shortcodes', 'ctf-challenges'); ?></a></li>
            <li><a href="#challenge-creation"><?php _e('Challenge Creation', 'ctf-challenges'); ?></a></li>
            <li><a href="#customization"><?php _e('Customization', 'ctf-challenges'); ?></a></li>
            <li><a href="#troubleshooting"><?php _e('Troubleshooting', 'ctf-challenges'); ?></a></li>
            <li><a href="#api"><?php _e('Developer API', 'ctf-challenges'); ?></a></li>
        </ul>
    </div>
    
    <div class="ctf-doc-content">
        <!-- Quick Start -->
        <div id="quick-start" class="ctf-doc-section active">
            <h2><?php _e('Quick Start Guide', 'ctf-challenges'); ?></h2>
            
            <div class="ctf-doc-card">
                <h3><?php _e('1. Create Your First Category', 'ctf-challenges'); ?></h3>
                <p><?php _e('Before adding challenges, you need to create categories to organize them.', 'ctf-challenges'); ?></p>
                <ol>
                    <li><?php _e('Go to', 'ctf-challenges'); ?> <strong>CTF Challenges → Categories</strong></li>
                    <li><?php _e('Fill in the category details:', 'ctf-challenges'); ?>
                        <ul>
                            <li><strong><?php _e('Name:', 'ctf-challenges'); ?></strong> <?php _e('e.g., "Web Security"', 'ctf-challenges'); ?></li>
                            <li><strong><?php _e('Description:', 'ctf-challenges'); ?></strong> <?php _e('Brief description of the category', 'ctf-challenges'); ?></li>
                            <li><strong><?php _e('Icon:', 'ctf-challenges'); ?></strong> <?php _e('FontAwesome icon class (e.g., fas fa-globe)', 'ctf-challenges'); ?></li>
                            <li><strong><?php _e('Order:', 'ctf-challenges'); ?></strong> <?php _e('Display order number', 'ctf-challenges'); ?></li>
                        </ul>
                    </li>
                    <li><?php _e('Click "Add Category"', 'ctf-challenges'); ?></li>
                </ol>
                
                <div class="ctf-example">
                    <h4><?php _e('Example Categories:', 'ctf-challenges'); ?></h4>
                    <ul>
                        <li><strong>Web Security</strong> - fas fa-globe</li>
                        <li><strong>Cryptography</strong> - fas fa-key</li>
                        <li><strong>Reverse Engineering</strong> - fas fa-cogs</li>
                        <li><strong>Forensics</strong> - fas fa-search</li>
                    </ul>
                </div>
            </div>
            
            <div class="ctf-doc-card">
                <h3><?php _e('2. Add Your First Challenge', 'ctf-challenges'); ?></h3>
                <p><?php _e('Now create a challenge within your category.', 'ctf-challenges'); ?></p>
                <ol>
                    <li><?php _e('Go to', 'ctf-challenges'); ?> <strong>CTF Challenges → Challenges</strong></li>
                    <li><?php _e('Select your category from the dropdown', 'ctf-challenges'); ?></li>
                    <li><?php _e('Fill in challenge details:', 'ctf-challenges'); ?>
                        <ul>
                            <li><strong><?php _e('Title:', 'ctf-challenges'); ?></strong> <?php _e('Descriptive challenge name', 'ctf-challenges'); ?></li>
                            <li><strong><?php _e('Description:', 'ctf-challenges'); ?></strong> <?php _e('Challenge instructions and story', 'ctf-challenges'); ?></li>
                            <li><strong><?php _e('Difficulty:', 'ctf-challenges'); ?></strong> <?php _e('Easy, Medium, Hard, or Expert', 'ctf-challenges'); ?></li>
                            <li><strong><?php _e('Points:', 'ctf-challenges'); ?></strong> <?php _e('XP reward (e.g., 100)', 'ctf-challenges'); ?></li>
                            <li><strong><?php _e('Flag:', 'ctf-challenges'); ?></strong> <?php _e('The correct answer (e.g., CTF{hello_world})', 'ctf-challenges'); ?></li>
                        </ul>
                    </li>
                    <li><?php _e('Optionally upload challenge files', 'ctf-challenges'); ?></li>
                    <li><?php _e('Click "Add Challenge"', 'ctf-challenges'); ?></li>
                </ol>
            </div>
            
            <div class="ctf-doc-card">
                <h3><?php _e('3. Display Challenges on Your Site', 'ctf-challenges'); ?></h3>
                <p><?php _e('Use shortcodes to display your CTF challenges on any page or post.', 'ctf-challenges'); ?></p>
                
                <div class="ctf-code-example">
                    <h4><?php _e('Show all categories:', 'ctf-challenges'); ?></h4>
                    <code>[ctf_categories display="cards" layout="horizontal"]</code>
                </div>
                
                <div class="ctf-code-example">
                    <h4><?php _e('Show specific category challenges:', 'ctf-challenges'); ?></h4>
                    <code>[ctf_challenges category="web-security"]</code>
                </div>
                
                <div class="ctf-code-example">
                    <h4><?php _e('Show leaderboard:', 'ctf-challenges'); ?></h4>
                    <code>[ctf_leaderboard limit="10"]</code>
                </div>
            </div>
        </div>
        
        <!-- Shortcodes -->
        <div id="shortcodes" class="ctf-doc-section">
            <h2><?php _e('Shortcode Reference', 'ctf-challenges'); ?></h2>
            
            <div class="ctf-doc-card">
                <h3><?php _e('Available Shortcodes', 'ctf-challenges'); ?></h3>
                <ul>
                    <li><code>[ctf_categories]</code> - <?php _e('Display CTF categories', 'ctf-challenges'); ?></li>
                    <li><code>[ctf_challenges]</code> - <?php _e('Display challenges for a specific category', 'ctf-challenges'); ?></li>
                    <li><code>[ctf_leaderboard]</code> - <?php _e('Display user leaderboard', 'ctf-challenges'); ?></li>
                    <li><code>[ctf_user_stats]</code> - <?php _e('Display current user statistics', 'ctf-challenges'); ?></li>
                </ul>
            </div>
            
            <div class="ctf-doc-card">
                <h3>[ctf_categories]</h3>
                <p><?php _e('Display challenge categories with various layout options.', 'ctf-challenges'); ?></p>
                
                <h4><?php _e('Parameters:', 'ctf-challenges'); ?></h4>
                <table class="ctf-doc-table">
                    <thead>
                        <tr>
                            <th><?php _e('Parameter', 'ctf-challenges'); ?></th>
                            <th><?php _e('Default', 'ctf-challenges'); ?></th>
                            <th><?php _e('Options', 'ctf-challenges'); ?></th>
                            <th><?php _e('Description', 'ctf-challenges'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><code>display</code></td>
                            <td>cards</td>
                            <td>cards, list, grid</td>
                            <td><?php _e('Display format', 'ctf-challenges'); ?></td>
                        </tr>
                        <tr>
                            <td><code>layout</code></td>
                            <td>horizontal</td>
                            <td>horizontal, vertical, grid</td>
                            <td><?php _e('Layout orientation', 'ctf-challenges'); ?></td>
                        </tr>
                        <tr>
                            <td><code>title</code></td>
                            <td>CTF Categories</td>
                            <td>Any text</td>
                            <td><?php _e('Title to display above categories', 'ctf-challenges'); ?></td>
                        </tr>
                        <tr>
                            <td><code>title_size</code></td>
                            <td>h2</td>
                            <td>h1, h2, h3, h4, h5, h6</td>
                            <td><?php _e('HTML tag for title', 'ctf-challenges'); ?></td>
                        </tr>
                        <tr>
                            <td><code>title_align</code></td>
                            <td>center</td>
                            <td>left, center, right</td>
                            <td><?php _e('Title text alignment', 'ctf-challenges'); ?></td>
                        </tr>
                        <tr>
                            <td><code>card_size</code></td>
                            <td>medium</td>
                            <td>small, medium, large</td>
                            <td><?php _e('Size of category cards', 'ctf-challenges'); ?></td>
                        </tr>
                        <tr>
                            <td><code>show_progress</code></td>
                            <td>true</td>
                            <td>true, false</td>
                            <td><?php _e('Show user progress bars', 'ctf-challenges'); ?></td>
                        </tr>
                        <tr>
                            <td><code>show_stats</code></td>
                            <td>true</td>
                            <td>true, false</td>
                            <td><?php _e('Show challenge counts', 'ctf-challenges'); ?></td>
                        </tr>
                        <tr>
                            <td><code>border_style</code></td>
                            <td>solid</td>
                            <td>solid, dashed, dotted, none</td>
                            <td><?php _e('Border style for cards', 'ctf-challenges'); ?></td>
                        </tr>
                        <tr>
                            <td><code>border_color</code></td>
                            <td>#00d4ff</td>
                            <td>Any CSS color</td>
                            <td><?php _e('Border color for cards', 'ctf-challenges'); ?></td>
                        </tr>
                    </tbody>
                </table>
                
                <h4><?php _e('Examples:', 'ctf-challenges'); ?></h4>
                <div class="ctf-code-examples">
                    <div class="ctf-code-example">
                        <code>[ctf_categories]</code>
                        <span><?php _e('Default card layout', 'ctf-challenges'); ?></span>
                    </div>
                    <div class="ctf-code-example">
                        <code>[ctf_categories display="grid" layout="grid"]</code>
                        <span><?php _e('Grid layout for better organization', 'ctf-challenges'); ?></span>
                    </div>
                    <div class="ctf-code-example">
                        <code>[ctf_categories display="list" layout="vertical"]</code>
                        <span><?php _e('Vertical list layout', 'ctf-challenges'); ?></span>
                    </div>
                    <div class="ctf-code-example">
                        <code>[ctf_categories title="Cybersecurity Categories" title_size="h1" title_align="left"]</code>
                        <span><?php _e('Custom title with left alignment', 'ctf-challenges'); ?></span>
                    </div>
                    <div class="ctf-code-example">
                        <code>[ctf_categories card_size="large" show_progress="false" show_stats="true"]</code>
                        <span><?php _e('Large cards without progress bars', 'ctf-challenges'); ?></span>
                    </div>
                    <div class="ctf-code-example">
                        <code>[ctf_categories border_style="dashed" border_color="#ff6b6b"]</code>
                        <span><?php _e('Custom border style and color', 'ctf-challenges'); ?></span>
                    </div>
                </div>
            </div>
            
            <div class="ctf-doc-card">
                <h3>[ctf_challenges]</h3>
                <p><?php _e('Display challenges from a specific category or with filters.', 'ctf-challenges'); ?></p>
                
                <h4><?php _e('Parameters:', 'ctf-challenges'); ?></h4>
                <table class="ctf-doc-table">
                    <thead>
                        <tr>
                            <th><?php _e('Parameter', 'ctf-challenges'); ?></th>
                            <th><?php _e('Default', 'ctf-challenges'); ?></th>
                            <th><?php _e('Options', 'ctf-challenges'); ?></th>
                            <th><?php _e('Description', 'ctf-challenges'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><code>category</code></td>
                            <td>-</td>
                            <td>Category name or ID</td>
                            <td><?php _e('Filter by specific category', 'ctf-challenges'); ?></td>
                        </tr>
                        <tr>
                            <td><code>category_id</code></td>
                            <td>-</td>
                            <td>Category ID number</td>
                            <td><?php _e('Filter by category ID (preferred method)', 'ctf-challenges'); ?></td>
                        </tr>
                        <tr>
                            <td><code>difficulty</code></td>
                            <td>-</td>
                            <td>Easy, Medium, Hard, Expert</td>
                            <td><?php _e('Filter by difficulty level', 'ctf-challenges'); ?></td>
                        </tr>
                        <tr>
                            <td><code>limit</code></td>
                            <td>-1 (all)</td>
                            <td>Any number</td>
                            <td><?php _e('Maximum number to display', 'ctf-challenges'); ?></td>
                        </tr>
                        <tr>
                            <td><code>show_category_header</code></td>
                            <td>true</td>
                            <td>true, false</td>
                            <td><?php _e('Show category header with description', 'ctf-challenges'); ?></td>
                        </tr>
                        <tr>
                            <td><code>title</code></td>
                            <td>-</td>
                            <td>Any text</td>
                            <td><?php _e('Custom title to display above challenges', 'ctf-challenges'); ?></td>
                        </tr>
                        <tr>
                            <td><code>title_size</code></td>
                            <td>h2</td>
                            <td>h1, h2, h3, h4, h5, h6</td>
                            <td><?php _e('HTML tag for title', 'ctf-challenges'); ?></td>
                        </tr>
                        <tr>
                            <td><code>title_align</code></td>
                            <td>center</td>
                            <td>left, center, right</td>
                            <td><?php _e('Title text alignment', 'ctf-challenges'); ?></td>
                        </tr>
                    </tbody>
                </table>
                
                <h4><?php _e('Examples:', 'ctf-challenges'); ?></h4>
                <div class="ctf-code-examples">
                    <div class="ctf-code-example">
                        <code>[ctf_challenges category_id="1"]</code>
                        <span><?php _e('All challenges from category ID 1', 'ctf-challenges'); ?></span>
                    </div>
                    <div class="ctf-code-example">
                        <code>[ctf_challenges category="web-security"]</code>
                        <span><?php _e('All web security challenges', 'ctf-challenges'); ?></span>
                    </div>
                    <div class="ctf-code-example">
                        <code>[ctf_challenges category_id="2" difficulty="Easy" limit="5"]</code>
                        <span><?php _e('First 5 easy challenges from category 2', 'ctf-challenges'); ?></span>
                    </div>
                    <div class="ctf-code-example">
                        <code>[ctf_challenges category_id="3" show_category_header="false"]</code>
                        <span><?php _e('Challenges without category header', 'ctf-challenges'); ?></span>
                    </div>
                    <div class="ctf-code-example">
                        <code>[ctf_challenges category_id="1" title="Web Security Challenges" title_size="h1" title_align="left"]</code>
                        <span><?php _e('Custom title with left alignment', 'ctf-challenges'); ?></span>
                    </div>
                    <div class="ctf-code-example">
                        <code>[ctf_challenges category_id="2" title="Cryptography Challenges" show_category_header="false"]</code>
                        <span><?php _e('Custom title without category header', 'ctf-challenges'); ?></span>
                    </div>
                </div>
            </div>
            
            <div class="ctf-doc-card">
                <h3>[ctf_leaderboard]</h3>
                <p><?php _e('Display top users ranked by points and completions.', 'ctf-challenges'); ?></p>
                
                <h4><?php _e('Parameters:', 'ctf-challenges'); ?></h4>
                <table class="ctf-doc-table">
                    <thead>
                        <tr>
                            <th><?php _e('Parameter', 'ctf-challenges'); ?></th>
                            <th><?php _e('Default', 'ctf-challenges'); ?></th>
                            <th><?php _e('Description', 'ctf-challenges'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><code>limit</code></td>
                            <td>10</td>
                            <td><?php _e('Number of top users to show', 'ctf-challenges'); ?></td>
                        </tr>
                    </tbody>
                </table>
                
                <h4><?php _e('Examples:', 'ctf-challenges'); ?></h4>
                <div class="ctf-code-examples">
                    <div class="ctf-code-example">
                        <code>[ctf_leaderboard]</code>
                        <span><?php _e('Top 10 users', 'ctf-challenges'); ?></span>
                    </div>
                    <div class="ctf-code-example">
                        <code>[ctf_leaderboard limit="25"]</code>
                        <span><?php _e('Top 25 users', 'ctf-challenges'); ?></span>
                    </div>
                </div>
            </div>
            
            <div class="ctf-doc-card">
                <h3>[ctf_user_stats]</h3>
                <p><?php _e('Display current user\'s progress and statistics.', 'ctf-challenges'); ?></p>
                
                <p><?php _e('This shortcode has no parameters and shows:', 'ctf-challenges'); ?></p>
                <ul>
                    <li><?php _e('Total XP/Points earned', 'ctf-challenges'); ?></li>
                    <li><?php _e('Challenges completed', 'ctf-challenges'); ?></li>
                    <li><?php _e('Completion percentage', 'ctf-challenges'); ?></li>
                    <li><?php _e('Recent completions', 'ctf-challenges'); ?></li>
                </ul>
                
                <div class="ctf-code-example">
                    <code>[ctf_user_stats]</code>
                    <span><?php _e('User progress dashboard', 'ctf-challenges'); ?></span>
                </div>
            </div>
        </div>
        
        <!-- Challenge Creation -->
        <div id="challenge-creation" class="ctf-doc-section">
            <h2><?php _e('Challenge Creation Guide', 'ctf-challenges'); ?></h2>
            
            <div class="ctf-doc-card">
                <h3><?php _e('Writing Good Challenges', 'ctf-challenges'); ?></h3>
                
                <h4><?php _e('Challenge Structure:', 'ctf-challenges'); ?></h4>
                <ol>
                    <li><strong><?php _e('Title:', 'ctf-challenges'); ?></strong> <?php _e('Clear, descriptive name', 'ctf-challenges'); ?></li>
                    <li><strong><?php _e('Story/Context:', 'ctf-challenges'); ?></strong> <?php _e('Set the scene', 'ctf-challenges'); ?></li>
                    <li><strong><?php _e('Instructions:', 'ctf-challenges'); ?></strong> <?php _e('What to do', 'ctf-challenges'); ?></li>
                    <li><strong><?php _e('Resources:', 'ctf-challenges'); ?></strong> <?php _e('Files, links, hints', 'ctf-challenges'); ?></li>
                </ol>
                
                <h4><?php _e('Best Practices:', 'ctf-challenges'); ?></h4>
                <ul>
                    <li><?php _e('Start with easier challenges to onboard new users', 'ctf-challenges'); ?></li>
                    <li><?php _e('Provide clear instructions and context', 'ctf-challenges'); ?></li>
                    <li><?php _e('Test challenges thoroughly before publishing', 'ctf-challenges'); ?></li>
                    <li><?php _e('Use consistent flag formats (e.g., CTF{...})', 'ctf-challenges'); ?></li>
                    <li><?php _e('Include relevant files and resources', 'ctf-challenges'); ?></li>
                </ul>
            </div>
            
            <div class="ctf-doc-card">
                <h3><?php _e('Flag Formats', 'ctf-challenges'); ?></h3>
                
                <p><?php _e('The plugin supports flexible flag validation:', 'ctf-challenges'); ?></p>
                
                <h4><?php _e('Supported Formats:', 'ctf-challenges'); ?></h4>
                <ul>
                    <li><code>CTF{flag_content}</code> - <?php _e('Standard CTF format', 'ctf-challenges'); ?></li>
                    <li><code>FLAG{flag_content}</code> - <?php _e('Alternative format', 'ctf-challenges'); ?></li>
                    <li><code>flag_content</code> - <?php _e('Plain text (without wrapper)', 'ctf-challenges'); ?></li>
                </ul>
                
                <h4><?php _e('Case Sensitivity:', 'ctf-challenges'); ?></h4>
                <p><?php _e('By default, flag validation is case-insensitive. Users can submit flags in any case and they will be accepted if correct.', 'ctf-challenges'); ?></p>
                
                <div class="ctf-example">
                    <h4><?php _e('Example Flag Variations (all accepted):', 'ctf-challenges'); ?></h4>
                    <ul>
                        <li><code>CTF{hello_world}</code></li>
                        <li><code>ctf{hello_world}</code></li>
                        <li><code>CTF{HELLO_WORLD}</code></li>
                        <li><code>hello_world</code></li>
                    </ul>
                </div>
            </div>
            
            <div class="ctf-doc-card">
                <h3><?php _e('Category Page URLs', 'ctf-challenges'); ?></h3>
                
                <p><?php _e('You can now set custom page URLs for each category to create dedicated challenge pages.', 'ctf-challenges'); ?></p>
                
                <h4><?php _e('How it works:', 'ctf-challenges'); ?></h4>
                <ol>
                    <li><?php _e('Set a page URL in the category settings (e.g., https://yoursite.com/challenges)', 'ctf-challenges'); ?></li>
                    <li><?php _e('Use the challenges shortcode on that page: [ctf_challenges]', 'ctf-challenges'); ?></li>
                    <li><?php _e('Category links will automatically redirect to your custom page with #category_id filter', 'ctf-challenges'); ?></li>
                </ol>
                
                <h4><?php _e('Example Setup:', 'ctf-challenges'); ?></h4>
                <div class="ctf-example">
                    <p><strong><?php _e('Step 1:', 'ctf-challenges'); ?></strong> <?php _e('Create a page called "Challenges" with URL: yoursite.com/challenges', 'ctf-challenges'); ?></p>
                    <p><strong><?php _e('Step 2:', 'ctf-challenges'); ?></strong> <?php _e('Add shortcode to the page: [ctf_challenges]', 'ctf-challenges'); ?></p>
                    <p><strong><?php _e('Step 3:', 'ctf-challenges'); ?></strong> <?php _e('Set category page URL to: https://yoursite.com/challenges', 'ctf-challenges'); ?></p>
                    <p><strong><?php _e('Result:', 'ctf-challenges'); ?></strong> <?php _e('Category links will go to: https://yoursite.com/challenges#category_1', 'ctf-challenges'); ?></p>
                </div>
                
                <h4><?php _e('Benefits:', 'ctf-challenges'); ?></h4>
                <ul>
                    <li><?php _e('Better SEO with dedicated challenge pages', 'ctf-challenges'); ?></li>
                    <li><?php _e('Custom styling and layout for challenge pages', 'ctf-challenges'); ?></li>
                    <li><?php _e('Automatic filtering by category ID', 'ctf-challenges'); ?></li>
                    <li><?php _e('Improved user experience with direct navigation', 'ctf-challenges'); ?></li>
                </ul>
            </div>
            
            <div class="ctf-doc-card">
                <h3><?php _e('File Management', 'ctf-challenges'); ?></h3>
                
                <h4><?php _e('Supported File Types:', 'ctf-challenges'); ?></h4>
                <ul>
                    <li><strong><?php _e('Documents:', 'ctf-challenges'); ?></strong> TXT, PDF, DOC, DOCX</li>
                    <li><strong><?php _e('Archives:', 'ctf-challenges'); ?></strong> ZIP</li>
                    <li><strong><?php _e('Images:', 'ctf-challenges'); ?></strong> PNG, JPG, JPEG, GIF</li>
                    <li><strong><?php _e('Data:', 'ctf-challenges'); ?></strong> CSV, JSON</li>
                </ul>
                
                <h4><?php _e('File Upload Tips:', 'ctf-challenges'); ?></h4>
                <ul>
                    <li><?php _e('Keep file sizes reasonable (default max: 10MB)', 'ctf-challenges'); ?></li>
                    <li><?php _e('Use descriptive filenames', 'ctf-challenges'); ?></li>
                    <li><?php _e('ZIP multiple related files together', 'ctf-challenges'); ?></li>
                    <li><?php _e('Test file downloads after uploading', 'ctf-challenges'); ?></li>
                </ul>
            </div>
            
            <div class="ctf-doc-card">
                <h3><?php _e('Difficulty Levels', 'ctf-challenges'); ?></h3>
                
                <table class="ctf-doc-table">
                    <thead>
                        <tr>
                            <th><?php _e('Level', 'ctf-challenges'); ?></th>
                            <th><?php _e('Suggested Points', 'ctf-challenges'); ?></th>
                            <th><?php _e('Description', 'ctf-challenges'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Easy</strong></td>
                            <td>50-150 XP</td>
                            <td><?php _e('Beginner-friendly, basic concepts', 'ctf-challenges'); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Medium</strong></td>
                            <td>150-300 XP</td>
                            <td><?php _e('Intermediate skills required', 'ctf-challenges'); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Hard</strong></td>
                            <td>300-500 XP</td>
                            <td><?php _e('Advanced techniques needed', 'ctf-challenges'); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Expert</strong></td>
                            <td>500+ XP</td>
                            <td><?php _e('Expert level, complex multi-step', 'ctf-challenges'); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Customization -->
        <div id="customization" class="ctf-doc-section">
            <h2><?php _e('Customization Guide', 'ctf-challenges'); ?></h2>
            
            <div class="ctf-doc-card">
                <h3><?php _e('CSS Customization', 'ctf-challenges'); ?></h3>
                
                <p><?php _e('You can customize the appearance by adding CSS to your theme or using WordPress Customizer.', 'ctf-challenges'); ?></p>
                
                <h4><?php _e('Key CSS Classes:', 'ctf-challenges'); ?></h4>
                <ul>
                    <li><code>.ctf-categories-grid</code> - <?php _e('Category grid container', 'ctf-challenges'); ?></li>
                    <li><code>.ctf-category-card</code> - <?php _e('Individual category card', 'ctf-challenges'); ?></li>
                    <li><code>.ctf-challenges-grid</code> - <?php _e('Challenge grid container', 'ctf-challenges'); ?></li>
                    <li><code>.ctf-challenge-card</code> - <?php _e('Individual challenge card', 'ctf-challenges'); ?></li>
                    <li><code>.ctf-difficulty-easy</code> - <?php _e('Easy difficulty styling', 'ctf-challenges'); ?></li>
                    <li><code>.ctf-difficulty-medium</code> - <?php _e('Medium difficulty styling', 'ctf-challenges'); ?></li>
                    <li><code>.ctf-difficulty-hard</code> - <?php _e('Hard difficulty styling', 'ctf-challenges'); ?></li>
                    <li><code>.ctf-difficulty-expert</code> - <?php _e('Expert difficulty styling', 'ctf-challenges'); ?></li>
                </ul>
                
                <div class="ctf-code-example">
                    <h4><?php _e('Example: Custom Category Card Colors', 'ctf-challenges'); ?></h4>
                    <pre><code>/* Custom category card styling */
.ctf-category-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
}

.ctf-category-card:hover {
    transform: translateY(-5px) scale(1.02);
}</code></pre>
                </div>
            </div>
            
            <div class="ctf-doc-card">
                <h3><?php _e('WordPress Hooks', 'ctf-challenges'); ?></h3>
                
                <p><?php _e('Developers can use these hooks to extend functionality:', 'ctf-challenges'); ?></p>
                
                <h4><?php _e('Action Hooks:', 'ctf-challenges'); ?></h4>
                <ul>
                    <li><code>ctf_challenge_completed</code> - <?php _e('Fired when a challenge is completed', 'ctf-challenges'); ?></li>
                    <li><code>ctf_before_flag_check</code> - <?php _e('Before flag validation', 'ctf-challenges'); ?></li>
                    <li><code>ctf_after_flag_check</code> - <?php _e('After flag validation', 'ctf-challenges'); ?></li>
                </ul>
                
                <h4><?php _e('Filter Hooks:', 'ctf-challenges'); ?></h4>
                <ul>
                    <li><code>ctf_flag_validation_result</code> - <?php _e('Modify flag validation result', 'ctf-challenges'); ?></li>
                    <li><code>ctf_challenge_points</code> - <?php _e('Modify points awarded', 'ctf-challenges'); ?></li>
                    <li><code>ctf_leaderboard_query</code> - <?php _e('Modify leaderboard query', 'ctf-challenges'); ?></li>
                </ul>
                
                <div class="ctf-code-example">
                    <h4><?php _e('Example: Custom Points Calculation', 'ctf-challenges'); ?></h4>
                    <pre><code>// Award bonus points for first completion
function custom_ctf_points($points, $challenge_id, $user_id) {
    global $wpdb;
    $table = $wpdb->prefix . 'ctf_user_progress';
    
    // Check if this is the first completion
    $count = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM $table WHERE challenge_id = %d",
        $challenge_id
    ));
    
    if ($count == 0) {
        $points += 50; // First blood bonus
    }
    
    return $points;
}
add_filter('ctf_challenge_points', 'custom_ctf_points', 10, 3);</code></pre>
                </div>
            </div>
            
            <div class="ctf-doc-card">
                <h3><?php _e('Theme Integration', 'ctf-challenges'); ?></h3>
                
                <p><?php _e('The plugin is designed to work with any WordPress theme, but you can enhance integration:', 'ctf-challenges'); ?></p>
                
                <h4><?php _e('Creating a CTF Page Template:', 'ctf-challenges'); ?></h4>
                <ol>
                    <li><?php _e('Create a new page template in your theme', 'ctf-challenges'); ?></li>
                    <li><?php _e('Add the CTF shortcodes', 'ctf-challenges'); ?></li>
                    <li><?php _e('Apply custom styling', 'ctf-challenges'); ?></li>
                </ol>
                
                <div class="ctf-code-example">
                    <h4><?php _e('Example: page-ctf.php Template', 'ctf-challenges'); ?></h4>
                    <pre><code><?php echo htmlspecialchars('<?php
/* Template Name: CTF Challenges */

get_header(); ?>

<div class="ctf-page-container">
    <div class="ctf-hero-section">
        <h1>Capture The Flag Challenges</h1>
        <p>Test your cybersecurity skills!</p>
    </div>
    
    <div class="ctf-categories-section">
        <?php echo do_shortcode("[ctf_categories display=\"cards\"]"); ?>
    </div>
    
    <div class="ctf-leaderboard-section">
        <h2>Top Hackers</h2>
        <?php echo do_shortcode("[ctf_leaderboard limit=\"10\"]"); ?>
    </div>
</div>

<?php get_footer();'); ?></code></pre>
                </div>
            </div>
        </div>
        
        <!-- Troubleshooting -->
        <div id="troubleshooting" class="ctf-doc-section">
            <h2><?php _e('Troubleshooting', 'ctf-challenges'); ?></h2>
            
            <div class="ctf-doc-card">
                <h3><?php _e('Common Issues', 'ctf-challenges'); ?></h3>
                
                <div class="ctf-troubleshoot-item">
                    <h4><?php _e('Shortcodes not displaying correctly', 'ctf-challenges'); ?></h4>
                    <p><strong><?php _e('Symptoms:', 'ctf-challenges'); ?></strong> <?php _e('Shortcode text appears instead of content', 'ctf-challenges'); ?></p>
                    <p><strong><?php _e('Solutions:', 'ctf-challenges'); ?></strong></p>
                    <ul>
                        <li><?php _e('Ensure the plugin is activated', 'ctf-challenges'); ?></li>
                        <li><?php _e('Check for typos in shortcode names', 'ctf-challenges'); ?></li>
                        <li><?php _e('Verify category names match exactly', 'ctf-challenges'); ?></li>
                    </ul>
                </div>
                
                <div class="ctf-troubleshoot-item">
                    <h4><?php _e('File uploads not working', 'ctf-challenges'); ?></h4>
                    <p><strong><?php _e('Symptoms:', 'ctf-challenges'); ?></strong> <?php _e('Error messages during file upload', 'ctf-challenges'); ?></p>
                    <p><strong><?php _e('Solutions:', 'ctf-challenges'); ?></strong></p>
                    <ul>
                        <li><?php _e('Check file size limits in WordPress and server', 'ctf-challenges'); ?></li>
                        <li><?php _e('Verify file permissions on uploads directory', 'ctf-challenges'); ?></li>
                        <li><?php _e('Ensure file type is in allowed list', 'ctf-challenges'); ?></li>
                    </ul>
                </div>
                
                <div class="ctf-troubleshoot-item">
                    <h4><?php _e('Flag submissions not working', 'ctf-challenges'); ?></h4>
                    <p><strong><?php _e('Symptoms:', 'ctf-challenges'); ?></strong> <?php _e('AJAX errors or no response', 'ctf-challenges'); ?></p>
                    <p><strong><?php _e('Solutions:', 'ctf-challenges'); ?></strong></p>
                    <ul>
                        <li><?php _e('Check browser console for JavaScript errors', 'ctf-challenges'); ?></li>
                        <li><?php _e('Ensure users are logged in', 'ctf-challenges'); ?></li>
                        <li><?php _e('Verify AJAX URLs and nonces', 'ctf-challenges'); ?></li>
                    </ul>
                </div>
                
                <div class="ctf-troubleshoot-item">
                    <h4><?php _e('Styling issues', 'ctf-challenges'); ?></h4>
                    <p><strong><?php _e('Symptoms:', 'ctf-challenges'); ?></strong> <?php _e('Layout broken or styles not applying', 'ctf-challenges'); ?></p>
                    <p><strong><?php _e('Solutions:', 'ctf-challenges'); ?></strong></p>
                    <ul>
                        <li><?php _e('Check for theme CSS conflicts', 'ctf-challenges'); ?></li>
                        <li><?php _e('Clear any caching plugins', 'ctf-challenges'); ?></li>
                        <li><?php _e('Add custom CSS to fix conflicts', 'ctf-challenges'); ?></li>
                    </ul>
                </div>
            </div>
            
            <div class="ctf-doc-card">
                <h3><?php _e('Debug Information', 'ctf-challenges'); ?></h3>
                
                <p><?php _e('When reporting issues, please include this information:', 'ctf-challenges'); ?></p>
                
                <div class="ctf-debug-info">
                    <h4><?php _e('System Information:', 'ctf-challenges'); ?></h4>
                    <ul>
                        <li><strong><?php _e('Plugin Version:', 'ctf-challenges'); ?></strong> <?php echo CTF_CHALLENGES_VERSION; ?></li>
                        <li><strong><?php _e('WordPress Version:', 'ctf-challenges'); ?></strong> <?php echo get_bloginfo('version'); ?></li>
                        <li><strong><?php _e('PHP Version:', 'ctf-challenges'); ?></strong> <?php echo PHP_VERSION; ?></li>
                        <li><strong><?php _e('Theme:', 'ctf-challenges'); ?></strong> <?php echo wp_get_theme()->get('Name'); ?></li>
                    </ul>
                    
                    <h4><?php _e('Database Tables:', 'ctf-challenges'); ?></h4>
                    <?php
                    global $wpdb;
                    $tables = array(
                        $wpdb->prefix . 'ctf_categories',
                        $wpdb->prefix . 'ctf_challenges', 
                        $wpdb->prefix . 'ctf_user_progress',
                        $wpdb->prefix . 'ctf_challenge_files'
                    );
                    
                    foreach ($tables as $table) {
                        $exists = $wpdb->get_var("SHOW TABLES LIKE '$table'") == $table;
                        echo '<p><strong>' . $table . ':</strong> ' . ($exists ? '✅ Exists' : '❌ Missing') . '</p>';
                    }
                    ?>
                </div>
            </div>
        </div>
        
        <!-- Developer API -->
        <div id="api" class="ctf-doc-section">
            <h2><?php _e('Developer API Reference', 'ctf-challenges'); ?></h2>
            
            <div class="ctf-doc-card">
                <h3><?php _e('Database Functions', 'ctf-challenges'); ?></h3>
                
                <h4>CTF_Database::get_categories()</h4>
                <p><?php _e('Get all challenge categories.', 'ctf-challenges'); ?></p>
                <div class="ctf-code-example">
                    <pre><code>$categories = CTF_Database::get_categories();
foreach ($categories as $category) {
    echo $category->name;
}</code></pre>
                </div>
                
                <h4>CTF_Database::get_challenges_by_category($category_id)</h4>
                <p><?php _e('Get all challenges in a specific category.', 'ctf-challenges'); ?></p>
                <div class="ctf-code-example">
                    <pre><code>$challenges = CTF_Database::get_challenges_by_category(1);
foreach ($challenges as $challenge) {
    echo $challenge->title;
}</code></pre>
                </div>
                
                <h4>CTF_Database::is_challenge_completed($user_id, $challenge_id)</h4>
                <p><?php _e('Check if a user has completed a specific challenge.', 'ctf-challenges'); ?></p>
                <div class="ctf-code-example">
                    <pre><code>$completed = CTF_Database::is_challenge_completed(1, 5);
if ($completed) {
    echo "Challenge completed!";
}</code></pre>
                </div>
                
                <h4>CTF_Database::get_user_total_score($user_id)</h4>
                <p><?php _e('Get total score for a user.', 'ctf-challenges'); ?></p>
                <div class="ctf-code-example">
                    <pre><code>$score = CTF_Database::get_user_total_score(1);
echo "Total score: " . $score;</code></pre>
                </div>
            </div>
            
            <div class="ctf-doc-card">
                <h3><?php _e('Custom Hooks Usage', 'ctf-challenges'); ?></h3>
                
                <h4><?php _e('Challenge Completion Hook', 'ctf-challenges'); ?></h4>
                <div class="ctf-code-example">
                    <pre><code>// Send email when challenge is completed
function notify_on_completion($user_id, $challenge_id, $points) {
    $user = get_user_by('id', $user_id);
    $challenge = CTF_Database::get_challenge($challenge_id);
    
    wp_mail(
        get_option('admin_email'),
        'Challenge Completed',
        $user->display_name . ' completed ' . $challenge->title
    );
}
add_action('ctf_challenge_completed', 'notify_on_completion', 10, 3);</code></pre>
                </div>
                
                <h4><?php _e('Custom Flag Validation', 'ctf-challenges'); ?></h4>
                <div class="ctf-code-example">
                    <pre><code>// Add custom flag validation logic
function custom_flag_validation($is_valid, $submitted, $correct, $challenge_id) {
    // Example: Accept alternative flags for specific challenges
    if ($challenge_id == 10) {
        $alternatives = ['alternative_flag', 'another_flag'];
        if (in_array($submitted, $alternatives)) {
            return true;
        }
    }
    return $is_valid;
}
add_filter('ctf_flag_validation_result', 'custom_flag_validation', 10, 4);</code></pre>
                </div>
            </div>
            
            <div class="ctf-doc-card">
                <h3><?php _e('REST API Endpoints', 'ctf-challenges'); ?></h3>
                
                <p><?php _e('The plugin provides REST API endpoints for external integrations:', 'ctf-challenges'); ?></p>
                
                <h4>GET /wp-json/ctf/v1/categories</h4>
                <p><?php _e('Get all categories with challenge counts.', 'ctf-challenges'); ?></p>
                
                <h4>GET /wp-json/ctf/v1/challenges/{category_id}</h4>
                <p><?php _e('Get challenges for a specific category.', 'ctf-challenges'); ?></p>
                
                <h4>GET /wp-json/ctf/v1/leaderboard</h4>
                <p><?php _e('Get leaderboard data.', 'ctf-challenges'); ?></p>
                
                <h4>POST /wp-json/ctf/v1/submit</h4>
                <p><?php _e('Submit a flag (requires authentication).', 'ctf-challenges'); ?></p>
                
                <div class="ctf-code-example">
                    <h4><?php _e('Example: Get Categories via API', 'ctf-challenges'); ?></h4>
                    <pre><code>fetch('/wp-json/ctf/v1/categories')
    .then(response => response.json())
    .then(data => console.log(data));</code></pre>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    // Tab navigation
    $('.ctf-doc-tabs a').on('click', function(e) {
        e.preventDefault();
        
        var targetId = $(this).attr('href');
        
        // Update active tab
        $('.ctf-doc-tabs a').removeClass('active');
        $(this).addClass('active');
        
        // Show target section
        $('.ctf-doc-section').removeClass('active');
        $(targetId).addClass('active');
        
        // Scroll to top of content
        $('.ctf-doc-content').scrollTop(0);
    });
    
    // Copy code examples
    $('.ctf-code-example code').on('click', function() {
        var text = $(this).text();
        navigator.clipboard.writeText(text).then(function() {
            // Visual feedback
            var originalBg = $(this).css('background-color');
            $(this).css('background-color', '#28a745').fadeOut(100).fadeIn(100, function() {
                setTimeout(function() {
                    $(this).css('background-color', originalBg);
                }.bind(this), 1000);
            });
        });
    });
});
</script>

<style>
.ctf-doc-navigation {
    background: white;
    padding: 0;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin: 20px 0;
    overflow: hidden;
}

.ctf-doc-tabs {
    display: flex;
    margin: 0;
    padding: 0;
    list-style: none;
    flex-wrap: wrap;
}

.ctf-doc-tabs li {
    margin: 0;
}

.ctf-doc-tabs a {
    display: block;
    padding: 15px 20px;
    text-decoration: none;
    color: #666;
    border-right: 1px solid #eee;
    transition: all 0.3s ease;
    font-weight: 500;
}

.ctf-doc-tabs a:hover,
.ctf-doc-tabs a.active {
    background: #00d4ff;
    color: white;
}

.ctf-doc-tabs li:last-child a {
    border-right: none;
}

.ctf-doc-content {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    overflow: hidden;
}

.ctf-doc-section {
    display: none;
    padding: 30px;
}

.ctf-doc-section.active {
    display: block;
}

.ctf-doc-section h2 {
    margin: 0 0 25px;
    color: #333;
    border-bottom: 3px solid #00d4ff;
    padding-bottom: 10px;
}

.ctf-doc-card {
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 25px;
    margin-bottom: 25px;
    border-left: 4px solid #00d4ff;
}

.ctf-doc-card h3 {
    margin: 0 0 15px;
    color: #333;
}

.ctf-doc-card h4 {
    margin: 20px 0 10px;
    color: #444;
}

.ctf-doc-table {
    width: 100%;
    border-collapse: collapse;
    margin: 15px 0;
    background: white;
    border-radius: 6px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.ctf-doc-table th,
.ctf-doc-table td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

.ctf-doc-table th {
    background: #00d4ff;
    color: white;
    font-weight: 600;
}

.ctf-doc-table code {
    background: #1a1a2e;
    color: #00d4ff;
    padding: 2px 6px;
    border-radius: 3px;
    font-size: 12px;
}

.ctf-code-example {
    background: #1a1a2e;
    color: #f8f9fa;
    padding: 20px;
    border-radius: 6px;
    margin: 15px 0;
    position: relative;
}

.ctf-code-example h4 {
    color: #00d4ff;
    margin: 0 0 15px;
}

.ctf-code-example code {
    background: transparent;
    color: #00d4ff;
    padding: 0;
    font-family: 'Courier New', monospace;
    font-size: 14px;
    cursor: pointer;
}

.ctf-code-example pre {
    margin: 0;
    white-space: pre-wrap;
    word-wrap: break-word;
}

.ctf-code-example span {
    color: #888;
    font-size: 12px;
    font-style: italic;
}

.ctf-code-examples {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.ctf-code-examples .ctf-code-example {
    padding: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.ctf-example {
    background: #e8f5e8;
    border-left: 4px solid #28a745;
    padding: 15px;
    margin: 15px 0;
}

.ctf-example h4 {
    color: #155724;
    margin-top: 0;
}

.ctf-troubleshoot-item {
    background: white;
    border: 1px solid #dee2e6;
    border-radius: 6px;
    padding: 20px;
    margin-bottom: 20px;
}

.ctf-troubleshoot-item h4 {
    color: #dc3545;
    margin-top: 0;
}

.ctf-debug-info {
    background: white;
    padding: 20px;
    border-radius: 6px;
    border: 1px solid #dee2e6;
}

@media (max-width: 768px) {
    .ctf-doc-tabs {
        flex-direction: column;
    }
    
    .ctf-doc-tabs a {
        border-right: none;
        border-bottom: 1px solid #eee;
    }
    
    .ctf-doc-tabs li:last-child a {
        border-bottom: none;
    }
    
    .ctf-code-examples .ctf-code-example {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
}
</style>

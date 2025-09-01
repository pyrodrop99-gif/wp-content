# CTF Challenges Pro - Shortcode Examples

This document provides examples of how to use the CTF Challenges Pro shortcodes in your WordPress pages and posts.

## 1. Categories Shortcode - `[ctf_categories]`

Display challenge categories with interactive cards.

### Basic Usage
```
[ctf_categories]
```

### With Parameters
```
[ctf_categories display="cards" layout="horizontal" title="CTF Categories" card_size="medium"]
```

**Parameters:**
- `display`: Display style ("cards", "list", "grid", default: "cards")
- `layout`: Layout orientation ("horizontal", "vertical", "grid", default: "horizontal")
- `title`: Custom title text (default: "CTF Categories")
- `title_size`: HTML tag for title ("h1", "h2", "h3", "h4", "h5", "h6", default: "h2")
- `title_align`: Title alignment ("left", "center", "right", default: "center")
- `card_size`: Card size ("small", "medium", "large", default: "medium")
- `show_progress`: Show user progress bars ("true", "false", default: "true")
- `show_stats`: Show challenge counts ("true", "false", default: "true")
- `border_style`: Border style ("solid", "dashed", "dotted", "none", default: "solid")
- `border_color`: Border color (any CSS color, default: "#00d4ff")

## 2. Challenges Shortcode - `[ctf_challenges]`

Display challenges with interactive cards, file downloads, and flag submission.

### Basic Usage
```
[ctf_challenges]
```

### Filter by Category
```
[ctf_challenges category="web-security"]
[ctf_challenges category_id="1"]
```

### Filter by Difficulty
```
[ctf_challenges difficulty="easy"]
[ctf_challenges difficulty="medium" limit="5"]
```

### Custom Title and Styling
```
[ctf_challenges category_id="1" title="Web Security Challenges" title_size="h1" title_align="left"]
[ctf_challenges category_id="2" title="Cryptography Challenges" show_category_header="false"]
```

### Combined Filters
```
[ctf_challenges category="cryptography" difficulty="hard" limit="10"]
```

**Parameters:**
- `category`: Filter by category name or ID
- `category_id`: Filter by category ID (preferred method)
- `difficulty`: Filter by difficulty (beginner, easy, medium, hard, expert)
- `limit`: Maximum challenges to show (default: -1 for all)
- `show_category_header`: Show category header ("true", "false", default: "true")
- `title`: Custom title text to display above challenges
- `title_size`: HTML tag for title ("h1", "h2", "h3", "h4", "h5", "h6", default: "h2")
- `title_align`: Title alignment ("left", "center", "right", default: "center")

## 3. Leaderboard Shortcode - `[ctf_leaderboard]`

Display top performers with points and rankings.

### Basic Usage
```
[ctf_leaderboard]
```

### Customized Leaderboard
```
[ctf_leaderboard limit="5" show_current_user="true" title="Top 5 Champions"]
```

**Parameters:**
- `limit`: Number of users to show (default: 10)
- `show_current_user`: Show current user's position if outside top list (default: true)
- `title`: Custom title for the leaderboard (default: "لوحة الصدارة - Leaderboard")

## 4. User Stats Shortcode - `[ctf_user_stats]`

Display user statistics including progress, achievements, and category breakdown.

### Basic Usage (Current User)
```
[ctf_user_stats]
```

### Specific User Stats
```
[ctf_user_stats user_id="123"]
```

### Customized Stats
```
[ctf_user_stats show_progress="true" show_recent="true" recent_limit="3"]
```

**Parameters:**
- `user_id`: Specific user ID (default: current logged-in user)
- `show_progress`: Show category-wise progress (default: true)
- `show_recent`: Show recent achievements (default: true)
- `recent_limit`: Number of recent achievements to show (default: 5)

## Complete Page Examples

### 1. CTF Main Page
```html
<h1>🏆 Cyber Security Challenges</h1>

<!-- Quick Stats -->
[ctf_user_stats]

<!-- Browse Categories -->
[ctf_categories display="grid" layout="grid" title="Choose Your Challenge Category" title_size="h2" card_size="large" border_style="dashed" border_color="#ff6b6b"]

<!-- Top Performers -->
<h2>👑 Hall of Fame</h2>
[ctf_leaderboard limit="10"]
```

### 2. Category-Specific Page
```html
<h1>🌐 Web Security Challenges</h1>
<p>Test your skills in web application security and protection.</p>

[ctf_challenges category_id="1" title="Web Security Challenges" title_size="h2" title_align="center"]

<h2>🏅 Web Security Leaders</h2>
[ctf_leaderboard limit="5" title="Web Security Champions"]
```

### 3. User Profile Page
```html
<h1>📊 My CTF Progress</h1>

<!-- Detailed User Stats -->
[ctf_user_stats show_progress="true" show_recent="true" recent_limit="10"]

<!-- Easy Challenges -->
<h2>🎯 Recommended for You</h2>
[ctf_challenges difficulty="easy" limit="5"]
```

### 4. Challenge Archive
```html
<h1>📚 All Challenges</h1>

<!-- Filter Tabs (you can create multiple shortcodes) -->
<div class="challenge-filters">
    <h3>By Difficulty</h3>
    <ul>
        <li><a href="#beginner">Beginner</a></li>
        <li><a href="#easy">Easy</a></li>
        <li><a href="#medium">Medium</a></li>
        <li><a href="#hard">Hard</a></li>
        <li><a href="#expert">Expert</a></li>
    </ul>
</div>

<!-- Beginner Challenges -->
<div id="beginner">
    <h3>🌱 Beginner Level</h3>
    [ctf_challenges difficulty="beginner"]
</div>

<!-- Easy Challenges -->
<div id="easy">
    <h3>😊 Easy Level</h3>
    [ctf_challenges difficulty="easy"]
</div>

<!-- And so on... -->
```

## Styling Integration

The shortcodes automatically integrate with your theme's cybersec aesthetic:
- Dark theme with cyan/red accents
- CSS variables support: `--primary-color`, `--secondary-color`, `--accent-color`
- Animated progress bars and user statistics
- Interactive hover effects
- Arabic/English mixed interface support

## Features Included

✅ **Interactive Challenge Cards**
- Difficulty indicators with color coding
- File download functionality
- Real-time flag validation
- Success animations and celebrations

✅ **Animated Progress Bars**
- Category-wise completion tracking
- Visual progress indicators
- Smooth animations

✅ **Leaderboard with Rankings**
- Top performer showcase
- Current user position highlighting
- Real-time rank calculations

✅ **Comprehensive User Statistics**
- Total points and challenges completed
- Category breakdown
- Recent achievements timeline
- Progress visualization

✅ **File Downloads**
- Secure file attachment system
- Multiple file type support
- Download tracking

✅ **AJAX Flag Submission**
- Real-time flag validation
- Success/error feedback
- Points calculation
- Challenge completion tracking

## WordPress Integration

All shortcodes work seamlessly with:
- WordPress Block Editor (Gutenberg)
- Classic Editor
- Page builders (Elementor, Divi, etc.)
- Custom templates and themes
- Widget areas

Simply paste the shortcode into any content area where you want the functionality to appear.

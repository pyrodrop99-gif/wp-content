# Advanced Menu Pro

Universal WordPress menu enhancement plugin that adds FontAwesome icon support, custom CSS editor, and advanced menu management to any WordPress theme.

## Features

- **FontAwesome Icon Support**: Add icons to any menu item
- **Custom CSS Editor**: Style individual menu items or entire menus
- **Universal Compatibility**: Works with any WordPress theme
- **Menu Item IDs**: Display menu item IDs for easy targeting
- **Auto Icons**: Automatic icon assignment based on menu item text
- **Standalone Admin Interface**: Complete menu management system
- **Shortcode Support**: Use menus anywhere with shortcodes

## Installation

1. Upload the plugin folder to `/wp-content/plugins/`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to 'Advanced Menu' in your admin sidebar

## Usage

### In Theme Templates

```php
// Enhanced menu function
advanced_wp_nav_menu(array(
    'theme_location' => 'primary',
    'menu_class' => 'your-menu-class',
    'container' => false
));

// Or use custom walker
wp_nav_menu(array(
    'theme_location' => 'primary',
    'walker' => new Advanced_Menu_Walker(),
    'menu_class' => 'your-menu-class'
));
```

### Using Shortcodes

```
[advanced_menu theme_location="primary" menu_class="custom-menu"]
[advanced_menu menu="main-menu"]
```

### Adding Icons

1. Go to **Appearance → Menus** or **Advanced Menu → Menu Manager**
2. Expand any menu item
3. Add FontAwesome class in the "FontAwesome Icon" field (e.g., `fas fa-home`)
4. Save the menu

### Custom CSS

1. Go to **Advanced Menu → CSS Editor**
2. Use the displayed menu item IDs to target specific items
3. Add your custom CSS
4. Save changes

## Admin Interface

The plugin adds a new **Advanced Menu** section in your WordPress admin with:

- **Menu Manager**: Enhanced menu creation and editing
- **CSS Editor**: Global CSS editor with menu item ID reference
- **Settings**: Plugin configuration options

## Menu Item Targeting

Each menu item gets unique identifiers:

- **ID Selector**: `#menu-item-123`
- **Class Selector**: `.menu-item-123`
- **Data Attribute**: `data-menu-item-id="123"`

## Auto Icons

The plugin can automatically assign icons based on common menu item text:

- Home/الرئيسية → 🏠
- About/حول → ℹ️
- Contact/اتصال → ✉️
- Blog/مدونة → 📰
- Services/خدمات → 🔧
- And many more...

## CSS Examples

```css
/* Style specific menu item */
#menu-item-123 {
    background: #ff0000;
    color: white;
    border-radius: 5px;
}

/* Style current page indicator */
.current-menu-item {
    background: #0073aa;
    color: white;
}

/* Icon hover effects */
.menu-item a:hover i {
    transform: scale(1.2) rotate(10deg);
}

/* Dropdown arrow for submenus */
.menu-item-has-children > a::after {
    content: "▼";
    margin-left: 8px;
}
```

## Compatibility

- **WordPress**: 5.0+
- **PHP**: 7.4+
- **Themes**: Any properly coded WordPress theme
- **FontAwesome**: 4.x, 5.x, 6.x

## Support

This plugin is designed to work with any properly coded WordPress theme. If your theme follows WordPress menu standards, it will work automatically.

## Changelog

### 1.0.0
- Initial release
- FontAwesome icon support
- Custom CSS editor
- Menu item ID display
- Auto icon assignment
- Shortcode support
- Universal theme compatibility

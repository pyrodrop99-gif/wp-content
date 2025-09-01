<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title('|', true, 'right'); ?><?php bloginfo('name'); ?></title>
    
    <!-- Meta Tags للأمان والأداء -->
    <meta name="description" content="منصة احترافية للأمن السيبراني - تعلم CTF، Digital Forensics، OSINT، PWN، Web Security، Cryptography، Blockchain">
    <meta name="keywords" content="أمن سيبراني, CTF, هاكر أخلاقي, تعليم, مسابقات, تحديات">
    <meta name="author" content="CyberSec Team">
    
    <!-- Open Graph للمشاركة على وسائل التواصل -->
    <meta property="og:title" content="منصة الأمن السيبراني الاحترافية">
    <meta property="og:description" content="تعلم وتطور مهاراتك في عالم الأمن السيبراني">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo home_url(); ?>">
    
    <!-- الخطوط -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <!-- الأيقونات -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <?php wp_head(); ?>
    
    <style>
        body {
            font-family: 'Cairo', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
    </style>
</head>
<body <?php body_class(); ?>>

<!-- طبقات الخلفية المتقدمة -->
<div class="ambient-light"></div>
<div class="geometric-overlay"></div>
<div class="digital-fog"></div>

<!-- الدوائر المضيئة -->
<div class="glowing-orbs">
    <div class="glowing-orb"></div>
    <div class="glowing-orb"></div>
    <div class="glowing-orb"></div>
</div>

<!-- الخطوط الضوئية -->
<div class="light-trails">
    <div class="light-trail"></div>
    <div class="light-trail"></div>
    <div class="light-trail"></div>
    <div class="light-trail"></div>
    <div class="light-trail"></div>
</div>

<header class="main-header">
    <div class="header-container">
        <!-- الشعار -->
        <div class="logo">
            <a href="<?php echo home_url(); ?>" style="text-decoration: none; color: inherit;">
                <i class="fas fa-shield-alt"></i>
                CyberSec Pro
            </a>
        </div>
        
        <!-- القائمة الرئيسية -->
        <nav class="main-navigation">
            <?php
            if (function_exists('advanced_wp_nav_menu')) {
                advanced_wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'menu_class' => 'nav-menu',
                    'container' => false,
                    'fallback_cb' => 'cybersec_fallback_menu'
                ));
            } else {
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'menu_class' => 'nav-menu',
                    'container' => false,
                    'fallback_cb' => 'cybersec_fallback_menu'
                ));
            }
            ?>
        </nav>
        
        <!-- زر القائمة للجوال -->
        <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">
            <i class="fas fa-bars"></i>
        </button>
    </div>
    
    <!-- القائمة المنسدلة للجوال -->
    <div class="mobile-menu" id="mobile-menu">
        <?php
        if (function_exists('advanced_wp_nav_menu')) {
            advanced_wp_nav_menu(array(
                'theme_location' => 'primary',
                'menu_class' => 'mobile-nav-menu',
                'container' => false,
                'fallback_cb' => 'cybersec_fallback_mobile_menu'
            ));
        } else {
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'menu_class' => 'mobile-nav-menu',
                'container' => false,
                'fallback_cb' => 'cybersec_fallback_mobile_menu'
            ));
        }
        ?>
    </div>
</header>

<style>
/* أنماط الرأس المحسنة */
.main-header {
    background: rgba(26, 26, 46, 0.95);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(0, 212, 255, 0.2);
    position: fixed;
    top: 0;
    width: 100%;
    z-index: 1000;
    transition: all 0.3s ease;
}

.header-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 1rem 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    font-size: 1.8rem;
    font-weight: bold;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.logo i {
    margin-right: 0.5rem;
    color: var(--primary-color);
}

.nav-menu {
    display: flex;
    list-style: none;
    gap: 1.5rem;
    margin: 0;
    padding: 0;
}

.nav-menu a {
    color: var(--light-text);
    text-decoration: none;
    padding: 0.7rem 1.2rem;
    border-radius: 8px;
    transition: all 0.3s ease;
    position: relative;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.nav-menu a:hover {
    background: rgba(0, 212, 255, 0.1);
    transform: translateY(-2px);
    color: var(--primary-color);
}

.nav-menu a::after {
    content: '';
    position: absolute;
    bottom: -5px;
    left: 50%;
    width: 0;
    height: 2px;
    background: var(--primary-color);
    transition: all 0.3s ease;
    transform: translateX(-50%);
}

.nav-menu a:hover::after {
    width: 80%;
}

/* زر القائمة للجوال */
.mobile-menu-toggle {
    display: none;
    background: none;
    border: none;
    color: var(--light-text);
    font-size: 1.5rem;
    cursor: pointer;
    padding: 0.5rem;
    border-radius: 5px;
    transition: all 0.3s ease;
}

.mobile-menu-toggle:hover {
    background: rgba(0, 212, 255, 0.1);
    color: var(--primary-color);
}

/* القائمة المنسدلة للجوال */
.mobile-menu {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    width: 100%;
    background: rgba(26, 26, 46, 0.98);
    backdrop-filter: blur(10px);
    border-top: 1px solid rgba(0, 212, 255, 0.2);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
}

.mobile-menu ul,
.mobile-nav-menu {
    list-style: none;
    margin: 0;
    padding: 1rem 0;
}

.mobile-menu li,
.mobile-nav-menu li {
    margin: 0;
}

.mobile-menu a,
.mobile-nav-menu a {
    display: flex;
    align-items: center;
    gap: 0.7rem;
    padding: 1rem 2rem;
    color: var(--light-text);
    text-decoration: none;
    transition: all 0.3s ease;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.mobile-menu a:hover,
.mobile-nav-menu a:hover {
    background: rgba(0, 212, 255, 0.1);
    color: var(--primary-color);
    padding-right: 2.5rem;
}

/* تصميم متجاوب */
@media (max-width: 768px) {
    .main-navigation {
        display: none;
    }
    
    .mobile-menu-toggle {
        display: block;
    }
    
    .mobile-menu.active {
        display: block;
        animation: slideDown 0.3s ease;
    }
    
    .header-container {
        padding: 1rem;
    }
    
    .logo {
        font-size: 1.5rem;
    }
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* تأثير التمرير على الرأس */
.main-header.scrolled {
    background: rgba(26, 26, 46, 0.98);
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
}
</style>

<script>
// وظائف JavaScript للرأس
function toggleMobileMenu() {
    const mobileMenu = document.getElementById('mobile-menu');
    mobileMenu.classList.toggle('active');
}

// إغلاق القائمة عند النقر خارجها
document.addEventListener('click', function(event) {
    const mobileMenu = document.getElementById('mobile-menu');
    const toggleButton = document.querySelector('.mobile-menu-toggle');
    
    if (!mobileMenu.contains(event.target) && !toggleButton.contains(event.target)) {
        mobileMenu.classList.remove('active');
    }
});

// تأثير التمرير على الرأس
window.addEventListener('scroll', function() {
    const header = document.querySelector('.main-header');
    if (window.scrollY > 50) {
        header.classList.add('scrolled');
    } else {
        header.classList.remove('scrolled');
    }
});

// إغلاق القائمة عند تغيير حجم الشاشة
window.addEventListener('resize', function() {
    if (window.innerWidth > 768) {
        document.getElementById('mobile-menu').classList.remove('active');
    }
});
</script>


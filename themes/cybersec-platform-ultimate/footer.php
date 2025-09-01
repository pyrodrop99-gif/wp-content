<footer class="main-footer">
    <div class="footer-container">
        <!-- معلومات الفريق -->
        <div class="footer-section">
            <h3><i class="fas fa-shield-alt"></i> CyberSec Pro</h3>
            <p>منصة احترافية لتعليم الأمن السيبراني وتطوير مهارات الهاكر الأخلاقي</p>
            <div class="social-links">
                <a href="#" title="تليجرام"><i class="fab fa-telegram"></i></a>
                <a href="#" title="تويتر"><i class="fab fa-twitter"></i></a>
                <a href="#" title="يوتيوب"><i class="fab fa-youtube"></i></a>
                <a href="#" title="جيت هاب"><i class="fab fa-github"></i></a>
            </div>
        </div>
        
        <!-- روابط سريعة -->
        <div class="footer-section">
            <h4>روابط سريعة</h4>
            <?php
            if (function_exists('advanced_wp_nav_menu')) {
                advanced_wp_nav_menu(array(
                    'theme_location' => 'footer',
                    'menu_class' => 'footer-links',
                    'container' => false,
                    'fallback_cb' => 'cybersec_fallback_footer_menu'
                ));
            } else {
                wp_nav_menu(array(
                    'theme_location' => 'footer',
                    'menu_class' => 'footer-links',
                    'container' => false,
                    'fallback_cb' => 'cybersec_fallback_footer_menu'
                ));
            }
            ?>
        </div>
        
        <!-- أقسام التعلم -->
        <div class="footer-section">
            <h4>أقسام التعلم</h4>
            <ul class="footer-links">
                <li><a href="<?php echo home_url('/digital-forensics'); ?>">Digital Forensics</a></li>
                <li><a href="<?php echo home_url('/osint'); ?>">OSINT</a></li>
                <li><a href="<?php echo home_url('/pwn'); ?>">PWN</a></li>
                <li><a href="<?php echo home_url('/web-security'); ?>">Web Security</a></li>
                <li><a href="<?php echo home_url('/cryptography'); ?>">Cryptography</a></li>
                <li><a href="<?php echo home_url('/blockchain'); ?>">Blockchain</a></li>
            </ul>
        </div>
        
        <!-- معلومات الاتصال -->
        <div class="footer-section">
            <h4>تواصل معنا</h4>
            <div class="contact-info">
                <p><i class="fas fa-envelope"></i> info@cybersecpro.com</p>
                <p><i class="fas fa-globe"></i> www.cybersecpro.com</p>
                <p><i class="fas fa-users"></i> انضم لمجتمعنا المتنامي</p>
            </div>
            
            <!-- إحصائيات سريعة -->
            <div class="stats-quick">
                <div class="stat-item">
                    <span class="stat-number"><?php echo wp_count_posts()->publish ?: '0'; ?></span>
                    <span class="stat-label">مقال</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number"><?php echo count_users()['total_users'] ?: '0'; ?></span>
                    <span class="stat-label">عضو</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- شريط حقوق النشر -->
    <div class="footer-bottom">
        <div class="footer-container">
            <div class="copyright">
                <p>&copy; <?php echo date('Y'); ?> CyberSec Pro Platform. جميع الحقوق محفوظة.</p>
                <p>تم التطوير بـ <i class="fas fa-heart" style="color: var(--accent-color);"></i> من قبل فريق الأمن السيبراني</p>
            </div>
            
            <div class="footer-links-bottom">
                <a href="<?php echo home_url('/privacy-policy'); ?>">سياسة الخصوصية</a>
                <a href="<?php echo home_url('/terms-of-service'); ?>">شروط الخدمة</a>
                <a href="<?php echo home_url('/contact'); ?>">اتصل بنا</a>
            </div>
        </div>
    </div>
    
    <!-- زر العودة للأعلى -->
    <button class="back-to-top" id="backToTop" onclick="scrollToTop()">
        <i class="fas fa-chevron-up"></i>
    </button>
</footer>

<style>
/* أنماط التذييل */
.main-footer {
    background: linear-gradient(135deg, var(--secondary-color), var(--dark-bg));
    color: var(--light-text);
    margin-top: 4rem;
    position: relative;
    overflow: hidden;
}

.main-footer::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 2px;
    background: var(--gradient-primary);
}

.footer-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 3rem 2rem;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
}

.footer-section h3 {
    color: var(--primary-color);
    margin-bottom: 1rem;
    font-size: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.footer-section h4 {
    color: var(--primary-color);
    margin-bottom: 1rem;
    font-size: 1.2rem;
    border-bottom: 2px solid rgba(0, 212, 255, 0.3);
    padding-bottom: 0.5rem;
}

.footer-section p {
    color: var(--gray-text);
    line-height: 1.6;
    margin-bottom: 1rem;
}

/* الروابط الاجتماعية */
.social-links {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
}

.social-links a {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    background: rgba(0, 212, 255, 0.1);
    color: var(--primary-color);
    border-radius: 50%;
    text-decoration: none;
    transition: all 0.3s ease;
    border: 1px solid rgba(0, 212, 255, 0.3);
}

.social-links a:hover {
    background: var(--primary-color);
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0, 212, 255, 0.4);
}

/* روابط التذييل */
.footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-links li {
    margin-bottom: 0.7rem;
}

.footer-links a {
    color: var(--gray-text);
    text-decoration: none;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.3rem 0;
}

.footer-links a:hover {
    color: var(--primary-color);
    padding-right: 0.5rem;
    transform: translateX(5px);
}

/* معلومات الاتصال */
.contact-info p {
    display: flex;
    align-items: center;
    gap: 0.7rem;
    margin-bottom: 0.7rem;
    color: var(--gray-text);
}

.contact-info i {
    color: var(--primary-color);
    width: 20px;
}

/* الإحصائيات السريعة */
.stats-quick {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
}

.stat-item {
    text-align: center;
    padding: 1rem;
    background: rgba(0, 212, 255, 0.1);
    border-radius: 10px;
    border: 1px solid rgba(0, 212, 255, 0.2);
    flex: 1;
}

.stat-number {
    display: block;
    font-size: 1.5rem;
    font-weight: bold;
    color: var(--primary-color);
}

.stat-label {
    font-size: 0.9rem;
    color: var(--gray-text);
}

/* شريط حقوق النشر */
.footer-bottom {
    background: rgba(0, 0, 0, 0.3);
    border-top: 1px solid rgba(0, 212, 255, 0.2);
    padding: 1.5rem 0;
}

.footer-bottom .footer-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 2rem;
    grid-template-columns: none;
}

.copyright p {
    margin: 0;
    color: var(--gray-text);
    font-size: 0.9rem;
}

.footer-links-bottom {
    display: flex;
    gap: 1.5rem;
}

.footer-links-bottom a {
    color: var(--gray-text);
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.footer-links-bottom a:hover {
    color: var(--primary-color);
}

/* زر العودة للأعلى */
.back-to-top {
    position: fixed;
    bottom: 30px;
    left: 30px;
    width: 50px;
    height: 50px;
    background: var(--gradient-primary);
    color: white;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    font-size: 1.2rem;
    transition: all 0.3s ease;
    opacity: 0;
    visibility: hidden;
    z-index: 1000;
    box-shadow: var(--box-shadow);
}

.back-to-top.visible {
    opacity: 1;
    visibility: visible;
}

.back-to-top:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(0, 212, 255, 0.4);
}

/* تصميم متجاوب للتذييل */
@media (max-width: 768px) {
    .footer-container {
        grid-template-columns: 1fr;
        padding: 2rem 1rem;
    }
    
    .footer-bottom .footer-container {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .footer-links-bottom {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .social-links {
        justify-content: center;
    }
    
    .stats-quick {
        justify-content: center;
    }
    
    .back-to-top {
        bottom: 20px;
        left: 20px;
        width: 45px;
        height: 45px;
    }
}

/* تأثيرات إضافية */
.footer-section {
    animation: fadeInUp 0.6s ease forwards;
    opacity: 0;
    transform: translateY(30px);
}

.footer-section:nth-child(1) { animation-delay: 0.1s; }
.footer-section:nth-child(2) { animation-delay: 0.2s; }
.footer-section:nth-child(3) { animation-delay: 0.3s; }
.footer-section:nth-child(4) { animation-delay: 0.4s; }

@keyframes fadeInUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

<script>
// وظائف JavaScript للتذييل
function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

// إظهار/إخفاء زر العودة للأعلى
window.addEventListener('scroll', function() {
    const backToTopButton = document.getElementById('backToTop');
    if (window.scrollY > 300) {
        backToTopButton.classList.add('visible');
    } else {
        backToTopButton.classList.remove('visible');
    }
});

// تأثيرات التحميل للتذييل
document.addEventListener('DOMContentLoaded', function() {
    // تحديث الإحصائيات بشكل دوري
    updateStats();
    
    // تأثيرات التمرير للعناصر
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animationPlayState = 'running';
            }
        });
    });
    
    document.querySelectorAll('.footer-section').forEach(section => {
        observer.observe(section);
    });
});

function updateStats() {
    // تحديث إحصائيات المنصة (يمكن ربطها بـ AJAX)
    const statNumbers = document.querySelectorAll('.stat-number');
    statNumbers.forEach(stat => {
        const finalNumber = parseInt(stat.textContent);
        let currentNumber = 0;
        const increment = Math.ceil(finalNumber / 50);
        
        const timer = setInterval(() => {
            currentNumber += increment;
            if (currentNumber >= finalNumber) {
                currentNumber = finalNumber;
                clearInterval(timer);
            }
            stat.textContent = currentNumber;
        }, 50);
    });
}
</script>

<?php wp_footer(); ?>
</body>
</html>


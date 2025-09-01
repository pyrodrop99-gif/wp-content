<?php
/**
 * The main template file
 * CyberSec Pro Platform Theme
 */

get_header(); ?>

<main>
    <!-- خلفية ديناميكية -->
    <div class="dynamic-background"></div>
    <div class="animated-lines">
        <div class="line line-horizontal" style="top: 20%; animation-delay: 0s;"></div>
        <div class="line line-horizontal" style="top: 60%; animation-delay: 3s;"></div>
        <div class="line line-vertical" style="left: 30%; animation-delay: 1s;"></div>
        <div class="line line-vertical" style="left: 70%; animation-delay: 4s;"></div>
    </div>

    <div class="container">
        <!-- قسم البطل -->
        <section class="hero-section">
            <h1 class="hero-title">منصة الأمن السيبراني الاحترافية</h1>
            <p class="hero-subtitle">تعلم، تحدى، وتطور مهاراتك في عالم الأمن السيبراني</p>
            <a href="#ctf-map" class="cta-button glow-effect">ابدأ رحلتك الآن</a>
        </section>

        <!-- خريطة CTF -->
        <section id="ctf-map" class="ctf-map-section">
            <h2 style="text-align: center; margin-bottom: 3rem; font-size: 2.5rem; color: var(--primary-color);">
                خريطة التحديات - CTF Map
            </h2>
            
            <div class="ctf-grid">
                <!-- قسم مسابقات CTF -->
                <div class="ctf-card">
                    <h3>🏆 مسابقات CTF</h3>
                    <p>شارك في مسابقات Capture The Flag المثيرة واختبر مهاراتك ضد أفضل المتسابقين</p>
                    <button class="card-button" onclick="navigateToSection('ctf-competitions')">
                        دخول المسابقات
                    </button>
                </div>

                <!-- قسم Digital Forensics -->
                <div class="ctf-card">
                    <h3>🔍 Digital Forensics</h3>
                    <p>تعلم تقنيات التحقيق الرقمي وتحليل الأدلة الإلكترونية بطرق احترافية</p>
                    <button class="card-button" onclick="navigateToSection('digital-forensics')">
                        بدء التعلم
                    </button>
                </div>

                <!-- قسم OSINT -->
                <div class="ctf-card">
                    <h3>🌐 OSINT</h3>
                    <p>اكتشف أسرار جمع المعلومات من المصادر المفتوحة وتقنيات الاستطلاع</p>
                    <button class="card-button" onclick="navigateToSection('osint')">
                        استكشف الآن
                    </button>
                </div>

                <!-- قسم PWN -->
                <div class="ctf-card">
                    <h3>💥 PWN</h3>
                    <p>تعلم تقنيات استغلال الثغرات والتحكم في الأنظمة بطرق أخلاقية</p>
                    <button class="card-button" onclick="navigateToSection('pwn')">
                        ابدأ التحدي
                    </button>
                </div>

                <!-- قسم Web Security -->
                <div class="ctf-card">
                    <h3>🌍 Web Security</h3>
                    <p>اكتشف ثغرات تطبيقات الويب وتعلم كيفية حمايتها من الهجمات</p>
                    <button class="card-button" onclick="navigateToSection('web-security')">
                        تعلم الحماية
                    </button>
                </div>

                <!-- قسم Cryptography -->
                <div class="ctf-card">
                    <h3>🔐 Cryptography</h3>
                    <p>اغوص في عالم التشفير وفك الرموز وحماية المعلومات الحساسة</p>
                    <button class="card-button" onclick="navigateToSection('cryptography')">
                        فك الشفرات
                    </button>
                </div>

                <!-- قسم Blockchain -->
                <div class="ctf-card">
                    <h3>⛓️ Blockchain</h3>
                    <p>تعلم أمان البلوك تشين والعقود الذكية وتقنيات الحماية الحديثة</p>
                    <button class="card-button" onclick="navigateToSection('blockchain')">
                        اكتشف البلوك تشين
                    </button>
                </div>
            </div>
        </section>

        <!-- نظام النقاط -->
        <?php if (is_user_logged_in()): ?>
        <section class="points-system">
            <h2>نظام نقاط الخبرة</h2>
            <div class="points-display" id="user-points">
                <?php echo get_user_meta(get_current_user_id(), 'experience_points', true) ?: '0'; ?>
            </div>
            <p>نقطة خبرة</p>
            
            <div class="level-bar">
                <div class="level-progress" style="width: <?php echo calculate_level_progress(); ?>%"></div>
            </div>
            
            <p>المستوى الحالي: <span style="color: var(--success-color); font-weight: bold;">
                <?php echo calculate_user_level(); ?>
            </span></p>
            
            <div style="margin-top: 1rem;">
                <p>وقت القراءة اليوم: <span id="reading-time">0</span> دقيقة</p>
                <button class="btn-primary" onclick="startReadingSession()">بدء جلسة قراءة</button>
            </div>
        </section>
        <?php endif; ?>

        <!-- قسم الموارد -->
        <section class="resources-section" style="margin-top: 4rem;">
            <h2 style="text-align: center; margin-bottom: 2rem; color: var(--primary-color);">
                الموارد التعليمية
            </h2>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 2rem;">
                <!-- روابط اليوتيوب -->
                <div class="ctf-card">
                    <h3>📺 سلاسل الفيديوهات</h3>
                    <p>مجموعة مختارة من أفضل القنوات التعليمية على يوتيوب</p>
                    <button class="card-button" onclick="window.location.href='<?php echo home_url('/youtube-resources'); ?>'">
                        مشاهدة الفيديوهات
                    </button>
                </div>

                <!-- الكتب والكورسات -->
                <div class="ctf-card">
                    <h3>📚 الكتب والكورسات</h3>
                    <p>مكتبة شاملة من الكتب والكورسات القابلة للتحميل</p>
                    <button class="card-button" onclick="window.location.href='<?php echo home_url('/downloads'); ?>'">
                        تحميل الموارد
                    </button>
                </div>
            </div>
        </section>

        <!-- المقالات التعليمية -->
        <section class="articles-section" style="margin-top: 4rem;">
            <h2 style="text-align: center; margin-bottom: 2rem; color: var(--primary-color);">
                المقالات التعليمية
            </h2>
            
            <div class="ctf-grid">
                <?php
                $recent_posts = wp_get_recent_posts(array(
                    'numberposts' => 6,
                    'post_status' => 'publish'
                ));
                
                foreach($recent_posts as $post):
                ?>
                <div class="ctf-card">
                    <h3><?php echo $post['post_title']; ?></h3>
                    <p><?php echo wp_trim_words($post['post_content'], 20); ?></p>
                    <button class="card-button" onclick="window.location.href='<?php echo get_permalink($post['ID']); ?>'">
                        اقرأ المزيد
                    </button>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</main>

<script>
// تأثيرات JavaScript للتفاعل
document.addEventListener('DOMContentLoaded', function() {
    // إضافة خطوط متحركة إضافية
    createAnimatedLines();
    
    // بدء عداد وقت القراءة
    initReadingTimer();
    
    // تأثيرات التمرير
    initScrollEffects();
});

function createAnimatedLines() {
    const linesContainer = document.querySelector('.animated-lines');
    
    // إضافة خطوط عشوائية
    for(let i = 0; i < 5; i++) {
        setTimeout(() => {
            const line = document.createElement('div');
            line.className = Math.random() > 0.5 ? 'line line-horizontal' : 'line line-vertical';
            
            if(line.classList.contains('line-horizontal')) {
                line.style.top = Math.random() * 100 + '%';
                line.style.animationDelay = Math.random() * 5 + 's';
            } else {
                line.style.left = Math.random() * 100 + '%';
                line.style.animationDelay = Math.random() * 5 + 's';
            }
            
            linesContainer.appendChild(line);
            
            // إزالة الخط بعد انتهاء الرسوم المتحركة
            setTimeout(() => {
                line.remove();
            }, 10000);
        }, i * 2000);
    }
    
    // تكرار العملية
    setTimeout(createAnimatedLines, 15000);
}

function navigateToSection(section) {
    // التنقل إلى الأقسام المختلفة
    window.location.href = '<?php echo home_url(); ?>/' + section;
}

let readingStartTime = null;
let readingTimer = null;

function startReadingSession() {
    if(readingStartTime) {
        // إيقاف الجلسة
        stopReadingSession();
        return;
    }
    
    readingStartTime = Date.now();
    document.querySelector('button[onclick="startReadingSession()"]').textContent = 'إيقاف الجلسة';
    
    readingTimer = setInterval(updateReadingTime, 1000);
}

function stopReadingSession() {
    if(!readingStartTime) return;
    
    const sessionDuration = Math.floor((Date.now() - readingStartTime) / 1000 / 60); // بالدقائق
    
    // حساب النقاط (50 نقطة لكل ساعة)
    const points = Math.floor(sessionDuration / 60 * 50);
    
    if(points > 0) {
        // إرسال النقاط إلى الخادم
        fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=add_experience_points&points=' + points + '&nonce=<?php echo wp_create_nonce('experience_points'); ?>'
        }).then(response => response.json())
        .then(data => {
            if(data.success) {
                document.getElementById('user-points').textContent = data.data.total_points;
                alert('تم إضافة ' + points + ' نقطة خبرة!');
            }
        });
    }
    
    readingStartTime = null;
    clearInterval(readingTimer);
    document.querySelector('button[onclick="startReadingSession()"]').textContent = 'بدء جلسة قراءة';
    document.getElementById('reading-time').textContent = '0';
}

function updateReadingTime() {
    if(!readingStartTime) return;
    
    const minutes = Math.floor((Date.now() - readingStartTime) / 1000 / 60);
    document.getElementById('reading-time').textContent = minutes;
}

function initReadingTimer() {
    // بدء تلقائي لعداد وقت القراءة عند تحميل الصفحة
    if(document.querySelector('#user-points')) {
        // المستخدم مسجل دخول
        let pageStartTime = Date.now();
        
        setInterval(() => {
            const timeOnPage = Math.floor((Date.now() - pageStartTime) / 1000 / 60);
            if(timeOnPage > 0 && timeOnPage % 60 === 0) {
                // كل ساعة، أضف نقاط تلقائياً
                fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'action=add_experience_points&points=50&nonce=<?php echo wp_create_nonce('experience_points'); ?>'
                });
            }
        }, 60000); // كل دقيقة
    }
}

function initScrollEffects() {
    // تأثيرات عند التمرير
    const cards = document.querySelectorAll('.ctf-card');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting) {
                entry.target.style.animation = 'slideInUp 0.6s ease forwards';
            }
        });
    });
    
    cards.forEach(card => observer.observe(card));
}

// إضافة تأثيرات CSS للرسوم المتحركة
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
`;
document.head.appendChild(style);
</script>

<?php get_footer(); ?>


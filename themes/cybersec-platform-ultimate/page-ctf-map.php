<?php
/**
 * Page Template: ctf-map
 * صفحة خريطة التحديات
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
        <!-- عنوان الصفحة -->
        <section class="page-header">
            <h1 class="page-title typing-effect">🗺️ خريطة التحديات - CTF Map</h1>
            <p class="page-subtitle">استكشف عالم الأمن السيبراني من خلال التحديات المتخصصة</p>
        </section>

        <!-- إحصائيات سريعة -->
        <section class="quick-stats">
            <div class="stat-item">
                <div class="stat-icon">🏆</div>
                <div class="stat-number">7</div>
                <div class="stat-label">أقسام متخصصة</div>
            </div>
            <div class="stat-item">
                <div class="stat-icon">🎯</div>
                <div class="stat-number">150+</div>
                <div class="stat-label">تحدي متاح</div>
            </div>
            <div class="stat-item">
                <div class="stat-icon">👥</div>
                <div class="stat-number"><?php echo count_users()['total_users']; ?></div>
                <div class="stat-label">متسابق نشط</div>
            </div>
        </section>

        <!-- خريطة الأقسام التفاعلية -->
        <section class="ctf-map-interactive">
            <div class="map-container">
                <!-- قسم مسابقات CTF -->
                <div class="ctf-section" data-section="ctf-competitions">
                    <div class="section-icon">🏆</div>
                    <h3>مسابقات CTF</h3>
                    <p>مسابقات Capture The Flag المثيرة</p>
                    <div class="section-stats">
                        <span>🎯 25 تحدي</span>
                        <span>⭐ متوسط</span>
                    </div>
                    <button class="section-button" onclick="exploreSection('ctf-competitions')">
                        استكشف الآن
                    </button>
                </div>

                <!-- قسم Digital Forensics -->
                <div class="ctf-section" data-section="digital-forensics">
                    <div class="section-icon">🔍</div>
                    <h3>Digital Forensics</h3>
                    <p>تحليل الأدلة الرقمية والتحقيق الجنائي</p>
                    <div class="section-stats">
                        <span>🎯 30 تحدي</span>
                        <span>⭐ متقدم</span>
                    </div>
                    <button class="section-button" onclick="exploreSection('digital-forensics')">
                        ابدأ التحقيق
                    </button>
                </div>

                <!-- قسم OSINT -->
                <div class="ctf-section" data-section="osint">
                    <div class="section-icon">🌐</div>
                    <h3>OSINT</h3>
                    <p>جمع المعلومات من المصادر المفتوحة</p>
                    <div class="section-stats">
                        <span>🎯 20 تحدي</span>
                        <span>⭐ مبتدئ</span>
                    </div>
                    <button class="section-button" onclick="exploreSection('osint')">
                        ابدأ البحث
                    </button>
                </div>

                <!-- قسم PWN -->
                <div class="ctf-section" data-section="pwn">
                    <div class="section-icon">💥</div>
                    <h3>PWN</h3>
                    <p>استغلال الثغرات والتحكم في الأنظمة</p>
                    <div class="section-stats">
                        <span>🎯 35 تحدي</span>
                        <span>⭐ خبير</span>
                    </div>
                    <button class="section-button" onclick="exploreSection('pwn')">
                        ابدأ الاستغلال
                    </button>
                </div>

                <!-- قسم Web Security -->
                <div class="ctf-section" data-section="web-security">
                    <div class="section-icon">🌍</div>
                    <h3>Web Security</h3>
                    <p>أمان تطبيقات الويب والحماية</p>
                    <div class="section-stats">
                        <span>🎯 40 تحدي</span>
                        <span>⭐ متوسط</span>
                    </div>
                    <button class="section-button" onclick="exploreSection('web-security')">
                        احم التطبيق
                    </button>
                </div>

                <!-- قسم Cryptography -->
                <div class="ctf-section" data-section="cryptography">
                    <div class="section-icon">🔐</div>
                    <h3>Cryptography</h3>
                    <p>التشفير وفك الرموز والحماية</p>
                    <div class="section-stats">
                        <span>🎯 25 تحدي</span>
                        <span>⭐ متقدم</span>
                    </div>
                    <button class="section-button" onclick="exploreSection('cryptography')">
                        فك الشفرة
                    </button>
                </div>

                <!-- قسم Blockchain -->
                <div class="ctf-section" data-section="blockchain">
                    <div class="section-icon">⛓️</div>
                    <h3>Blockchain</h3>
                    <p>أمان البلوك تشين والعقود الذكية</p>
                    <div class="section-stats">
                        <span>🎯 15 تحدي</span>
                        <span>⭐ متقدم</span>
                    </div>
                    <button class="section-button" onclick="exploreSection('blockchain')">
                        استكشف البلوك تشين
                    </button>
                </div>
            </div>
        </section>

        <!-- مسار التعلم المقترح -->
        <section class="learning-path">
            <h2>مسار التعلم المقترح</h2>
            <div class="path-container">
                <div class="path-step completed">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h4>OSINT</h4>
                        <p>ابدأ بجمع المعلومات</p>
                    </div>
                </div>
                <div class="path-arrow">→</div>
                <div class="path-step current">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h4>Web Security</h4>
                        <p>تعلم أمان التطبيقات</p>
                    </div>
                </div>
                <div class="path-arrow">→</div>
                <div class="path-step">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h4>Cryptography</h4>
                        <p>اتقن فنون التشفير</p>
                    </div>
                </div>
                <div class="path-arrow">→</div>
                <div class="path-step">
                    <div class="step-number">4</div>
                    <div class="step-content">
                        <h4>PWN</h4>
                        <p>استغلال الثغرات</p>
                    </div>
                </div>
                <div class="path-arrow">→</div>
                <div class="path-step">
                    <div class="step-number">5</div>
                    <div class="step-content">
                        <h4>Digital Forensics</h4>
                        <p>التحقيق الجنائي</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- التحديات الأسبوعية -->
        <section class="weekly-challenges">
            <h2>تحديات هذا الأسبوع</h2>
            <div class="challenges-grid">
                <div class="challenge-card featured">
                    <div class="challenge-badge">مميز</div>
                    <h4>تحدي الشبكة الخفية</h4>
                    <p>اكتشف الخدمات المخفية في الشبكة</p>
                    <div class="challenge-meta">
                        <span class="difficulty hard">صعب</span>
                        <span class="points">500 نقطة</span>
                    </div>
                    <button class="challenge-btn">ابدأ التحدي</button>
                </div>

                <div class="challenge-card">
                    <h4>فك تشفير الرسالة</h4>
                    <p>رسالة مشفرة تحتاج لفك رموزها</p>
                    <div class="challenge-meta">
                        <span class="difficulty medium">متوسط</span>
                        <span class="points">300 نقطة</span>
                    </div>
                    <button class="challenge-btn">ابدأ التحدي</button>
                </div>

                <div class="challenge-card">
                    <h4>تحليل البرمجيات الخبيثة</h4>
                    <p>حلل عينة من البرمجيات الخبيثة</p>
                    <div class="challenge-meta">
                        <span class="difficulty expert">خبير</span>
                        <span class="points">750 نقطة</span>
                    </div>
                    <button class="challenge-btn">ابدأ التحدي</button>
                </div>
            </div>
        </section>
    </div>
</main>

<style>
/* أنماط صفحة خريطة CTF */
.page-header {
    text-align: center;
    padding: 4rem 0 2rem;
}

.page-title {
    font-size: 3.5rem;
    margin-bottom: 1rem;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.page-subtitle {
    font-size: 1.3rem;
    color: var(--gray-text);
    max-width: 600px;
    margin: 0 auto;
}

/* إحصائيات سريعة */
.quick-stats {
    display: flex;
    justify-content: center;
    gap: 3rem;
    margin: 3rem 0;
    flex-wrap: wrap;
}

.stat-item {
    text-align: center;
    padding: 2rem;
    background: rgba(26, 26, 46, 0.8);
    border-radius: 15px;
    border: 1px solid rgba(0, 212, 255, 0.2);
    min-width: 150px;
    transition: all 0.3s ease;
}

.stat-item:hover {
    transform: translateY(-5px);
    border-color: var(--primary-color);
    box-shadow: var(--box-shadow);
}

.stat-icon {
    font-size: 2.5rem;
    margin-bottom: 1rem;
}

.stat-number {
    font-size: 2.5rem;
    font-weight: bold;
    color: var(--success-color);
    margin-bottom: 0.5rem;
}

.stat-label {
    color: var(--gray-text);
    font-size: 0.9rem;
}

/* خريطة الأقسام التفاعلية */
.ctf-map-interactive {
    margin: 4rem 0;
}

.map-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 2rem;
    max-width: 1400px;
    margin: 0 auto;
}

.ctf-section {
    background: rgba(26, 26, 46, 0.9);
    border-radius: 20px;
    padding: 2.5rem;
    border: 2px solid rgba(0, 212, 255, 0.2);
    text-align: center;
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
    cursor: pointer;
}

.ctf-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(0, 212, 255, 0.1), transparent);
    transition: left 0.6s ease;
}

.ctf-section:hover::before {
    left: 100%;
}

.ctf-section:hover {
    transform: translateY(-10px) scale(1.02);
    border-color: var(--primary-color);
    box-shadow: 0 20px 40px rgba(0, 212, 255, 0.3);
}

.section-icon {
    font-size: 4rem;
    margin-bottom: 1.5rem;
    animation: bounce 2s infinite;
}

.ctf-section h3 {
    color: var(--primary-color);
    font-size: 1.8rem;
    margin-bottom: 1rem;
}

.ctf-section p {
    color: var(--gray-text);
    margin-bottom: 1.5rem;
    line-height: 1.6;
}

.section-stats {
    display: flex;
    justify-content: center;
    gap: 1rem;
    margin-bottom: 2rem;
    flex-wrap: wrap;
}

.section-stats span {
    background: rgba(0, 0, 0, 0.3);
    padding: 0.5rem 1rem;
    border-radius: 15px;
    font-size: 0.9rem;
    color: var(--light-text);
}

.section-button {
    background: var(--gradient-secondary);
    color: white;
    border: none;
    padding: 1rem 2rem;
    border-radius: 25px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 1rem;
}

.section-button:hover {
    transform: scale(1.05);
    box-shadow: 0 10px 30px rgba(233, 69, 96, 0.4);
}

/* مسار التعلم */
.learning-path {
    margin: 4rem 0;
    text-align: center;
}

.learning-path h2 {
    color: var(--primary-color);
    font-size: 2.5rem;
    margin-bottom: 3rem;
}

.path-container {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 1rem;
    max-width: 1200px;
    margin: 0 auto;
}

.path-step {
    display: flex;
    align-items: center;
    gap: 1rem;
    background: rgba(26, 26, 46, 0.8);
    padding: 1.5rem;
    border-radius: 15px;
    border: 2px solid rgba(255, 255, 255, 0.1);
    transition: all 0.3s ease;
    min-width: 200px;
}

.path-step.completed {
    border-color: var(--success-color);
    background: rgba(0, 255, 136, 0.1);
}

.path-step.current {
    border-color: var(--primary-color);
    background: rgba(0, 212, 255, 0.1);
    animation: pulse 2s infinite;
}

.step-number {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--gradient-primary);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 1.2rem;
}

.path-step.completed .step-number {
    background: var(--success-color);
}

.step-content h4 {
    color: var(--light-text);
    margin-bottom: 0.5rem;
}

.step-content p {
    color: var(--gray-text);
    font-size: 0.9rem;
    margin: 0;
}

.path-arrow {
    font-size: 2rem;
    color: var(--primary-color);
    margin: 0 1rem;
}

/* التحديات الأسبوعية */
.weekly-challenges {
    margin: 4rem 0;
}

.weekly-challenges h2 {
    color: var(--primary-color);
    font-size: 2.5rem;
    text-align: center;
    margin-bottom: 3rem;
}

.challenges-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.challenge-card {
    background: rgba(26, 26, 46, 0.9);
    border-radius: 15px;
    padding: 2rem;
    border: 1px solid rgba(0, 212, 255, 0.2);
    transition: all 0.3s ease;
    position: relative;
}

.challenge-card.featured {
    border-color: gold;
    background: linear-gradient(135deg, rgba(255, 215, 0, 0.1), rgba(255, 165, 0, 0.1));
}

.challenge-badge {
    position: absolute;
    top: -10px;
    right: 20px;
    background: gold;
    color: black;
    padding: 0.3rem 1rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: bold;
}

.challenge-card:hover {
    transform: translateY(-5px);
    border-color: var(--primary-color);
    box-shadow: var(--box-shadow);
}

.challenge-card h4 {
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.challenge-card p {
    color: var(--gray-text);
    margin-bottom: 1.5rem;
    line-height: 1.5;
}

.challenge-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
}

.difficulty {
    padding: 0.3rem 0.8rem;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: bold;
}

.difficulty.easy { background: var(--success-color); color: black; }
.difficulty.medium { background: var(--warning-color); color: black; }
.difficulty.hard { background: var(--accent-color); color: white; }
.difficulty.expert { background: purple; color: white; }

.points {
    color: var(--success-color);
    font-weight: bold;
}

.challenge-btn {
    width: 100%;
    background: var(--gradient-primary);
    color: white;
    border: none;
    padding: 1rem;
    border-radius: 10px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
}

.challenge-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(0, 212, 255, 0.3);
}

/* تصميم متجاوب */
@media (max-width: 768px) {
    .page-title {
        font-size: 2.5rem;
    }
    
    .quick-stats {
        gap: 1rem;
    }
    
    .map-container {
        grid-template-columns: 1fr;
    }
    
    .path-container {
        flex-direction: column;
    }
    
    .path-arrow {
        transform: rotate(90deg);
        margin: 1rem 0;
    }
    
    .path-step {
        min-width: 250px;
    }
}
</style>

<script>
function exploreSection(sectionId) {
    // إضافة تأثير بصري
    const section = document.querySelector(`[data-section="${sectionId}"]`);
    section.style.transform = 'scale(0.95)';
    
    setTimeout(() => {
        section.style.transform = '';
        // التوجه إلى صفحة القسم
        window.location.href = `<?php echo home_url(); ?>/${sectionId}`;
    }, 150);
}

// تأثيرات تفاعلية إضافية
document.addEventListener('DOMContentLoaded', function() {
    // تأثير التمرير للأقسام
    const sections = document.querySelectorAll('.ctf-section');
    sections.forEach((section, index) => {
        section.style.animationDelay = `${index * 0.1}s`;
        section.classList.add('animate-in');
    });
    
    // تأثير النقر على التحديات
    document.querySelectorAll('.challenge-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            this.innerHTML = '<span class="loading-animation"></span> جاري التحميل...';
            
            setTimeout(() => {
                this.innerHTML = 'ابدأ التحدي';
            }, 2000);
        });
    });
});
</script>

<?php get_footer(); ?>


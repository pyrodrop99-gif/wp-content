/**
 * Interactive Elements System
 * نظام العناصر التفاعلية المتقدم
 */

class InteractiveElementsSystem {
    constructor() {
        this.elements = [];
        this.mouse = { x: 0, y: 0, pressed: false };
        this.touch = { x: 0, y: 0, active: false };
        this.soundEnabled = false;
        
        this.init();
    }
    
    init() {
        this.setupEventListeners();
        this.initializeElements();
        this.createSoundSystem();
        this.startInteractionLoop();
        
        console.log('🎮 Interactive Elements System Loaded');
    }
    
    setupEventListeners() {
        // أحداث الماوس
        document.addEventListener('mousemove', (e) => {
            this.mouse.x = e.clientX;
            this.mouse.y = e.clientY;
            this.handleMouseMove(e);
        });
        
        document.addEventListener('mousedown', (e) => {
            this.mouse.pressed = true;
            this.handleMouseDown(e);
        });
        
        document.addEventListener('mouseup', (e) => {
            this.mouse.pressed = false;
            this.handleMouseUp(e);
        });
        
        // أحداث اللمس
        document.addEventListener('touchstart', (e) => {
            this.touch.active = true;
            this.touch.x = e.touches[0].clientX;
            this.touch.y = e.touches[0].clientY;
            this.handleTouchStart(e);
        });
        
        document.addEventListener('touchmove', (e) => {
            if (this.touch.active) {
                this.touch.x = e.touches[0].clientX;
                this.touch.y = e.touches[0].clientY;
                this.handleTouchMove(e);
            }
        });
        
        document.addEventListener('touchend', (e) => {
            this.touch.active = false;
            this.handleTouchEnd(e);
        });
        
        // أحداث لوحة المفاتيح
        document.addEventListener('keydown', (e) => {
            this.handleKeyDown(e);
        });
        
        // أحداث التمرير
        window.addEventListener('scroll', () => {
            this.handleScroll();
        });
        
        // أحداث تغيير حجم النافذة
        window.addEventListener('resize', () => {
            this.handleResize();
        });
    }
    
    initializeElements() {
        // تفعيل التأثيرات على العناصر الموجودة
        this.initHoverEffects();
        this.initClickEffects();
        this.initScrollEffects();
        this.initParallaxEffects();
        this.initMagneticEffects();
        this.initGlitchEffects();
    }
    
    initHoverEffects() {
        const hoverElements = document.querySelectorAll('.interactive-hover, .ctf-card, .stat-card, .challenge-card, .btn-primary, .btn-secondary');
        
        hoverElements.forEach(element => {
            element.addEventListener('mouseenter', (e) => {
                this.createHoverEffect(e.target);
                this.playSound('hover');
            });
            
            element.addEventListener('mouseleave', (e) => {
                this.removeHoverEffect(e.target);
            });
        });
    }
    
    initClickEffects() {
        const clickElements = document.querySelectorAll('.interactive-click, button, .card-button, .section-button');
        
        clickElements.forEach(element => {
            element.addEventListener('click', (e) => {
                this.createClickEffect(e);
                this.createRippleEffect(e);
                this.playSound('click');
            });
        });
    }
    
    initScrollEffects() {
        const scrollElements = document.querySelectorAll('.scroll-reveal, .ctf-section, .stat-card, .achievement-card');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    this.createScrollRevealEffect(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });
        
        scrollElements.forEach(element => {
            observer.observe(element);
        });
    }
    
    initParallaxEffects() {
        const parallaxElements = document.querySelectorAll('.parallax-element');
        
        parallaxElements.forEach(element => {
            const speed = element.dataset.speed || 0.5;
            element.style.transform = `translateY(${window.scrollY * speed}px)`;
        });
    }
    
    initMagneticEffects() {
        const magneticElements = document.querySelectorAll('.magnetic-effect, .cta-button');
        
        magneticElements.forEach(element => {
            element.addEventListener('mousemove', (e) => {
                this.createMagneticEffect(e);
            });
            
            element.addEventListener('mouseleave', (e) => {
                this.resetMagneticEffect(e.target);
            });
        });
    }
    
    initGlitchEffects() {
        const glitchElements = document.querySelectorAll('.glitch-on-hover, .hero-title');
        
        glitchElements.forEach(element => {
            element.addEventListener('mouseenter', () => {
                this.createGlitchEffect(element);
            });
        });
    }
    
    handleMouseMove(e) {
        // تحديث مؤشر مخصص
        this.updateCustomCursor(e);
        
        // تأثيرات الإضاءة التفاعلية
        this.updateInteractiveLighting(e);
        
        // تأثيرات الجسيمات التفاعلية
        this.createMouseParticles(e);
    }
    
    handleMouseDown(e) {
        // تأثير النقر
        this.createClickWave(e);
        
        // تأثير الاهتزاز
        if (navigator.vibrate) {
            navigator.vibrate(50);
        }
    }
    
    handleMouseUp(e) {
        // إيقاف التأثيرات
    }
    
    handleTouchStart(e) {
        // تأثيرات اللمس
        this.createTouchEffect(e);
    }
    
    handleTouchMove(e) {
        // تحديث تأثيرات اللمس
        this.updateTouchEffects(e);
    }
    
    handleTouchEnd(e) {
        // إنهاء تأثيرات اللمس
        this.endTouchEffects(e);
    }
    
    handleKeyDown(e) {
        // اختصارات لوحة المفاتيح
        switch(e.code) {
            case 'Space':
                if (e.ctrlKey) {
                    this.triggerSpecialEffect();
                }
                break;
            case 'KeyG':
                if (e.ctrlKey) {
                    this.toggleGlitchMode();
                }
                break;
            case 'KeyS':
                if (e.ctrlKey) {
                    this.toggleSoundEffects();
                }
                break;
        }
    }
    
    handleScroll() {
        // تأثيرات التمرير
        this.updateParallaxElements();
        this.updateScrollProgress();
        this.createScrollParticles();
    }
    
    handleResize() {
        // تحديث العناصر عند تغيير الحجم
        this.updateElementSizes();
    }
    
    createHoverEffect(element) {
        // إضافة فئة التأثير
        element.classList.add('hover-active');
        
        // تأثير الضوء المحيط
        const glowEffect = document.createElement('div');
        glowEffect.className = 'hover-glow-effect';
        glowEffect.style.cssText = `
            position: absolute;
            top: -10px;
            left: -10px;
            right: -10px;
            bottom: -10px;
            background: radial-gradient(circle, rgba(0, 212, 255, 0.2) 0%, transparent 70%);
            border-radius: inherit;
            z-index: -1;
            animation: glowPulse 1s ease-in-out infinite alternate;
            pointer-events: none;
        `;
        
        element.style.position = 'relative';
        element.appendChild(glowEffect);
        
        // تأثير الرفع
        element.style.transform = 'translateY(-5px) scale(1.02)';
        element.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
    }
    
    removeHoverEffect(element) {
        element.classList.remove('hover-active');
        
        // إزالة تأثير الضوء
        const glowEffect = element.querySelector('.hover-glow-effect');
        if (glowEffect) {
            glowEffect.remove();
        }
        
        // إعادة تعيين التحويل
        element.style.transform = '';
    }
    
    createClickEffect(e) {
        const element = e.target;
        
        // تأثير الانكماش والتوسع
        element.style.transform = 'scale(0.95)';
        
        setTimeout(() => {
            element.style.transform = '';
        }, 150);
        
        // تأثير الوميض
        element.style.boxShadow = '0 0 20px rgba(0, 212, 255, 0.8)';
        
        setTimeout(() => {
            element.style.boxShadow = '';
        }, 300);
    }
    
    createRippleEffect(e) {
        const element = e.target;
        const rect = element.getBoundingClientRect();
        
        const ripple = document.createElement('div');
        ripple.className = 'ripple-effect';
        
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;
        
        ripple.style.cssText = `
            position: absolute;
            width: ${size}px;
            height: ${size}px;
            left: ${x}px;
            top: ${y}px;
            background: radial-gradient(circle, rgba(0, 212, 255, 0.6) 0%, transparent 70%);
            border-radius: 50%;
            transform: scale(0);
            animation: rippleExpand 0.6s ease-out;
            pointer-events: none;
            z-index: 1000;
        `;
        
        element.style.position = 'relative';
        element.style.overflow = 'hidden';
        element.appendChild(ripple);
        
        setTimeout(() => {
            ripple.remove();
        }, 600);
    }
    
    createScrollRevealEffect(element) {
        element.style.opacity = '0';
        element.style.transform = 'translateY(50px)';
        element.style.transition = 'all 0.8s cubic-bezier(0.4, 0, 0.2, 1)';
        
        setTimeout(() => {
            element.style.opacity = '1';
            element.style.transform = 'translateY(0)';
        }, 100);
        
        // تأثير الجسيمات
        this.createRevealParticles(element);
    }
    
    createMagneticEffect(e) {
        const element = e.target;
        const rect = element.getBoundingClientRect();
        
        const centerX = rect.left + rect.width / 2;
        const centerY = rect.top + rect.height / 2;
        
        const deltaX = (e.clientX - centerX) * 0.1;
        const deltaY = (e.clientY - centerY) * 0.1;
        
        element.style.transform = `translate(${deltaX}px, ${deltaY}px)`;
        element.style.transition = 'transform 0.1s ease-out';
    }
    
    resetMagneticEffect(element) {
        element.style.transform = '';
        element.style.transition = 'transform 0.3s ease-out';
    }
    
    createGlitchEffect(element) {
        const originalText = element.textContent;
        const glitchChars = '!@#$%^&*()_+-=[]{}|;:,.<>?01';
        
        let glitchCount = 0;
        const maxGlitches = 5;
        
        const glitchInterval = setInterval(() => {
            let glitchedText = '';
            
            for (let i = 0; i < originalText.length; i++) {
                if (Math.random() > 0.8) {
                    glitchedText += glitchChars[Math.floor(Math.random() * glitchChars.length)];
                } else {
                    glitchedText += originalText[i];
                }
            }
            
            element.textContent = glitchedText;
            element.style.color = `hsl(${Math.random() * 360}, 100%, 50%)`;
            
            glitchCount++;
            
            if (glitchCount >= maxGlitches) {
                clearInterval(glitchInterval);
                element.textContent = originalText;
                element.style.color = '';
            }
        }, 100);
    }
    
    updateCustomCursor(e) {
        const cursor = document.querySelector('.custom-cursor');
        if (cursor) {
            cursor.style.left = e.clientX - 10 + 'px';
            cursor.style.top = e.clientY - 10 + 'px';
        }
    }
    
    updateInteractiveLighting(e) {
        // تحديث الإضاءة التفاعلية بناءً على موقع الماوس
        const lightingOverlay = document.querySelector('.interactive-lighting');
        if (!lightingOverlay) {
            const overlay = document.createElement('div');
            overlay.className = 'interactive-lighting';
            overlay.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                pointer-events: none;
                z-index: -3;
                background: radial-gradient(circle 300px at ${e.clientX}px ${e.clientY}px, 
                    rgba(0, 212, 255, 0.1) 0%, 
                    transparent 50%);
                transition: background 0.1s ease;
            `;
            document.body.appendChild(overlay);
        } else {
            lightingOverlay.style.background = `radial-gradient(circle 300px at ${e.clientX}px ${e.clientY}px, 
                rgba(0, 212, 255, 0.1) 0%, 
                transparent 50%)`;
        }
    }
    
    createMouseParticles(e) {
        if (Math.random() > 0.9) {
            const particle = document.createElement('div');
            particle.className = 'mouse-particle';
            
            particle.style.cssText = `
                position: fixed;
                width: 4px;
                height: 4px;
                background: var(--primary-color);
                border-radius: 50%;
                left: ${e.clientX}px;
                top: ${e.clientY}px;
                pointer-events: none;
                z-index: 1000;
                animation: particleFade 1s ease-out forwards;
            `;
            
            document.body.appendChild(particle);
            
            setTimeout(() => {
                particle.remove();
            }, 1000);
        }
    }
    
    createClickWave(e) {
        const wave = document.createElement('div');
        wave.className = 'click-wave';
        
        wave.style.cssText = `
            position: fixed;
            width: 0;
            height: 0;
            border: 2px solid var(--primary-color);
            border-radius: 50%;
            left: ${e.clientX}px;
            top: ${e.clientY}px;
            transform: translate(-50%, -50%);
            pointer-events: none;
            z-index: 1000;
            animation: waveExpand 0.8s ease-out forwards;
        `;
        
        document.body.appendChild(wave);
        
        setTimeout(() => {
            wave.remove();
        }, 800);
    }
    
    createRevealParticles(element) {
        const rect = element.getBoundingClientRect();
        
        for (let i = 0; i < 10; i++) {
            const particle = document.createElement('div');
            particle.className = 'reveal-particle';
            
            const x = rect.left + Math.random() * rect.width;
            const y = rect.top + Math.random() * rect.height;
            
            particle.style.cssText = `
                position: fixed;
                width: 3px;
                height: 3px;
                background: var(--accent-color);
                border-radius: 50%;
                left: ${x}px;
                top: ${y}px;
                pointer-events: none;
                z-index: 1000;
                animation: revealParticleFloat 2s ease-out forwards;
            `;
            
            document.body.appendChild(particle);
            
            setTimeout(() => {
                particle.remove();
            }, 2000);
        }
    }
    
    updateParallaxElements() {
        const parallaxElements = document.querySelectorAll('.parallax-element');
        
        parallaxElements.forEach(element => {
            const speed = parseFloat(element.dataset.speed) || 0.5;
            const yPos = -(window.scrollY * speed);
            element.style.transform = `translateY(${yPos}px)`;
        });
    }
    
    updateScrollProgress() {
        const scrollProgress = document.querySelector('.scroll-progress');
        if (scrollProgress) {
            const progress = (window.scrollY / (document.body.scrollHeight - window.innerHeight)) * 100;
            scrollProgress.style.width = progress + '%';
        }
    }
    
    createScrollParticles() {
        if (Math.random() > 0.95) {
            const particle = document.createElement('div');
            particle.className = 'scroll-particle';
            
            particle.style.cssText = `
                position: fixed;
                width: 2px;
                height: 2px;
                background: var(--success-color);
                border-radius: 50%;
                right: 20px;
                top: ${Math.random() * window.innerHeight}px;
                pointer-events: none;
                z-index: 1000;
                animation: scrollParticleMove 2s linear forwards;
            `;
            
            document.body.appendChild(particle);
            
            setTimeout(() => {
                particle.remove();
            }, 2000);
        }
    }
    
    createSoundSystem() {
        // إنشاء نظام الأصوات (اختياري)
        this.sounds = {
            hover: 800,
            click: 1000,
            success: 1200,
            error: 400
        };
    }
    
    playSound(type) {
        if (!this.soundEnabled) return;
        
        const frequency = this.sounds[type];
        if (frequency && typeof AudioContext !== 'undefined') {
            const audioContext = new AudioContext();
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();
            
            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);
            
            oscillator.frequency.value = frequency;
            oscillator.type = 'sine';
            
            gainNode.gain.setValueAtTime(0.1, audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.1);
            
            oscillator.start(audioContext.currentTime);
            oscillator.stop(audioContext.currentTime + 0.1);
        }
    }
    
    toggleSoundEffects() {
        this.soundEnabled = !this.soundEnabled;
        console.log('Sound effects:', this.soundEnabled ? 'ON' : 'OFF');
    }
    
    triggerSpecialEffect() {
        // تأثير خاص عند الضغط على Ctrl + Space
        document.body.style.animation = 'screenFlash 0.5s ease-out';
        
        setTimeout(() => {
            document.body.style.animation = '';
        }, 500);
    }
    
    toggleGlitchMode() {
        document.body.classList.toggle('glitch-mode');
    }
    
    startInteractionLoop() {
        // حلقة التحديث الرئيسية
        const update = () => {
            this.updateInteractiveElements();
            requestAnimationFrame(update);
        };
        
        update();
    }
    
    updateInteractiveElements() {
        // تحديث العناصر التفاعلية
        this.updateElementStates();
        this.cleanupOldEffects();
    }
    
    updateElementStates() {
        // تحديث حالات العناصر
    }
    
    cleanupOldEffects() {
        // تنظيف التأثيرات القديمة
        const oldParticles = document.querySelectorAll('.mouse-particle, .reveal-particle, .scroll-particle');
        oldParticles.forEach(particle => {
            if (particle.style.opacity === '0') {
                particle.remove();
            }
        });
    }
}

// إضافة CSS للتأثيرات
const interactiveCSS = `
    @keyframes glowPulse {
        0% { opacity: 0.5; transform: scale(1); }
        100% { opacity: 1; transform: scale(1.05); }
    }
    
    @keyframes rippleExpand {
        0% { transform: scale(0); opacity: 1; }
        100% { transform: scale(4); opacity: 0; }
    }
    
    @keyframes particleFade {
        0% { opacity: 1; transform: translateY(0); }
        100% { opacity: 0; transform: translateY(-50px); }
    }
    
    @keyframes waveExpand {
        0% { width: 0; height: 0; opacity: 1; }
        100% { width: 100px; height: 100px; opacity: 0; }
    }
    
    @keyframes revealParticleFloat {
        0% { opacity: 1; transform: translateY(0); }
        100% { opacity: 0; transform: translateY(-100px) rotate(360deg); }
    }
    
    @keyframes scrollParticleMove {
        0% { opacity: 1; transform: translateX(0); }
        100% { opacity: 0; transform: translateX(-100px); }
    }
    
    @keyframes screenFlash {
        0% { background: rgba(255, 255, 255, 0); }
        50% { background: rgba(255, 255, 255, 0.1); }
        100% { background: rgba(255, 255, 255, 0); }
    }
    
    .glitch-mode * {
        animation: glitchShake 0.1s infinite;
    }
    
    @keyframes glitchShake {
        0% { transform: translate(0); }
        25% { transform: translate(1px, -1px); }
        50% { transform: translate(-1px, 1px); }
        75% { transform: translate(1px, 1px); }
        100% { transform: translate(0); }
    }
`;

// إدراج CSS
const styleSheet = document.createElement('style');
styleSheet.textContent = interactiveCSS;
document.head.appendChild(styleSheet);

// تشغيل النظام
document.addEventListener('DOMContentLoaded', function() {
    window.interactiveSystem = new InteractiveElementsSystem();
});


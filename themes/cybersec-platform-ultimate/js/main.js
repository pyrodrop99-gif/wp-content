/**
 * CyberSec Pro Platform - Main JavaScript
 * التأثيرات الديناميكية والتفاعلية الرئيسية
 */

(function($) {
    'use strict';

    // متغيرات عامة
    let isInitialized = false;
    let particleSystem = null;
    let matrixRain = null;
    let glitchEffect = null;

    const CyberSecPlatform = {
        
        init: function() {
            if (isInitialized) return;
            
            this.initDynamicBackground();
            this.initMatrixRain();
            this.initParticleSystem();
            this.initGlitchEffects();
            this.initScrollAnimations();
            this.initInteractiveElements();
            this.initTypingEffect();
            this.initHackerTerminal();
            this.initNetworkVisualization();
            
            isInitialized = true;
            console.log('🛡️ CyberSec Platform initialized');
        },

        /**
         * خلفية ديناميكية متقدمة
         */
        initDynamicBackground: function() {
            const canvas = $('<canvas id="dynamic-bg-canvas"></canvas>');
            canvas.css({
                position: 'fixed',
                top: 0,
                left: 0,
                width: '100%',
                height: '100%',
                zIndex: -2,
                pointerEvents: 'none'
            });
            
            $('body').prepend(canvas);
            
            const canvasEl = canvas[0];
            const ctx = canvasEl.getContext('2d');
            
            // تحديد حجم الكانفاس
            function resizeCanvas() {
                canvasEl.width = window.innerWidth;
                canvasEl.height = window.innerHeight;
            }
            
            resizeCanvas();
            $(window).resize(resizeCanvas);
            
            // رسم الشبكة الديناميكية
            this.drawDynamicGrid(ctx, canvasEl);
        },

        drawDynamicGrid: function(ctx, canvas) {
            const nodes = [];
            const nodeCount = 50;
            const connectionDistance = 150;
            
            // إنشاء العقد
            for (let i = 0; i < nodeCount; i++) {
                nodes.push({
                    x: Math.random() * canvas.width,
                    y: Math.random() * canvas.height,
                    vx: (Math.random() - 0.5) * 0.5,
                    vy: (Math.random() - 0.5) * 0.5,
                    radius: Math.random() * 3 + 1
                });
            }
            
            function animate() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                
                // تحديث وحركة العقد
                nodes.forEach(node => {
                    node.x += node.vx;
                    node.y += node.vy;
                    
                    // ارتداد من الحواف
                    if (node.x < 0 || node.x > canvas.width) node.vx *= -1;
                    if (node.y < 0 || node.y > canvas.height) node.vy *= -1;
                    
                    // رسم العقدة
                    ctx.beginPath();
                    ctx.arc(node.x, node.y, node.radius, 0, Math.PI * 2);
                    ctx.fillStyle = 'rgba(0, 212, 255, 0.6)';
                    ctx.fill();
                });
                
                // رسم الاتصالات
                for (let i = 0; i < nodes.length; i++) {
                    for (let j = i + 1; j < nodes.length; j++) {
                        const dx = nodes[i].x - nodes[j].x;
                        const dy = nodes[i].y - nodes[j].y;
                        const distance = Math.sqrt(dx * dx + dy * dy);
                        
                        if (distance < connectionDistance) {
                            const opacity = (1 - distance / connectionDistance) * 0.3;
                            ctx.beginPath();
                            ctx.moveTo(nodes[i].x, nodes[i].y);
                            ctx.lineTo(nodes[j].x, nodes[j].y);
                            ctx.strokeStyle = `rgba(0, 212, 255, ${opacity})`;
                            ctx.lineWidth = 1;
                            ctx.stroke();
                        }
                    }
                }
                
                requestAnimationFrame(animate);
            }
            
            animate();
        },

        /**
         * تأثير مطر الماتريكس
         */
        initMatrixRain: function() {
            const canvas = $('<canvas id="matrix-rain"></canvas>');
            canvas.css({
                position: 'fixed',
                top: 0,
                left: 0,
                width: '100%',
                height: '100%',
                zIndex: -1,
                pointerEvents: 'none',
                opacity: 0.1
            });
            
            $('body').prepend(canvas);
            
            const canvasEl = canvas[0];
            const ctx = canvasEl.getContext('2d');
            
            function resizeCanvas() {
                canvasEl.width = window.innerWidth;
                canvasEl.height = window.innerHeight;
            }
            
            resizeCanvas();
            $(window).resize(resizeCanvas);
            
            const chars = '01アイウエオカキクケコサシスセソタチツテトナニヌネノハヒフヘホマミムメモヤユヨラリルレロワヲン';
            const charArray = chars.split('');
            const fontSize = 14;
            const columns = canvasEl.width / fontSize;
            const drops = Array(Math.floor(columns)).fill(1);
            
            function drawMatrix() {
                ctx.fillStyle = 'rgba(15, 15, 35, 0.05)';
                ctx.fillRect(0, 0, canvasEl.width, canvasEl.height);
                
                ctx.fillStyle = '#00d4ff';
                ctx.font = fontSize + 'px monospace';
                
                for (let i = 0; i < drops.length; i++) {
                    const text = charArray[Math.floor(Math.random() * charArray.length)];
                    ctx.fillText(text, i * fontSize, drops[i] * fontSize);
                    
                    if (drops[i] * fontSize > canvasEl.height && Math.random() > 0.975) {
                        drops[i] = 0;
                    }
                    drops[i]++;
                }
            }
            
            setInterval(drawMatrix, 50);
        },

        /**
         * نظام الجسيمات المتقدم
         */
        initParticleSystem: function() {
            const canvas = $('<canvas id="particles-canvas"></canvas>');
            canvas.css({
                position: 'fixed',
                top: 0,
                left: 0,
                width: '100%',
                height: '100%',
                zIndex: -1,
                pointerEvents: 'none'
            });
            
            $('body').prepend(canvas);
            
            const canvasEl = canvas[0];
            const ctx = canvasEl.getContext('2d');
            
            function resizeCanvas() {
                canvasEl.width = window.innerWidth;
                canvasEl.height = window.innerHeight;
            }
            
            resizeCanvas();
            $(window).resize(resizeCanvas);
            
            const particles = [];
            const particleCount = 100;
            
            // إنشاء الجسيمات
            for (let i = 0; i < particleCount; i++) {
                particles.push({
                    x: Math.random() * canvasEl.width,
                    y: Math.random() * canvasEl.height,
                    vx: (Math.random() - 0.5) * 2,
                    vy: (Math.random() - 0.5) * 2,
                    size: Math.random() * 3 + 1,
                    opacity: Math.random() * 0.5 + 0.2,
                    color: Math.random() > 0.5 ? '#00d4ff' : '#e94560'
                });
            }
            
            function animateParticles() {
                ctx.clearRect(0, 0, canvasEl.width, canvasEl.height);
                
                particles.forEach(particle => {
                    particle.x += particle.vx;
                    particle.y += particle.vy;
                    
                    // إعادة تدوير الجسيمات
                    if (particle.x < 0) particle.x = canvasEl.width;
                    if (particle.x > canvasEl.width) particle.x = 0;
                    if (particle.y < 0) particle.y = canvasEl.height;
                    if (particle.y > canvasEl.height) particle.y = 0;
                    
                    // رسم الجسيم
                    ctx.beginPath();
                    ctx.arc(particle.x, particle.y, particle.size, 0, Math.PI * 2);
                    ctx.fillStyle = particle.color;
                    ctx.globalAlpha = particle.opacity;
                    ctx.fill();
                    ctx.globalAlpha = 1;
                });
                
                requestAnimationFrame(animateParticles);
            }
            
            animateParticles();
        },

        /**
         * تأثيرات الخلل (Glitch)
         */
        initGlitchEffects: function() {
            // تطبيق تأثير الخلل على العناصر المحددة
            $('.hero-title, .logo').each(function() {
                const $element = $(this);
                const originalText = $element.text();
                
                setInterval(() => {
                    if (Math.random() > 0.95) {
                        $element.addClass('glitch-effect');
                        
                        // تغيير النص مؤقتاً
                        const glitchChars = '!@#$%^&*()_+-=[]{}|;:,.<>?';
                        let glitchedText = '';
                        
                        for (let i = 0; i < originalText.length; i++) {
                            if (Math.random() > 0.8) {
                                glitchedText += glitchChars[Math.floor(Math.random() * glitchChars.length)];
                            } else {
                                glitchedText += originalText[i];
                            }
                        }
                        
                        $element.text(glitchedText);
                        
                        setTimeout(() => {
                            $element.removeClass('glitch-effect');
                            $element.text(originalText);
                        }, 100);
                    }
                }, 3000);
            });
            
            // إضافة CSS للتأثير
            $('<style>').text(`
                .glitch-effect {
                    animation: glitch 0.1s linear infinite;
                }
                
                @keyframes glitch {
                    0% { transform: translate(0); }
                    20% { transform: translate(-2px, 2px); }
                    40% { transform: translate(-2px, -2px); }
                    60% { transform: translate(2px, 2px); }
                    80% { transform: translate(2px, -2px); }
                    100% { transform: translate(0); }
                }
            `).appendTo('head');
        },

        /**
         * رسوم متحركة للتمرير
         */
        initScrollAnimations: function() {
            // تأثير الظهور التدريجي
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-in');
                    }
                });
            }, observerOptions);
            
            // مراقبة العناصر
            $('.ctf-card, .stat-card, .achievement-card').each(function() {
                observer.observe(this);
            });
            
            // إضافة CSS للرسوم المتحركة
            $('<style>').text(`
                .ctf-card, .stat-card, .achievement-card {
                    opacity: 0;
                    transform: translateY(50px);
                    transition: all 0.6s ease;
                }
                
                .animate-in {
                    opacity: 1 !important;
                    transform: translateY(0) !important;
                }
            `).appendTo('head');
        },

        /**
         * عناصر تفاعلية متقدمة
         */
        initInteractiveElements: function() {
            // تأثير المؤشر المخصص
            const cursor = $('<div class="custom-cursor"></div>');
            const cursorTrail = $('<div class="cursor-trail"></div>');
            
            $('body').append(cursor).append(cursorTrail);
            
            $(document).mousemove(function(e) {
                cursor.css({
                    left: e.clientX - 10,
                    top: e.clientY - 10
                });
                
                cursorTrail.css({
                    left: e.clientX - 5,
                    top: e.clientY - 5
                });
            });
            
            // تأثيرات التفاعل مع الأزرار
            $('.cta-button, .card-button, .btn-primary').hover(
                function() {
                    $(this).addClass('hover-glow');
                    cursor.addClass('cursor-hover');
                },
                function() {
                    $(this).removeClass('hover-glow');
                    cursor.removeClass('cursor-hover');
                }
            );
            
            // إضافة CSS للمؤشر
            $('<style>').text(`
                .custom-cursor {
                    position: fixed;
                    width: 20px;
                    height: 20px;
                    border: 2px solid var(--primary-color);
                    border-radius: 50%;
                    pointer-events: none;
                    z-index: 10000;
                    transition: all 0.1s ease;
                    mix-blend-mode: difference;
                }
                
                .cursor-trail {
                    position: fixed;
                    width: 10px;
                    height: 10px;
                    background: var(--primary-color);
                    border-radius: 50%;
                    pointer-events: none;
                    z-index: 9999;
                    opacity: 0.5;
                    transition: all 0.2s ease;
                }
                
                .cursor-hover {
                    transform: scale(1.5);
                    background: rgba(0, 212, 255, 0.2);
                }
                
                .hover-glow {
                    box-shadow: 0 0 30px var(--primary-color) !important;
                }
            `).appendTo('head');
        },

        /**
         * تأثير الكتابة
         */
        initTypingEffect: function() {
            $('.typing-effect').each(function() {
                const $element = $(this);
                const text = $element.text();
                const speed = 100;
                
                $element.text('');
                
                let i = 0;
                const typeWriter = () => {
                    if (i < text.length) {
                        $element.text($element.text() + text.charAt(i));
                        i++;
                        setTimeout(typeWriter, speed);
                    } else {
                        // إضافة مؤشر وامض
                        $element.append('<span class="cursor-blink">|</span>');
                    }
                };
                
                // بدء الكتابة عند الظهور
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            setTimeout(typeWriter, 500);
                            observer.unobserve(entry.target);
                        }
                    });
                });
                
                observer.observe(this);
            });
            
            // CSS للمؤشر الوامض
            $('<style>').text(`
                .cursor-blink {
                    animation: blink 1s infinite;
                }
                
                @keyframes blink {
                    0%, 50% { opacity: 1; }
                    51%, 100% { opacity: 0; }
                }
            `).appendTo('head');
        },

        /**
         * محطة الهاكر التفاعلية
         */
        initHackerTerminal: function() {
            const terminal = $(`
                <div class="hacker-terminal" style="display: none;">
                    <div class="terminal-header">
                        <span class="terminal-title">CyberSec Terminal</span>
                        <button class="terminal-close">×</button>
                    </div>
                    <div class="terminal-body">
                        <div class="terminal-output"></div>
                        <div class="terminal-input-line">
                            <span class="terminal-prompt">cybersec@platform:~$ </span>
                            <input type="text" class="terminal-input" placeholder="اكتب أمر...">
                        </div>
                    </div>
                </div>
            `);
            
            $('body').append(terminal);
            
            // فتح المحطة بالضغط على Ctrl + `
            $(document).keydown(function(e) {
                if (e.ctrlKey && e.key === '`') {
                    e.preventDefault();
                    terminal.fadeToggle();
                    if (terminal.is(':visible')) {
                        terminal.find('.terminal-input').focus();
                    }
                }
            });
            
            // إغلاق المحطة
            terminal.find('.terminal-close').click(function() {
                terminal.fadeOut();
            });
            
            // معالجة الأوامر
            terminal.find('.terminal-input').keypress(function(e) {
                if (e.which === 13) {
                    const command = $(this).val();
                    $(this).val('');
                    
                    const output = terminal.find('.terminal-output');
                    output.append(`<div class="command-line">cybersec@platform:~$ ${command}</div>`);
                    
                    // معالجة الأوامر
                    const response = this.processCommand(command);
                    output.append(`<div class="command-response">${response}</div>`);
                    
                    // التمرير للأسفل
                    output.scrollTop(output[0].scrollHeight);
                }
            }.bind(this));
            
            // CSS للمحطة
            $('<style>').text(`
                .hacker-terminal {
                    position: fixed;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%);
                    width: 80%;
                    max-width: 800px;
                    height: 60%;
                    background: rgba(0, 0, 0, 0.95);
                    border: 2px solid var(--primary-color);
                    border-radius: 10px;
                    z-index: 10000;
                    font-family: 'Courier New', monospace;
                    color: var(--primary-color);
                }
                
                .terminal-header {
                    background: var(--primary-color);
                    color: black;
                    padding: 0.5rem 1rem;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    border-radius: 8px 8px 0 0;
                }
                
                .terminal-close {
                    background: none;
                    border: none;
                    color: black;
                    font-size: 1.5rem;
                    cursor: pointer;
                }
                
                .terminal-body {
                    height: calc(100% - 40px);
                    display: flex;
                    flex-direction: column;
                }
                
                .terminal-output {
                    flex: 1;
                    padding: 1rem;
                    overflow-y: auto;
                    font-size: 0.9rem;
                    line-height: 1.4;
                }
                
                .terminal-input-line {
                    padding: 1rem;
                    border-top: 1px solid var(--primary-color);
                    display: flex;
                    align-items: center;
                }
                
                .terminal-input {
                    background: transparent;
                    border: none;
                    color: var(--primary-color);
                    font-family: inherit;
                    font-size: 0.9rem;
                    outline: none;
                    flex: 1;
                    margin-left: 0.5rem;
                }
                
                .command-line {
                    color: var(--light-text);
                    margin-bottom: 0.5rem;
                }
                
                .command-response {
                    color: var(--success-color);
                    margin-bottom: 1rem;
                    white-space: pre-wrap;
                }
            `).appendTo('head');
        },

        /**
         * معالجة أوامر المحطة
         */
        processCommand: function(command) {
            const cmd = command.toLowerCase().trim();
            
            const commands = {
                'help': 'الأوامر المتاحة:\n- help: عرض المساعدة\n- status: حالة النظام\n- scan: فحص الأمان\n- clear: مسح الشاشة\n- whoami: معلومات المستخدم\n- ls: عرض الملفات',
                'status': 'النظام: نشط ✓\nالأمان: محمي ✓\nالاتصال: مشفر ✓',
                'scan': 'جاري فحص النظام...\n[████████████████████] 100%\nلم يتم العثور على تهديدات',
                'whoami': cybersec_ajax.user_id > 0 ? 'مستخدم مسجل - مستوى الأمان: عالي' : 'زائر - مستوى الأمان: محدود',
                'ls': 'ctf-challenges/\nresources/\nprofile/\nleaderboard/',
                'clear': ''
            };
            
            if (cmd === 'clear') {
                $('.terminal-output').empty();
                return '';
            }
            
            return commands[cmd] || `الأمر '${command}' غير معروف. اكتب 'help' للمساعدة.`;
        },

        /**
         * تصور الشبكة
         */
        initNetworkVisualization: function() {
            // إضافة مؤشر الشبكة في الزاوية
            const networkIndicator = $(`
                <div class="network-indicator">
                    <div class="network-node active"></div>
                    <div class="network-node"></div>
                    <div class="network-node"></div>
                    <div class="network-status">متصل</div>
                </div>
            `);
            
            $('body').append(networkIndicator);
            
            // محاكاة نشاط الشبكة
            setInterval(() => {
                const nodes = networkIndicator.find('.network-node');
                nodes.removeClass('active');
                
                const randomNode = nodes.eq(Math.floor(Math.random() * nodes.length));
                randomNode.addClass('active');
            }, 2000);
            
            // CSS لمؤشر الشبكة
            $('<style>').text(`
                .network-indicator {
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    background: rgba(26, 26, 46, 0.9);
                    padding: 1rem;
                    border-radius: 10px;
                    border: 1px solid var(--primary-color);
                    z-index: 1000;
                    display: flex;
                    align-items: center;
                    gap: 0.5rem;
                }
                
                .network-node {
                    width: 8px;
                    height: 8px;
                    border-radius: 50%;
                    background: var(--gray-text);
                    transition: all 0.3s ease;
                }
                
                .network-node.active {
                    background: var(--success-color);
                    box-shadow: 0 0 10px var(--success-color);
                    animation: pulse 1s infinite;
                }
                
                .network-status {
                    color: var(--success-color);
                    font-size: 0.8rem;
                    margin-left: 0.5rem;
                }
            `).appendTo('head');
        },

        /**
         * تأثيرات الصوت (اختيارية)
         */
        initSoundEffects: function() {
            // يمكن إضافة تأثيرات صوتية للتفاعلات
            const playSound = (frequency, duration) => {
                if (typeof AudioContext !== 'undefined') {
                    const audioContext = new AudioContext();
                    const oscillator = audioContext.createOscillator();
                    const gainNode = audioContext.createGain();
                    
                    oscillator.connect(gainNode);
                    gainNode.connect(audioContext.destination);
                    
                    oscillator.frequency.value = frequency;
                    oscillator.type = 'sine';
                    
                    gainNode.gain.setValueAtTime(0.1, audioContext.currentTime);
                    gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + duration);
                    
                    oscillator.start(audioContext.currentTime);
                    oscillator.stop(audioContext.currentTime + duration);
                }
            };
            
            // أصوات للتفاعلات
            $('.cta-button, .card-button').click(function() {
                playSound(800, 0.1);
            });
            
            $('.nav-menu a').hover(function() {
                playSound(1000, 0.05);
            });
        }
    };

    // تشغيل النظام عند تحميل الصفحة
    $(document).ready(function() {
        CyberSecPlatform.init();
        
        // تأثيرات إضافية للتحميل
        setTimeout(() => {
            $('body').addClass('loaded');
        }, 500);
    });

    // إضافة CSS عام للتأثيرات
    $('<style>').text(`
        body {
            cursor: none;
            overflow-x: hidden;
        }
        
        body.loaded {
            animation: fadeIn 1s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        /* تأثيرات التمرير */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: var(--dark-bg);
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: var(--light-text);
        }
        
        /* تأثيرات الاختيار */
        ::selection {
            background: var(--primary-color);
            color: var(--dark-bg);
        }
        
        ::-moz-selection {
            background: var(--primary-color);
            color: var(--dark-bg);
        }
    `).appendTo('head');

})(jQuery);


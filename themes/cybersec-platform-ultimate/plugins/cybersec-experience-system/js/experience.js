/**
 * JavaScript لنظام الخبرة - CyberSec Platform
 */

(function($) {
    'use strict';

    let readingTimer = {
        isRunning: false,
        startTime: null,
        sessionId: null,
        intervalId: null,
        totalSeconds: 0
    };

    let experienceSystem = {
        init: function() {
            this.bindEvents();
            this.initReadingTimer();
            this.loadUserStats();
            this.initPageTracking();
        },

        bindEvents: function() {
            // أزرار مؤقت القراءة
            $(document).on('click', '#start-timer', this.startReadingTimer.bind(this));
            $(document).on('click', '#stop-timer', this.stopReadingTimer.bind(this));
            
            // تتبع النشاط على الصفحة
            $(window).on('beforeunload', this.handlePageUnload.bind(this));
            
            // تحديث الإحصائيات كل دقيقة
            setInterval(this.updateStats.bind(this), 60000);
        },

        initReadingTimer: function() {
            // استعادة حالة المؤقت من localStorage
            const savedTimer = localStorage.getItem('cybersec_reading_timer');
            if (savedTimer) {
                const timerData = JSON.parse(savedTimer);
                if (timerData.isRunning && timerData.startTime) {
                    const elapsed = Math.floor((Date.now() - timerData.startTime) / 1000);
                    if (elapsed < 7200) { // أقل من ساعتين
                        readingTimer = timerData;
                        readingTimer.totalSeconds = elapsed;
                        this.resumeTimer();
                    }
                }
            }
        },

        initPageTracking: function() {
            // تتبع تلقائي لوقت القراءة على الصفحات
            if (cybersec_exp_ajax.user_id > 0) {
                this.startAutoTracking();
            }
        },

        startAutoTracking: function() {
            // بدء تتبع تلقائي عند تحميل الصفحة
            setTimeout(() => {
                if (!readingTimer.isRunning) {
                    this.startReadingSession(true); // تتبع تلقائي
                }
            }, 5000); // بعد 5 ثوان من تحميل الصفحة
        },

        startReadingTimer: function() {
            if (readingTimer.isRunning) return;

            this.startReadingSession(false);
        },

        startReadingSession: function(isAutomatic = false) {
            const data = {
                action: 'start_reading_session',
                nonce: cybersec_exp_ajax.nonce,
                page_url: window.location.href,
                is_automatic: isAutomatic
            };

            $.post(cybersec_exp_ajax.ajax_url, data)
                .done((response) => {
                    if (response.success) {
                        readingTimer.isRunning = true;
                        readingTimer.startTime = Date.now();
                        readingTimer.sessionId = response.data.session_id;
                        readingTimer.totalSeconds = 0;

                        this.saveTimerState();
                        this.startTimerDisplay();
                        
                        if (!isAutomatic) {
                            this.updateTimerUI(true);
                            this.showNotification('تم بدء جلسة القراءة!', 'success');
                        }
                    }
                })
                .fail(() => {
                    this.showNotification('فشل في بدء جلسة القراءة', 'error');
                });
        },

        stopReadingTimer: function() {
            if (!readingTimer.isRunning) return;

            this.endReadingSession();
        },

        endReadingSession: function() {
            if (!readingTimer.sessionId) return;

            const data = {
                action: 'end_reading_session',
                nonce: cybersec_exp_ajax.nonce,
                session_id: readingTimer.sessionId
            };

            $.post(cybersec_exp_ajax.ajax_url, data)
                .done((response) => {
                    if (response.success) {
                        const result = response.data;
                        
                        this.stopTimerDisplay();
                        this.resetTimer();
                        this.updateTimerUI(false);
                        
                        // عرض النتائج
                        this.showPointsEarned(result.points_earned, result.duration, result.multiplier);
                        this.updateUserStats(result.total_points);
                        
                        this.showNotification(
                            `تم إنهاء الجلسة! حصلت على ${result.points_earned} نقطة`,
                            'success'
                        );
                    }
                })
                .fail(() => {
                    this.showNotification('فشل في إنهاء جلسة القراءة', 'error');
                });
        },

        resumeTimer: function() {
            readingTimer.isRunning = true;
            this.startTimerDisplay();
            this.updateTimerUI(true);
        },

        startTimerDisplay: function() {
            if (readingTimer.intervalId) {
                clearInterval(readingTimer.intervalId);
            }

            readingTimer.intervalId = setInterval(() => {
                readingTimer.totalSeconds++;
                this.updateTimerDisplay();
                this.saveTimerState();
                
                // حساب النقاط المتوقعة
                this.updateExpectedPoints();
            }, 1000);
        },

        stopTimerDisplay: function() {
            if (readingTimer.intervalId) {
                clearInterval(readingTimer.intervalId);
                readingTimer.intervalId = null;
            }
        },

        updateTimerDisplay: function() {
            const minutes = Math.floor(readingTimer.totalSeconds / 60);
            const seconds = readingTimer.totalSeconds % 60;

            $('#timer-minutes').text(minutes.toString().padStart(2, '0'));
            $('#timer-seconds').text(seconds.toString().padStart(2, '0'));
        },

        updateExpectedPoints: function() {
            const minutes = Math.floor(readingTimer.totalSeconds / 60);
            const basePoints = Math.floor(minutes / 60 * 50); // 50 نقطة لكل ساعة
            const multiplier = parseFloat($('#daily-multiplier').text()) || 1.0;
            const expectedPoints = Math.floor(basePoints * multiplier);

            $('#current-session-points').text(expectedPoints);
        },

        updateTimerUI: function(isRunning) {
            if (isRunning) {
                $('#start-timer').hide();
                $('#stop-timer').show();
                $('.reading-timer').addClass('pulse-effect');
            } else {
                $('#start-timer').show();
                $('#stop-timer').hide();
                $('.reading-timer').removeClass('pulse-effect');
            }
        },

        resetTimer: function() {
            readingTimer = {
                isRunning: false,
                startTime: null,
                sessionId: null,
                intervalId: null,
                totalSeconds: 0
            };

            this.clearTimerState();
            this.updateTimerDisplay();
        },

        saveTimerState: function() {
            localStorage.setItem('cybersec_reading_timer', JSON.stringify({
                isRunning: readingTimer.isRunning,
                startTime: readingTimer.startTime,
                sessionId: readingTimer.sessionId
            }));
        },

        clearTimerState: function() {
            localStorage.removeItem('cybersec_reading_timer');
        },

        handlePageUnload: function() {
            // إنهاء الجلسة عند مغادرة الصفحة
            if (readingTimer.isRunning && readingTimer.totalSeconds > 30) {
                // إرسال طلب متزامن لإنهاء الجلسة
                const data = new FormData();
                data.append('action', 'end_reading_session');
                data.append('nonce', cybersec_exp_ajax.nonce);
                data.append('session_id', readingTimer.sessionId);

                navigator.sendBeacon(cybersec_exp_ajax.ajax_url, data);
            }
        },

        loadUserStats: function() {
            if (cybersec_exp_ajax.user_id === '0') return;

            const data = {
                action: 'get_user_stats',
                nonce: cybersec_exp_ajax.nonce
            };

            $.post(cybersec_exp_ajax.ajax_url, data)
                .done((response) => {
                    if (response.success) {
                        this.updateUserStats(response.data.total_points);
                        $('#daily-multiplier').text(response.data.multiplier.toFixed(1));
                    }
                });
        },

        updateStats: function() {
            this.loadUserStats();
        },

        updateUserStats: function(totalPoints) {
            $('#total-points').text(totalPoints.toLocaleString());
            
            const level = Math.floor(totalPoints / 1000) + 1;
            $('#current-level').text(level);
            
            // تحديث شريط التقدم
            const levelProgress = (totalPoints % 1000) / 1000 * 100;
            $('.level-progress').css('width', levelProgress + '%');
        },

        showPointsEarned: function(points, duration, multiplier) {
            const notification = $(`
                <div class="points-notification">
                    <div style="font-size: 1.2rem; font-weight: bold;">🎉 جلسة مكتملة!</div>
                    <div>المدة: ${duration} دقيقة</div>
                    <div>النقاط: ${points} (مضاعف x${multiplier.toFixed(1)})</div>
                </div>
            `);

            $('body').append(notification);

            setTimeout(() => {
                notification.remove();
            }, 3000);
        },

        showNotification: function(message, type = 'info') {
            const colors = {
                success: '#00ff88',
                error: '#e94560',
                info: '#00d4ff'
            };

            const notification = $(`
                <div class="points-notification" style="background: ${colors[type]};">
                    ${message}
                </div>
            `);

            $('body').append(notification);

            setTimeout(() => {
                notification.remove();
            }, 3000);
        },

        // تتبع التفاعل مع المحتوى
        trackContentInteraction: function() {
            let scrollDepth = 0;
            let maxScroll = 0;

            $(window).on('scroll', () => {
                const scrollTop = $(window).scrollTop();
                const docHeight = $(document).height() - $(window).height();
                scrollDepth = Math.round((scrollTop / docHeight) * 100);

                if (scrollDepth > maxScroll) {
                    maxScroll = scrollDepth;
                }
            });

            // إرسال بيانات التفاعل كل 5 دقائق
            setInterval(() => {
                if (readingTimer.isRunning && maxScroll > 10) {
                    this.sendInteractionData({
                        scroll_depth: maxScroll,
                        time_on_page: readingTimer.totalSeconds
                    });
                }
            }, 300000); // 5 دقائق
        },

        sendInteractionData: function(data) {
            const postData = {
                action: 'track_content_interaction',
                nonce: cybersec_exp_ajax.nonce,
                interaction_data: data
            };

            $.post(cybersec_exp_ajax.ajax_url, postData);
        },

        // تحديات تفاعلية
        initChallenges: function() {
            this.checkDailyChallenges();
            this.bindChallengeEvents();
        },

        checkDailyChallenges: function() {
            const data = {
                action: 'get_daily_challenges',
                nonce: cybersec_exp_ajax.nonce
            };

            $.post(cybersec_exp_ajax.ajax_url, data)
                .done((response) => {
                    if (response.success) {
                        this.displayChallenges(response.data.challenges);
                    }
                });
        },

        displayChallenges: function(challenges) {
            const challengesContainer = $('.daily-challenges');
            if (challengesContainer.length === 0) return;

            let challengesHTML = '<h3>التحديات اليومية</h3>';
            
            challenges.forEach(challenge => {
                const isCompleted = challenge.completed;
                const statusClass = isCompleted ? 'challenge-completed' : 'challenge-reward';
                const statusText = isCompleted ? 'مكتمل ✓' : `+${challenge.points_reward} نقطة`;

                challengesHTML += `
                    <div class="challenge-item ${isCompleted ? 'completed' : ''}">
                        <div class="challenge-info">
                            <h4>${challenge.challenge_title}</h4>
                            <p>${challenge.challenge_description}</p>
                        </div>
                        <div class="${statusClass}">${statusText}</div>
                    </div>
                `;
            });

            challengesContainer.html(challengesHTML);
        },

        bindChallengeEvents: function() {
            // يمكن إضافة أحداث للتحديات التفاعلية هنا
        },

        // تأثيرات بصرية
        addVisualEffects: function() {
            // تأثير الجسيمات للخلفية
            this.createParticles();
            
            // تأثيرات التمرير
            this.initScrollEffects();
        },

        createParticles: function() {
            const particlesContainer = $('<div class="particles-container"></div>');
            $('body').append(particlesContainer);

            for (let i = 0; i < 20; i++) {
                const particle = $(`
                    <div class="particle" style="
                        position: fixed;
                        width: 2px;
                        height: 2px;
                        background: var(--primary-color);
                        border-radius: 50%;
                        opacity: 0.6;
                        animation: float ${5 + Math.random() * 10}s linear infinite;
                        left: ${Math.random() * 100}%;
                        top: ${Math.random() * 100}%;
                        z-index: -1;
                    ">
                `);
                
                particlesContainer.append(particle);
            }

            // إضافة CSS للرسوم المتحركة
            $('<style>').text(`
                @keyframes float {
                    0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
                    10% { opacity: 0.6; }
                    90% { opacity: 0.6; }
                    100% { transform: translateY(-100vh) rotate(360deg); opacity: 0; }
                }
            `).appendTo('head');
        },

        initScrollEffects: function() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.animation = 'slideInUp 0.6s ease forwards';
                    }
                });
            });

            $('.stat-card, .achievement-card, .challenge-item').each(function() {
                observer.observe(this);
            });
        }
    };

    // تشغيل النظام عند تحميل الصفحة
    $(document).ready(function() {
        experienceSystem.init();
        experienceSystem.trackContentInteraction();
        experienceSystem.initChallenges();
        experienceSystem.addVisualEffects();
    });

})(jQuery);


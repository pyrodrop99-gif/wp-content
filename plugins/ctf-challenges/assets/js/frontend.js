/**
 * CTF Challenges Pro - Frontend JavaScript
 */

jQuery(document).ready(function($) {
    
    // Initialize CTF functionality
    CTF_Frontend.init();
    
});

var CTF_Frontend = {
    
    init: function() {
        this.bindEvents();
        this.loadUserProgress();
    },
    
    bindEvents: function() {
        // Category card clicks
        $(document).on('click', '.ctf-category-card', this.handleCategoryClick);
        
        // Flag submission - handle both old and new form classes
        $(document).on('submit', '.flag-submission form', this.handleFlagSubmission);
        $(document).on('submit', '.ctf-flag-form', this.handleFlagSubmission);
        
        // Challenge card interactions
        $(document).on('click', '.ctf-challenge-card:not(.solved)', this.handleChallengeClick);
        
        // File download tracking
        $(document).on('click', '.file-link', this.trackFileDownload);
    },
    
    handleCategoryClick: function(e) {
        e.preventDefault();
        var categoryId = $(this).data('category');
        var categoryName = $(this).find('h3').text();
        
        // Add click effect
        $(this).addClass('loading');
        
        setTimeout(function() {
            // Navigate to category page or load challenges
            if (typeof ctf_category_url !== 'undefined') {
                window.location.href = ctf_category_url + '?category=' + categoryId;
            } else {
                CTF_Frontend.loadCategoryProvisional(categoryId, categoryName);
            }
        }, 300);
    },
    
    loadCategoryProvisional: function(categoryId, categoryName) {
        // Create a provisional category view
        var container = $('.ctf-categories-container');
        var provisionalContent = `
            <div class="ctf-category-view">
                <h2>${categoryName} Challenges</h2>
                <p>Challenge listing will be available soon. Configure your category pages to display challenges here.</p>
                <button class="back-to-categories button">Back to Categories</button>
            </div>
        `;
        
        container.fadeOut(300, function() {
            container.html(provisionalContent).fadeIn(300);
        });
        
        // Handle back button
        $(document).on('click', '.back-to-categories', function() {
            location.reload();
        });
    },
    
    handleChallengeClick: function(e) {
        // Expand challenge details or navigate to challenge page
        var $card = $(this);
        var challengeId = $card.data('challenge-id');
        
        if (!$card.hasClass('expanded')) {
            $card.addClass('expanded');
            // Load challenge details if not already loaded
            CTF_Frontend.loadChallengeDetails(challengeId, $card);
        }
    },
    
    loadChallengeDetails: function(challengeId, $card) {
        // Show loading state
        $card.find('.challenge-content').append('<div class="challenge-loading">Loading challenge details...</div>');
        
        // AJAX call to load challenge details
        $.ajax({
            url: ctf_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'ctf_get_challenge_details',
                challenge_id: challengeId,
                nonce: ctf_ajax.nonce
            },
            success: function(response) {
                if (response.success) {
                    CTF_Frontend.displayChallengeDetails(response.data, $card);
                } else {
                    CTF_Frontend.showError('Failed to load challenge details');
                }
            },
            error: function() {
                CTF_Frontend.showError('Connection error');
            },
            complete: function() {
                $card.find('.challenge-loading').remove();
            }
        });
    },
    
    displayChallengeDetails: function(data, $card) {
        var detailsHtml = `
            <div class="challenge-details">
                <div class="challenge-description">
                    ${data.description}
                </div>
                
                ${data.files ? `
                <div class="challenge-files">
                    <h4>Challenge Files</h4>
                    <div class="file-list">
                        ${data.files.map(file => `
                            <a href="${file.url}" class="file-link" data-file-id="${file.id}">
                                <i class="fas fa-download"></i> ${file.name}
                            </a>
                        `).join('')}
                    </div>
                </div>
                ` : ''}
                
                <div class="flag-submission">
                    <h4>Submit Flag</h4>
                    <form class="flag-form" data-challenge-id="${data.id}">
                        <div class="flag-input-group">
                            <input type="text" class="flag-input" placeholder="Enter your flag here..." required>
                            <button type="submit" class="flag-submit">Submit</button>
                        </div>
                        <div class="flag-result"></div>
                    </form>
                </div>
            </div>
        `;
        
        $card.find('.challenge-content').append(detailsHtml);
    },
    
    handleFlagSubmission: function(e) {
        e.preventDefault();
        
        var $form = $(this);
        var $input = $form.find('input[name="flag"]');
        var $submit = $form.find('button[type="submit"]');
        var $result = $form.find('.ctf-flag-result');
        var challengeId = $form.data('challenge-id');
        var flag = $input.val().trim();
        
        if (!flag) {
            CTF_Frontend.showFlagResult($result, 'error', 'الرجاء إدخال العلم - Please enter a flag');
            return;
        }
        
        // Show loading state with animation
        $submit.prop('disabled', true);
        $submit.html('<i class="fas fa-spinner fa-spin"></i> جاري التحقق...');
        $result.hide();
        $form.addClass('submitting');
        
        // Submit flag
        $.ajax({
            url: ctf_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'ctf_submit_flag',
                challenge_id: challengeId,
                flag: flag,
                nonce: ctf_ajax.nonce
            },
            success: function(response) {
                if (response.success) {
                    // Success - flag is correct
                    CTF_Frontend.showFlagResult($result, 'success', 
                        `🎉 صحيح! حصلت على ${response.data.points_earned} نقطة! - Correct! You earned ${response.data.points_earned} XP!`);
                    
                    // Mark challenge as solved
                    var $card = $form.closest('.ctf-challenge-card');
                    CTF_Frontend.markChallengeAsSolved($card, response.data);
                    
                    // Disable form
                    $input.prop('disabled', true);
                    $submit.hide();
                    
                    // Show success animation
                    CTF_Frontend.showSuccessAnimation($card);
                    
                    // Update global stats if available
                    CTF_Frontend.updateGlobalStats(response.data.points_earned);
                } else {
                    // Error - flag is incorrect
                    CTF_Frontend.showFlagResult($result, 'error', response.data.message || '❌ علم خاطئ، حاول مرة أخرى - Incorrect flag. Try again!');
                    $input.focus().select();
                    
                    // Shake animation for incorrect
                    $form.addClass('shake');
                    setTimeout(function() {
                        $form.removeClass('shake');
                    }, 500);
                }
            },
            error: function() {
                CTF_Frontend.showFlagResult($result, 'error', 'خطأ في الاتصال، حاول مرة أخرى - Connection error. Please try again.');
            },
            complete: function() {
                $form.removeClass('submitting');
                $submit.prop('disabled', false).html('ارسال');
            }
        });
    },
    
    showFlagResult: function($result, type, message) {
        $result
            .removeClass('success error')
            .addClass(type)
            .text(message)
            .fadeIn(300);
    },
    
    markChallengeAsSolved: function($card, data) {
        $card.addClass('ctf-completed');
        
        // Add green ribbon if not already present
        if (!$card.find('.ctf-solved-ribbon').length) {
            $card.prepend('<div class="ctf-solved-ribbon">SOLVED</div>');
        }
        
        // Add celebration effect
        $card.append('<div class="celebration">🎉</div>');
        setTimeout(function() {
            $card.find('.celebration').fadeOut(1000);
        }, 2000);
        
        // Update user stats
        this.updateUserStats(data.points_earned);
    },
    
    updateUserStats: function(pointsEarned) {
        // Update any visible user stats
        $('.ctf-user-stats').each(function() {
            var $stats = $(this);
            var $totalPoints = $stats.find('.total-points .stat-value');
            var $solvedChallenges = $stats.find('.solved-challenges .stat-value');
            
            if ($totalPoints.length) {
                var currentPoints = parseInt($totalPoints.text()) || 0;
                $totalPoints.text(currentPoints + pointsEarned);
            }
            
            if ($solvedChallenges.length) {
                var currentSolved = parseInt($solvedChallenges.text()) || 0;
                $solvedChallenges.text(currentSolved + 1);
            }
        });
    },
    
    trackFileDownload: function(e) {
        var fileId = $(this).data('file-id');
        var fileName = $(this).text().trim();
        
        // Track download analytics
        $.post(ctf_ajax.ajax_url, {
            action: 'ctf_track_download',
            file_id: fileId,
            file_name: fileName,
            nonce: ctf_ajax.nonce
        });
    },
    
    loadUserProgress: function() {
        if (!ctf_ajax.user_id) return;
        
        // Load user's solved challenges to mark them as completed
        $.post(ctf_ajax.ajax_url, {
            action: 'ctf_get_user_progress',
            nonce: ctf_ajax.nonce
        }, function(response) {
            if (response.success && response.data.solved) {
                response.data.solved.forEach(function(challengeId) {
                    $('.ctf-challenge-card[data-challenge-id="' + challengeId + '"]')
                        .addClass('solved');
                });
            }
        });
    },
    
    showError: function(message) {
        // Create a temporary error notification
        var $error = $('<div class="ctf-error-notice">' + message + '</div>');
        $('body').append($error);
        
        $error.fadeIn(300).delay(3000).fadeOut(300, function() {
            $(this).remove();
        });
    },
    
    showSuccessAnimation: function($card) {
        // Create floating points animation
        var points = $card.find('.challenge-points').text() || '100';
        var $floatingPoints = $('<div class="floating-points">+' + points + '</div>');
        
        $card.append($floatingPoints);
        
        setTimeout(function() {
            $floatingPoints.remove();
        }, 2000);
    },
    
    updateGlobalStats: function(pointsEarned) {
        // Update leaderboard if present on page
        if ($('.ctf-leaderboard').length) {
            // Refresh leaderboard after a delay
            setTimeout(function() {
                location.reload();
            }, 2000);
        }
        
        // Update user stats if present
        $('.ctf-user-stats').each(function() {
            var $stats = $(this);
            var $totalPoints = $stats.find('.total-points .stat-value');
            var $solvedChallenges = $stats.find('.solved-challenges .stat-value');
            
            if ($totalPoints.length) {
                var currentPoints = parseInt($totalPoints.text().replace(/,/g, '')) || 0;
                $totalPoints.text((currentPoints + pointsEarned).toLocaleString());
                
                // Animate the number change
                $totalPoints.addClass('highlight');
                setTimeout(function() {
                    $totalPoints.removeClass('highlight');
                }, 1000);
            }
            
            if ($solvedChallenges.length) {
                var currentSolved = parseInt($solvedChallenges.text()) || 0;
                $solvedChallenges.text(currentSolved + 1);
                $solvedChallenges.addClass('highlight');
                setTimeout(function() {
                    $solvedChallenges.removeClass('highlight');
                }, 1000);
            }
        });
    }
};

// CSS for error notices
$(document).ready(function() {
    $('head').append(`
        <style>
        .ctf-error-notice {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #ff4757;
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(255, 71, 87, 0.3);
            z-index: 9999;
            display: none;
            max-width: 300px;
        }
        
        .challenge-loading {
            text-align: center;
            padding: 20px;
            color: #a0a0a0;
            font-style: italic;
        }
        
        .celebration {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 3rem;
            z-index: 10;
            animation: bounce 0.6s ease infinite alternate;
        }
        
        @keyframes bounce {
            from { transform: translate(-50%, -50%) scale(1); }
            to { transform: translate(-50%, -50%) scale(1.2); }
        }
        
        .ctf-category-view {
            text-align: center;
            padding: 40px 20px;
            color: #ffffff;
        }
        
        .ctf-category-view h2 {
            color: #00d4ff;
            margin-bottom: 20px;
        }
        
        .back-to-categories {
            background: #00d4ff;
            color: #1a1a2e;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 20px;
        }
        
        /* Form animations */
        .flag-form.submitting {
            opacity: 0.8;
        }
        
        .flag-form.shake {
            animation: shake 0.5s ease-in-out;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        /* Success animations */
        .floating-points {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: linear-gradient(90deg, #00ff88, #00d4ff);
            color: #1a1a2e;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: bold;
            font-size: 1.2rem;
            z-index: 100;
            animation: floatUp 2s ease-out forwards;
            pointer-events: none;
        }
        
        @keyframes floatUp {
            0% {
                transform: translate(-50%, -50%) scale(0.8);
                opacity: 0;
            }
            50% {
                transform: translate(-50%, -80px) scale(1.2);
                opacity: 1;
            }
            100% {
                transform: translate(-50%, -120px) scale(1);
                opacity: 0;
            }
        }
        
        /* Stats highlight animation */
        .stat-value.highlight {
            animation: highlight 1s ease-in-out;
        }
        
        @keyframes highlight {
            0%, 100% {
                transform: scale(1);
                color: inherit;
            }
            50% {
                transform: scale(1.1);
                color: #00ff88;
                text-shadow: 0 0 10px rgba(0, 255, 136, 0.5);
            }
        }
        
        /* Loading spinner animation */
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .fa-spinner {
            animation: spin 1s linear infinite;
        }
        </style>
    `);
});

/**
 * CTF Challenges Pro - Admin JavaScript
 */

(function($) {
    'use strict';

    // Initialize when document is ready
    $(document).ready(function() {
        CTF_Admin.init();
    });

    /**
     * Main Admin Class
     */
    window.CTF_Admin = {
        
        /**
         * Initialize admin functionality
         */
        init: function() {
            this.bindEvents();
            this.initSortable();
            this.initMediaUploader();
            this.initTooltips();
            this.initConfirmDialogs();
        },

        /**
         * Bind event handlers
         */
        bindEvents: function() {
            // File deletion
            $(document).on('click', '.ctf-delete-file', this.handleFileDelete);
            
            // Challenge editing
            $(document).on('click', '.ctf-view-flag', this.showFlagModal);
            $(document).on('click', '.ctf-view-user-details', this.showUserDetails);
            
            // Export functionality
            $(document).on('click', '.ctf-export-btn', this.handleExport);
            
            // Modal controls
            $(document).on('click', '.ctf-modal-close', this.closeModal);
            $(document).on('click', '.ctf-modal', this.handleModalBackdropClick);
            
            // Form enhancements
            $(document).on('change', '#challenge_category', this.updateChallengePreview);
            $(document).on('input', '#challenge_points', this.validatePoints);
            
            // Settings page toggles
            $(document).on('change', 'input[type="checkbox"]', this.handleSettingsToggle);
            
            // Keyboard shortcuts
            $(document).on('keydown', this.handleKeyboardShortcuts);
        },

        /**
         * Initialize sortable functionality
         */
        initSortable: function() {
            if ($('#ctf-categories-sortable').length) {
                $('#ctf-categories-sortable').sortable({
                    handle: '.ctf-category-handle',
                    placeholder: 'ctf-category-placeholder',
                    tolerance: 'pointer',
                    opacity: 0.8,
                    start: function(event, ui) {
                        ui.placeholder.height(ui.item.height());
                        ui.item.addClass('dragging');
                    },
                    stop: function(event, ui) {
                        ui.item.removeClass('dragging');
                    },
                    update: function(event, ui) {
                        CTF_Admin.updateCategoryOrder();
                    }
                });
            }
        },

        /**
         * Update category order via AJAX
         */
        updateCategoryOrder: function() {
            var categoryOrder = [];
            $('#ctf-categories-sortable .ctf-category-item').each(function(index) {
                categoryOrder.push($(this).data('id'));
            });

            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'ctf_update_category_order',
                    nonce: ctf_admin_ajax.nonce,
                    category_order: categoryOrder
                },
                success: function(response) {
                    if (response.success) {
                        CTF_Admin.showNotice('success', 'Category order updated successfully!', 3000);
                    } else {
                        CTF_Admin.showNotice('error', 'Failed to update category order.');
                    }
                },
                error: function() {
                    CTF_Admin.showNotice('error', 'An error occurred while updating category order.');
                }
            });
        },

        /**
         * Handle file deletion
         */
        handleFileDelete: function(e) {
            e.preventDefault();

            if (!confirm('Are you sure you want to delete this file?')) {
                return;
            }

            var $button = $(this);
            var fileId = $button.data('file-id');
            var $fileItem = $button.closest('.ctf-file-item');

            $button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'ctf_delete_challenge_file',
                    nonce: ctf_admin_ajax.nonce,
                    file_id: fileId
                },
                success: function(response) {
                    if (response.success) {
                        $fileItem.fadeOut(300, function() {
                            $(this).remove();
                        });
                        CTF_Admin.showNotice('success', 'File deleted successfully!');
                    } else {
                        CTF_Admin.showNotice('error', response.data.message || 'Failed to delete file.');
                        $button.prop('disabled', false).text('Delete');
                    }
                },
                error: function() {
                    CTF_Admin.showNotice('error', 'An error occurred while deleting the file.');
                    $button.prop('disabled', false).text('Delete');
                }
            });
        },

        /**
         * Show flag modal
         */
        showFlagModal: function(e) {
            e.preventDefault();
            
            var flag = $(this).data('flag');
            var $modal = $('#ctf-flag-modal');
            
            $modal.find('#ctf-flag-text').text(flag);
            $modal.show();
            
            // Focus management for accessibility
            $modal.find('.ctf-modal-close').focus();
        },

        /**
         * Show user details modal
         */
        showUserDetails: function(e) {
            e.preventDefault();
            
            var userId = $(this).data('user-id');
            var $modal = $('#ctf-user-modal');
            var $content = $('#ctf-user-details-content');
            
            $content.html('<div class="ctf-loading"><i class="fas fa-spinner fa-spin"></i> Loading user details...</div>');
            $modal.show();
            
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'ctf_get_user_details',
                    nonce: ctf_admin_ajax.nonce,
                    user_id: userId
                },
                success: function(response) {
                    if (response.success) {
                        $content.html(response.data.html);
                    } else {
                        $content.html('<p>Failed to load user details.</p>');
                    }
                },
                error: function() {
                    $content.html('<p>An error occurred while loading user details.</p>');
                }
            });
        },

        /**
         * Handle data export
         */
        handleExport: function(e) {
            e.preventDefault();
            
            var $button = $(this);
            var exportType = $button.data('export');
            var originalText = $button.text();
            
            $button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Exporting...');
            
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'ctf_export_data',
                    nonce: ctf_admin_ajax.nonce,
                    export_type: exportType
                },
                success: function(response) {
                    if (response.success) {
                        // Create and trigger download
                        var dataStr = "data:text/json;charset=utf-8," + encodeURIComponent(JSON.stringify(response.data.data, null, 2));
                        var downloadAnchor = document.createElement('a');
                        downloadAnchor.setAttribute("href", dataStr);
                        downloadAnchor.setAttribute("download", response.data.filename);
                        downloadAnchor.style.display = 'none';
                        document.body.appendChild(downloadAnchor);
                        downloadAnchor.click();
                        document.body.removeChild(downloadAnchor);
                        
                        CTF_Admin.showNotice('success', 'Export completed successfully!');
                    } else {
                        CTF_Admin.showNotice('error', 'Export failed. Please try again.');
                    }
                },
                error: function() {
                    CTF_Admin.showNotice('error', 'An error occurred during export.');
                },
                complete: function() {
                    $button.prop('disabled', false).text(originalText);
                }
            });
        },

        /**
         * Initialize media uploader
         */
        initMediaUploader: function() {
            if (typeof wp === 'undefined' || !wp.media) {
                return;
            }

            // Custom file uploader for challenge files
            $(document).on('click', '.ctf-upload-file-btn', function(e) {
                e.preventDefault();
                
                var $button = $(this);
                var $input = $button.siblings('input[type="file"]');
                
                var frame = wp.media({
                    title: 'Select Challenge File',
                    button: {
                        text: 'Use File'
                    },
                    multiple: true
                });
                
                frame.on('select', function() {
                    var attachments = frame.state().get('selection').toJSON();
                    // Handle selected files
                    CTF_Admin.handleMediaSelection(attachments, $input);
                });
                
                frame.open();
            });
        },

        /**
         * Handle media selection
         */
        handleMediaSelection: function(attachments, $input) {
            var fileList = [];
            
            attachments.forEach(function(attachment) {
                fileList.push(attachment.filename);
            });
            
            if (fileList.length > 0) {
                var $preview = $input.siblings('.file-preview');
                if (!$preview.length) {
                    $preview = $('<div class="file-preview"></div>');
                    $input.after($preview);
                }
                
                $preview.html('<p>Selected files: ' + fileList.join(', ') + '</p>');
            }
        },

        /**
         * Close modal
         */
        closeModal: function() {
            $(this).closest('.ctf-modal').hide();
        },

        /**
         * Handle modal backdrop clicks
         */
        handleModalBackdropClick: function(e) {
            if (e.target === this) {
                $(this).hide();
            }
        },

        /**
         * Update challenge preview
         */
        updateChallengePreview: function() {
            var categoryId = $(this).val();
            var $preview = $('#challenge-preview');
            
            if (!categoryId || !$preview.length) {
                return;
            }
            
            // Fetch category info and update preview
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'ctf_get_category_info',
                    nonce: ctf_admin_ajax.nonce,
                    category_id: categoryId
                },
                success: function(response) {
                    if (response.success) {
                        $preview.html(
                            '<div class="category-preview">' +
                            '<i class="' + response.data.icon + '"></i> ' +
                            '<span>' + response.data.name + '</span>' +
                            '</div>'
                        ).show();
                    }
                }
            });
        },

        /**
         * Validate points input
         */
        validatePoints: function() {
            var $input = $(this);
            var value = parseInt($input.val());
            var $feedback = $input.siblings('.points-feedback');
            
            if (!$feedback.length) {
                $feedback = $('<div class="points-feedback"></div>');
                $input.after($feedback);
            }
            
            if (value < 1 || value > 10000) {
                $feedback.text('Points should be between 1 and 10,000').addClass('error');
            } else if (value < 50) {
                $feedback.text('Consider higher points for better motivation').removeClass('error').addClass('warning');
            } else {
                $feedback.text('').removeClass('error warning');
            }
        },

        /**
         * Handle settings toggles
         */
        handleSettingsToggle: function() {
            var $checkbox = $(this);
            var settingName = $checkbox.attr('name');
            
            // Show/hide dependent settings
            if (settingName === 'ctf_challenges_settings[points_enabled]') {
                $('.leaderboard-settings').toggle($checkbox.is(':checked'));
            }
            
            if (settingName === 'ctf_challenges_settings[file_uploads_enabled]') {
                $('.file-settings').toggle($checkbox.is(':checked'));
            }
        },

        /**
         * Initialize tooltips
         */
        initTooltips: function() {
            // Simple tooltip implementation for admin
            $('[data-tooltip]').hover(function() {
                var $this = $(this);
                var tooltipText = $this.data('tooltip');
                
                var $tooltip = $('<div class="ctf-admin-tooltip">' + tooltipText + '</div>');
                $('body').append($tooltip);
                
                $this.on('mousemove.tooltip', function(e) {
                    $tooltip.css({
                        left: e.pageX + 10,
                        top: e.pageY - 30
                    });
                });
                
            }, function() {
                $('.ctf-admin-tooltip').remove();
                $(this).off('mousemove.tooltip');
            });
        },

        /**
         * Initialize confirmation dialogs
         */
        initConfirmDialogs: function() {
            // Enhanced confirmation dialogs
            $(document).on('click', '[data-confirm]', function(e) {
                var message = $(this).data('confirm');
                if (message && !confirm(message)) {
                    e.preventDefault();
                    return false;
                }
            });
            
            // Dangerous action confirmations
            $(document).on('click', '.button-delete, .ctf-reset-progress', function(e) {
                if (!$(this).data('confirm')) {
                    var action = $(this).text().toLowerCase();
                    var defaultMessage = 'Are you sure you want to ' + action + '? This action cannot be undone.';
                    
                    if (!confirm(defaultMessage)) {
                        e.preventDefault();
                        return false;
                    }
                }
            });
        },

        /**
         * Handle keyboard shortcuts
         */
        handleKeyboardShortcuts: function(e) {
            // Ctrl/Cmd + S to save
            if ((e.ctrlKey || e.metaKey) && e.keyCode === 83) {
                e.preventDefault();
                var $submitButton = $('.button-primary[type="submit"]').first();
                if ($submitButton.length) {
                    $submitButton.click();
                }
            }
            
            // Escape to close modals
            if (e.keyCode === 27) {
                $('.ctf-modal:visible').hide();
            }
        },

        /**
         * Show admin notices
         */
        showNotice: function(type, message, duration) {
            duration = duration || 5000;
            
            var $notice = $('<div class="notice notice-' + type + ' is-dismissible"><p>' + message + '</p></div>');
            $('.wrap h1').after($notice);
            
            // Auto-dismiss
            setTimeout(function() {
                $notice.fadeOut(300, function() {
                    $(this).remove();
                });
            }, duration);
            
            // Manual dismiss
            $notice.on('click', '.notice-dismiss', function() {
                $notice.fadeOut(300, function() {
                    $(this).remove();
                });
            });
        },

        /**
         * Copy to clipboard utility
         */
        copyToClipboard: function(text, $button) {
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(function() {
                    CTF_Admin.showCopyFeedback($button);
                });
            } else {
                // Fallback for older browsers
                var textArea = document.createElement('textarea');
                textArea.value = text;
                textArea.style.position = 'fixed';
                textArea.style.left = '-999999px';
                textArea.style.top = '-999999px';
                document.body.appendChild(textArea);
                textArea.focus();
                textArea.select();
                
                try {
                    document.execCommand('copy');
                    CTF_Admin.showCopyFeedback($button);
                } catch (err) {
                    console.error('Copy failed:', err);
                }
                
                document.body.removeChild(textArea);
            }
        },

        /**
         * Show copy feedback
         */
        showCopyFeedback: function($button) {
            var originalText = $button.html();
            $button.html('<i class="fas fa-check"></i> Copied!').addClass('copied');
            
            setTimeout(function() {
                $button.html(originalText).removeClass('copied');
            }, 2000);
        },

        /**
         * Form validation
         */
        validateForm: function($form) {
            var isValid = true;
            var errors = [];
            
            // Required fields
            $form.find('[required]').each(function() {
                var $field = $(this);
                var value = $field.val().trim();
                
                if (!value) {
                    isValid = false;
                    $field.addClass('error');
                    errors.push($field.prev('label').text() + ' is required.');
                } else {
                    $field.removeClass('error');
                }
            });
            
            // Email validation
            $form.find('input[type="email"]').each(function() {
                var $field = $(this);
                var email = $field.val().trim();
                var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                
                if (email && !emailRegex.test(email)) {
                    isValid = false;
                    $field.addClass('error');
                    errors.push('Please enter a valid email address.');
                } else {
                    $field.removeClass('error');
                }
            });
            
            // Show errors
            if (!isValid) {
                var errorMessage = 'Please fix the following errors:\n' + errors.join('\n');
                alert(errorMessage);
            }
            
            return isValid;
        },

        /**
         * Auto-save functionality
         */
        initAutoSave: function($form) {
            var saveKey = 'ctf_autosave_' + $form.attr('id');
            var saveInterval;
            
            // Load saved data
            var savedData = localStorage.getItem(saveKey);
            if (savedData) {
                try {
                    var data = JSON.parse(savedData);
                    Object.keys(data).forEach(function(name) {
                        $form.find('[name="' + name + '"]').val(data[name]);
                    });
                } catch (e) {
                    // Ignore invalid saved data
                }
            }
            
            // Auto-save on change
            $form.on('change input', function() {
                clearTimeout(saveInterval);
                saveInterval = setTimeout(function() {
                    var formData = {};
                    $form.serializeArray().forEach(function(item) {
                        formData[item.name] = item.value;
                    });
                    localStorage.setItem(saveKey, JSON.stringify(formData));
                }, 1000);
            });
            
            // Clear on successful submit
            $form.on('submit', function() {
                localStorage.removeItem(saveKey);
            });
        },

        /**
         * Initialize drag and drop file upload
         */
        initDragDrop: function() {
            var $dropZone = $('.ctf-drag-drop-zone');
            
            if (!$dropZone.length) {
                return;
            }
            
            $dropZone.on('dragover dragenter', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).addClass('drag-over');
            });
            
            $dropZone.on('dragleave', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).removeClass('drag-over');
            });
            
            $dropZone.on('drop', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).removeClass('drag-over');
                
                var files = e.originalEvent.dataTransfer.files;
                if (files.length > 0) {
                    CTF_Admin.handleFileUpload(files, $(this));
                }
            });
        },

        /**
         * Handle file upload
         */
        handleFileUpload: function(files, $container) {
            var $fileInput = $container.find('input[type="file"]');
            
            // Add files to input
            if ($fileInput.length && files.length > 0) {
                $fileInput[0].files = files;
                $fileInput.trigger('change');
            }
        },

        /**
         * Progress tracking
         */
        updateProgress: function(current, total, $progressBar) {
            if (!$progressBar || !$progressBar.length) {
                return;
            }
            
            var percentage = Math.round((current / total) * 100);
            $progressBar.find('.progress-fill').css('width', percentage + '%');
            $progressBar.find('.progress-text').text(percentage + '%');
        }
    };

    // Add admin-specific CSS
    var adminCSS = `
        <style>
        .ctf-admin-tooltip {
            position: absolute;
            background: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 8px 12px;
            border-radius: 4px;
            font-size: 12px;
            white-space: nowrap;
            z-index: 10000;
            pointer-events: none;
        }
        
        .ctf-admin-tooltip::after {
            content: "";
            position: absolute;
            top: 100%;
            left: 50%;
            margin-left: -5px;
            border: 5px solid transparent;
            border-top-color: rgba(0, 0, 0, 0.8);
        }
        
        .dragging {
            opacity: 0.5;
            transform: rotate(5deg);
        }
        
        .error {
            border-color: #dc3545 !important;
            box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1) !important;
        }
        
        .points-feedback {
            margin-top: 5px;
            font-size: 12px;
        }
        
        .points-feedback.error {
            color: #dc3545;
        }
        
        .points-feedback.warning {
            color: #ffc107;
        }
        
        .category-preview {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            margin-top: 8px;
        }
        
        .category-preview i {
            color: #00d4ff;
            font-size: 16px;
        }
        
        .copied {
            background-color: #28a745 !important;
            border-color: #28a745 !important;
        }
        
        .ctf-drag-drop-zone {
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            padding: 40px;
            text-align: center;
            color: #6c757d;
            transition: all 0.3s ease;
        }
        
        .ctf-drag-drop-zone.drag-over {
            border-color: #00d4ff;
            background: rgba(0, 212, 255, 0.05);
        }
        
        .ctf-progress-bar {
            width: 100%;
            height: 20px;
            background: #e9ecef;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
        }
        
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #00d4ff, #0099cc);
            transition: width 0.3s ease;
        }
        
        .progress-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 12px;
            font-weight: bold;
            color: #333;
        }
        </style>
    `;
    
    $('head').append(adminCSS);

})(jQuery);

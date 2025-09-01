/**
 * Advanced Menu Pro - Admin JavaScript
 */

jQuery(document).ready(function($) {
    
    // معاينة الأيقونات فورياً
    $(document).on('input', '.edit-menu-item-icon', function() {
        const iconClass = $(this).val();
        const itemId = $(this).attr('id').replace('edit-menu-item-icon-', '');
        const preview = $('#icon-preview-' + itemId);
        
        if (iconClass.trim()) {
            preview.html('<i class="' + iconClass + '"></i>');
            preview.removeClass('empty');
        } else {
            preview.html('<span>معاينة</span>');
            preview.addClass('empty');
        }
    });
    
    // أزرار الأيقونات المقترحة
    $(document).on('click', '.icon-suggestion', function(e) {
        e.preventDefault();
        const icon = $(this).data('icon');
        const targetInput = $(this).closest('.field-icon').find('.edit-menu-item-icon');
        targetInput.val(icon).trigger('input');
        $(this).addClass('selected').siblings().removeClass('selected');
        
        setTimeout(function() {
            $('.icon-suggestion').removeClass('selected');
        }, 1000);
    });
    
    // نسخ معرفات العناصر عند النقر
    $(document).on('click', '.selector-id, .selector-class', function() {
        const text = $(this).text();
        
        // نسخ النص
        if (navigator.clipboard) {
            navigator.clipboard.writeText(text).then(function() {
                showCopySuccess($(this));
            }.bind(this));
        } else {
            // Fallback للمتصفحات القديمة
            const textArea = document.createElement('textarea');
            textArea.value = text;
            document.body.appendChild(textArea);
            textArea.select();
            document.execCommand('copy');
            document.body.removeChild(textArea);
            showCopySuccess($(this));
        }
    });
    
    function showCopySuccess(element) {
        const originalBg = element.css('background-color');
        const originalColor = element.css('color');
        
        element.css({
            'background-color': '#00a32a',
            'color': 'white'
        });
        
        setTimeout(function() {
            element.css({
                'background-color': originalBg,
                'color': originalColor
            });
        }, 500);
    }
    
    // تحسين عرض القوائم في صفحة nav-menus.php
    if ($('body').hasClass('nav-menus-php')) {
        enhanceMenusPage();
    }
    
    function enhanceMenusPage() {
        // إضافة معرفات العناصر
        $('.menu-item').each(function() {
            const itemId = $(this).find('[id*="menu-item-db-id"]').val();
            if (itemId) {
                // إضافة badge للمعرف
                const badge = $('<span class="menu-item-id-badge">ID: ' + itemId + '</span>');
                $(this).find('.menu-item-handle .item-title').append(badge);
                
                // إضافة data attribute
                $(this).attr('data-menu-item-id', itemId);
            }
        });
        
        // تحسين ترتيب الحقول
        $('.advanced-menu-field').each(function() {
            $(this).insertAfter($(this).closest('.menu-item-settings').find('.field-move'));
        });
        
        // إضافة زر سريع لفتح محرر CSS
        const cssButton = $('<a href="' + ajaxurl.replace('admin-ajax.php', 'admin.php?page=advanced-menu-css') + '" class="button button-secondary advanced-menu-css-btn"><i class="dashicons dashicons-editor-code"></i> محرر CSS العام</a>');
        $('.nav-menus-php .nav-tab-wrapper').after('<div class="advanced-menu-quick-actions">' + cssButton[0].outerHTML + '</div>');
    }
    
    // محرر CSS متقدم
    if ($('#advanced-menu-css-editor').length) {
        enhanceCSSEditor();
    }
    
    function enhanceCSSEditor() {
        const editor = $('#advanced-menu-css-editor');
        
        // إضافة أرقام الأسطر
        const lineNumbers = $('<div class="css-line-numbers"></div>');
        editor.before(lineNumbers);
        
        function updateLineNumbers() {
            const lines = editor.val().split('\n').length;
            let numbers = '';
            for (let i = 1; i <= lines; i++) {
                numbers += i + '\n';
            }
            lineNumbers.text(numbers);
        }
        
        editor.on('input scroll', updateLineNumbers);
        updateLineNumbers();
        
        // إضافة اختصارات لوحة المفاتيح
        editor.on('keydown', function(e) {
            // Tab للمسافة البادئة
            if (e.keyCode === 9) {
                e.preventDefault();
                const start = this.selectionStart;
                const end = this.selectionEnd;
                const value = $(this).val();
                
                $(this).val(value.substring(0, start) + '    ' + value.substring(end));
                this.selectionStart = this.selectionEnd = start + 4;
            }
            
            // Ctrl+S للحفظ
            if (e.ctrlKey && e.keyCode === 83) {
                e.preventDefault();
                $(this).closest('form').find('input[type="submit"]').click();
            }
        });
        
        // إضافة تلوين syntax بسيط
        syntaxHighlight();
    }
    
    function syntaxHighlight() {
        // تلوين بسيط للـ CSS
        const editor = $('#advanced-menu-css-editor');
        const preview = $('<div class="css-preview"></div>');
        editor.after(preview);
        
        editor.on('input', function() {
            let css = $(this).val();
            
            // تلوين الـ selectors
            css = css.replace(/([.#][\w-]+)/g, '<span class="css-selector">$1</span>');
            
            // تلوين الـ properties
            css = css.replace(/([\w-]+)(\s*:)/g, '<span class="css-property">$1</span>$2');
            
            // تلوين الـ values
            css = css.replace(/:\s*([^;]+)/g, ': <span class="css-value">$1</span>');
            
            // تلوين التعليقات
            css = css.replace(/(\/\*.*?\*\/)/gs, '<span class="css-comment">$1</span>');
            
            preview.html('<pre>' + css + '</pre>');
        });
    }
    
    // إضافة إشعار للتحديث
    $('.advanced-menu-css-editor-page form').on('submit', function() {
        $(this).find('input[type="submit"]').val('جاري الحفظ...').prop('disabled', true);
    });
    
    // إضافة مؤشرات مساعدة
    $('.menu-item-reference code').each(function() {
        $(this).attr('title', 'انقر للنسخ');
        $(this).css('cursor', 'pointer');
    });
});

/**
 * دالة مساعدة لإضافة tooltip
 */
function addTooltip(element, text) {
    element.attr('title', text);
    
    // إضافة tooltip مخصص للمتصفحات الحديثة
    if (typeof Tooltip !== 'undefined') {
        new Tooltip(element[0], {
            title: text,
            placement: 'top'
        });
    }
}

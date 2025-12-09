jQuery(document).ready(function($) {
    // Flatpickr初期化 (日本語対応)
    if (typeof flatpickr !== 'undefined') {
        flatpickr('.acf-datepicker', {
            dateFormat: 'Y-m-d',
            locale: {
                firstDayOfWeek: 1,
                weekdays: {
                    shorthand: ['日', '月', '火', '水', '木', '金', '土'],
                    longhand: ['日曜日', '月曜日', '火曜日', '水曜日', '木曜日', '金曜日', '土曜日']
                },
                months: {
                    shorthand: ['1月', '2月', '3月', '4月', '5月', '6月', '7月', '8月', '9月', '10月', '11月', '12月'],
                    longhand: ['1月', '2月', '3月', '4月', '5月', '6月', '7月', '8月', '9月', '10月', '11月', '12月']
                }
            }
        });
    }
    
    $('.acf-form').each(function() {
        const $form = $(this);
        const $wrapper = $form.closest('.acf-form-wrapper');
        const formId = $wrapper.data('form-id');
        
        // 確認ボタン
        $form.find('.acf-btn-confirm').on('click', function(e) {
            e.preventDefault();
            
            if (validateForm($form)) {
                showConfirmation($form);
            }
        });
        
        // 戻るボタン
        $form.find('.acf-btn-back').on('click', function(e) {
            e.preventDefault();
            showStep($form, 1);
        });
        
        // 送信
        $form.on('submit', function(e) {
            e.preventDefault();
            submitForm($form, formId);
        });
    });
    
function validateForm($form) {
    let isValid = true;
    $form.find('.acf-form-group').removeClass('error');
    $form.find('.acf-error-message').text('');
    
    // 各フィールドのバリデーション
    $form.find('.acf-form-group').each(function() {
        const $group = $(this);
        const fieldType = $group.data('field-type');
        const $field = $group.find('input, textarea, select').first();
        
        // required属性が存在するかチェック
        const hasRequiredAttr = $field.attr('required') !== undefined;
        const isRequired = hasRequiredAttr || $field.prop('required');
        
        let value = '';
        
        // フィールドタイプに応じて値を取得
        if (fieldType === 'checkbox') {
            const checkedValues = [];
            $group.find('input[type="checkbox"]:checked').each(function() {
                checkedValues.push($(this).val());
            });
            value = checkedValues.join(', ');
        } else if (fieldType === 'radio') {
            value = $group.find('input[type="radio"]:checked').val() || '';
        } else {
            value = $field.val() || '';
        }
        
        console.log('Validating field:', $field.attr('name'), 'Required:', isRequired, 'Value:', value);
        
        // 必須チェック
        if (isRequired && !value.trim()) {
            $group.addClass('error');
            $group.find('.acf-error-message').text('この項目は必須です');
            isValid = false;
            return;
        }
        
        // 入力がある場合のフォーマットチェック
        if (value.trim()) {
            let errorMessage = '';
            
            switch (fieldType) {
                case 'email':
                    if (!isValidEmail(value)) {
                        errorMessage = '正しいメールアドレスを入力してください';
                    }
                    break;
                case 'number':
                    if (!/^[0-9]+$/.test(value)) {
                        errorMessage = '数字のみ入力してください';
                    }
                    break;
                case 'hiragana':
                    if (!/^[ぁ-ん\s]+$/.test(value)) {
                        errorMessage = 'ひらがなのみ入力してください';
                    }
                    break;
                case 'katakana':
                    if (!/^[ァ-ヶー\s]+$/.test(value)) {
                        errorMessage = 'カタカナのみ入力してください';
                    }
                    break;
                case 'tel':
                    if (!/^[0-9\-]+$/.test(value)) {
                        errorMessage = '正しい電話番号を入力してください';
                    }
                    break;
                case 'zip':
                    if (!/^[0-9]{3}-?[0-9]{4}$/.test(value)) {
                        errorMessage = '正しい郵便番号を入力してください（例: 123-4567）';
                    }
                    break;
            }
            
            if (errorMessage) {
                $group.addClass('error');
                $group.find('.acf-error-message').text(errorMessage);
                isValid = false;
            }
        }
    });
    
    // スクロールして最初のエラーを表示
    if (!isValid) {
        const $firstError = $form.find('.acf-form-group.error').first();
        if ($firstError.length) {
            $('html, body').animate({
                scrollTop: $firstError.offset().top - 100
            }, 300);
        }
    }
    
    return isValid;
}
    
    function isValidEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    function showConfirmation($form) {
        const $confirmContent = $form.find('.acf-confirm-content');
        $confirmContent.empty();
        
        $form.find('.acf-form-group').each(function() {
            const $group = $(this);
            const fieldType = $group.data('field-type');
            const $label = $group.find('label').first().clone();
            $label.find('.required').remove();
            const label = $label.text().trim();
            let value = '';
            
            // フィールドタイプに応じて値を取得
            if (fieldType === 'checkbox') {
                const checkedValues = [];
                $group.find('input[type="checkbox"]:checked').each(function() {
                    checkedValues.push($(this).val());
                });
                value = checkedValues.join(', ');
            } else if (fieldType === 'radio') {
                value = $group.find('input[type="radio"]:checked').val() || '';
            } else {
                value = $group.find('input, textarea, select').first().val() || '';
            }
            
            if (value) {
                $confirmContent.append(
                    '<div class="acf-confirm-item">' +
                        '<div class="acf-confirm-label">' + escapeHtml(label) + '</div>' +
                        '<div class="acf-confirm-value">' + escapeHtml(value) + '</div>' +
                    '</div>'
                );
            }
        });
        
        showStep($form, 2);
        
        // 確認画面の一番上にスクロール
        $('html, body').animate({
            scrollTop: $form.offset().top - 100
        }, 300);
    }
    
    function showStep($form, step) {
        $form.find('.acf-form-step').hide();
        $form.find('[data-step="' + step + '"]').show();
    }
    
    function submitForm($form, formId) {
        const formData = {};
        
        $form.find('[data-step="1"] .acf-form-group').each(function() {
            const $group = $(this);
            const fieldType = $group.data('field-type');
            const $field = $group.find('input, textarea, select').first();
            const fieldName = $field.attr('name');
            
            if (!fieldName) return;
            
            // フィールドタイプに応じて値を取得
            if (fieldType === 'checkbox') {
                const checkedValues = [];
                $group.find('input[type="checkbox"]:checked').each(function() {
                    checkedValues.push($(this).val());
                });
                // 配列としてではなく、フィールド名そのままで送信
                const baseName = fieldName.replace('[]', '');
                formData[baseName] = checkedValues;
            } else if (fieldType === 'radio') {
                const radioValue = $group.find('input[type="radio"]:checked').val();
                if (radioValue) {
                    // グループ名で送信
                    const groupName = $group.find('input[type="radio"]').first().attr('name');
                    formData[groupName] = radioValue;
                }
            } else {
                formData[fieldName] = $field.val();
            }
        });
        
        const $submitBtn = $form.find('.acf-btn-submit');
        $submitBtn.prop('disabled', true).text('送信中...');
        
        $.ajax({
            url: acfFrontend.ajax_url,
            type: 'POST',
            data: {
                action: 'acf_submit_form',
                nonce: acfFrontend.nonce,
                form_id: formId,
                form_data: formData
            },
            success: function(response) {
                if (response.success) {
                    showStep($form, 3);
                    
                    // 成功画面の一番上にスクロール
                    $('html, body').animate({
                        scrollTop: $form.offset().top - 100
                    }, 300);
                } else {
                    if (response.data && response.data.errors) {
                        displayErrors($form, response.data.errors);
                        showStep($form, 1);
                    } else {
                        alert('エラーが発生しました');
                    }
                }
            },
            error: function() {
                alert('通信エラーが発生しました');
                showStep($form, 1);
            },
            complete: function() {
                $submitBtn.prop('disabled', false).text('送信する');
            }
        });
    }
    
    function displayErrors($form, errors) {
        $form.find('.acf-form-group').removeClass('error');
        $form.find('.acf-error-message').text('');
        
        $.each(errors, function(fieldName, errorMsg) {
            const $field = $form.find('[name="' + fieldName + '"]');
            const $group = $field.closest('.acf-form-group');
            $group.addClass('error');
            $group.find('.acf-error-message').text(errorMsg);
        });
        
        // 最初のエラーにスクロール
        const $firstError = $form.find('.acf-form-group.error').first();
        if ($firstError.length) {
            $('html, body').animate({
                scrollTop: $firstError.offset().top - 100
            }, 300);
        }
    }
    
    function escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return String(text).replace(/[&<>"']/g, function(m) { return map[m]; });
    }
});
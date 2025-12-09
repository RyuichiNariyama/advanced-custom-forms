jQuery(document).ready(function($) {
    let fieldIndex = 0;
    let currentFormId = 0;
    let currentFormSettings = {};
    
    // 国際化対応
    const i18n = acfAdmin.i18n || {};
    
    // フォーム一覧を読み込み
    function loadForms() {
        $.ajax({
            url: acfAdmin.ajax_url,
            type: 'GET',
            data: {
                action: 'acf_get_forms',
                nonce: acfAdmin.nonce
            },
            success: function(response) {
                if (response.success) {
                    renderForms(response.data);
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                $('#acf-forms-list').html('<tr><td colspan="5">エラーが発生しました: ' + error + '</td></tr>');
            }
        });
    }
    
    function renderForms(forms) {
        const tbody = $('#acf-forms-list');
        tbody.empty();
        
        if (forms.length === 0) {
            tbody.append('<tr><td colspan="5">' + (i18n.no_forms || 'フォームがありません') + '</td></tr>');
            return;
        }
        
        forms.forEach(function(form) {
            const row = $('<tr>')
                .append('<td>' + form.id + '</td>')
                .append('<td>' + escapeHtml(form.name) + '</td>')
                .append('<td><code class="acf-shortcode">[advanced_custom_form id="' + form.id + '"]</code></td>')
                .append('<td>' + form.created_at + '</td>')
                .append('<td>' +
                    '<button class="button button-small acf-edit-form" data-id="' + form.id + '">' + (i18n.edit || '編集') + '</button> ' +
                    '<button class="button button-small acf-duplicate-form" data-id="' + form.id + '">' + (i18n.duplicate || '複製') + '</button> ' +
                    '<button class="button button-small acf-delete-form" data-id="' + form.id + '">' + (i18n.delete || '削除') + '</button>' +
                '</td>');
            tbody.append(row);
        });
    }
    
    // 新規フォーム作成ボタン
    $('#acf-add-form').on('click', function() {
        openFormModal();
    });
    
    // フォーム編集ボタン
    $(document).on('click', '.acf-edit-form', function() {
        const formId = $(this).data('id');
        loadFormData(formId);
    });
    
    // フォーム複製ボタン
    $(document).on('click', '.acf-duplicate-form', function() {
        if (!confirm('このフォームを複製しますか?')) return;
        
        const formId = $(this).data('id');
        $.ajax({
            url: acfAdmin.ajax_url,
            type: 'POST',
            data: {
                action: 'acf_duplicate_form',
                nonce: acfAdmin.nonce,
                form_id: formId
            },
            success: function(response) {
                if (response.success) {
                    alert(i18n.duplicated || '複製しました');
                    loadForms();
                } else {
                    alert('エラー: ' + response.data);
                }
            }
        });
    });
    
    // フォーム削除ボタン
    $(document).on('click', '.acf-delete-form', function() {
        if (!confirm(i18n.confirm_delete || '本当に削除しますか?')) return;
        
        const formId = $(this).data('id');
        $.ajax({
            url: acfAdmin.ajax_url,
            type: 'POST',
            data: {
                action: 'acf_delete_form',
                nonce: acfAdmin.nonce,
                form_id: formId
            },
            success: function(response) {
                if (response.success) {
                    alert(i18n.deleted || '削除しました');
                    loadForms();
                }
            }
        });
    });
    
    function openFormModal(formData) {
        currentFormId = formData ? formData.id : 0;
        $('#acf-form-id').val(currentFormId);
        $('#acf-form-name').val(formData ? formData.name : '');
        
        // 設定を読み込み
        if (formData && formData.settings) {
            currentFormSettings = formData.settings;
            $('#acf-bcc-email').val(formData.settings.bcc_email || '');
            $('#acf-email-message').val(formData.settings.email_message || '');
            $('#acf-success-message').val(formData.settings.success_message || '');
            $('#acf-target-value').val(formData.settings.target_value || '');
            $('#acf-show-total').prop('checked', formData.settings.show_total || false);
        } else {
            currentFormSettings = {};
            $('#acf-bcc-email').val('');
            $('#acf-email-message').val('');
            $('#acf-success-message').val('');
            $('#acf-target-value').val('');
            $('#acf-show-total').prop('checked', false);
        }
        
        $('#acf-fields-container').empty();
        fieldIndex = 0;
        
        if (formData && formData.fields) {
            formData.fields.forEach(function(field) {
                addField(field);
            });
            updateTotalFieldSelector(formData.fields);
            
            // 合計フィールドを設定
            if (formData.settings && formData.settings.total_field) {
                $('#acf-total-field').val(formData.settings.total_field);
            }
        } else {
            // デフォルトでメールアドレスフィールドを追加
            addField({
                label: 'メールアドレス',
                name: 'email',
                type: 'email',
                required: true
            });
        }
        
        $('#acf-form-modal').fadeIn();
        
        // 合計を表示
        if (currentFormId > 0) {
            updateFormTotal();
        }
    }
    
    function loadFormData(formId) {
        $.ajax({
            url: acfAdmin.ajax_url,
            type: 'GET',
            data: {
                action: 'acf_get_form',
                nonce: acfAdmin.nonce,
                form_id: formId
            },
            success: function(response) {
                if (response.success) {
                    openFormModal(response.data);
                }
            }
        });
    }
    
    // フィールド追加
    $('#acf-add-field').on('click', function() {
        addField();
        updateTotalFieldSelector();
    });
    
    function addField(fieldData) {
        fieldIndex++;
        let template = $('#acf-field-template').html();
        
        // テンプレート変数を置換
        template = template.replace(/\{\{index\}\}/g, fieldIndex);
        template = template.replace(/\{\{label\}\}/g, fieldData ? escapeHtml(fieldData.label) : '');
        template = template.replace(/\{\{name\}\}/g, fieldData ? escapeHtml(fieldData.name) : '');
        template = template.replace(/\{\{options\}\}/g, fieldData && fieldData.options ? escapeHtml(fieldData.options) : '');
        template = template.replace(/\{\{group\}\}/g, fieldData && fieldData.group ? escapeHtml(fieldData.group) : '');
        
        // タイプ選択
        const types = ['text', 'email', 'number', 'hiragana', 'katakana', 'tel', 'zip', 'date', 'textarea', 'select', 'radio', 'checkbox'];
        types.forEach(function(type) {
            const selected = fieldData && fieldData.type === type ? 'selected' : '';
            const regex = new RegExp('\\{\\{selected-' + type + '\\}\\}', 'g');
            template = template.replace(regex, selected);
        });
        
        const $field = $(template);
        
        // DOMに追加
        $('#acf-fields-container').append($field);
        
        // 必須チェックボックスの状態を正確に設定
        const $checkbox = $field.find('.field-required-checkbox');
        
        let shouldBeChecked = false;
        
        if (fieldData && fieldData.required !== undefined && fieldData.required !== null) {
            if (typeof fieldData.required === 'string') {
                shouldBeChecked = fieldData.required === 'true' || fieldData.required === '1';
            } else if (typeof fieldData.required === 'boolean') {
                shouldBeChecked = fieldData.required;
            } else if (typeof fieldData.required === 'number') {
                shouldBeChecked = fieldData.required === 1;
            }
        }
        
        $checkbox.prop('checked', shouldBeChecked);
        
        // 選択肢表示の制御
        updateFieldOptions($field.find('.field-type'));
    }
    
    // フィールドタイプ変更時の処理
    $(document).on('change', '.field-type', function() {
        updateFieldOptions($(this));
        updateTotalFieldSelector();
    });
    
    // フィールド名変更時にも更新
    $(document).on('change', '.field-name, .field-label', function() {
        updateTotalFieldSelector();
    });
    
    function updateFieldOptions($select) {
        const $fieldItem = $select.closest('.acf-field-item');
        const type = $select.val();
        const $optionsRow = $fieldItem.find('.field-options-row');
        const $groupRow = $fieldItem.find('.field-group-row');
        
        if (type === 'select' || type === 'radio' || type === 'checkbox') {
            $optionsRow.show();
        } else {
            $optionsRow.hide();
        }
        
        if (type === 'radio') {
            $groupRow.show();
        } else {
            $groupRow.hide();
        }
    }
    
    function updateTotalFieldSelector(fields) {
        const $selector = $('#acf-total-field');
        const currentValue = $selector.val();
        $selector.empty();
        $selector.append('<option value="">-- 選択してください --</option>');
        
        // フィールドから数字タイプのものを抽出
        $('.acf-field-item').each(function() {
            const $item = $(this);
            const type = $item.find('.field-type').val();
            const name = $item.find('.field-name').val();
            const label = $item.find('.field-label').val();
            
            if (type === 'number' && name) {
                $selector.append('<option value="' + escapeHtml(name) + '">' + escapeHtml(label || name) + '</option>');
            }
        });
        
        // 以前の選択を復元
        if (currentValue) {
            $selector.val(currentValue);
        }
    }
    
    // フィールド削除
    $(document).on('click', '.acf-remove-field', function() {
        $(this).closest('.acf-field-item').remove();
        updateTotalFieldSelector();
    });
    
    // フォーム保存
    $('#acf-form-editor').on('submit', function(e) {
        e.preventDefault();
        
        const formId = $('#acf-form-id').val();
        const formName = $('#acf-form-name').val();
        const fields = [];
        const settings = {
            bcc_email: $('#acf-bcc-email').val(),
            email_message: $('#acf-email-message').val(),
            success_message: $('#acf-success-message').val(),
            total_field: $('#acf-total-field').val(),
            target_value: $('#acf-target-value').val(),
            show_total: $('#acf-show-total').is(':checked')
        };
        
        $('.acf-field-item').each(function() {
            const $item = $(this);
            const index = $item.data('index');
            
            const $requiredCheckbox = $item.find('.field-required-checkbox');
            const isChecked = $requiredCheckbox.is(':checked');
            
            const field = {
                label: $item.find('[name="fields[' + index + '][label]"]').val(),
                name: $item.find('[name="fields[' + index + '][name]"]').val(),
                type: $item.find('[name="fields[' + index + '][type]"]').val(),
                required: isChecked
            };
            
            const options = $item.find('[name="fields[' + index + '][options]"]').val();
            if (options) {
                field.options = options;
            }
            
            const group = $item.find('[name="fields[' + index + '][group]"]').val();
            if (group) {
                field.group = group;
            }
            
            fields.push(field);
        });
        
        $.ajax({
            url: acfAdmin.ajax_url,
            type: 'POST',
            data: {
                action: 'acf_save_form',
                nonce: acfAdmin.nonce,
                form_id: formId,
                name: formName,
                fields: fields,
                settings: settings
            },
            success: function(response) {
                if (response.success) {
                    alert(i18n.saved || '保存しました');
                    $('#acf-form-modal').fadeOut();
                    loadForms();
                } else {
                    alert('エラー: ' + response.data);
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                alert('通信エラーが発生しました: ' + error);
            }
        });
    });
    
    // 合計を計算して表示
    function updateFormTotal() {
        const totalField = $('#acf-total-field').val();
        const targetValue = parseFloat($('#acf-target-value').val()) || 0;
        const showTotal = $('#acf-show-total').is(':checked');
        
        if (!showTotal || !totalField || currentFormId === 0) {
            $('#acf-form-total-display').hide();
            return;
        }
        
        $.ajax({
            url: acfAdmin.ajax_url,
            type: 'GET',
            data: {
                action: 'acf_get_form_total',
                nonce: acfAdmin.nonce,
                form_id: currentFormId,
                field_name: totalField
            },
            success: function(response) {
                if (response.success) {
                    const total = response.data.total;
                    displayTotal(total, targetValue);
                }
            }
        });
    }
    
    function displayTotal(total, targetValue) {
        $('#acf-form-total-display').show();
        const $totalValue = $('#acf-total-value');
        $totalValue.text(total);
        
        // 色を設定
        if (targetValue > 0) {
            const diff = targetValue - total;
            
            if (total > targetValue) {
                // 超過: 赤
                $totalValue.css('color', '#dc3545');
            } else if (diff <= 10) {
                // 10以内: 警告色(オレンジ)
                $totalValue.css('color', '#ff9800');
            } else {
                // 通常: 黒
                $totalValue.css('color', '#000');
            }
        } else {
            $totalValue.css('color', '#000');
        }
    }
    
    // 合計フィールド変更時に再計算
    $('#acf-total-field, #acf-target-value').on('change', function() {
        updateFormTotal();
    });
    
    $('#acf-show-total').on('change', function() {
        updateFormTotal();
    });
    
    // モーダルを閉じる
    $('.acf-close, .acf-cancel').on('click', function() {
        $(this).closest('.acf-modal').fadeOut();
    });
    
    // 初期読み込み
    if ($('#acf-forms-table').length) {
        loadForms();
    }
    
    // 送信データ管理ページ
    if ($('#acf-submissions-table').length) {
        loadFormsFilter();
        
        $('#acf-filter-form').on('change', function() {
            loadSubmissions();
        });
    }
    
    function loadFormsFilter() {
        $.ajax({
            url: acfAdmin.ajax_url,
            type: 'GET',
            data: {
                action: 'acf_get_forms',
                nonce: acfAdmin.nonce
            },
            success: function(response) {
                if (response.success) {
                    const select = $('#acf-filter-form');
                    response.data.forEach(function(form) {
                        select.append('<option value="' + form.id + '">' + escapeHtml(form.name) + '</option>');
                    });
                    
                    if (response.data.length > 0) {
                        select.val(response.data[0].id);
                        loadSubmissions();
                    }
                }
            }
        });
    }
    
    function loadSubmissions() {
        const formId = $('#acf-filter-form').val();
        
        if (!formId || formId == 0) {
            $('#acf-submissions-list').html('<tr><td colspan="5">' + (i18n.select_form || 'フォームを選択してください') + '</td></tr>');
            return;
        }
        
        // フォーム情報を取得して合計を表示
        $.ajax({
            url: acfAdmin.ajax_url,
            type: 'GET',
            data: {
                action: 'acf_get_form',
                nonce: acfAdmin.nonce,
                form_id: formId
            },
            success: function(response) {
                if (response.success && response.data.settings) {
                    const settings = response.data.settings;
                    if (settings.show_total && settings.total_field) {
                        updateSubmissionTotal(formId, settings.total_field, settings.target_value);
                    } else {
                        $('#acf-total-display').hide();
                    }
                }
            }
        });
        
        $.ajax({
            url: acfAdmin.ajax_url,
            type: 'GET',
            data: {
                action: 'acf_get_submissions',
                nonce: acfAdmin.nonce,
                form_id: formId
            },
            success: function(response) {
                if (response.success) {
                    renderSubmissions(response.data, formId);
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                $('#acf-submissions-list').html('<tr><td colspan="5">エラーが発生しました</td></tr>');
            }
        });
    }
    
    function updateSubmissionTotal(formId, totalField, targetValue) {
        $.ajax({
            url: acfAdmin.ajax_url,
            type: 'GET',
            data: {
                action: 'acf_get_form_total',
                nonce: acfAdmin.nonce,
                form_id: formId,
                field_name: totalField
            },
            success: function(response) {
                if (response.success) {
                    const total = response.data.total;
                    $('#acf-total-display').show();
                    const $totalValue = $('#acf-total-value');
                    $totalValue.text(total);
                    
                    // 色を設定
                    targetValue = parseFloat(targetValue) || 0;
                    if (targetValue > 0) {
                        const diff = targetValue - total;
                        
                        if (total > targetValue) {
                            $totalValue.css('color', '#dc3545');
                        } else if (diff <= 10) {
                            $totalValue.css('color', '#ff9800');
                        } else {
                            $totalValue.css('color', '#000');
                        }
                    } else {
                        $totalValue.css('color', '#000');
                    }
                }
            }
        });
    }
    
    function renderSubmissions(submissions, formId) {
        const tbody = $('#acf-submissions-list');
        const thead = $('#acf-submissions-header');
        tbody.empty();
        thead.empty();
        
        if (submissions.length === 0) {
            tbody.append('<tr><td colspan="10">' + (i18n.no_submissions || '送信データがありません') + '</td></tr>');
            return;
        }
        
        const firstSubmission = submissions[0];
        const dataKeys = Object.keys(firstSubmission.data);
        
        const columnSelector = $('#acf-column-selector');
        columnSelector.empty();
        
        columnSelector.append('<label><input type="checkbox" class="column-checkbox" value="email" checked> ' + (i18n.email_address || 'メールアドレス') + '</label>');
        dataKeys.forEach(function(key) {
            columnSelector.append('<label><input type="checkbox" class="column-checkbox" value="' + escapeHtml(key) + '" checked> ' + escapeHtml(key) + '</label>');
        });
        
        updateTableHeaders();
        updateTableRows(submissions);
        
        $('.column-checkbox').off('change').on('change', function() {
            updateTableHeaders();
            updateTableRows(submissions);
        });
    }
    
    function updateTableHeaders() {
        const thead = $('#acf-submissions-header');
        thead.empty();
        
        thead.append('<th>ID</th>');
        thead.append('<th>' + (i18n.submitted_at || '送信日時') + '</th>');
        
        $('.column-checkbox:checked').each(function() {
            const columnName = $(this).val();
            thead.append('<th>' + escapeHtml(columnName) + '</th>');
        });
        
        thead.append('<th>' + (i18n.actions || '操作') + '</th>');
    }
    
    function updateTableRows(submissions) {
        const tbody = $('#acf-submissions-list');
        tbody.empty();
        
        submissions.forEach(function(submission) {
            const row = $('<tr>');
            row.append('<td>' + submission.id + '</td>');
            row.append('<td>' + submission.created_at + '</td>');
            
            $('.column-checkbox:checked').each(function() {
                const columnName = $(this).val();
                let value = '';
                
                if (columnName === 'email') {
                    value = submission.email;
                } else if (submission.data[columnName]) {
                    value = submission.data[columnName];
                }
                
                row.append('<td>' + escapeHtml(value) + '</td>');
            });
            
            row.append('<td>' +
                '<button class="button button-small acf-view-submission" data-id="' + submission.id + '" data-form-id="' + submission.form_id + '">' + (i18n.view || '表示') + '</button> ' +
                '<button class="button button-small acf-delete-submission" data-id="' + submission.id + '">' + (i18n.delete || '削除') + '</button>' +
            '</td>');
            
            tbody.append(row);
        });
    }
    
    // CSVエクスポート
    $('#acf-export-csv').on('click', function() {
        const formId = $('#acf-filter-form').val();
        
        if (!formId || formId == 0) {
            alert(i18n.select_form || 'フォームを選択してください');
            return;
        }
        
        const columns = [];
        $('.column-checkbox:checked').each(function() {
            columns.push($(this).val());
        });
        
        if (columns.length === 0) {
            alert('表示する列を選択してください');
            return;
        }
        
        $.ajax({
            url: acfAdmin.ajax_url,
            type: 'GET',
            data: {
                action: 'acf_export_csv',
                nonce: acfAdmin.nonce,
                form_id: formId,
                columns: columns
            },
            success: function(response) {
                if (response.success) {
                    downloadCSV(response.data.csv);
                } else {
                    alert('エラーが発生しました');
                }
            }
        });
    });
    
    function downloadCSV(csvData) {
        let csvContent = '';
        
        csvData.forEach(function(row) {
            csvContent += row.map(function(cell) {
                return '"' + String(cell).replace(/"/g, '""') + '"';
            }).join(',') + "\n";
        });
        
        const bom = new Uint8Array([0xEF, 0xBB, 0xBF]);
        const blob = new Blob([bom, csvContent], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        
        link.setAttribute('href', url);
        link.setAttribute('download', 'submissions_' + new Date().getTime() + '.csv');
        link.style.visibility = 'hidden';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
    
    // 送信データ表示
    $(document).on('click', '.acf-view-submission', function() {
        const submissionId = $(this).data('id');
        const formId = $(this).data('form-id');
        loadSubmissionData(submissionId, formId);
    });
    
    function loadSubmissionData(submissionId, formId) {
        $.ajax({
            url: acfAdmin.ajax_url,
            type: 'GET',
            data: {
                action: 'acf_get_submissions',
                nonce: acfAdmin.nonce,
                form_id: formId
            },
            success: function(response) {
                if (response.success) {
                    const submission = response.data.find(s => s.id == submissionId);
                    if (submission) {
                        showSubmissionModal(submission);
                    }
                }
            }
        });
    }
    
    function showSubmissionModal(submission) {
        $('#acf-submission-id').val(submission.id);
        const $fields = $('#acf-submission-fields');
        $fields.empty();
        
        $fields.append(
            '<div class="form-group">' +
                '<label>' + (i18n.email_address || 'メールアドレス') + '</label>' +
                '<input type="email" id="acf-submission-email" class="regular-text" value="' + escapeHtml(submission.email) + '">' +
            '</div>'
        );
        
        if (submission.data) {
            $.each(submission.data, function(key, value) {
                $fields.append(
                    '<div class="form-group">' +
                        '<label>' + escapeHtml(key) + '</label>' +
                        '<input type="text" name="data[' + escapeHtml(key) + ']" class="regular-text" value="' + escapeHtml(value) + '">' +
                    '</div>'
                );
            });
        }
        
        $('#acf-submission-modal').fadeIn();
    }
    
    // 送信データ更新
    $('#acf-submission-editor').on('submit', function(e) {
        e.preventDefault();
        
        const submissionId = $('#acf-submission-id').val();
        const email = $('#acf-submission-email').val();
        const data = {};
        
        $('#acf-submission-fields input[name^="data["]').each(function() {
            const name = $(this).attr('name').match(/data\[(.*?)\]/)[1];
            data[name] = $(this).val();
        });
        
        $.ajax({
            url: acfAdmin.ajax_url,
            type: 'POST',
            data: {
                action: 'acf_update_submission',
                nonce: acfAdmin.nonce,
                submission_id: submissionId,
                email: email,
                data: data
            },
            success: function(response) {
                if (response.success) {
                    alert(i18n.saved || '更新しました');
                    $('#acf-submission-modal').fadeOut();
                    loadSubmissions();
                } else {
                    alert('エラーが発生しました');
                }
            }
        });
    });
    
    // 送信データ削除
    $(document).on('click', '.acf-delete-submission', function() {
        if (!confirm(i18n.confirm_delete || '本当に削除しますか?')) return;
        
        const submissionId = $(this).data('id');
        $.ajax({
            url: acfAdmin.ajax_url,
            type: 'POST',
            data: {
                action: 'acf_delete_submission',
                nonce: acfAdmin.nonce,
                submission_id: submissionId
            },
            success: function(response) {
                if (response.success) {
                    alert(i18n.deleted || '削除しました');
                    loadSubmissions();
                }
            }
        });
    });
    
    // HTML エスケープ関数
    function escapeHtml(text) {
        if (text === null || text === undefined) return '';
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
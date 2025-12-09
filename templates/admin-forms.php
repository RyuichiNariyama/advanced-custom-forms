<?php 
if (!defined('ABSPATH')) exit;
$i18n = new ACF_I18n();
?>

<div class="wrap acf-admin-wrap">
    <h1>Advanced Custom Forms</h1>
    
    <button id="acf-add-form" class="button button-primary"><?php echo esc_html($i18n->__('new_form')); ?></button>
    
    <div id="acf-form-total-display" style="margin: 20px 0; padding: 15px; background: #f0f0f0; border-radius: 5px; display: none;">
        <strong><?php echo esc_html($i18n->__('total')); ?>: </strong>
        <span id="acf-total-value" style="font-size: 20px; font-weight: bold;">0</span>
    </div>
    
    <table class="wp-list-table widefat fixed striped" id="acf-forms-table">
        <thead>
            <tr>
                <th>ID</th>
                <th><?php echo esc_html($i18n->__('form_name')); ?></th>
                <th><?php echo esc_html($i18n->__('shortcode')); ?></th>
                <th><?php echo esc_html($i18n->__('created_at')); ?></th>
                <th><?php echo esc_html($i18n->__('actions')); ?></th>
            </tr>
        </thead>
        <tbody id="acf-forms-list">
            <tr><td colspan="5">読み込み中...</td></tr>
        </tbody>
    </table>
</div>

<div id="acf-form-modal" class="acf-modal" style="display:none;">
    <div class="acf-modal-content acf-modal-large">
        <span class="acf-close">&times;</span>
        <h2 id="acf-modal-title"><?php echo esc_html($i18n->__('edit')); ?></h2>
        
        <form id="acf-form-editor">
            <input type="hidden" id="acf-form-id" value="0">
            
            <div class="form-group">
                <label><?php echo esc_html($i18n->__('form_name')); ?></label>
                <input type="text" id="acf-form-name" class="regular-text" required>
            </div>
            
            <h3><?php echo esc_html($i18n->__('form_settings')); ?></h3>
            
            <div class="form-group">
                <label><?php echo esc_html($i18n->__('bcc_email')); ?></label>
                <input type="text" id="acf-bcc-email" class="regular-text" placeholder="admin@example.com, manager@example.com">
                <p class="description"><?php echo esc_html($i18n->__('bcc_email_desc')); ?></p>
            </div>
            
            <div class="form-group">
                <label><?php echo esc_html($i18n->__('email_message')); ?></label>
                <textarea id="acf-email-message" rows="5" class="large-text" placeholder="フォーム送信内容:"></textarea>
                <p class="description"><?php echo esc_html($i18n->__('email_message_desc')); ?></p>
            </div>
            
            <div class="form-group">
                <label><?php echo esc_html($i18n->__('success_message')); ?></label>
                <textarea id="acf-success-message" rows="3" class="large-text" placeholder="フォームの送信が完了しました。"></textarea>
                <p class="description"><?php echo esc_html($i18n->__('success_message_desc')); ?></p>
            </div>
            
            <div class="form-group">
                <label><?php echo esc_html($i18n->__('total_field')); ?></label>
                <select id="acf-total-field" class="regular-text">
                    <option value="">-- <?php echo esc_html($i18n->__('select_form')); ?> --</option>
                </select>
                <p class="description">数字のみのフィールドから合計を計算するフィールドを選択してください。</p>
            </div>
            
            <div class="form-group">
                <label><?php echo esc_html($i18n->__('target_value')); ?></label>
                <input type="number" id="acf-target-value" class="regular-text" placeholder="100">
                <p class="description"><?php echo esc_html($i18n->__('target_value_desc')); ?></p>
            </div>
            
            <div class="form-group">
                <label>
                    <input type="checkbox" id="acf-show-total" value="1">
                    <?php echo esc_html($i18n->__('show_total')); ?>
                </label>
            </div>
            
            <h3><?php echo esc_html($i18n->__('form_fields')); ?></h3>
            
            <div class="form-group">
                <div id="acf-fields-container"></div>
                <button type="button" id="acf-add-field" class="button"><?php echo esc_html($i18n->__('add_field')); ?></button>
            </div>
            
            <div class="form-group">
                <button type="submit" class="button button-primary"><?php echo esc_html($i18n->__('save')); ?></button>
                <button type="button" class="button acf-cancel"><?php echo esc_html($i18n->__('cancel')); ?></button>
            </div>
        </form>
    </div>
</div>

<script type="text/template" id="acf-field-template">
    <div class="acf-field-item" data-index="{{index}}">
        <div class="acf-field-header">
            <span class="acf-field-title"><?php echo esc_html($i18n->__('field')); ?> {{index}}</span>
            <button type="button" class="button button-small acf-remove-field"><?php echo esc_html($i18n->__('delete')); ?></button>
        </div>
        <div class="acf-field-body">
            <div class="form-row">
                <div class="form-col">
                    <label><?php echo esc_html($i18n->__('label')); ?></label>
                    <input type="text" name="fields[{{index}}][label]" class="regular-text field-label" value="{{label}}" required>
                </div>
                <div class="form-col">
                    <label><?php echo esc_html($i18n->__('field_name')); ?></label>
                    <input type="text" name="fields[{{index}}][name]" class="regular-text field-name" value="{{name}}" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-col">
                    <label><?php echo esc_html($i18n->__('input_type')); ?></label>
                    <select name="fields[{{index}}][type]" class="regular-text field-type">
                        <option value="text" {{selected-text}}>テキスト</option>
                        <option value="email" {{selected-email}}>メールアドレス</option>
                        <option value="number" {{selected-number}}>数字のみ</option>
                        <option value="hiragana" {{selected-hiragana}}>ひらがなのみ</option>
                        <option value="katakana" {{selected-katakana}}>カタカナのみ</option>
                        <option value="tel" {{selected-tel}}>電話番号</option>
                        <option value="zip" {{selected-zip}}>郵便番号</option>
                        <option value="date" {{selected-date}}>日付</option>
                        <option value="textarea" {{selected-textarea}}>テキストエリア</option>
                        <option value="select" {{selected-select}}>セレクトボックス</option>
                        <option value="radio" {{selected-radio}}>ラジオボタン</option>
                        <option value="checkbox" {{selected-checkbox}}>チェックボックス</option>
                    </select>
                </div>
                <div class="form-col">
                    <label>
                        <input type="checkbox" name="fields[{{index}}][required]" class="field-required-checkbox" value="1">
                        <?php echo esc_html($i18n->__('required')); ?>
                    </label>
                </div>
            </div>
            <div class="form-row field-options-row" style="display:none;">
                <div class="form-col">
                    <label><?php echo esc_html($i18n->__('options')); ?></label>
                    <textarea name="fields[{{index}}][options]" class="regular-text field-options" rows="4" placeholder="選択肢1&#10;選択肢2&#10;選択肢3">{{options}}</textarea>
                    <p class="description"><?php echo esc_html($i18n->__('options_desc')); ?></p>
                </div>
            </div>
            <div class="form-row field-group-row" style="display:none;">
                <div class="form-col">
                    <label><?php echo esc_html($i18n->__('group_name')); ?></label>
                    <input type="text" name="fields[{{index}}][group]" class="regular-text field-group" value="{{group}}" placeholder="グループ1">
                    <p class="description"><?php echo esc_html($i18n->__('group_name_desc')); ?></p>
                </div>
            </div>
        </div>
    </div>
</script>
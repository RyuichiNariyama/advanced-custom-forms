<?php if (!defined('ABSPATH')) exit; ?>

<div class="acf-form-wrapper" data-form-id="<?php echo esc_attr($form_id); ?>">
    <form class="acf-form" id="acf-form-<?php echo esc_attr($form_id); ?>">
        
        <div class="acf-form-step" data-step="1">
            <?php foreach ($fields as $index => $field): 
                // 必須かどうかを厳密にチェック
                $is_required = false;
                if (isset($field['required'])) {
                    if (is_bool($field['required'])) {
                        $is_required = $field['required'];
                    } elseif (is_string($field['required'])) {
                        $is_required = ($field['required'] === 'true' || $field['required'] === '1');
                    } elseif (is_numeric($field['required'])) {
                        $is_required = ($field['required'] == 1);
                    }
                }
            ?>
                <div class="acf-form-group" data-field-type="<?php echo esc_attr($field['type']); ?>">
                    <label for="field_<?php echo esc_attr($field['name']); ?>">
                        <?php echo esc_html($field['label']); ?>
                        <?php if ($is_required): ?>
                            <span class="required">*必須</span>
                        <?php endif; ?>
                    </label>
                    
                    <?php if ($field['type'] === 'textarea'): ?>
                        <textarea 
                            id="field_<?php echo esc_attr($field['name']); ?>"
                            name="<?php echo esc_attr($field['name']); ?>"
                            <?php echo $is_required ? 'required' : ''; ?>
                            rows="5"
                        ><?php echo isset($extra_data[$field['name']]) ? esc_textarea($extra_data[$field['name']]) : ''; ?></textarea>
                    
                    <?php elseif ($field['type'] === 'date'): ?>
                        <input 
                            type="text"
                            id="field_<?php echo esc_attr($field['name']); ?>"
                            name="<?php echo esc_attr($field['name']); ?>"
                            class="acf-datepicker"
                            value="<?php echo isset($extra_data[$field['name']]) ? esc_attr($extra_data[$field['name']]) : ''; ?>"
                            <?php echo $is_required ? 'required' : ''; ?>
                            placeholder="日付を選択"
                        >
                    
                    <?php elseif ($field['type'] === 'select'): ?>
                        <select 
                            id="field_<?php echo esc_attr($field['name']); ?>"
                            name="<?php echo esc_attr($field['name']); ?>"
                            <?php echo $is_required ? 'required' : ''; ?>
                        >
                            <option value="">選択してください</option>
                            <?php 
                            $options = isset($field['options']) ? explode("\n", $field['options']) : array();
                            foreach ($options as $option): 
                                $option = trim($option);
                                if (empty($option)) continue;
                            ?>
                                <option value="<?php echo esc_attr($option); ?>" 
                                    <?php echo (isset($extra_data[$field['name']]) && $extra_data[$field['name']] === $option) ? 'selected' : ''; ?>>
                                    <?php echo esc_html($option); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    
                    <?php elseif ($field['type'] === 'radio'): ?>
                        <div class="acf-radio-group">
                            <?php 
                            $options = isset($field['options']) ? explode("\n", $field['options']) : array();
                            $group_name = isset($field['group']) ? $field['group'] : $field['name'];
                            foreach ($options as $option_index => $option): 
                                $option = trim($option);
                                if (empty($option)) continue;
                            ?>
                                <label class="acf-radio-label">
                                    <input 
                                        type="radio"
                                        name="<?php echo esc_attr($group_name); ?>"
                                        value="<?php echo esc_attr($option); ?>"
                                        <?php echo (isset($extra_data[$field['name']]) && $extra_data[$field['name']] === $option) ? 'checked' : ''; ?>
                                        <?php echo $is_required ? 'required' : ''; ?>
                                    >
                                    <?php echo esc_html($option); ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    
                    <?php elseif ($field['type'] === 'checkbox'): ?>
                        <div class="acf-checkbox-group">
                            <?php 
                            $options = isset($field['options']) ? explode("\n", $field['options']) : array();
                            foreach ($options as $option_index => $option): 
                                $option = trim($option);
                                if (empty($option)) continue;
                            ?>
                                <label class="acf-checkbox-label">
                                    <input 
                                        type="checkbox"
                                        name="<?php echo esc_attr($field['name']); ?>[]"
                                        value="<?php echo esc_attr($option); ?>"
                                    >
                                    <?php echo esc_html($option); ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    
                    <?php else: ?>
                        <input 
                            type="<?php echo $field['type'] === 'email' ? 'email' : 'text'; ?>"
                            id="field_<?php echo esc_attr($field['name']); ?>"
                            name="<?php echo esc_attr($field['name']); ?>"
                            value="<?php echo isset($extra_data[$field['name']]) ? esc_attr($extra_data[$field['name']]) : ''; ?>"
                            <?php echo $is_required ? 'required' : ''; ?>
                        >
                    <?php endif; ?>
                    
                    <span class="acf-error-message"></span>
                </div>
            <?php endforeach; ?>
            
            <div class="acf-form-actions">
                <button type="button" class="acf-btn acf-btn-confirm">確認する</button>
            </div>
        </div>
        
        <div class="acf-form-step" data-step="2" style="display:none;">
            <h3>入力内容の確認</h3>
            <div class="acf-confirm-content"></div>
            
            <div class="acf-form-actions">
                <button type="button" class="acf-btn acf-btn-back">戻る</button>
                <button type="submit" class="acf-btn acf-btn-submit">送信する</button>
            </div>
        </div>
        
        <div class="acf-form-step" data-step="3" style="display:none;">
            <div class="acf-success-message">
                <h3>送信完了</h3>
                <p><?php 
                    echo isset($settings['success_message']) && !empty($settings['success_message']) 
                        ? esc_html($settings['success_message']) 
                        : 'フォームの送信が完了しました。ご入力いただいたメールアドレスに確認メールを送信しました。';
                ?></p>
            </div>
        </div>
        
        <div class="acf-form-errors" style="display:none;"></div>
    </form>
</div>
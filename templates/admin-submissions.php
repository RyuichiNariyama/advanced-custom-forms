<?php 
if (!defined('ABSPATH')) exit;
$i18n = new ACF_I18n();
?>

<div class="wrap acf-admin-wrap">
    <h1><?php echo esc_html($i18n->__('submission_data')); ?></h1>
    
    <div class="acf-submissions-controls">
        <div class="form-group">
            <label><?php echo esc_html($i18n->__('filter_by_form')); ?>:</label>
            <select id="acf-filter-form" class="regular-text">
                <option value="0">-- <?php echo esc_html($i18n->__('select_form')); ?> --</option>
            </select>
        </div>
        
        <div id="acf-total-display" style="margin: 15px 0; padding: 15px; background: #f0f0f0; border-radius: 5px; display: none;">
            <strong><?php echo esc_html($i18n->__('total')); ?>: </strong>
            <span id="acf-total-value" style="font-size: 24px; font-weight: bold; margin-left: 10px;">0</span>
        </div>
        
        <div class="form-group">
            <label><?php echo esc_html($i18n->__('display_columns')); ?>:</label>
            <div id="acf-column-selector"></div>
        </div>
        
        <div class="form-group">
            <button id="acf-export-csv" class="button button-primary"><?php echo esc_html($i18n->__('csv_export')); ?></button>
        </div>
    </div>
    
    <table class="wp-list-table widefat fixed striped" id="acf-submissions-table">
        <thead>
            <tr id="acf-submissions-header">
                <th>ID</th>
                <th><?php echo esc_html($i18n->__('form_name')); ?></th>
                <th><?php echo esc_html($i18n->__('email_address')); ?></th>
                <th><?php echo esc_html($i18n->__('submitted_at')); ?></th>
                <th><?php echo esc_html($i18n->__('actions')); ?></th>
            </tr>
        </thead>
        <tbody id="acf-submissions-list">
            <tr><td colspan="5">読み込み中...</td></tr>
        </tbody>
    </table>
</div>

<div id="acf-submission-modal" class="acf-modal" style="display:none;">
    <div class="acf-modal-content">
        <span class="acf-close">&times;</span>
        <h2><?php echo esc_html($i18n->__('view')); ?></h2>
        
        <form id="acf-submission-editor">
            <input type="hidden" id="acf-submission-id" value="0">
            <div id="acf-submission-fields"></div>
            
            <div class="form-group">
                <button type="submit" class="button button-primary"><?php echo esc_html($i18n->__('save')); ?></button>
                <button type="button" class="button acf-cancel"><?php echo esc_html($i18n->__('cancel')); ?></button>
            </div>
        </form>
    </div>
</div>
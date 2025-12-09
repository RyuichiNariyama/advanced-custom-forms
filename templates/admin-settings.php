<?php if (!defined('ABSPATH')) exit; ?>

<div class="wrap acf-admin-wrap">
    <h1><?php echo esc_html($this->i18n->__('settings')); ?></h1>
    
    <form id="acf-settings-form">
        <table class="form-table">
            <tr>
                <th scope="row">
                    <label><?php echo esc_html($this->i18n->__('language')); ?></label>
                </th>
                <td>
                    <select id="acf-language-selector" class="regular-text">
                        <option value="ja" <?php echo get_option('acf_language', 'ja') === 'ja' ? 'selected' : ''; ?>>
                            <?php echo esc_html($this->i18n->__('japanese')); ?>
                        </option>
                        <option value="en" <?php echo get_option('acf_language', 'ja') === 'en' ? 'selected' : ''; ?>>
                            <?php echo esc_html($this->i18n->__('english')); ?>
                        </option>
                    </select>
                    <p class="description">管理画面の表示言語を選択してください。</p>
                </td>
            </tr>
        </table>
        
        <p class="submit">
            <button type="submit" class="button button-primary"><?php echo esc_html($this->i18n->__('save')); ?></button>
        </p>
    </form>
</div>

<script>
jQuery(document).ready(function($) {
    $('#acf-settings-form').on('submit', function(e) {
        e.preventDefault();
        
        const language = $('#acf-language-selector').val();
        
        $.ajax({
            url: '<?php echo esc_url(admin_url('admin-ajax.php')); ?>',
            type: 'POST',
            data: {
                action: 'acf_set_language',
                nonce: '<?php echo esc_js(wp_create_nonce('acf_admin_nonce')); ?>',
                language: language
            },
            success: function(response) {
                if (response.success) {
                    alert('<?php echo esc_js($this->i18n->__('saved')); ?>');
                    location.reload();
                } else {
                    alert('エラーが発生しました');
                }
            }
        });
    });
});
</script>
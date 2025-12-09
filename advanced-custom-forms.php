<?php
/**
 * Plugin Name: Advanced Custom Forms
 * Plugin URI: https://wordpress.org/plugins/advanced-custom-forms/
 * Description: A powerful and flexible custom form builder plugin with advanced features
 * Version: 1.2.0
 * Requires at least: 5.0
 * Requires PHP: 7.4
 * Author: Ryuichi Nariyama
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: advanced-custom-forms
 */

if (!defined('ABSPATH')) {
    exit;
}

// プラグインの定数定義
define('ACF_VERSION', '1.2.0');
define('ACF_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('ACF_PLUGIN_URL', plugin_dir_url(__FILE__));

// データベースクラスの読み込み
require_once ACF_PLUGIN_DIR . 'includes/class-acf-database.php';
require_once ACF_PLUGIN_DIR . 'includes/class-acf-i18n.php';

// メインクラス
class Advanced_Custom_Forms {
    
    private static $instance = null;
    private $db;
    private $i18n;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        $this->db = new ACF_Database();
        $this->i18n = new ACF_I18n();
        
        register_activation_hook(__FILE__, array($this->db, 'create_tables'));
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_scripts'));
        add_shortcode('advanced_custom_form', array($this, 'render_form_shortcode'));
        
        // AJAX handlers
        add_action('wp_ajax_acf_get_forms', array($this, 'ajax_get_forms'));
        add_action('wp_ajax_acf_save_form', array($this, 'ajax_save_form'));
        add_action('wp_ajax_acf_delete_form', array($this, 'ajax_delete_form'));
        add_action('wp_ajax_acf_duplicate_form', array($this, 'ajax_duplicate_form'));
        add_action('wp_ajax_acf_get_form', array($this, 'ajax_get_form'));
        add_action('wp_ajax_acf_get_submissions', array($this, 'ajax_get_submissions'));
        add_action('wp_ajax_acf_delete_submission', array($this, 'ajax_delete_submission'));
        add_action('wp_ajax_acf_update_submission', array($this, 'ajax_update_submission'));
        add_action('wp_ajax_acf_submit_form', array($this, 'ajax_submit_form'));
        add_action('wp_ajax_nopriv_acf_submit_form', array($this, 'ajax_submit_form'));
        add_action('wp_ajax_acf_export_csv', array($this, 'ajax_export_csv'));
        add_action('wp_ajax_acf_set_language', array($this, 'ajax_set_language'));
        add_action('wp_ajax_acf_get_form_total', array($this, 'ajax_get_form_total'));
    }
    
    public function add_admin_menu() {
        add_menu_page(
            'Advanced Custom Forms',
            'Advanced Custom Forms',
            'manage_options',
            'acf-forms',
            array($this, 'render_admin_page'),
            'dashicons-feedback',
            30
        );
        
        add_submenu_page(
            'acf-forms',
            $this->i18n->__('form_list'),
            $this->i18n->__('form_list'),
            'manage_options',
            'acf-forms',
            array($this, 'render_admin_page')
        );
        
        add_submenu_page(
            'acf-forms',
            $this->i18n->__('submission_data'),
            $this->i18n->__('submission_data'),
            'manage_options',
            'acf-submissions',
            array($this, 'render_submissions_page')
        );
        
        add_submenu_page(
            'acf-forms',
            $this->i18n->__('settings'),
            $this->i18n->__('settings'),
            'manage_options',
            'acf-settings',
            array($this, 'render_settings_page')
        );
    }
    
    public function enqueue_admin_scripts($hook) {
        if (strpos($hook, 'acf-') === false) {
            return;
        }
        
        wp_enqueue_style('acf-admin-style', ACF_PLUGIN_URL . 'assets/css/admin-style.css', array(), ACF_VERSION);
        wp_enqueue_script('acf-admin-script', ACF_PLUGIN_URL . 'assets/js/admin-script.js', array('jquery'), ACF_VERSION, true);
        wp_localize_script('acf-admin-script', 'acfAdmin', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('acf_admin_nonce'),
            'i18n' => $this->i18n->get_all_strings()
        ));
    }
    
    public function enqueue_frontend_scripts() {
        wp_enqueue_style('acf-frontend-style', ACF_PLUGIN_URL . 'assets/css/frontend-style.css', array(), ACF_VERSION);
        
        // Flatpickr (日付選択)
        wp_enqueue_style('flatpickr-css', ACF_PLUGIN_URL . 'assets/vendor/flatpickr.min.css', array(), '4.6.13');
        wp_enqueue_script('flatpickr-js', ACF_PLUGIN_URL . 'assets/vendor/flatpickr.min.js', array(), '4.6.13', true);
        
        wp_enqueue_script('acf-frontend-script', ACF_PLUGIN_URL . 'assets/js/frontend-script.js', array('jquery', 'flatpickr-js'), ACF_VERSION, true);
        wp_localize_script('acf-frontend-script', 'acfFrontend', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('acf_frontend_nonce')
        ));
    }
    
    public function render_admin_page() {
        include ACF_PLUGIN_DIR . 'templates/admin-forms.php';
    }
    
    public function render_submissions_page() {
        include ACF_PLUGIN_DIR . 'templates/admin-submissions.php';
    }
    
    public function render_settings_page() {
        include ACF_PLUGIN_DIR . 'templates/admin-settings.php';
    }
    
    public function render_form_shortcode($atts) {
        $atts = shortcode_atts(array(
            'id' => 0,
        ), $atts);
        
        $form_id = intval($atts['id']);
        if ($form_id <= 0) {
            return '<p>無効なフォームIDです。</p>';
        }
        
        $form = $this->db->get_form($form_id);
        
        if (!$form) {
            return '<p>フォームが見つかりません。</p>';
        }
        
        $fields = json_decode($form->fields, true);
        if (!$fields) {
            return '<p>フォームフィールドが設定されていません。</p>';
        }
        
        // フォーム設定を取得
        $settings = array();
        if (isset($form->settings) && !empty($form->settings)) {
            $settings = json_decode($form->settings, true);
            if (!$settings) {
                $settings = array();
            }
        }
        
        // ショートコードの追加属性を取得
        $extra_data = array();
        foreach ($atts as $key => $value) {
            if ($key !== 'id') {
                $extra_data[$key] = $value;
            }
        }
        
        ob_start();
        include ACF_PLUGIN_DIR . 'templates/form-template.php';
        return ob_get_clean();
    }
    
    // AJAX handlers
    public function ajax_get_forms() {
        check_ajax_referer('acf_admin_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('権限がありません。');
            return;
        }
        
        $forms = $this->db->get_all_forms();
        wp_send_json_success($forms);
    }
    
    public function ajax_save_form() {
        check_ajax_referer('acf_admin_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('権限がありません。');
            return;
        }
        
        $form_id = isset($_POST['form_id']) ? intval($_POST['form_id']) : 0;
        $name = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
        
        // fieldsパラメータをサニタイズ
        $fields = array();
        if (isset($_POST['fields'])) {
            $raw_fields = wp_unslash($_POST['fields']); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
            if (is_array($raw_fields)) {
                $fields = $this->sanitize_fields($raw_fields);
            }
        }
        
        // settingsパラメータをサニタイズ
        $settings = array();
        if (isset($_POST['settings'])) {
            $raw_settings = wp_unslash($_POST['settings']); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
            if (is_array($raw_settings)) {
                $settings = $this->sanitize_settings($raw_settings);
            }
        }
        
        if (empty($name)) {
            wp_send_json_error('フォーム名を入力してください。');
            return;
        }
        
        if (empty($fields) || !is_array($fields)) {
            wp_send_json_error('フィールドを追加してください。');
            return;
        }
        
        $result = $this->db->save_form($form_id, $name, $fields, $settings);
        
        if ($result) {
            wp_send_json_success(array('form_id' => $result));
        } else {
            wp_send_json_error('保存に失敗しました。データベースエラーを確認してください。');
        }
    }
    
    private function sanitize_fields($fields) {
        if (!is_array($fields)) {
            return array();
        }
        
        $sanitized = array();
        foreach ($fields as $field) {
            $sanitized_field = array(
                'label' => isset($field['label']) ? sanitize_text_field($field['label']) : '',
                'name' => isset($field['name']) ? sanitize_text_field($field['name']) : '',
                'type' => isset($field['type']) ? sanitize_text_field($field['type']) : 'text',
                'options' => isset($field['options']) ? sanitize_textarea_field($field['options']) : '',
                'group' => isset($field['group']) ? sanitize_text_field($field['group']) : '',
            );
            
            // requiredを正確にboolean値に変換
            if (isset($field['required'])) {
                if (is_bool($field['required'])) {
                    $sanitized_field['required'] = $field['required'];
                } elseif (is_string($field['required'])) {
                    $sanitized_field['required'] = ($field['required'] === 'true' || $field['required'] === '1');
                } elseif (is_numeric($field['required'])) {
                    $sanitized_field['required'] = ($field['required'] == 1);
                } else {
                    $sanitized_field['required'] = false;
                }
            } else {
                $sanitized_field['required'] = false;
            }
            
            $sanitized[] = $sanitized_field;
        }
        return $sanitized;
    }
    
    private function sanitize_settings($settings) {
        if (!is_array($settings)) {
            return array();
        }
        
        return array(
            'bcc_email' => isset($settings['bcc_email']) ? sanitize_text_field($settings['bcc_email']) : '',
            'email_message' => isset($settings['email_message']) ? sanitize_textarea_field($settings['email_message']) : '',
            'success_message' => isset($settings['success_message']) ? sanitize_textarea_field($settings['success_message']) : '',
            'total_field' => isset($settings['total_field']) ? sanitize_text_field($settings['total_field']) : '',
            'target_value' => isset($settings['target_value']) ? sanitize_text_field($settings['target_value']) : '',
            'show_total' => isset($settings['show_total']) ? (bool)$settings['show_total'] : false,
        );
    }
    
    public function ajax_delete_form() {
        check_ajax_referer('acf_admin_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('権限がありません。');
            return;
        }
        
        $form_id = isset($_POST['form_id']) ? intval($_POST['form_id']) : 0;
        $this->db->delete_form($form_id);
        
        wp_send_json_success();
    }
    
    public function ajax_duplicate_form() {
        check_ajax_referer('acf_admin_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('権限がありません。');
            return;
        }
        
        $form_id = isset($_POST['form_id']) ? intval($_POST['form_id']) : 0;
        $form = $this->db->get_form($form_id);
        
        if (!$form) {
            wp_send_json_error('フォームが見つかりません。');
            return;
        }
        
        // 新しい名前を作成
        $new_name = $form->name . ' (コピー)';
        $fields = json_decode($form->fields, true);
        $settings = json_decode($form->settings, true);
        
        $new_id = $this->db->save_form(0, $new_name, $fields, $settings);
        
        if ($new_id) {
            wp_send_json_success(array('form_id' => $new_id));
        } else {
            wp_send_json_error('複製に失敗しました。');
        }
    }
    
    public function ajax_get_form() {
        check_ajax_referer('acf_admin_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('権限がありません。');
            return;
        }
        
        $form_id = isset($_GET['form_id']) ? intval($_GET['form_id']) : 0;
        $form = $this->db->get_form($form_id);
        
        if ($form) {
            $form->fields = json_decode($form->fields, true);
            $form->settings = json_decode($form->settings, true);
            if (!$form->settings) {
                $form->settings = array();
            }
            wp_send_json_success($form);
        } else {
            wp_send_json_error('フォームが見つかりません。');
        }
    }
    
    public function ajax_submit_form() {
        check_ajax_referer('acf_frontend_nonce', 'nonce');
        
        $form_id = isset($_POST['form_id']) ? intval($_POST['form_id']) : 0;
        
        // form_dataパラメータをサニタイズ
        $form_data = array();
        if (isset($_POST['form_data'])) {
            $raw_data = wp_unslash($_POST['form_data']); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
            if (is_array($raw_data)) {
                $form_data = $this->sanitize_form_data($raw_data);
            }
        }
        
        $form = $this->db->get_form($form_id);
        
        if (!$form) {
            wp_send_json_error('フォームが見つかりません。');
            return;
        }
        
        $fields = json_decode($form->fields, true);
        $settings = array();
        if (isset($form->settings) && !empty($form->settings)) {
            $settings = json_decode($form->settings, true);
            if (!$settings) {
                $settings = array();
            }
        }
        
        // バリデーション
        $errors = array();
        $email = '';
        
        foreach ($fields as $field) {
            $field_name = $field['name'];
            $value = isset($form_data[$field_name]) ? $form_data[$field_name] : '';
            
            // チェックボックスの場合は配列として処理
            if ($field['type'] === 'checkbox' && is_array($value)) {
                $value = implode(', ', array_map('sanitize_text_field', $value));
                $form_data[$field_name] = $value;
            }
            
            // 必須チェック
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
            
            if ($is_required && empty($value)) {
                $errors[$field_name] = $field['label'] . 'は必須項目です。';
                continue;
            }
            
            if (!empty($value)) {
                // フォーマットチェック
                switch ($field['type']) {
                    case 'email':
                        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                            $errors[$field_name] = '正しいメールアドレスを入力してください。';
                        } else {
                            $email = sanitize_email($value);
                        }
                        break;
                    case 'number':
                        if (!preg_match('/^[0-9]+$/', $value)) {
                            $errors[$field_name] = '数字のみ入力してください。';
                        }
                        break;
                    case 'hiragana':
                        if (!preg_match('/^[ぁ-ん\s]+$/u', $value)) {
                            $errors[$field_name] = 'ひらがなのみ入力してください。';
                        }
                        break;
                    case 'katakana':
                        if (!preg_match('/^[ァ-ヶー\s]+$/u', $value)) {
                            $errors[$field_name] = 'カタカナのみ入力してください。';
                        }
                        break;
                    case 'tel':
                        if (!preg_match('/^[0-9\-]+$/', $value)) {
                            $errors[$field_name] = '正しい電話番号を入力してください。';
                        }
                        break;
                    case 'zip':
                        if (!preg_match('/^[0-9]{3}-?[0-9]{4}$/', $value)) {
                            $errors[$field_name] = '正しい郵便番号を入力してください(例: 123-4567)。';
                        }
                        break;
                }
            }
        }
        
        if (!empty($errors)) {
            wp_send_json_error(array('errors' => $errors));
            return;
        }
        
        if (empty($email)) {
            wp_send_json_error(array('errors' => array('general' => 'メールアドレスが見つかりません。')));
            return;
        }
        
        // データベースに保存
        $this->db->save_submission($form_id, $form_data, $email);
        
        // メール送信
        $subject = 'フォーム送信完了: ' . $form->name;
        
        // カスタムメッセージを使用
        $email_message = isset($settings['email_message']) && !empty($settings['email_message']) 
            ? $settings['email_message'] . "\n\n" 
            : "フォーム送信内容:\n\n";
        
        foreach ($fields as $field) {
            $field_name = $field['name'];
            $value = isset($form_data[$field_name]) ? $form_data[$field_name] : '';
            $email_message .= $field['label'] . ": " . $value . "\n";
        }
        
        // ヘッダー設定
        $headers = array('Content-Type: text/plain; charset=UTF-8');
        
        // 送信元アドレスを設定
        $admin_email = get_option('admin_email');
        $site_name = get_option('blogname');
        $headers[] = 'From: ' . $site_name . ' <' . $admin_email . '>';
        
        // BCCを追加
        if (isset($settings['bcc_email']) && !empty($settings['bcc_email'])) {
            $bcc_emails = array_map('trim', explode(',', $settings['bcc_email']));
            foreach ($bcc_emails as $bcc_email) {
                if (filter_var($bcc_email, FILTER_VALIDATE_EMAIL)) {
                    $headers[] = 'Bcc: ' . sanitize_email($bcc_email);
                }
            }
        }
        
        wp_mail($email, $subject, $email_message, $headers);
        
        wp_send_json_success();
    }
    
    private function sanitize_form_data($data) {
        if (!is_array($data)) {
            return array();
        }
        
        $sanitized = array();
        foreach ($data as $key => $value) {
            $key = sanitize_key($key);
            if (is_array($value)) {
                $sanitized[$key] = array_map('sanitize_text_field', $value);
            } else {
                $sanitized[$key] = sanitize_text_field($value);
            }
        }
        return $sanitized;
    }
    
    private function sanitize_columns($columns) {
        if (!is_array($columns)) {
            return array();
        }
        return array_map('sanitize_text_field', $columns);
    }
    
    public function ajax_get_submissions() {
        check_ajax_referer('acf_admin_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('権限がありません。');
            return;
        }
        
        $form_id = isset($_GET['form_id']) ? intval($_GET['form_id']) : 0;
        $submissions = $this->db->get_submissions($form_id);
        
        foreach ($submissions as $submission) {
            $submission->data = json_decode($submission->data, true);
        }
        
        wp_send_json_success($submissions);
    }
    
    public function ajax_delete_submission() {
        check_ajax_referer('acf_admin_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('権限がありません。');
            return;
        }
        
        $submission_id = isset($_POST['submission_id']) ? intval($_POST['submission_id']) : 0;
        $this->db->delete_submission($submission_id);
        
        wp_send_json_success();
    }
    
    public function ajax_update_submission() {
        check_ajax_referer('acf_admin_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('権限がありません。');
            return;
        }
        
        $submission_id = isset($_POST['submission_id']) ? intval($_POST['submission_id']) : 0;
        
        // dataパラメータをサニタイズ
        $data = array();
        if (isset($_POST['data'])) {
            $raw_data = wp_unslash($_POST['data']); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
            if (is_array($raw_data)) {
                $data = $this->sanitize_form_data($raw_data);
            }
        }
        
        $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
        
        $this->db->update_submission($submission_id, $data, $email);
        
        wp_send_json_success();
    }
    
    public function ajax_export_csv() {
        check_ajax_referer('acf_admin_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('権限がありません。');
            return;
        }
        
        $form_id = isset($_GET['form_id']) ? intval($_GET['form_id']) : 0;
        
        // columnsパラメータをサニタイズ
        $columns = array();
        if (isset($_GET['columns'])) {
            $raw_columns = wp_unslash($_GET['columns']); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
            if (is_array($raw_columns)) {
                $columns = $this->sanitize_columns($raw_columns);
            }
        }
        
        $submissions = $this->db->get_submissions($form_id);
        
        // CSV生成
        $csv_data = array();
        
        // ヘッダー行
        $headers = array('ID', '送信日時');
        if (in_array('email', $columns, true)) {
            $headers[] = 'メールアドレス';
        }
        
        // フィールド名を取得
        if (!empty($submissions)) {
            $first_submission = $submissions[0];
            $data = json_decode($first_submission->data, true);
            if ($data) {
                foreach ($data as $key => $value) {
                    if (in_array($key, $columns, true)) {
                        $headers[] = $key;
                    }
                }
            }
        }
        
        $csv_data[] = $headers;
        
        // データ行
        foreach ($submissions as $submission) {
            $row = array($submission->id, $submission->created_at);
            
            if (in_array('email', $columns, true)) {
                $row[] = $submission->email;
            }
            
            $data = json_decode($submission->data, true);
            if ($data) {
                foreach ($data as $key => $value) {
                    if (in_array($key, $columns, true)) {
                        $row[] = $value;
                    }
                }
            }
            
            $csv_data[] = $row;
        }
        
        wp_send_json_success(array('csv' => $csv_data));
    }
    
    public function ajax_set_language() {
        check_ajax_referer('acf_admin_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('権限がありません。');
            return;
        }
        
        $language = isset($_POST['language']) ? sanitize_text_field(wp_unslash($_POST['language'])) : 'ja';
        update_option('acf_language', $language);
        
        wp_send_json_success();
    }
    
    public function ajax_get_form_total() {
        check_ajax_referer('acf_admin_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('権限がありません。');
            return;
        }
        
        $form_id = isset($_GET['form_id']) ? intval($_GET['form_id']) : 0;
        $field_name = isset($_GET['field_name']) ? sanitize_text_field(wp_unslash($_GET['field_name'])) : '';
        
        $submissions = $this->db->get_submissions($form_id);
        $total = 0;
        
        foreach ($submissions as $submission) {
            $data = json_decode($submission->data, true);
            if (isset($data[$field_name]) && is_numeric($data[$field_name])) {
                $total += floatval($data[$field_name]);
            }
        }
        
        wp_send_json_success(array('total' => $total));
    }
}

// プラグイン初期化
Advanced_Custom_Forms::get_instance();
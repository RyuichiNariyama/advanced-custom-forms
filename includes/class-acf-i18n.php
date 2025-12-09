<?php
if (!defined('ABSPATH')) {
    exit;
}

class ACF_I18n {
    
    private $current_language;
    private $translations;
    
    public function __construct() {
        $this->current_language = get_option('acf_language', 'ja');
        $this->load_translations();
    }
    
    private function load_translations() {
        $this->translations = array(
            'ja' => array(
                'form_list' => 'フォーム一覧',
                'submission_data' => '送信データ',
                'settings' => '設定',
                'new_form' => '新規フォーム作成',
                'form_name' => 'フォーム名',
                'shortcode' => 'ショートコード',
                'created_at' => '作成日',
                'actions' => '操作',
                'edit' => '編集',
                'delete' => '削除',
                'duplicate' => '複製',
                'save' => '保存',
                'cancel' => 'キャンセル',
                'form_settings' => 'フォーム設定',
                'bcc_email' => 'BCC送信先メールアドレス',
                'bcc_email_desc' => 'フォーム送信時に、入力者だけでなくこのアドレスにもBCCで送信されます。',
                'email_message' => '送信メールメッセージ',
                'email_message_desc' => 'ユーザーに送信されるメールの冒頭メッセージです。空欄の場合はデフォルトメッセージが使用されます。',
                'success_message' => '送信完了メッセージ',
                'success_message_desc' => 'フォーム送信完了時に表示されるメッセージです。空欄の場合はデフォルトメッセージが使用されます。',
                'form_fields' => 'フォームフィールド',
                'add_field' => 'フィールドを追加',
                'field' => 'フィールド',
                'label' => 'ラベル',
                'field_name' => 'フィールド名',
                'input_type' => '入力タイプ',
                'required' => '必須項目',
                'options' => '選択肢（1行に1つ）',
                'options_desc' => 'セレクトボックス、ラジオボタン、チェックボックスの選択肢を入力してください。',
                'group_name' => 'グループ名',
                'group_name_desc' => 'ラジオボタンをグループ化する場合に使用します。同じグループ名のラジオボタンは1つだけ選択できます。',
                'filter_by_form' => 'フォームで絞り込み',
                'display_columns' => '表示する列',
                'csv_export' => 'CSVエクスポート',
                'email_address' => 'メールアドレス',
                'submitted_at' => '送信日時',
                'view' => '表示',
                'language' => '言語',
                'japanese' => '日本語',
                'english' => 'English',
                'total_field' => '合計を計算するフィールド',
                'target_value' => '目標値',
                'target_value_desc' => '目標値の10以内で警告色、超過で赤色になります。',
                'show_total' => '合計を表示',
                'total' => '合計',
                'no_forms' => 'フォームがありません',
                'no_submissions' => '送信データがありません',
                'select_form' => 'フォームを選択してください',
                'confirm_delete' => '本当に削除しますか?',
                'saved' => '保存しました',
                'deleted' => '削除しました',
                'duplicated' => '複製しました',
            ),
            'en' => array(
                'form_list' => 'Form List',
                'submission_data' => 'Submission Data',
                'settings' => 'Settings',
                'new_form' => 'Create New Form',
                'form_name' => 'Form Name',
                'shortcode' => 'Shortcode',
                'created_at' => 'Created At',
                'actions' => 'Actions',
                'edit' => 'Edit',
                'delete' => 'Delete',
                'duplicate' => 'Duplicate',
                'save' => 'Save',
                'cancel' => 'Cancel',
                'form_settings' => 'Form Settings',
                'bcc_email' => 'BCC Email Address',
                'bcc_email_desc' => 'This email address will receive a BCC copy when the form is submitted.',
                'email_message' => 'Email Message',
                'email_message_desc' => 'Message that will be sent to users. Default message will be used if left empty.',
                'success_message' => 'Success Message',
                'success_message_desc' => 'Message displayed after successful form submission. Default message will be used if left empty.',
                'form_fields' => 'Form Fields',
                'add_field' => 'Add Field',
                'field' => 'Field',
                'label' => 'Label',
                'field_name' => 'Field Name',
                'input_type' => 'Input Type',
                'required' => 'Required',
                'options' => 'Options (one per line)',
                'options_desc' => 'Enter options for select box, radio buttons, or checkboxes.',
                'group_name' => 'Group Name',
                'group_name_desc' => 'Use for grouping radio buttons. Only one option can be selected per group.',
                'filter_by_form' => 'Filter by Form',
                'display_columns' => 'Display Columns',
                'csv_export' => 'Export CSV',
                'email_address' => 'Email Address',
                'submitted_at' => 'Submitted At',
                'view' => 'View',
                'language' => 'Language',
                'japanese' => '日本語',
                'english' => 'English',
                'total_field' => 'Field for Total Calculation',
                'target_value' => 'Target Value',
                'target_value_desc' => 'Shows warning color within 10 of target, red when exceeded.',
                'show_total' => 'Show Total',
                'total' => 'Total',
                'no_forms' => 'No forms available',
                'no_submissions' => 'No submissions yet',
                'select_form' => 'Please select a form',
                'confirm_delete' => 'Are you sure you want to delete?',
                'saved' => 'Saved successfully',
                'deleted' => 'Deleted successfully',
                'duplicated' => 'Duplicated successfully',
            )
        );
    }
    
    public function __($key) {
        if (isset($this->translations[$this->current_language][$key])) {
            return $this->translations[$this->current_language][$key];
        }
        return $key;
    }
    
    public function get_current_language() {
        return $this->current_language;
    }
    
    public function get_all_strings() {
        return $this->translations[$this->current_language];
    }
}
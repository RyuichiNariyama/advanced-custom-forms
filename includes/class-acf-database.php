<?php
if (!defined('ABSPATH')) {
    exit;
}

class ACF_Database {
    
    private $table_forms;
    private $table_submissions;
    
    public function __construct() {
        global $wpdb;
        $this->table_forms = $wpdb->prefix . 'acf_forms';
        $this->table_submissions = $wpdb->prefix . 'acf_submissions';
    }
    
    public function create_tables() {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();
        
        // phpcs:disable WordPress.DB.DirectDatabaseQuery
        $sql1 = "CREATE TABLE IF NOT EXISTS `{$this->table_forms}` (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            name varchar(255) NOT NULL,
            fields longtext NOT NULL,
            settings longtext,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) {$charset_collate}";
        
        $sql2 = "CREATE TABLE IF NOT EXISTS `{$this->table_submissions}` (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            form_id mediumint(9) NOT NULL,
            data longtext NOT NULL,
            email varchar(255) NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY form_id (form_id)
        ) {$charset_collate}";
        // phpcs:enable WordPress.DB.DirectDatabaseQuery
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql1);
        dbDelta($sql2);
    }
    
    public function get_all_forms() {
        global $wpdb;
        
        // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $results = $wpdb->get_results(
            "SELECT * FROM `{$this->table_forms}` ORDER BY created_at DESC"
        );
        // phpcs:enable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        
        return $results;
    }
    
    public function get_form($form_id) {
        global $wpdb;
        
        // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $result = $wpdb->get_row(
            $wpdb->prepare(
                "SELECT * FROM `{$this->table_forms}` WHERE id = %d",
                $form_id
            )
        );
        // phpcs:enable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        
        return $result;
    }
    
    public function save_form($form_id, $name, $fields, $settings = array()) {
        global $wpdb;
        
        $data = array(
            'name' => $name,
            'fields' => wp_json_encode($fields),
            'settings' => wp_json_encode($settings)
        );
        
        $format = array('%s', '%s', '%s');
        
        // phpcs:disable WordPress.DB.DirectDatabaseQuery
        if ($form_id > 0) {
            $result = $wpdb->update(
                $this->table_forms,
                $data,
                array('id' => $form_id),
                $format,
                array('%d')
            );
            
            if ($result === false) {
                return false;
            }
            return $form_id;
        } else {
            $result = $wpdb->insert(
                $this->table_forms,
                $data,
                $format
            );
            
            if ($result === false) {
                return false;
            }
            return $wpdb->insert_id;
        }
        // phpcs:enable WordPress.DB.DirectDatabaseQuery
    }
    
    public function delete_form($form_id) {
        global $wpdb;
        
        // phpcs:disable WordPress.DB.DirectDatabaseQuery
        $wpdb->delete(
            $this->table_forms,
            array('id' => $form_id),
            array('%d')
        );
        $wpdb->delete(
            $this->table_submissions,
            array('form_id' => $form_id),
            array('%d')
        );
        // phpcs:enable WordPress.DB.DirectDatabaseQuery
    }
    
    public function get_submissions($form_id = 0) {
        global $wpdb;
        
        // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        if ($form_id > 0) {
            $results = $wpdb->get_results(
                $wpdb->prepare(
                    "SELECT * FROM `{$this->table_submissions}` WHERE form_id = %d ORDER BY created_at DESC",
                    $form_id
                )
            );
        } else {
            $results = $wpdb->get_results(
                "SELECT * FROM `{$this->table_submissions}` ORDER BY created_at DESC"
            );
        }
        // phpcs:enable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        
        return $results;
    }
    
    public function save_submission($form_id, $data, $email) {
        global $wpdb;
        
        // phpcs:disable WordPress.DB.DirectDatabaseQuery
        return $wpdb->insert(
            $this->table_submissions,
            array(
                'form_id' => $form_id,
                'data' => wp_json_encode($data),
                'email' => $email
            ),
            array('%d', '%s', '%s')
        );
        // phpcs:enable WordPress.DB.DirectDatabaseQuery
    }
    
    public function delete_submission($submission_id) {
        global $wpdb;
        
        // phpcs:disable WordPress.DB.DirectDatabaseQuery
        $wpdb->delete(
            $this->table_submissions,
            array('id' => $submission_id),
            array('%d')
        );
        // phpcs:enable WordPress.DB.DirectDatabaseQuery
    }
    
    public function update_submission($submission_id, $data, $email) {
        global $wpdb;
        
        // phpcs:disable WordPress.DB.DirectDatabaseQuery
        $wpdb->update(
            $this->table_submissions,
            array(
                'data' => wp_json_encode($data),
                'email' => $email
            ),
            array('id' => $submission_id),
            array('%s', '%s'),
            array('%d')
        );
        // phpcs:enable WordPress.DB.DirectDatabaseQuery
    }
}
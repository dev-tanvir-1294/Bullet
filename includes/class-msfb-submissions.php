<?php
/**
 * Submissions class for Multi-Step Form Builder
 */

class MSFB_Submissions {
    
    public function __construct() {
        add_action('wp_ajax_msfb_delete_submission', array($this, 'delete_submission'));
        add_action('wp_ajax_msfb_view_submission', array($this, 'view_submission'));
    }
    
    /**
     * Get submissions for a form
     */
    public function get_submissions($form_id, $limit = 50, $offset = 0) {
        global $wpdb;
        $submissions_table = $wpdb->prefix . 'msfb_submissions';
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $submissions_table WHERE form_id = %d ORDER BY submitted_date DESC LIMIT %d OFFSET %d",
            $form_id,
            $limit,
            $offset
        ));
    }
    
    /**
     * Get submission count
     */
    public function get_submission_count($form_id) {
        global $wpdb;
        $submissions_table = $wpdb->prefix . 'msfb_submissions';
        
        return $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $submissions_table WHERE form_id = %d",
            $form_id
        ));
    }
    
    /**
     * Delete submission
     */
    public function delete_submission() {
        check_ajax_referer('msfb_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized');
        }
        
        $submission_id = intval($_POST['submission_id']);
        
        global $wpdb;
        $submissions_table = $wpdb->prefix . 'msfb_submissions';
        
        $result = $wpdb->delete($submissions_table, array('id' => $submission_id));
        
        if ($result) {
            wp_send_json_success(array('message' => __('Submission deleted', 'msfb')));
        } else {
            wp_send_json_error(array('message' => __('Error deleting submission', 'msfb')));
        }
    }
    
    /**
     * View submission
     */
    public function view_submission() {
        check_ajax_referer('msfb_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized');
        }
        
        $submission_id = intval($_POST['submission_id']);
        
        global $wpdb;
        $submissions_table = $wpdb->prefix . 'msfb_submissions';
        $fields_table = $wpdb->prefix . 'msfb_form_fields';
        
        $submission = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $submissions_table WHERE id = %d",
            $submission_id
        ));
        
        if (!$submission) {
            wp_send_json_error('Submission not found');
        }
        
        $data = json_decode($submission->submission_data, true);
        $fields = $wpdb->get_results($wpdb->prepare(
            "SELECT field_name, field_label FROM $fields_table WHERE form_id = %d",
            $submission->form_id
        ));
        
        $html = '<table class="msfb-submission-details">';
        $html .= '<tr><th>' . __('Field', 'msfb') . '</th><th>' . __('Value', 'msfb') . '</th></tr>';
        
        foreach ($fields as $field) {
            $value = isset($data[$field->field_name]) ? $data[$field->field_name] : '';
            $html .= '<tr>';
            $html .= '<td>' . esc_html($field->field_label) . '</td>';
            $html .= '<td>' . esc_html($value) . '</td>';
            $html .= '</tr>';
        }
        
        $html .= '<tr><td colspan="2"><strong>' . __('Submitted:', 'msfb') . '</strong> ' . esc_html($submission->submitted_date) . '</td></tr>';
        $html .= '<tr><td colspan="2"><strong>' . __('IP Address:', 'msfb') . '</strong> ' . esc_html($submission->user_ip) . '</td></tr>';
        $html .= '</table>';
        
        wp_send_json_success(array('html' => $html));
    }
}

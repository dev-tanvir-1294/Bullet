<?php
/**
 * Frontend class for Multi-Step Form Builder
 */

class MSFB_Frontend {
    
    public function __construct() {
        add_shortcode('msfb_form', array($this, 'render_form_shortcode'));
        add_action('wp_ajax_msfb_submit_form', array($this, 'handle_form_submission'));
        add_action('wp_ajax_nopriv_msfb_submit_form', array($this, 'handle_form_submission'));
    }
    
    /**
     * Render form shortcode
     */
    public function render_form_shortcode($atts) {
        $atts = shortcode_atts(array('id' => 0), $atts);
        $form_id = intval($atts['id']);
        
        if ($form_id === 0) {
            return '<p>' . __('Invalid form ID', 'msfb') . '</p>';
        }
        
        global $wpdb;
        $forms_table = $wpdb->prefix . 'msfb_forms';
        $form = $wpdb->get_row($wpdb->prepare("SELECT * FROM $forms_table WHERE id = %d", $form_id));
        
        if (!$form) {
            return '<p>' . __('Form not found', 'msfb') . '</p>';
        }
        
        // Get fields
        $fields_table = $wpdb->prefix . 'msfb_form_fields';
        $fields = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $fields_table WHERE form_id = %d ORDER BY step_number ASC, field_order ASC",
            $form_id
        ));
        
        // Group fields by step
        $steps = array();
        $max_step = 0;
        foreach ($fields as $field) {
            if (!isset($steps[$field->step_number])) {
                $steps[$field->step_number] = array();
            }
            $steps[$field->step_number][] = $field;
            $max_step = max($max_step, $field->step_number);
        }
        
        if (empty($steps)) {
            return '<p>' . __('No fields in this form', 'msfb') . '</p>';
        }
        
        ob_start();
        include MSFB_PLUGIN_DIR . 'templates/form-display.php';
        return ob_get_clean();
    }
    
    /**
     * Handle form submission
     */
    public function handle_form_submission() {
        check_ajax_referer('msfb_nonce', 'nonce');
        
        $form_id = intval($_POST['form_id']);
        $form_data = isset($_POST['form_data']) ? array_map('sanitize_text_field', $_POST['form_data']) : array();
        
        global $wpdb;
        $submissions_table = $wpdb->prefix . 'msfb_submissions';
        
        // Get user IP
        $user_ip = $this->get_user_ip();
        
        // Save submission
        $result = $wpdb->insert($submissions_table, array(
            'form_id' => $form_id,
            'submission_data' => json_encode($form_data),
            'user_ip' => $user_ip,
            'submitted_date' => current_time('mysql'),
        ));
        
        if ($result) {
            wp_send_json_success(array('message' => __('Form submitted successfully!', 'msfb')));
        } else {
            wp_send_json_error(array('message' => __('Error submitting form', 'msfb')));
        }
    }
    
    /**
     * Get user IP address
     */
    private function get_user_ip() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        return sanitize_text_field($ip);
    }
}

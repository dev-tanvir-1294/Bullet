<?php
/**
 * Admin class for Multi-Step Form Builder
 */

class MSFB_Admin {
    
    public function __construct() {
        add_action('add_meta_boxes', array($this, 'add_meta_boxes'));
        add_action('save_post_msfb_form', array($this, 'save_form_data'));
        add_action('wp_ajax_msfb_add_field', array($this, 'ajax_add_field'));
        add_action('wp_ajax_msfb_remove_field', array($this, 'ajax_remove_field'));
        add_action('wp_ajax_msfb_export_csv', array($this, 'ajax_export_csv'));
    }
    
    /**
     * Add meta boxes
     */
    public function add_meta_boxes() {
        add_meta_box(
            'msfb_form_builder',
            __('Form Builder', 'msfb'),
            array($this, 'render_form_builder'),
            'msfb_form',
            'normal',
            'high'
        );
        
        add_meta_box(
            'msfb_shortcode',
            __('Embed Form', 'msfb'),
            array($this, 'render_shortcode_box'),
            'msfb_form',
            'side',
            'high'
        );
    }
    
    /**
     * Render form builder
     */
    public function render_form_builder($post) {
        wp_nonce_field('msfb_save_form', 'msfb_nonce');
        
        global $wpdb;
        $form_id = $post->ID;
        $fields_table = $wpdb->prefix . 'msfb_form_fields';
        
        // Get existing fields
        $fields = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $fields_table WHERE form_id = %d ORDER BY step_number ASC, field_order ASC",
            $form_id
        ));
        
        // Group fields by step
        $steps = array();
        foreach ($fields as $field) {
            if (!isset($steps[$field->step_number])) {
                $steps[$field->step_number] = array();
            }
            $steps[$field->step_number][] = $field;
        }
        
        include MSFB_PLUGIN_DIR . 'templates/form-builder.php';
    }
    
    /**
     * Render shortcode box
     */
    public function render_shortcode_box($post) {
        $shortcode = '[msfb_form id="' . $post->ID . '"]';
        ?>
        <p><?php _e('Copy this shortcode to embed the form on any page:', 'msfb'); ?></p>
        <input type="text" value="<?php echo esc_attr($shortcode); ?>" readonly class="widefat" onclick="this.select();">
        <?php
    }
    
    /**
     * Save form data
     */
    public function save_form_data($post_id) {
        if (!isset($_POST['msfb_nonce']) || !wp_verify_nonce($_POST['msfb_nonce'], 'msfb_save_form')) {
            return;
        }
        
        if (!current_user_can('manage_options')) {
            return;
        }
        
        // Prevent autosave
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        
        // Ensure form is published
        $post = get_post($post_id);
        if ($post && $post->post_status !== 'publish') {
            wp_update_post(array(
                'ID' => $post_id,
                'post_status' => 'publish'
            ));
        }
        
        global $wpdb;
        $forms_table = $wpdb->prefix . 'msfb_forms';
        $fields_table = $wpdb->prefix . 'msfb_form_fields';
        
        // Ensure form exists in msfb_forms table
        $existing_form = $wpdb->get_row($wpdb->prepare("SELECT id FROM $forms_table WHERE id = %d", $post_id));
        
        if (!$existing_form) {
            // Insert form into msfb_forms table
            $wpdb->insert($forms_table, array(
                'id' => $post_id,
                'title' => $post->post_title,
                'description' => $post->post_content,
                'status' => 'publish',
                'created_by' => get_current_user_id(),
            ));
        } else {
            // Update existing form
            $wpdb->update($forms_table, array(
                'title' => $post->post_title,
                'description' => $post->post_content,
            ), array('id' => $post_id));
        }
        
        // Delete existing fields
        $wpdb->delete($fields_table, array('form_id' => $post_id));
        
        // Save new fields
        if (isset($_POST['msfb_steps']) && is_array($_POST['msfb_steps'])) {
            foreach ($_POST['msfb_steps'] as $step_num => $step_fields) {
                // Skip the hidden marker input
                if (!is_array($step_fields)) {
                    continue;
                }
                
                $field_order = 0;
                foreach ($step_fields as $field_idx => $field) {
                    // Ensure field is an array and has required keys
                    if (!is_array($field) || empty($field['label']) || empty($field['name'])) {
                        continue;
                    }
                    
                    $wpdb->insert($fields_table, array(
                        'form_id' => $post_id,
                        'step_number' => intval($step_num),
                        'field_order' => $field_order,
                        'field_type' => sanitize_text_field($field['type'] ?? 'text'),
                        'field_label' => sanitize_text_field($field['label']),
                        'field_name' => sanitize_text_field($field['name']),
                        'field_placeholder' => sanitize_text_field($field['placeholder'] ?? ''),
                        'field_required' => isset($field['required']) ? 1 : 0,
                        'field_options' => isset($field['options']) ? json_encode($field['options']) : '',
                    ));
                    
                    $field_order++;
                }
            }
        }
    }
    
    /**
     * AJAX: Add field
     */
    public function ajax_add_field() {
        check_ajax_referer('msfb_admin_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized');
        }
        
        $step = intval($_POST['step']);
        $field_type = sanitize_text_field($_POST['field_type']);
        
        ob_start();
        include MSFB_PLUGIN_DIR . 'templates/field-template.php';
        $html = ob_get_clean();
        
        wp_send_json_success(array('html' => $html));
    }
    
    /**
     * AJAX: Remove field
     */
    public function ajax_remove_field() {
        check_ajax_referer('msfb_admin_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized');
        }
        
        wp_send_json_success();
    }
    
    /**
     * AJAX: Export CSV
     */
    public function ajax_export_csv() {
        check_ajax_referer('msfb_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized');
        }
        
        $form_id = intval($_POST['form_id']);
        
        global $wpdb;
        
        // Get form
        $forms_table = $wpdb->prefix . 'msfb_forms';
        $form = $wpdb->get_row($wpdb->prepare("SELECT * FROM $forms_table WHERE id = %d", $form_id));
        
        if (!$form) {
            wp_send_json_error('Form not found');
        }
        
        // Get fields
        $fields_table = $wpdb->prefix . 'msfb_form_fields';
        $fields = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $fields_table WHERE form_id = %d ORDER BY step_number ASC, field_order ASC",
            $form_id
        ));
        
        // Get submissions
        $submissions_table = $wpdb->prefix . 'msfb_submissions';
        $submissions = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $submissions_table WHERE form_id = %d ORDER BY submitted_date DESC",
            $form_id
        ));
        
        // Create CSV
        $filename = 'form-submissions-' . $form_id . '-' . date('Y-m-d-H-i-s') . '.csv';
        
        // Set headers
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        // Open output
        $output = fopen('php://output', 'w');
        
        // Write header row
        $headers = array('Submission ID', 'Submitted Date', 'User IP');
        foreach ($fields as $field) {
            $headers[] = $field->field_label;
        }
        fputcsv($output, $headers);
        
        // Write data rows
        foreach ($submissions as $submission) {
            $data = json_decode($submission->submission_data, true);
            $row = array($submission->id, $submission->submitted_date, $submission->user_ip);
            
            foreach ($fields as $field) {
                $row[] = isset($data[$field->field_name]) ? $data[$field->field_name] : '';
            }
            
            fputcsv($output, $row);
        }
        
        fclose($output);
        exit;
    }
}

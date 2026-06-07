<?php
/**
 * Admin test/debug utilities
 * 
 * Usage: Add this to functions.php temporarily for debugging:
 * require_once(plugin_dir_path(__FILE__) . 'includes/class-msfb-debug.php');
 */

class MSFB_Debug {
    
    public static function check_database() {
        global $wpdb;
        
        $tables_to_check = array(
            $wpdb->prefix . 'msfb_forms' => 'Form definitions',
            $wpdb->prefix . 'msfb_form_fields' => 'Form fields',
            $wpdb->prefix . 'msfb_submissions' => 'Form submissions'
        );
        
        echo '<div style="background: #f1f1f1; padding: 20px; margin: 20px 0; border: 1px solid #ccc;">';
        echo '<h3>Multi-Step Form Builder - Database Status</h3>';
        
        $all_exist = true;
        foreach ($tables_to_check as $table => $description) {
            $exists = $wpdb->get_var("SHOW TABLES LIKE '$table'") === $table;
            $status = $exists ? '✓ EXISTS' : '✗ MISSING';
            $color = $exists ? 'green' : 'red';
            echo '<p><strong style="color: ' . $color . ';">' . $table . '</strong> - ' . $description . ' - ' . $status . '</p>';
            
            if ($exists) {
                $count = $wpdb->get_var("SELECT COUNT(*) FROM $table");
                echo '<p style="margin-left: 20px; color: #666;">Records: ' . $count . '</p>';
            }
            
            if (!$exists) {
                $all_exist = false;
            }
        }
        
        if (!$all_exist) {
            echo '<p style="color: red; font-weight: bold;">⚠ Some tables are missing! Please deactivate and reactivate the plugin.</p>';
        } else {
            echo '<p style="color: green; font-weight: bold;">✓ All tables exist!</p>';
        }
        
        echo '</div>';
    }
    
    public static function check_forms() {
        global $wpdb;
        $forms_table = $wpdb->prefix . 'msfb_forms';
        
        $forms = $wpdb->get_results("SELECT * FROM $forms_table");
        
        echo '<div style="background: #f1f1f1; padding: 20px; margin: 20px 0; border: 1px solid #ccc;">';
        echo '<h3>Existing Forms (' . count($forms) . ')</h3>';
        
        if (empty($forms)) {
            echo '<p>No forms found. Create a new form to get started.</p>';
        } else {
            echo '<table style="width: 100%; border-collapse: collapse;">';
            echo '<tr style="background: #ddd;"><th style="border: 1px solid #ccc; padding: 10px;">ID</th><th style="border: 1px solid #ccc; padding: 10px;">Title</th><th style="border: 1px solid #ccc; padding: 10px;">Fields</th><th style="border: 1px solid #ccc; padding: 10px;">Submissions</th></tr>';
            
            foreach ($forms as $form) {
                $fields_table = $wpdb->prefix . 'msfb_form_fields';
                $submissions_table = $wpdb->prefix . 'msfb_submissions';
                
                $field_count = $wpdb->get_var("SELECT COUNT(*) FROM $fields_table WHERE form_id = {$form->id}");
                $submission_count = $wpdb->get_var("SELECT COUNT(*) FROM $submissions_table WHERE form_id = {$form->id}");
                
                echo '<tr><td style="border: 1px solid #ccc; padding: 10px;">' . $form->id . '</td>';
                echo '<td style="border: 1px solid #ccc; padding: 10px;"><a href="' . admin_url("post.php?post={$form->id}&action=edit") . '">' . esc_html($form->title) . '</a></td>';
                echo '<td style="border: 1px solid #ccc; padding: 10px;">' . $field_count . '</td>';
                echo '<td style="border: 1px solid #ccc; padding: 10px;">' . $submission_count . '</td></tr>';
            }
            
            echo '</table>';
        }
        
        echo '</div>';
    }
    
    public static function test_form_save() {
        global $wpdb;
        
        echo '<div style="background: #f1f1f1; padding: 20px; margin: 20px 0; border: 1px solid #ccc;">';
        echo '<h3>Test Form Saving</h3>';
        echo '<p>Try creating a new form and saving it. If you see it appear in the "Existing Forms" table above, saving is working correctly.</p>';
        echo '</div>';
    }
}

// Display debug info
if (current_user_can('manage_options')) {
    add_action('admin_notices', function() {
        // Only show on Multi-Step Forms pages
        if (isset($_GET['page']) && strpos($_GET['page'], 'msfb') !== false) {
            MSFB_Debug::check_database();
            MSFB_Debug::check_forms();
            MSFB_Debug::test_form_save();
        }
    });
}

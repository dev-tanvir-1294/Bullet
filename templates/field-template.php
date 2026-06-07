<?php
/**
 * Field Template for AJAX
 */

// This template is used by AJAX to add new fields
if (!isset($step) || !isset($field_type)) {
    return;
}

$field_order = isset($_POST['field_order']) ? intval($_POST['field_order']) : 0;
$field_type = isset($_POST['field_type']) ? sanitize_text_field($_POST['field_type']) : 'text';
?>

<div class="msfb-field-item">
    <div class="msfb-field-header">
        <span class="msfb-field-drag">⋮⋮</span>
        <span class="msfb-field-label">New Field</span>
        <span class="msfb-field-type"><?php echo esc_html($field_type); ?></span>
        <button type="button" class="msfb-remove-field">×</button>
    </div>
    
    <div class="msfb-field-config">
        <div class="msfb-field-row">
            <label><?php _e('Field Label:', 'msfb'); ?></label>
            <input type="text" name="msfb_steps[<?php echo $step; ?>][<?php echo $field_order; ?>][label]" value="">
        </div>
        
        <div class="msfb-field-row">
            <label><?php _e('Field Name:', 'msfb'); ?></label>
            <input type="text" name="msfb_steps[<?php echo $step; ?>][<?php echo $field_order; ?>][name]" value="field_<?php echo $step; ?>_<?php echo $field_order; ?>">
        </div>
        
        <div class="msfb-field-row">
            <label><?php _e('Field Type:', 'msfb'); ?></label>
            <select name="msfb_steps[<?php echo $step; ?>][<?php echo $field_order; ?>][type]">
                <option value="text" <?php selected($field_type, 'text'); ?>><?php _e('Text', 'msfb'); ?></option>
                <option value="email" <?php selected($field_type, 'email'); ?>><?php _e('Email', 'msfb'); ?></option>
                <option value="textarea" <?php selected($field_type, 'textarea'); ?>><?php _e('Text Area', 'msfb'); ?></option>
                <option value="select" <?php selected($field_type, 'select'); ?>><?php _e('Select', 'msfb'); ?></option>
                <option value="radio" <?php selected($field_type, 'radio'); ?>><?php _e('Radio', 'msfb'); ?></option>
                <option value="checkbox" <?php selected($field_type, 'checkbox'); ?>><?php _e('Checkbox', 'msfb'); ?></option>
                <option value="tel" <?php selected($field_type, 'tel'); ?>><?php _e('Phone', 'msfb'); ?></option>
                <option value="number" <?php selected($field_type, 'number'); ?>><?php _e('Number', 'msfb'); ?></option>
                <option value="date" <?php selected($field_type, 'date'); ?>><?php _e('Date', 'msfb'); ?></option>
            </select>
        </div>
        
        <div class="msfb-field-row">
            <label><?php _e('Placeholder:', 'msfb'); ?></label>
            <input type="text" name="msfb_steps[<?php echo $step; ?>][<?php echo $field_order; ?>][placeholder]" value="">
        </div>
        
        <div class="msfb-field-row">
            <label>
                <input type="checkbox" name="msfb_steps[<?php echo $step; ?>][<?php echo $field_order; ?>][required]">
                <?php _e('Required', 'msfb'); ?>
            </label>
        </div>
    </div>
</div>

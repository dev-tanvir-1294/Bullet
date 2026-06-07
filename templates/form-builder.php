<?php
/**
 * Form Builder Template
 */

$max_steps = !empty($steps) ? max(array_keys($steps)) : 0;
if ($max_steps === 0) $max_steps = 1;
?>

<div class="msfb-form-builder">
    <form method="post" id="msfb-builder-form">
        <?php wp_nonce_field('msfb_save_form', 'msfb_nonce'); ?>
        
        <div class="msfb-builder-tabs">
            <div class="msfb-tabs">
                <?php for ($i = 1; $i <= $max_steps; $i++): ?>
                    <button type="button" class="msfb-tab-btn<?php echo $i === 1 ? ' active' : ''; ?>" data-step="<?php echo $i; ?>">
                        <?php printf(__('Step %d', 'msfb'), $i); ?>
                    </button>
                <?php endfor; ?>
                <button type="button" class="msfb-add-step"><?php _e('+ Add Step', 'msfb'); ?></button>
            </div>
            
            <div class="msfb-steps">
                <?php for ($i = 1; $i <= $max_steps; $i++): ?>
                    <div class="msfb-step" data-step="<?php echo $i; ?>" <?php echo $i !== 1 ? 'style="display:none;"' : ''; ?>>
                        <input type="hidden" name="msfb_steps[<?php echo $i; ?>]" class="step-marker">
                        
                        <div class="msfb-step-fields" data-step="<?php echo $i; ?>">
                            <?php if (isset($steps[$i])): ?>
                                <?php $field_idx = 0; ?>
                                <?php foreach ($steps[$i] as $field): ?>
                                    <div class="msfb-field-item" data-field-index="<?php echo $field_idx; ?>">
                                        <div class="msfb-field-header">
                                            <span class="msfb-field-drag">⋮⋮</span>
                                            <span class="msfb-field-label"><?php echo esc_html($field->field_label); ?></span>
                                            <span class="msfb-field-type"><?php echo esc_html($field->field_type); ?></span>
                                            <button type="button" class="msfb-remove-field" data-field-id="<?php echo $field->id; ?>">×</button>
                                        </div>
                                        
                                        <div class="msfb-field-config">
                                            <div class="msfb-field-row">
                                                <label><?php _e('Field Label:', 'msfb'); ?></label>
                                                <input type="text" name="msfb_steps[<?php echo $i; ?>][<?php echo $field_idx; ?>][label]" value="<?php echo esc_attr($field->field_label); ?>">
                                            </div>
                                            
                                            <div class="msfb-field-row">
                                                <label><?php _e('Field Name:', 'msfb'); ?></label>
                                                <input type="text" name="msfb_steps[<?php echo $i; ?>][<?php echo $field_idx; ?>][name]" value="<?php echo esc_attr($field->field_name); ?>">
                                            </div>
                                            
                                            <div class="msfb-field-row">
                                                <label><?php _e('Field Type:', 'msfb'); ?></label>
                                                <select name="msfb_steps[<?php echo $i; ?>][<?php echo $field_idx; ?>][type]">
                                                    <option value="text" <?php selected($field->field_type, 'text'); ?>><?php _e('Text', 'msfb'); ?></option>
                                                    <option value="email" <?php selected($field->field_type, 'email'); ?>><?php _e('Email', 'msfb'); ?></option>
                                                    <option value="textarea" <?php selected($field->field_type, 'textarea'); ?>><?php _e('Text Area', 'msfb'); ?></option>
                                                    <option value="select" <?php selected($field->field_type, 'select'); ?>><?php _e('Select', 'msfb'); ?></option>
                                                    <option value="radio" <?php selected($field->field_type, 'radio'); ?>><?php _e('Radio', 'msfb'); ?></option>
                                                    <option value="checkbox" <?php selected($field->field_type, 'checkbox'); ?>><?php _e('Checkbox', 'msfb'); ?></option>
                                                    <option value="tel" <?php selected($field->field_type, 'tel'); ?>><?php _e('Phone', 'msfb'); ?></option>
                                                    <option value="number" <?php selected($field->field_type, 'number'); ?>><?php _e('Number', 'msfb'); ?></option>
                                                    <option value="date" <?php selected($field->field_type, 'date'); ?>><?php _e('Date', 'msfb'); ?></option>
                                                </select>
                                            </div>
                                            
                                            <div class="msfb-field-row">
                                                <label><?php _e('Placeholder:', 'msfb'); ?></label>
                                                <input type="text" name="msfb_steps[<?php echo $i; ?>][<?php echo $field_idx; ?>][placeholder]" value="<?php echo esc_attr($field->field_placeholder); ?>">
                                            </div>
                                            
                                            <div class="msfb-field-row">
                                                <label>
                                                    <input type="checkbox" name="msfb_steps[<?php echo $i; ?>][<?php echo $field_idx; ?>][required]" <?php checked($field->field_required); ?>>
                                                    <?php _e('Required', 'msfb'); ?>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <?php $field_idx++; ?>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        
                        <div class="msfb-add-field-controls">
                            <button type="button" class="msfb-add-field-btn" data-step="<?php echo $i; ?>"><?php _e('+ Add Field', 'msfb'); ?></button>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
        
        <div class="msfb-form-actions">
            <button type="submit" class="button button-primary"><?php _e('Save Form', 'msfb'); ?></button>
        </div>
    </form>
</div>

<style>
.msfb-form-builder {
    background: #fff;
    padding: 20px;
    border-radius: 5px;
}

.msfb-tabs {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.msfb-tab-btn {
    padding: 8px 15px;
    border: 1px solid #ddd;
    background: #f5f5f5;
    cursor: pointer;
    border-radius: 3px;
}

.msfb-tab-btn.active {
    background: #0073aa;
    color: white;
    border-color: #0073aa;
}

.msfb-add-step {
    padding: 8px 15px;
    background: #28a745;
    color: white;
    border: none;
    border-radius: 3px;
    cursor: pointer;
}

.msfb-step {
    border: 1px solid #e0e0e0;
    padding: 20px;
    border-radius: 5px;
}

.msfb-field-item {
    background: #f9f9f9;
    border: 1px solid #e0e0e0;
    padding: 15px;
    margin-bottom: 15px;
    border-radius: 3px;
}

.msfb-field-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
    font-weight: bold;
}

.msfb-field-drag {
    cursor: move;
    color: #999;
}

.msfb-remove-field {
    margin-left: auto;
    background: #dc3545;
    color: white;
    border: none;
    border-radius: 50%;
    width: 25px;
    height: 25px;
    cursor: pointer;
}

.msfb-field-config {
    margin-top: 10px;
}

.msfb-field-row {
    margin-bottom: 10px;
}

.msfb-field-row label {
    display: block;
    margin-bottom: 5px;
    font-weight: 500;
}

.msfb-field-row input[type="text"],
.msfb-field-row select {
    width: 100%;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 3px;
}

.msfb-add-field-controls {
    margin-top: 20px;
}

.msfb-add-field-btn {
    background: #0073aa;
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 3px;
    cursor: pointer;
}

.msfb-form-actions {
    margin-top: 20px;
}
</style>

<script>
jQuery(document).ready(function($) {
    // Tab switching
    $('.msfb-tab-btn').on('click', function() {
        const step = $(this).data('step');
        
        $('.msfb-tab-btn').removeClass('active');
        $(this).addClass('active');
        
        $('.msfb-step').hide();
        $('.msfb-step[data-step="' + step + '"]').show();
    });
    
    // Remove field
    $(document).on('click', '.msfb-remove-field', function(e) {
        e.preventDefault();
        $(this).closest('.msfb-field-item').fadeOut(function() {
            $(this).remove();
        });
    });
});
</script>

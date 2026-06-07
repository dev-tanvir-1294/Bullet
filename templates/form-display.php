<?php
/**
 * Form Display Template (Frontend)
 */
?>

<div class="msfb-form-wrapper" data-form-id="<?php echo $form_id; ?>">
    <div class="msfb-form-container">
        <?php if (!empty($form->title)): ?>
            <h2 class="msfb-form-title"><?php echo esc_html($form->title); ?></h2>
        <?php endif; ?>
        
        <?php if (!empty($form->description)): ?>
            <div class="msfb-form-description"><?php echo wp_kses_post($form->description); ?></div>
        <?php endif; ?>
        
        <div class="msfb-progress-bar">
            <div class="msfb-progress-fill" style="width: 0%;"></div>
        </div>
        
        <form class="msfb-form" method="POST">
            <div class="msfb-form-steps">
                <?php foreach ($steps as $step_num => $step_fields): ?>
                    <div class="msfb-form-step" data-step="<?php echo $step_num; ?>" <?php echo $step_num !== 1 ? 'style="display:none;"' : ''; ?>>
                        <div class="msfb-step-title">
                            <?php printf(__('Step %d of %d', 'msfb'), $step_num, $max_step); ?>
                        </div>
                        
                        <div class="msfb-form-fields">
                            <?php foreach ($step_fields as $field): ?>
                                <div class="msfb-form-field-group">
                                    <?php if ($field->field_type === 'textarea'): ?>
                                        <label for="msfb_field_<?php echo $field->id; ?>"><?php echo esc_html($field->field_label); ?> <?php echo $field->field_required ? '<span class="required">*</span>' : ''; ?></label>
                                        <textarea 
                                            id="msfb_field_<?php echo $field->id; ?>" 
                                            name="form_data[<?php echo esc_attr($field->field_name); ?>]"
                                            placeholder="<?php echo esc_attr($field->field_placeholder); ?>"
                                            <?php echo $field->field_required ? 'required' : ''; ?>
                                        ></textarea>
                                    
                                    <?php elseif ($field->field_type === 'select'): ?>
                                        <label for="msfb_field_<?php echo $field->id; ?>"><?php echo esc_html($field->field_label); ?> <?php echo $field->field_required ? '<span class="required">*</span>' : ''; ?></label>
                                        <select 
                                            id="msfb_field_<?php echo $field->id; ?>" 
                                            name="form_data[<?php echo esc_attr($field->field_name); ?>]"
                                            <?php echo $field->field_required ? 'required' : ''; ?>
                                        >
                                            <option value=""><?php _e('Select an option', 'msfb'); ?></option>
                                            <?php 
                                            $options = json_decode($field->field_options, true);
                                            if (is_array($options)):
                                                foreach ($options as $option):
                                            ?>
                                                <option value="<?php echo esc_attr($option); ?>"><?php echo esc_html($option); ?></option>
                                            <?php 
                                                endforeach;
                                            endif;
                                            ?>
                                        </select>
                                    
                                    <?php elseif ($field->field_type === 'radio'): ?>
                                        <label><?php echo esc_html($field->field_label); ?> <?php echo $field->field_required ? '<span class="required">*</span>' : ''; ?></label>
                                        <div class="msfb-radio-group">
                                            <?php 
                                            $options = json_decode($field->field_options, true);
                                            if (is_array($options)):
                                                foreach ($options as $idx => $option):
                                            ?>
                                                <label class="msfb-radio-label">
                                                    <input type="radio" name="form_data[<?php echo esc_attr($field->field_name); ?>]" value="<?php echo esc_attr($option); ?>" <?php echo $field->field_required ? 'required' : ''; ?>>
                                                    <?php echo esc_html($option); ?>
                                                </label>
                                            <?php 
                                                endforeach;
                                            endif;
                                            ?>
                                        </div>
                                    
                                    <?php elseif ($field->field_type === 'checkbox'): ?>
                                        <label><?php echo esc_html($field->field_label); ?> <?php echo $field->field_required ? '<span class="required">*</span>' : ''; ?></label>
                                        <div class="msfb-checkbox-group">
                                            <?php 
                                            $options = json_decode($field->field_options, true);
                                            if (is_array($options)):
                                                foreach ($options as $idx => $option):
                                            ?>
                                                <label class="msfb-checkbox-label">
                                                    <input type="checkbox" name="form_data[<?php echo esc_attr($field->field_name); ?>][]" value="<?php echo esc_attr($option); ?>">
                                                    <?php echo esc_html($option); ?>
                                                </label>
                                            <?php 
                                                endforeach;
                                            endif;
                                            ?>
                                        </div>
                                    
                                    <?php else: ?>
                                        <label for="msfb_field_<?php echo $field->id; ?>"><?php echo esc_html($field->field_label); ?> <?php echo $field->field_required ? '<span class="required">*</span>' : ''; ?></label>
                                        <input 
                                            type="<?php echo esc_attr($field->field_type); ?>" 
                                            id="msfb_field_<?php echo $field->id; ?>" 
                                            name="form_data[<?php echo esc_attr($field->field_name); ?>]"
                                            placeholder="<?php echo esc_attr($field->field_placeholder); ?>"
                                            <?php echo $field->field_required ? 'required' : ''; ?>
                                        >
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="msfb-form-navigation">
                <button type="button" class="msfb-btn msfb-prev-btn" style="display:none;"><?php _e('← Previous', 'msfb'); ?></button>
                <button type="button" class="msfb-btn msfb-next-btn"><?php _e('Next →', 'msfb'); ?></button>
                <button type="submit" class="msfb-btn msfb-submit-btn" style="display:none;"><?php _e('Submit', 'msfb'); ?></button>
            </div>
            
            <input type="hidden" name="form_id" value="<?php echo $form_id; ?>">
            <?php wp_nonce_field('msfb_nonce', 'nonce'); ?>
        </form>
        
        <div class="msfb-success-message" style="display:none;">
            <p><?php _e('Thank you! Your form has been submitted successfully.', 'msfb'); ?></p>
        </div>
    </div>
</div>

<style>
.msfb-form-wrapper {
    max-width: 600px;
    margin: 20px auto;
}

.msfb-form-container {
    background: #fff;
    padding: 30px;
    border-radius: 5px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.msfb-form-title {
    margin-top: 0;
    margin-bottom: 10px;
    color: #333;
}

.msfb-form-description {
    color: #666;
    margin-bottom: 20px;
    font-size: 14px;
}

.msfb-progress-bar {
    height: 4px;
    background: #e0e0e0;
    border-radius: 2px;
    overflow: hidden;
    margin-bottom: 20px;
}

.msfb-progress-fill {
    height: 100%;
    background: #0073aa;
    transition: width 0.3s ease;
}

.msfb-step-title {
    font-size: 12px;
    color: #999;
    margin-bottom: 20px;
}

.msfb-form-field-group {
    margin-bottom: 20px;
}

.msfb-form-field-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #333;
}

.msfb-form-field-group input[type="text"],
.msfb-form-field-group input[type="email"],
.msfb-form-field-group input[type="tel"],
.msfb-form-field-group input[type="number"],
.msfb-form-field-group input[type="date"],
.msfb-form-field-group textarea,
.msfb-form-field-group select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 3px;
    font-family: inherit;
    font-size: 14px;
    box-sizing: border-box;
}

.msfb-form-field-group textarea {
    resize: vertical;
    min-height: 100px;
}

.msfb-radio-group,
.msfb-checkbox-group {
    margin-top: 10px;
}

.msfb-radio-label,
.msfb-checkbox-label {
    display: flex;
    align-items: center;
    margin-bottom: 10px;
    font-weight: normal;
    cursor: pointer;
}

.msfb-radio-label input,
.msfb-checkbox-label input {
    margin-right: 8px;
    cursor: pointer;
}

.required {
    color: #dc3545;
}

.msfb-form-navigation {
    display: flex;
    gap: 10px;
    margin-top: 30px;
}

.msfb-btn {
    flex: 1;
    padding: 12px 20px;
    border: none;
    border-radius: 3px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
}

.msfb-prev-btn,
.msfb-next-btn {
    background: #0073aa;
    color: white;
}

.msfb-prev-btn:hover,
.msfb-next-btn:hover {
    background: #005a87;
}

.msfb-submit-btn {
    background: #28a745;
    color: white;
}

.msfb-submit-btn:hover {
    background: #218838;
}

.msfb-success-message {
    background: #d4edda;
    border: 1px solid #c3e6cb;
    color: #155724;
    padding: 15px;
    border-radius: 3px;
    text-align: center;
}
</style>

<script>
jQuery(document).ready(function($) {
    const maxSteps = $('.msfb-form-step').length;
    let currentStep = 1;
    
    function updateProgress() {
        const progress = (currentStep / maxSteps) * 100;
        $('.msfb-progress-fill').css('width', progress + '%');
    }
    
    function showStep(step) {
        $('.msfb-form-step').hide();
        $('.msfb-form-step[data-step="' + step + '"]').show();
        
        // Update button visibility
        $('.msfb-prev-btn').toggle(step > 1);
        $('.msfb-next-btn').toggle(step < maxSteps);
        $('.msfb-submit-btn').toggle(step === maxSteps);
        
        updateProgress();
    }
    
    // Next button
    $('.msfb-next-btn').on('click', function(e) {
        e.preventDefault();
        
        // Validate current step fields
        const currentStepForm = $('.msfb-form-step[data-step="' + currentStep + '"]');
        const inputs = currentStepForm.find('input[required], select[required], textarea[required]');
        let isValid = true;
        
        inputs.each(function() {
            if (!$(this).val()) {
                isValid = false;
                $(this).addClass('error');
            } else {
                $(this).removeClass('error');
            }
        });
        
        if (isValid && currentStep < maxSteps) {
            currentStep++;
            showStep(currentStep);
        }
    });
    
    // Previous button
    $('.msfb-prev-btn').on('click', function(e) {
        e.preventDefault();
        if (currentStep > 1) {
            currentStep--;
            showStep(currentStep);
        }
    });
    
    // Form submission
    $('.msfb-form').on('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const data = {};
        
        for (let pair of formData.entries()) {
            if (pair[0].startsWith('form_data[')) {
                const fieldName = pair[0].match(/form_data\[([^\]]+)\]/)[1];
                if (data[fieldName]) {
                    if (Array.isArray(data[fieldName])) {
                        data[fieldName].push(pair[1]);
                    } else {
                        data[fieldName] = [data[fieldName], pair[1]];
                    }
                } else {
                    data[fieldName] = pair[1];
                }
            }
        }
        
        $.ajax({
            url: msfb_vars.ajax_url,
            type: 'POST',
            data: {
                action: 'msfb_submit_form',
                form_id: formData.get('form_id'),
                form_data: data,
                nonce: formData.get('nonce')
            },
            success: function(response) {
                if (response.success) {
                    $('.msfb-form').hide();
                    $('.msfb-success-message').show();
                } else {
                    alert(response.data.message || 'Error submitting form');
                }
            },
            error: function() {
                alert('Error submitting form');
            }
        });
    });
    
    // Initialize
    showStep(1);
});
</script>

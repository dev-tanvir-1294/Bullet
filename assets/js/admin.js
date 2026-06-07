/**
 * Admin JavaScript
 */

jQuery(document).ready(function($) {
    let stepCount = $('.msfb-tab-btn').length || 1;
    
    // Tab switching
    $(document).on('click', '.msfb-tab-btn', function(e) {
        e.preventDefault();
        const step = $(this).data('step');
        
        $('.msfb-tab-btn').removeClass('active');
        $(this).addClass('active');
        
        $('.msfb-step').hide();
        $('.msfb-step[data-step="' + step + '"]').show();
    });
    
    // Add step
    $(document).on('click', '.msfb-add-step', function(e) {
        e.preventDefault();
        stepCount++;
        
        // Add new tab
        const tabHtml = '<button type="button" class="msfb-tab-btn" data-step="' + stepCount + '">' +
            'Step ' + stepCount + '</button>';
        $(this).before(tabHtml);
        
        // Add new step content
        const stepHtml = '<div class="msfb-step" data-step="' + stepCount + '" style="display:none;">' +
            '<input type="hidden" name="msfb_steps[' + stepCount + ']" class="step-marker">' +
            '<div class="msfb-step-fields" data-step="' + stepCount + '"></div>' +
            '<div class="msfb-add-field-controls">' +
            '<button type="button" class="msfb-add-field-btn" data-step="' + stepCount + '">+ Add Field</button>' +
            '</div>' +
            '</div>';
        $('.msfb-steps').append(stepHtml);
        
        // Activate new tab
        const newTab = $('.msfb-tab-btn[data-step="' + stepCount + '"]');
        newTab.click();
    });
    
    // Add field
    $(document).on('click', '.msfb-add-field-btn', function(e) {
        e.preventDefault();
        const step = $(this).data('step');
        const fieldOrder = $('.msfb-step-fields[data-step="' + step + '"] .msfb-field-item').length;
        
        const fieldHtml = getFieldTemplate(step, fieldOrder);
        $('.msfb-step-fields[data-step="' + step + '"]').append(fieldHtml);
    });
    
    // Remove field
    $(document).on('click', '.msfb-remove-field', function(e) {
        e.preventDefault();
        $(this).closest('.msfb-field-item').fadeOut(function() {
            $(this).remove();
        });
    });
    
    // Field type change - update label in header
    $(document).on('change', 'select[name*="[type]"]', function() {
        const fieldItem = $(this).closest('.msfb-field-item');
        const type = $(this).val();
        fieldItem.find('.msfb-field-type').text(type);
    });
    
    // Field label change - update label in header
    $(document).on('change', 'input[name*="[label]"]', function() {
        const fieldItem = $(this).closest('.msfb-field-item');
        const label = $(this).val();
        fieldItem.find('.msfb-field-label').text(label || 'New Field');
    });
    
    // Save form - reindex all fields before submission
    $(document).on('submit', '#msfb-builder-form', function() {
        $('.msfb-step').each(function() {
            const step = $(this).data('step');
            let fieldIndex = 0;
            const stepFields = $(this).find('.msfb-step-fields');
            
            stepFields.find('.msfb-field-item').each(function() {
                $(this).attr('data-field-index', fieldIndex);
                
                // Update all input names in this field item
                $(this).find('input[name*="msfb_steps"], select[name*="msfb_steps"]').each(function() {
                    const baseName = $(this).attr('name');
                    // Extract the field property name (label, name, type, etc.)
                    const match = baseName.match(/\]\[([^\]]+)\]$/);
                    if (match) {
                        const property = match[1];
                        const newName = 'msfb_steps[' + step + '][' + fieldIndex + '][' + property + ']';
                        $(this).attr('name', newName);
                    }
                });
                fieldIndex++;
            });
        });
    });
    
    function getFieldTemplate(step, order) {
        return '<div class="msfb-field-item">' +
            '<div class="msfb-field-header">' +
            '<span class="msfb-field-drag">⋮⋮</span>' +
            '<span class="msfb-field-label">New Field</span>' +
            '<span class="msfb-field-type">text</span>' +
            '<button type="button" class="msfb-remove-field">×</button>' +
            '</div>' +
            '<div class="msfb-field-config">' +
            '<div class="msfb-field-row">' +
            '<label>Field Label:</label>' +
            '<input type="text" name="msfb_steps[' + step + '][' + order + '][label]" value="">' +
            '</div>' +
            '<div class="msfb-field-row">' +
            '<label>Field Name:</label>' +
            '<input type="text" name="msfb_steps[' + step + '][' + order + '][name]" value="field_' + step + '_' + order + '">' +
            '</div>' +
            '<div class="msfb-field-row">' +
            '<label>Field Type:</label>' +
            '<select name="msfb_steps[' + step + '][' + order + '][type]">' +
            '<option value="text">Text</option>' +
            '<option value="email">Email</option>' +
            '<option value="textarea">Text Area</option>' +
            '<option value="select">Select</option>' +
            '<option value="radio">Radio</option>' +
            '<option value="checkbox">Checkbox</option>' +
            '<option value="tel">Phone</option>' +
            '<option value="number">Number</option>' +
            '<option value="date">Date</option>' +
            '</select>' +
            '</div>' +
            '<div class="msfb-field-row">' +
            '<label>Placeholder:</label>' +
            '<input type="text" name="msfb_steps[' + step + '][' + order + '][placeholder]" value="">' +
            '</div>' +
            '<div class="msfb-field-row">' +
            '<label>' +
            '<input type="checkbox" name="msfb_steps[' + step + '][' + order + '][required]">' +
            'Required' +
            '</label>' +
            '</div>' +
            '</div>' +
            '</div>';
    }
});

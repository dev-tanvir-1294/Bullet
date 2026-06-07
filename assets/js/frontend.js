/**
 * Frontend JavaScript
 */

jQuery(document).ready(function($) {
    const maxSteps = $('.msfb-form-step').length;
    let currentStep = 1;
    
    /**
     * Update progress bar
     */
    function updateProgress() {
        const progress = (currentStep / maxSteps) * 100;
        $('.msfb-progress-fill').css('width', progress + '%');
    }
    
    /**
     * Show specific step
     */
    function showStep(step) {
        $('.msfb-form-step').hide();
        $('.msfb-form-step[data-step="' + step + '"]').show();
        
        // Update button visibility
        if (step > 1) {
            $('.msfb-prev-btn').show();
        } else {
            $('.msfb-prev-btn').hide();
        }
        
        if (step < maxSteps) {
            $('.msfb-next-btn').show();
            $('.msfb-submit-btn').hide();
        } else {
            $('.msfb-next-btn').hide();
            $('.msfb-submit-btn').show();
        }
        
        updateProgress();
        
        // Scroll to form
        $('html, body').animate({
            scrollTop: $('.msfb-form-wrapper').offset().top - 100
        }, 500);
    }
    
    /**
     * Validate current step
     */
    function validateCurrentStep() {
        const currentStepForm = $('.msfb-form-step[data-step="' + currentStep + '"]');
        const inputs = currentStepForm.find('input[required], select[required], textarea[required]');
        let isValid = true;
        
        inputs.each(function() {
            const $input = $(this);
            let isEmpty = false;
            
            if ($input.attr('type') === 'checkbox' || $input.attr('type') === 'radio') {
                // For checkboxes and radio buttons, check if any in the group is checked
                const groupName = $input.attr('name');
                isEmpty = $('input[name="' + groupName + '"]:checked').length === 0;
            } else {
                isEmpty = !$input.val();
            }
            
            if (isEmpty) {
                isValid = false;
                $input.addClass('error');
            } else {
                $input.removeClass('error');
            }
        });
        
        return isValid;
    }
    
    /**
     * Next button click
     */
    $('.msfb-next-btn').on('click', function(e) {
        e.preventDefault();
        
        if (validateCurrentStep() && currentStep < maxSteps) {
            currentStep++;
            showStep(currentStep);
        } else if (!validateCurrentStep()) {
            alert('Please fill in all required fields.');
        }
    });
    
    /**
     * Previous button click
     */
    $('.msfb-prev-btn').on('click', function(e) {
        e.preventDefault();
        if (currentStep > 1) {
            currentStep--;
            showStep(currentStep);
        }
    });
    
    /**
     * Form submission
     */
    $('.msfb-form').on('submit', function(e) {
        e.preventDefault();
        
        // Final validation
        if (!validateCurrentStep()) {
            alert('Please fill in all required fields.');
            return;
        }
        
        const form = this;
        const formData = new FormData(form);
        const data = {};
        
        // Parse form data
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
        
        // Show loading state
        const $submitBtn = $('.msfb-submit-btn');
        const originalText = $submitBtn.text();
        $submitBtn.prop('disabled', true).text('Submitting...');
        
        // Submit form
        $.ajax({
            url: msfb_vars.ajax_url,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'msfb_submit_form',
                form_id: formData.get('form_id'),
                form_data: data,
                nonce: formData.get('nonce')
            },
            success: function(response) {
                if (response.success) {
                    $('.msfb-form').fadeOut(function() {
                        $(this).remove();
                    });
                    $('.msfb-form-navigation').fadeOut();
                    $('.msfb-success-message').show();
                    
                    // Scroll to success message
                    $('html, body').animate({
                        scrollTop: $('.msfb-success-message').offset().top - 100
                    }, 500);
                } else {
                    alert(response.data.message || 'Error submitting form');
                    $submitBtn.prop('disabled', false).text(originalText);
                }
            },
            error: function() {
                alert('Error submitting form. Please try again.');
                $submitBtn.prop('disabled', false).text(originalText);
            }
        });
    });
    
    /**
     * Clear error on input change
     */
    $(document).on('change input', '.msfb-form input[required], .msfb-form select[required], .msfb-form textarea[required]', function() {
        if ($(this).val()) {
            $(this).removeClass('error');
        }
    });
    
    // Initialize
    if (maxSteps > 0) {
        showStep(1);
    }
});

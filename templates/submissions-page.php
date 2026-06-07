<?php
/**
 * Submissions Page Template
 */

global $wpdb;

$forms_table = $wpdb->prefix . 'msfb_forms';
$fields_table = $wpdb->prefix . 'msfb_form_fields';
$submissions_table = $wpdb->prefix . 'msfb_submissions';

$selected_form_id = isset($_GET['form_id']) ? intval($_GET['form_id']) : 0;
$paged = isset($_GET['paged']) ? intval($_GET['paged']) : 1;
$limit = 50;
$offset = ($paged - 1) * $limit;

// Get all forms
$forms = $wpdb->get_results("SELECT id, title FROM $forms_table");

// Get submissions for selected form
$submissions = array();
$total = 0;

if ($selected_form_id > 0) {
    $total = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM $submissions_table WHERE form_id = %d",
        $selected_form_id
    ));
    
    $submissions = $wpdb->get_results($wpdb->prepare(
        "SELECT * FROM $submissions_table WHERE form_id = %d ORDER BY submitted_date DESC LIMIT %d OFFSET %d",
        $selected_form_id,
        $limit,
        $offset
    ));
    
    // Get form fields for CSV header
    $fields = $wpdb->get_results($wpdb->prepare(
        "SELECT field_name, field_label FROM $fields_table WHERE form_id = %d ORDER BY step_number ASC, field_order ASC",
        $selected_form_id
    ));
}

$total_pages = ceil($total / $limit);
?>

<div class="wrap">
    <h1><?php _e('Form Submissions', 'msfb'); ?></h1>
    
    <div class="msfb-submissions-container">
        <form method="get" class="msfb-form-filter">
            <input type="hidden" name="page" value="msfb-submissions">
            
            <label for="form-id"><?php _e('Select Form:', 'msfb'); ?></label>
            <select name="form_id" id="form-id">
                <option value=""><?php _e('-- Select a Form --', 'msfb'); ?></option>
                <?php foreach ($forms as $form): ?>
                    <option value="<?php echo $form->id; ?>" <?php selected($selected_form_id, $form->id); ?>>
                        <?php echo esc_html($form->title); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            
            <button type="submit" class="button button-primary"><?php _e('Filter', 'msfb'); ?></button>
            
            <?php if ($selected_form_id > 0): ?>
                <button type="button" class="button msfb-export-csv" data-form-id="<?php echo $selected_form_id; ?>">
                    <?php _e('Export to CSV', 'msfb'); ?>
                </button>
            <?php endif; ?>
        </form>
        
        <?php if ($selected_form_id > 0): ?>
            <div class="msfb-submissions-info">
                <p><?php printf(__('Total Submissions: %d', 'msfb'), $total); ?></p>
            </div>
            
            <?php if (count($submissions) > 0): ?>
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th><?php _e('Submission ID', 'msfb'); ?></th>
                            <th><?php _e('Submitted Date', 'msfb'); ?></th>
                            <th><?php _e('IP Address', 'msfb'); ?></th>
                            <th><?php _e('Actions', 'msfb'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($submissions as $submission): ?>
                            <tr>
                                <td><?php echo $submission->id; ?></td>
                                <td><?php echo esc_html($submission->submitted_date); ?></td>
                                <td><?php echo esc_html($submission->user_ip); ?></td>
                                <td>
                                    <button type="button" class="button button-small msfb-view-submission" data-submission-id="<?php echo $submission->id; ?>">
                                        <?php _e('View', 'msfb'); ?>
                                    </button>
                                    <button type="button" class="button button-small button-link-delete msfb-delete-submission" data-submission-id="<?php echo $submission->id; ?>">
                                        <?php _e('Delete', 'msfb'); ?>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <div class="tablenav bottom">
                        <div class="tablenav-pages">
                            <?php
                            $pagination_links = paginate_links(array(
                                'base' => add_query_arg('paged', '%#%'),
                                'format' => '',
                                'prev_text' => __('&laquo; Previous'),
                                'next_text' => __('Next &raquo;'),
                                'total' => $total_pages,
                                'current' => $paged,
                                'echo' => false
                            ));
                            echo $pagination_links;
                            ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <p><?php _e('No submissions found for this form.', 'msfb'); ?></p>
            <?php endif; ?>
        <?php else: ?>
            <p><?php _e('Please select a form to view submissions.', 'msfb'); ?></p>
        <?php endif; ?>
    </div>
</div>

<!-- Modal for viewing submission -->
<div id="msfb-view-modal" class="msfb-modal" style="display:none;">
    <div class="msfb-modal-content">
        <span class="msfb-close">&times;</span>
        <h2><?php _e('Submission Details', 'msfb'); ?></h2>
        <div id="msfb-modal-body"></div>
    </div>
</div>

<style>
.msfb-submissions-container {
    margin-top: 20px;
}

.msfb-form-filter {
    background: #fff;
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap;
}

.msfb-form-filter label {
    font-weight: 500;
}

.msfb-form-filter select {
    min-width: 250px;
}

.msfb-submissions-info {
    background: #f1f1f1;
    padding: 10px 15px;
    border-radius: 3px;
    margin-bottom: 15px;
}

.msfb-modal {
    display: none;
    position: fixed;
    z-index: 10000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.4);
}

.msfb-modal-content {
    background-color: #fefefe;
    margin: 10% auto;
    padding: 20px;
    border: 1px solid #888;
    border-radius: 5px;
    width: 80%;
    max-width: 600px;
}

.msfb-close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}

.msfb-close:hover {
    color: #000;
}

.msfb-submission-details {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.msfb-submission-details th,
.msfb-submission-details td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: left;
}

.msfb-submission-details th {
    background-color: #f5f5f5;
    font-weight: bold;
}
</style>

<script>
jQuery(document).ready(function($) {
    // Export CSV
    $('.msfb-export-csv').on('click', function(e) {
        e.preventDefault();
        const formId = $(this).data('form-id');
        
        $.ajax({
            url: msfb_vars.ajax_url,
            type: 'POST',
            data: {
                action: 'msfb_export_csv',
                form_id: formId,
                nonce: msfb_vars.nonce
            },
            success: function(response) {
                // Create download link
                const link = document.createElement('a');
                link.href = URL.createObjectURL(new Blob([response], {type: 'text/csv'}));
                link.download = 'form-submissions-' + formId + '-' + new Date().toISOString().split('T')[0] + '.csv';
                link.click();
            }
        });
    });
    
    // View submission
    $('.msfb-view-submission').on('click', function() {
        const submissionId = $(this).data('submission-id');
        
        $.ajax({
            url: msfb_vars.ajax_url,
            type: 'POST',
            data: {
                action: 'msfb_view_submission',
                submission_id: submissionId,
                nonce: msfb_vars.nonce
            },
            success: function(response) {
                if (response.success) {
                    $('#msfb-modal-body').html(response.data.html);
                    $('#msfb-view-modal').show();
                }
            }
        });
    });
    
    // Delete submission
    $('.msfb-delete-submission').on('click', function() {
        if (confirm('<?php _e('Are you sure you want to delete this submission?', 'msfb'); ?>')) {
            const button = $(this);
            const submissionId = button.data('submission-id');
            
            $.ajax({
                url: msfb_vars.ajax_url,
                type: 'POST',
                data: {
                    action: 'msfb_delete_submission',
                    submission_id: submissionId,
                    nonce: msfb_vars.nonce
                },
                success: function(response) {
                    if (response.success) {
                        button.closest('tr').fadeOut(function() {
                            $(this).remove();
                        });
                    }
                }
            });
        }
    });
    
    // Close modal
    $('.msfb-close').on('click', function() {
        $('#msfb-view-modal').hide();
    });
    
    $(window).on('click', function(event) {
        const modal = $('#msfb-view-modal');
        if (event.target === modal[0]) {
            modal.hide();
        }
    });
});
</script>

# Multi-Step Form Builder Plugin

A WordPress plugin that allows admins to create and manage multi-step forms with CSV data export functionality.

## Features

- **Multi-Step Form Builder**: Create forms with multiple steps/pages
- **Drag & Drop Interface**: Easily arrange form fields (in admin)
- **Field Types**: Support for text, email, textarea, select, radio, checkbox, phone, number, and date fields
- **Required Fields**: Mark fields as required
- **Form Embedding**: Use shortcodes to embed forms on any page
- **Submission Management**: View and manage form submissions
- **CSV Export**: Export all form submissions to CSV format
- **Progress Tracking**: Visual progress bar for multi-step forms
- **Responsive Design**: Mobile-friendly form display

## Installation

1. Upload the `multi-step-form-builder` folder to `/wp-content/plugins/`
2. Activate the plugin from the WordPress admin dashboard
3. Navigate to "Multi-Step Forms" to start creating forms

## Usage

### Creating a Form

1. Go to **Multi-Step Forms** → **Add New**
2. Enter the form title and description
3. Use the form builder to add steps and fields
4. Click "Save Form"

### Form Builder Interface

- **Add Step**: Click "+ Add Step" to add multiple steps to your form
- **Add Field**: Click "+ Add Field" to add fields to each step
- **Edit Field**: Click on any field to edit its properties:
  - Field Label (displayed to users)
  - Field Name (used in data storage)
  - Field Type (text, email, textarea, etc.)
  - Placeholder text
  - Required checkbox

### Embedding Forms

1. After creating a form, copy the shortcode displayed in the "Embed Form" box
2. Paste the shortcode on any page or post: `[msfb_form id="1"]`

### Viewing Submissions

1. Go to **Multi-Step Forms** → **Submissions**
2. Select a form from the dropdown
3. View all submissions for that form
4. Click "View" to see detailed submission data
5. Click "Delete" to remove submissions

### Exporting Data

1. Go to **Multi-Step Forms** → **Submissions**
2. Select a form
3. Click "Export to CSV"
4. The CSV file will download with all submission data

## CSV Export Format

The exported CSV includes:
- Submission ID
- Submitted Date
- User IP Address
- All form fields (one column per field)

## Field Types

- **Text**: Single-line text input
- **Email**: Email validation input
- **Textarea**: Multi-line text input
- **Select**: Dropdown list (select one)
- **Radio**: Radio button group (select one)
- **Checkbox**: Checkbox group (select multiple)
- **Phone**: Phone number input
- **Number**: Numeric input
- **Date**: Date picker input

## Database

The plugin creates three tables:

1. **msfb_forms**: Stores form data
2. **msfb_form_fields**: Stores field definitions
3. **msfb_submissions**: Stores form submissions

## Styling

The plugin includes default responsive styling. You can customize the appearance by:

- Modifying CSS in `/assets/css/frontend.css` (frontend forms)
- Modifying CSS in `/assets/css/admin.css` (admin interface)

Or add custom CSS to your theme's stylesheet using these class names:
- `.msfb-form-wrapper`: Main form container
- `.msfb-form-container`: Form content area
- `.msfb-form-step`: Individual form step
- `.msfb-btn`: Form buttons

## Security

- All form inputs are sanitized and validated
- Form submissions use WordPress nonce verification
- User capabilities checked before any admin actions
- SQL queries use prepared statements to prevent injection

## Support

For issues or feature requests, please contact the plugin developer.

## License

GPL v2 or later

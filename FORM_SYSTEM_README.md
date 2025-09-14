# Vishwak Realty - Contact Form System

## Overview
This document describes the unified contact form system implemented for Vishwak Realty. All contact forms now use a centralized handler that stores data in the database and sends email notifications to `shrikaanthhyam@gmail.com`.

## 🚀 Quick Setup

### 1. Database Setup
Run the database setup script to create all necessary tables:
```
http://yourdomain.com/setup_database.php
```

### 2. Test Email Functionality
Test if emails can be sent from your server:
```
http://yourdomain.com/test_email.php
```

## 📁 Files Created/Modified

### New Files:
- `unified_form_handler.php` - Main form processing script
- `database_setup.sql` - SQL schema for all tables
- `setup_database.php` - Database setup script
- `test_email.php` - Email functionality test
- `FORM_SYSTEM_README.md` - This documentation

### Modified Files:
- `form-handler.php` - Updated to use unified system
- `submit_contact.php` - Updated to use unified system
- `Casa-Grand/process_form.php` - Updated to use unified system
- `prestige-india/process_form.php` - Updated to use unified system
- `contact.php` - Added form_type hidden field
- `Casa-Grand/index.php` - Added form_type hidden field
- `prestige-india/index.php` - Added form_type hidden field

## 🗄️ Database Tables

### 1. `contact_inquiries`
Main table for general contact form submissions
- Fields: id, name, email, phone, interested_in, budget, message, form_type, ip_address, user_agent, created_at, updated_at

### 2. `casa_grand_inquiries`
Specific table for Casa Grand project inquiries
- Fields: id, name, email, phone, bhk_type, ip_address, user_agent, created_at, updated_at

### 3. `prestige_india_inquiries`
Specific table for Prestige India project inquiries
- Fields: id, name, email, phone, interested_in, budget, message, ip_address, user_agent, created_at, updated_at

### 4. `projects_inquiries`
Table for general project inquiries
- Fields: id, name, email, phone, project_name, interested_in, budget, message, ip_address, user_agent, created_at, updated_at

### 5. `email_logs`
Logs all email sending attempts
- Fields: id, inquiry_id, inquiry_type, to_email, subject, status, error_message, sent_at, created_at

## 📧 Email Configuration

### Email Settings
- **Admin Email**: `shrikaanthhyam@gmail.com`
- **From Email**: `noreply@acrebigha.com` (configurable in unified_form_handler.php)
- **Email Format**: HTML formatted emails with all form details

### Email Content Includes:
- Form submission details
- Timestamp
- IP address
- User agent information
- Form type identification

## 🔧 Form Types

### 1. General Contact Form (`form_type: 'contact'`)
- **Action**: `form-handler.php`
- **Fields**: name, email, phone, interested_in, budget, message
- **Table**: `contact_inquiries`

### 2. Casa Grand Form (`form_type: 'casa_grand'`)
- **Action**: `Casa-Grand/process_form.php`
- **Fields**: name, email, phone, bhkType
- **Table**: `casa_grand_inquiries`

### 3. Prestige India Form (`form_type: 'prestige_india'`)
- **Action**: `prestige-india/process_form.php`
- **Fields**: name, email, phone, interested_in, budget, message
- **Table**: `prestige_india_inquiries`

### 4. Projects Form (`form_type: 'projects'`)
- **Action**: `unified_form_handler.php`
- **Fields**: name, email, phone, project_name, interested_in, budget, message
- **Table**: `projects_inquiries`

## 🛡️ Security Features

### Input Validation:
- HTML sanitization using `htmlspecialchars()`
- Email format validation
- Phone number format validation
- Required field validation

### Data Protection:
- IP address logging
- User agent logging
- SQL injection prevention with prepared statements
- XSS protection

### Error Handling:
- Comprehensive error logging
- Graceful error responses
- Email sending failure tracking

## 📊 Monitoring & Logging

### Email Logs
All email sending attempts are logged in the `email_logs` table with:
- Success/failure status
- Error messages (if any)
- Timestamps
- Inquiry details

### Error Logging
PHP errors are logged to the server error log for debugging.

## 🔄 Form Processing Flow

1. **Form Submission**: User submits form with `form_type` hidden field
2. **Validation**: Input validation and sanitization
3. **Database Storage**: Data stored in appropriate table
4. **Email Notification**: HTML email sent to admin
5. **Logging**: Email attempt logged
6. **Redirect**: User redirected to thank you page

## 🚨 Troubleshooting

### Common Issues:

#### 1. Database Connection Failed
- Check `config.php` database credentials
- Ensure database exists
- Verify user permissions

#### 2. Email Not Sending
- Run `test_email.php` to diagnose
- Check SMTP configuration
- Verify email server settings

#### 3. Forms Not Working
- Check form action URLs
- Verify `form_type` hidden fields
- Check PHP error logs

### Debug Steps:
1. Run `test_email.php` to test email functionality
2. Check browser developer tools for JavaScript errors
3. Check server error logs for PHP errors
4. Verify database tables exist using `setup_database.php`

## 📝 Customization

### Adding New Form Types:
1. Add new table to `database_setup.sql`
2. Add new case in `unified_form_handler.php`
3. Create form with appropriate `form_type` value
4. Update form action to point to unified handler

### Changing Email Recipients:
Edit the `$admin_email` variable in `unified_form_handler.php`

### Modifying Email Content:
Edit the email message templates in the switch statement of `unified_form_handler.php`

## ✅ Testing Checklist

- [ ] Database tables created successfully
- [ ] Email test passes
- [ ] Contact form submission works
- [ ] Casa Grand form submission works
- [ ] Prestige India form submission works
- [ ] Email notifications received
- [ ] Thank you page redirects work
- [ ] Error handling works for invalid inputs

## 📞 Support

For technical support or questions about this form system, please contact the development team.

---

**Last Updated**: January 2025
**Version**: 1.0
**Status**: Production Ready

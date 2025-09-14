# 🔍 Visitor Tracking System - Vishwak Realty

## Overview
A comprehensive visitor tracking system that monitors website visitors, records their information, and sends email alerts for new visitors. The system tracks detailed analytics including location, device information, page views, and user interactions.

## 🚀 Quick Setup

### 1. Database Setup
Run the setup script to create the necessary tables:
```
http://yourdomain.com/setup_visitor_tracking.php
```

### 2. Add Tracking to Pages
Add these two lines to each PHP page:

**At the top of PHP files (after `<?php`):**
```php
include_once 'include_visitor_tracking.php';
```

**Before `</body>` tag:**
```html
<script src="visitor_tracking.js"></script>
```

### 3. Access Dashboard
View visitor statistics at:
```
http://yourdomain.com/visitor_dashboard.php
```
**Default password:** `admin123` (change this!)

## 📁 Files Created

### Core Files:
- `visitor_tracker.php` - Main tracking system
- `visitor_tracking.js` - Client-side tracking
- `include_visitor_tracking.php` - Easy include file
- `setup_visitor_tracking.php` - Database setup
- `visitor_dashboard.php` - Admin dashboard

### Database Tables:
- `visitor_tracking` - Main visitor data
- `visitor_contacts` - Contact information

## 🗄️ Database Schema

### `visitor_tracking` Table
- `id` - Unique visitor ID
- `session_id` - Session identifier
- `ip_address` - Visitor's IP address
- `user_agent` - Browser information
- `referrer` - Where visitor came from
- `page_url` - Current page URL
- `page_title` - Page title
- `country` - Visitor's country
- `city` - Visitor's city
- `device_type` - Mobile/Desktop/Tablet
- `browser` - Browser name
- `os` - Operating system
- `is_new_visitor` - First time visitor flag
- `visit_count` - Number of visits
- `first_visit` - First visit timestamp
- `last_visit` - Last visit timestamp

### `visitor_contacts` Table
- `id` - Contact record ID
- `visitor_id` - Links to visitor_tracking
- `name` - Visitor's name
- `email` - Visitor's email
- `phone` - Visitor's phone
- `company` - Company name
- `interests` - Areas of interest
- `source` - How they found you

## 📧 Email Alerts

### What Triggers Alerts:
- ✅ New visitors (first time)
- ✅ Location detection
- ✅ Device information
- ✅ Page visited
- ✅ Referrer information

### Email Content Includes:
- 📍 Location (City, Country)
- 🌐 IP Address
- 📱 Device Type & OS
- 🌍 Browser Information
- 📄 Page Title & URL
- ⏰ Visit Time
- 🔙 Referrer (if available)

## 🔧 Features

### Automatic Tracking:
- ✅ Page views
- ✅ Visitor location (IP-based)
- ✅ Device detection
- ✅ Browser identification
- ✅ Session management
- ✅ Return visitor detection

### JavaScript Tracking:
- ✅ Click tracking
- ✅ Form submissions
- ✅ Scroll depth
- ✅ Time on page
- ✅ Page interactions
- ✅ Contact form tracking

### Analytics Dashboard:
- ✅ Total visitors
- ✅ New visitors today
- ✅ Top countries
- ✅ Device types
- ✅ Popular pages
- ✅ Recent visitors

## 🛡️ Privacy & Security

### Data Protection:
- ✅ IP address logging
- ✅ No personal data collection without consent
- ✅ Secure database storage
- ✅ Admin authentication
- ✅ Session management

### GDPR Compliance:
- ✅ Minimal data collection
- ✅ No cookies for tracking
- ✅ IP anonymization option
- ✅ Data retention policies

## 📊 Usage Examples

### Manual Event Tracking:
```javascript
// Track custom events
trackVisitorEvent('button_click', {
    button_name: 'contact_form',
    page: 'homepage'
});
```

### Contact Form Integration:
```php
// Track visitor contact information
$contact_data = [
    'name' => $_POST['name'],
    'email' => $_POST['email'],
    'phone' => $_POST['phone'],
    'source' => 'contact_form'
];

trackVisitorContact($pdo, $_SESSION['visitor_id'], $contact_data);
```

## 🔧 Configuration

### Email Settings:
```php
// In visitor_tracker.php
$admin_email = 'shrikaanthhyam@gmail.com';
$from_email = 'noreply@acrebigha.com';
```

### Dashboard Password:
```php
// In visitor_dashboard.php
$admin_password = 'admin123'; // Change this!
```

## 📈 Analytics Features

### Real-time Tracking:
- Live visitor monitoring
- Instant email alerts
- Session-based tracking
- Return visitor detection

### Historical Data:
- Visitor trends
- Popular pages
- Geographic distribution
- Device analytics
- Traffic sources

## 🚨 Troubleshooting

### Common Issues:

1. **No email alerts:**
   - Check PHP mail configuration
   - Verify email addresses
   - Check spam folder

2. **Database errors:**
   - Run setup_visitor_tracking.php
   - Check database connection
   - Verify table permissions

3. **JavaScript not working:**
   - Check file paths
   - Verify browser console
   - Test network requests

### Debug Mode:
```php
// Enable error reporting in visitor_tracker.php
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

## 📞 Support

For issues or questions:
- Check error logs
- Verify database setup
- Test email configuration
- Review file permissions

## 🔄 Updates

To update the system:
1. Backup your database
2. Update PHP files
3. Run any new setup scripts
4. Test functionality

---

**Note:** This system is designed for Vishwak Realty and sends alerts to `shrikaanthhyam@gmail.com`. Modify email settings as needed.

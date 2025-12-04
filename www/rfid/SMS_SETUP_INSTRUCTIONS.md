# SMS Notification Module Setup Guide
## Holy Family Academy RFID System

This guide will help you set up and use the SMS notification module for your RFID entrance monitoring system.

---

## 📋 Table of Contents
1. [Database Setup](#database-setup)
2. [Configuration](#configuration)
3. [Testing](#testing)
4. [Switching to Live API](#switching-to-live-api)
5. [Troubleshooting](#troubleshooting)

---

## 🗄️ Database Setup

### Step 1: Create the SMS Logs Table

Run the SQL script to create the `sms_logs` table:

```sql
-- Run this SQL in your MariaDB/MySQL database
SOURCE sms_logs_table_simple.sql;
```

Or manually execute:

```sql
CREATE TABLE IF NOT EXISTS `sms_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `student_id` VARCHAR(50) NOT NULL,
  `guardian_number` VARCHAR(15) NOT NULL,
  `message` TEXT NOT NULL,
  `status` VARCHAR(20) DEFAULT 'Pending',
  `sent_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_student_id` (`student_id`),
  INDEX `idx_sent_at` (`sent_at`),
  INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### Step 2: Verify Students Table

Ensure your `students` table has the `guardian_contact` field:
- Field: `guardian_contact` (VARCHAR)
- Format: 11 digits (e.g., "09123456789")

---

## ⚙️ Configuration

### Current Setup (Mock Mode)

The system is currently in **mock mode** for testing. No actual SMS will be sent, but all messages will be logged to the database.

The SMS helper library is located at:
- `application/libraries/Sms_helper.php`

### Message Templates

Entry Message:
```
Good day! Your child, {name}, has ENTERED Holy Family Academy at {time}. - HFA
```

Exit Message:
```
Good day! Your child, {name}, has EXITED Holy Family Academy at {time}. - HFA
```

These templates are automatically filled with student name and time when RFID is tapped.

---

## 🧪 Testing

### Step 1: Test RFID Entry

1. Navigate to your entry scanner page (usually `TopupLogs`)
2. Tap a student RFID card
3. Check the console/logs for simulated SMS output
4. Verify the SMS was logged to database

### Step 2: Test RFID Exit

1. Navigate to your exit scanner page (usually `ExitLogs`)
2. Tap a student RFID card
3. Verify SMS was logged to database

### Step 3: View SMS Logs

Access the SMS logs page:
- URL: `http://your-domain/rfid/SMSLogs` or `http://your-domain/rfid/sms_logs`
- Or directly: `http://your-domain/rfid/sms_logs.php`

The page will show:
- Total logs count
- Sent count
- Simulated count
- Failed count
- Detailed log table with color-coded status

### Step 4: Verify Database Logs

Check the `sms_logs` table in your database:
```sql
SELECT * FROM sms_logs ORDER BY sent_at DESC LIMIT 10;
```

---

## 🔄 Switching to Live Semaphore API

When your Semaphore API account is approved, follow these steps:

### Step 1: Get Your API Credentials

From Semaphore.ph, you'll receive:
- API Key
- Sender Name (e.g., "HFA")

### Step 2: Update SMS Helper Library

Edit `application/libraries/Sms_helper.php`:

1. **Change SMS Mode:**
   ```php
   // Line ~18: Change from 'mock' to 'semaphore'
   private $sms_mode = 'semaphore'; // Changed from 'mock'
   ```

2. **Add Your API Key:**
   ```php
   // Line ~21: Add your actual API key
   private $semaphore_api_key = 'YOUR_ACTUAL_API_KEY_HERE';
   ```

3. **Set Sender Name:**
   ```php
   // Line ~22: Set your sender name (max 11 characters)
   private $semaphore_sender_name = 'HFA'; // or your approved sender name
   ```

### Step 3: Test Live API

1. Tap a student RFID card
2. Check SMS logs page for status "Sent" (instead of "Simulated")
3. Verify guardian received the SMS

### Step 4: Monitor API Usage

- Check Semaphore dashboard for message counts
- Review SMS logs in your system for delivery status

---

## 📱 How It Works

### Entry Flow:
1. Student taps RFID at entrance
2. System detects RFID code
3. System looks up student in database
4. If student exists and has guardian contact:
   - Generates entry message
   - Calls `sendSMS()` function
   - Logs to `sms_logs` table
5. If no guardian contact:
   - Logs failed attempt to `sms_logs`

### Exit Flow:
1. Student taps RFID at exit
2. Same process as entry, but uses exit message template

### Error Handling:

The system handles:
- ❌ Missing guardian number → Logs as "Failed"
- ❌ Unregistered RFID → Logs as "Failed" with student_id "UNKNOWN"
- ❌ Network errors (in live mode) → Logs as "Failed" with error details

---

## 🔍 Troubleshooting

### Issue: SMS not being logged

**Check:**
1. Database connection is working
2. `sms_logs` table exists
3. Controller is loading SMS helper library
4. Check PHP error logs

**Solution:**
- Verify `sms_logs` table structure
- Check database connection in `application/config/database.php`
- Ensure SMS helper is loaded in controllers

### Issue: No SMS when RFID is tapped

**Check:**
1. Student has guardian_contact in database
2. Entry/exit logging is working (check `students_logged` table)
3. SMS helper is loaded in controller

**Solution:**
- Verify student record: `SELECT student_id, guardian_contact FROM students WHERE rfid_code = 'YOUR_RFID';`
- Check if student already logged today (entry SMS only sends once per day)

### Issue: Can't access SMS Logs page

**Check:**
1. Routes are configured correctly
2. Controller file exists: `application/controllers/SMSLogs.php`
3. View file exists: `application/views/smslogs/index.php`

**Solution:**
- Access via: `http://your-domain/rfid/SMSLogs`
- Or: `http://your-domain/rfid/index.php/SMSLogs`

---

## 📊 File Structure

```
application/
├── libraries/
│   └── Sms_helper.php          # SMS sending library (mock & live)
├── controllers/
│   ├── TopupLogs.php          # Entry RFID handler (updated)
│   ├── ExitLogs.php           # Exit RFID handler (updated)
│   └── SMSLogs.php            # SMS logs viewer controller
└── views/
    └── smslogs/
        └── index.php          # SMS logs display page

sms_logs_table_simple.sql       # Database table creation script
```

---

## 🎯 Key Features

✅ **Mock SMS Functionality** - Test without API credentials  
✅ **Database Logging** - All SMS attempts logged  
✅ **Entry/Exit Messages** - Different messages for entry vs exit  
✅ **Error Handling** - Handles missing numbers, unregistered RFID  
✅ **Easy API Switch** - Simple configuration to enable live API  
✅ **Admin Log Viewer** - Color-coded status display  
✅ **Automatic Triggering** - SMS sent automatically on RFID tap  

---

## 📞 Support

For issues or questions:
1. Check this guide first
2. Review PHP error logs
3. Check database for logged entries
4. Verify all files are in correct locations

---

## 🔐 Security Notes

- API keys should be stored securely (consider environment variables)
- SMS logs contain sensitive information (guardian numbers)
- Ensure proper access controls on SMS logs page
- Uncomment authentication check in `SMSLogs.php` if needed

---

**Last Updated:** 2024  
**System:** RFID Entrance Monitoring with SMS Notifications  
**School:** Holy Family Academy of Sta. Maria, Bulacan Inc.


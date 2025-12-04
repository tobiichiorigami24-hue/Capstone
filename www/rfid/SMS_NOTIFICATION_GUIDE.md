# 📱 SMS Notification System Guide

## Overview
The Holy Family Academy RFID system now includes comprehensive SMS notifications for parents/guardians. This system automatically sends SMS messages when students enter or leave the school, with configurable options for different notification types.

## 🚀 Features

### Automatic Notifications
- **Entry Notifications**: Sent when students arrive at school
- **Late Arrival Alerts**: Sent when students arrive after the configured threshold
- **Exit Notifications**: Sent when students leave (configurable)
- **Emergency Notifications**: For urgent situations
- **Custom Reminders**: Manual notifications for specific events

### Message Types
- ✅ **Entry**: "✅ [Student Name] has entered Holy Family Academy at [time] on [date]. Have a great day!"
- ⚠️ **Late**: "⚠️ [Student Name] arrived late at [time] on [date]. Please ensure punctuality."
- 🚪 **Exit**: "🚪 [Student Name] has left Holy Family Academy at [time] on [date]. Safe travels!"
- 🚨 **Emergency**: "🚨 EMERGENCY: [Student Name] - [message]. Please contact the school immediately."
- 📝 **Custom**: "📱 [Student Name]: [custom message]"

## 🛠️ Setup Instructions

### 1. Database Setup
Run the SQL file to create required tables:
```sql
-- Execute the contents of sms_logs_table.sql
```

### 2. SMS Provider Configuration

#### Option A: Twilio (Recommended)
1. Sign up at [Twilio.com](https://www.twilio.com)
2. Get your Account SID, Auth Token, and phone number
3. Update the SMS model configuration:
```php
'twilio' => [
    'account_sid' => 'YOUR_ACCOUNT_SID',
    'auth_token' => 'YOUR_AUTH_TOKEN',
    'from_number' => 'YOUR_TWILIO_PHONE_NUMBER'
]
```

#### Option B: Semaphore (Philippines)
1. Sign up at [Semaphore.co](https://semaphore.co)
2. Get your API key
3. Update the SMS model configuration:
```php
'semaphore' => [
    'api_key' => 'YOUR_API_KEY',
    'from_name' => 'Holy Family Academy'
]
```

#### Option C: Globe Labs (Philippines)
1. Register at [Globe Labs](https://developer.globelabs.com.ph)
2. Create an app and get credentials
3. Update the SMS model configuration (requires OAuth setup)

#### Option D: Local Development
For testing, use the 'local' provider which logs SMS to a file:
```php
'provider' => 'local'
```

### 3. System Configuration
1. Access the SMS Dashboard: `http://your-domain/SMS`
2. Go to Settings and configure:
   - SMS Provider
   - Enable/disable notifications
   - Set late arrival threshold
   - Configure notification types

## 📊 SMS Dashboard Features

### Main Dashboard
- **Statistics**: SMS sent today, this month, failed SMS
- **Quick Actions**: Test SMS, Send Manual, Bulk SMS, Settings
- **Recent Logs**: View recent SMS attempts
- **Features Overview**: System capabilities

### Test SMS
- Test SMS functionality with any phone number
- Verify provider configuration
- Check message formatting

### Manual SMS
- Send SMS to specific students
- Choose message type
- Send custom messages

### SMS Logs
- View all SMS attempts
- Filter by student
- Export logs to CSV
- Track success/failure rates

### Settings
- Configure SMS provider
- Enable/disable features
- Set thresholds
- Customize messages

### Bulk SMS
- Send to multiple students
- Filter by grade/section
- Choose message type
- Track results

## 🔧 Configuration Options

### SMS Settings Table
```sql
-- Key settings you can configure:
sms_provider          -- twilio, globe, semaphore, local
sms_enabled           -- 1=enabled, 0=disabled
entry_notifications   -- Send on student entry
exit_notifications    -- Send on student exit
late_notifications    -- Send for late arrivals
absent_notifications  -- Send for absences
late_threshold        -- Time threshold for late (HH:MM:SS)
school_name           -- School name in messages
```

### Message Templates
Messages are automatically generated based on:
- Student name
- Current time
- Message type
- Additional data (for custom messages)

## 📱 API Integration

### Send SMS via API
```bash
POST /SMS/api_send
Content-Type: application/x-www-form-urlencoded

student_id=123&message_type=entry&additional_data[message]=Custom message
```

### Response Format
```json
{
    "success": true,
    "message_id": "SM1234567890abcdef"
}
```

## 🎯 Usage Examples

### 1. Automatic Entry Notifications
When a student scans their RFID card:
1. System checks if SMS is enabled
2. Determines if student is late
3. Sends appropriate notification to parent
4. Logs the attempt

### 2. Manual Emergency Notification
```php
$this->load->model('SMS_model');
$result = $this->SMS_model->send_notification(
    $student_id, 
    'emergency', 
    ['message' => 'Student needs immediate attention']
);
```

### 3. Bulk Reminder
Send reminder to all Grade 7 students:
1. Go to Bulk SMS
2. Select Grade 7 filter
3. Choose "reminder" message type
4. Add custom message
5. Send

## 🔍 Troubleshooting

### Common Issues

#### SMS Not Sending
1. **Check Provider Configuration**: Verify API keys and credentials
2. **Check SMS Settings**: Ensure SMS is enabled in settings
3. **Check Phone Numbers**: Verify guardian contact numbers are valid
4. **Check Logs**: View SMS logs for error messages

#### Invalid Phone Numbers
- System automatically formats Philippine numbers
- Supports formats: 09123456789, 9123456789, +639123456789
- Adds +63 country code if missing

#### Provider-Specific Issues

**Twilio:**
- Verify Account SID and Auth Token
- Check if phone number is verified (trial accounts)
- Ensure sufficient credits

**Semaphore:**
- Verify API key
- Check sender name approval
- Monitor account balance

**Globe Labs:**
- Complete OAuth setup
- Verify app credentials
- Check short code approval

### Debug Mode
Enable debug logging in the SMS model:
```php
error_log("SMS Debug: " . json_encode($result));
```

## 📈 Monitoring & Analytics

### SMS Statistics
- Daily SMS count
- Monthly trends
- Success/failure rates
- Cost tracking (if provider supports)

### Performance Optimization
- Batch processing for bulk SMS
- Rate limiting to avoid provider limits
- Retry logic for failed attempts
- Queue system for high volume

## 🔒 Security Considerations

### Data Protection
- Phone numbers are encrypted in logs
- API keys stored securely
- Access control for SMS dashboard
- Audit trail for all SMS activities

### Rate Limiting
- Prevent SMS spam
- Respect provider limits
- Implement cooldown periods
- Monitor usage patterns

## 💰 Cost Management

### Provider Costs (Approximate)
- **Twilio**: ~$0.0075 per SMS
- **Semaphore**: ~₱0.50 per SMS
- **Globe Labs**: Varies by plan
- **Local**: Free (development only)

### Cost Optimization
- Enable/disable features as needed
- Use bulk SMS for efficiency
- Monitor usage patterns
- Set spending limits

## 🚀 Future Enhancements

### Planned Features
1. **Email Notifications**: Alternative to SMS
2. **Push Notifications**: Mobile app integration
3. **Message Templates**: Customizable templates
4. **Scheduling**: Scheduled notifications
5. **Analytics Dashboard**: Advanced reporting
6. **Multi-language Support**: Filipino/English messages

### Integration Possibilities
- **School Management System**: Sync with existing systems
- **Parent Portal**: Web-based notifications
- **Mobile App**: Real-time notifications
- **Emergency Systems**: Integration with emergency protocols

## 📞 Support

### Getting Help
1. Check the SMS logs for error messages
2. Test SMS functionality using the test page
3. Verify provider configuration
4. Review this documentation

### Contact Information
- Technical Support: [Your contact info]
- SMS Provider Support: Check provider documentation
- School IT: [School IT contact]

---

## 🎉 Quick Start Checklist

- [ ] Run database setup SQL
- [ ] Choose and configure SMS provider
- [ ] Update SMS model configuration
- [ ] Test SMS functionality
- [ ] Configure notification settings
- [ ] Add guardian contact numbers
- [ ] Test automatic notifications
- [ ] Train staff on SMS dashboard
- [ ] Monitor initial SMS activity
- [ ] Adjust settings as needed

**Congratulations! Your SMS notification system is now ready to keep parents informed about their children's school attendance.** 
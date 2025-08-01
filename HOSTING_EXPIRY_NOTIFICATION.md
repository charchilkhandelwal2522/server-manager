# Hosting Expiry Notification System

This document describes the hosting expiry notification system implemented in the ServerManager module.

## Overview

The hosting expiry notification system allows users to configure automatic notifications for hosting services that are about to expire. Users can specify when they want to receive notifications (e.g., 30 days before expiry, 2 weeks before expiry, etc.).

## Features

### 1. Notification Configuration
- **Checkbox**: Enable/disable expiry notifications for each hosting
- **Number Input**: Specify how many days/weeks/months before expiry to send notification
- **Dropdown**: Select time unit (days, weeks, months)

### 2. Automatic Notification System
- **Daily Cron Job**: Runs every day at 1:00 AM to check for hostings that need notifications
- **Smart Logic**: Only sends notifications on the exact configured date
- **Duplicate Prevention**: Prevents sending multiple notifications on the same day

### 3. Notification Channels
- **Email Notifications**: Sends detailed email notifications
- **Database Notifications**: Stores notifications in the database for in-app display

### 4. Notification Recipients

Notifications are sent to:
- **Admin users** - All users with admin role
- **Users with hosting view permission** - All users who have 'all' permission for viewing hosting
- **Assigned user** - The user assigned to the hosting (if any)
- **Creator** - The user who created the hosting (if different from assigned user)

The system ensures no duplicate notifications are sent to the same user.

## Database Schema

### New Fields Added to `server_hostings` Table

| Field | Type | Description |
|-------|------|-------------|
| `expiry_notification` | boolean | Whether to send expiry notifications |
| `notification_days_before` | integer | Number of days/weeks/months before expiry |
| `notification_time_unit` | enum | Time unit: 'days', 'weeks', 'months' |
| `last_notification_sent` | timestamp | When the last notification was sent |

## Usage

### 1. Creating/Editing Hosting

When creating or editing a hosting record:

1. Check the "Expiry Notification" checkbox
2. A new section will appear with notification settings
3. Enter the number of days/weeks/months before expiry
4. Select the time unit from the dropdown
5. Save the hosting record

### 2. Notification Logic

The system calculates the notification date as follows:
- **Days**: `renewal_date - notification_days_before days`
- **Weeks**: `renewal_date - (notification_days_before * 7) days`
- **Months**: `renewal_date - (notification_days_before * 30) days`

### 3. Notification Recipients

The system automatically identifies and notifies:
- All admin users in the company
- All users who have 'all' permission for viewing hosting records
- The user specifically assigned to the hosting (if any)
- The user who created the hosting record (if different from assigned user)

## Commands

### Manual Execution

To manually run the hosting expiry check:

```bash
php artisan servermanager:check-hosting-expiry
```

### Scheduled Execution

The command is automatically scheduled to run daily at 1:00 AM:

```php
$schedule->command('servermanager:check-hosting-expiry')->dailyAt('01:00');
```

## Files Modified/Created

### Database
- `Modules/ServerManager/Database/Migrations/2024_01_01_000008_add_expiry_notification_fields_to_server_hostings_table.php`

### Models
- `Modules/ServerManager/Entities/ServerHosting.php` - Added new fields and methods

### Views
- `Modules/ServerManager/Resources/views/hosting/ajax/create.blade.php` - Added notification settings UI
- `Modules/ServerManager/Resources/views/hosting/ajax/edit.blade.php` - Added notification settings UI

### Notifications
- `Modules/ServerManager/Notifications/HostingExpiringNotification.php` - Email and database notifications

### Jobs
- `Modules/ServerManager/Jobs/CheckExpiringHostingsJob.php` - Updated to use new notification logic and permission-based recipients

### Commands
- `Modules/ServerManager/Console/CheckHostingExpiryCommand.php` - Console command for manual execution

### Language Files
- `Modules/ServerManager/Resources/lang/en/app.php` - Added notification-related translations
- `resources/lang/eng/placeholders.php` - Added placeholder text

### Service Provider
- `Modules/ServerManager/Providers/ServerManagerServiceProvider.php` - Registered new command

### Scheduling
- `app/Console/Kernel.php` - Added daily cron job schedule

## Testing

Run the tests to verify functionality:

```bash
php artisan test Modules/ServerManager/Tests/Feature/HostingExpiryNotificationTest.php
```

## Example Notification Email

Subject: `Hosting Expiry Notification: example.com`

```
Hello John Doe,

This is to notify you that the hosting "example.com" for domain "example.com" will expire in 30 days on 15 Mar 2024. You have set up a notification to be sent 30 days before expiry.

Please take necessary action to renew the hosting before it expires.

View Hosting
```

## Configuration

The system is designed to be flexible and can be easily extended:

- Add new time units by modifying the enum in the migration
- Customize notification templates in the notification class
- Add new notification channels by modifying the `via()` method
- Adjust the cron schedule in `app/Console/Kernel.php`
- Modify notification recipients by updating the `getUsersToNotify()` method in the job

## Permission Requirements

To receive hosting expiry notifications, users must have one of the following:
- Admin role in the company
- 'All' permission for 'view_hosting' permission
- Be assigned to the specific hosting
- Be the creator of the hosting record 

# Email Service Setup Guide

## Quick Start

### 1. Start Email Service (Run Once)
```bash
./start-email-service.sh
```

### 2. Check Service Status
```bash
./email-service-status.sh
```

### 3. Stop Email Service (When Needed)
```bash
./stop-email-service.sh
```

## What This Does

- **Automatically processes email queue** in the background
- **No manual commands needed** when publishing templates
- **Emails send automatically** when you publish appraisal or goal templates
- **Runs continuously** until you stop it
- **CEO gets informational notifications** to stay updated on HR activities

## Usage Workflow

1. **Start the service once**: `./start-email-service.sh`
2. **Use your HR dashboard normally** - publish templates as usual
3. **Emails are sent automatically** - no additional steps needed!

## Troubleshooting

### If emails aren't sending:
1. Check service status: `./email-service-status.sh`
2. If not running, start it: `./start-email-service.sh`
3. Check logs: `tail -f storage/logs/queue-worker.log`

### If you see "FAIL" in logs:
- This is normal with Gmail rate limiting
- Failed jobs will retry automatically
- Most emails will eventually send successfully

## Adding to System Startup

To automatically start the email service when your server boots:

### Option 1: Add to your startup script
Add this line to your server startup script:
```bash
cd /Users/harrisonessuakwadwobraimah/mnotify-appraisal && ./start-email-service.sh
```

### Option 2: Add to crontab (alternative)
```bash
crontab -e
```
Add this line:
```
@reboot cd /Users/harrisonessuakwadwobraimah/mnotify-appraisal && ./start-email-service.sh
```

## Files Created

- `start-email-service.sh` - Start the background service
- `stop-email-service.sh` - Stop the background service  
- `email-service-status.sh` - Check if service is running
- `start-queue-worker.sh` - Manual queue worker (alternative)
- `storage/logs/queue-worker.log` - Service log file
- `storage/logs/queue-worker.pid` - Process ID file

## Summary

**Before**: Publish template → Run manual command → Emails send
**After**: Publish template → Emails send automatically ✅

The email service runs in the background and processes all queued emails automatically!
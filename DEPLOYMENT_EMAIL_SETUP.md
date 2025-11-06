# Email System Deployment Guide

## ✅ What Will Work After Deployment

The email notification system is fully coded and ready for production. When you deploy:

- ✅ **Email templates** - All email templates are ready
- ✅ **Notification logic** - Queue system is implemented
- ✅ **Database structure** - Email logs and queue tables exist
- ✅ **HR Dashboard** - Template publishing triggers emails

## 🔧 What You Need to Configure on Production Server

### 1. Email Configuration (.env file)

Update your production `.env` file with proper email settings:

```env
# For Gmail (current setup)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-production-email@gmail.com
MAIL_PASSWORD="your-app-password"
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-production-email@gmail.com
MAIL_FROM_NAME="Your Company Appraisal System"

# OR for other email providers
# MAIL_MAILER=smtp
# MAIL_HOST=your-smtp-server.com
# MAIL_PORT=587
# MAIL_USERNAME=your-email@company.com
# MAIL_PASSWORD="your-password"
```

### 2. Queue Configuration

Ensure your production `.env` has:
```env
QUEUE_CONNECTION=database
```

### 3. Start Queue Worker on Production

After deployment, run this on your production server:

```bash
# Navigate to your app directory
cd /path/to/your/deployed/app

# Start the email service
./start-email-service.sh
```

## 🚀 Production Deployment Options

### Option A: Manual Start (Simple)
After each deployment, manually run:
```bash
./start-email-service.sh
```

### Option B: Supervisor (Recommended for Production)

1. **Install Supervisor:**
```bash
# Ubuntu/Debian
sudo apt-get install supervisor

# CentOS/RHEL
sudo yum install supervisor
```

2. **Create Supervisor Config:**
```bash
sudo nano /etc/supervisor/conf.d/laravel-queue.conf
```

Add this content (update paths):
```ini
[program:laravel-queue]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/your/app/artisan queue:work --queue=emails --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/path/to/your/app/storage/logs/queue-worker.log
stopwaitsecs=3600
```

3. **Start Supervisor:**
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start laravel-queue:*
```

### Option C: Systemd Service (Alternative)

1. **Create Service File:**
```bash
sudo nano /etc/systemd/system/laravel-queue.service
```

2. **Add Content:**
```ini
[Unit]
Description=Laravel Queue Worker
After=network.target

[Service]
User=www-data
Group=www-data
Restart=always
ExecStart=/usr/bin/php /path/to/your/app/artisan queue:work --queue=emails --sleep=3 --tries=3
WorkingDirectory=/path/to/your/app

[Install]
WantedBy=multi-user.target
```

3. **Enable and Start:**
```bash
sudo systemctl enable laravel-queue
sudo systemctl start laravel-queue
```

## 🔍 Testing After Deployment

1. **Check Queue Worker Status:**
```bash
# If using our scripts
./email-service-status.sh

# If using Supervisor
sudo supervisorctl status

# If using Systemd
sudo systemctl status laravel-queue
```

2. **Test Email Sending:**
- Login to HR dashboard
- Create and publish a test template
- Check if employees receive emails
- Monitor logs: `tail -f storage/logs/laravel.log`

## 📧 Email Provider Recommendations

### For Production Use:

1. **Gmail Business (Google Workspace)** - Current setup
   - ✅ Easy to configure
   - ✅ Reliable delivery
   - ⚠️ Daily sending limits

2. **SendGrid** - Recommended for high volume
   ```env
   MAIL_MAILER=smtp
   MAIL_HOST=smtp.sendgrid.net
   MAIL_PORT=587
   MAIL_USERNAME=apikey
   MAIL_PASSWORD=your-sendgrid-api-key
   ```

3. **Mailgun** - Good alternative
   ```env
   MAIL_MAILER=smtp
   MAIL_HOST=smtp.mailgun.org
   MAIL_PORT=587
   MAIL_USERNAME=your-mailgun-username
   MAIL_PASSWORD=your-mailgun-password
   ```

4. **Amazon SES** - Cost-effective for large volumes
   ```env
   MAIL_MAILER=ses
   AWS_ACCESS_KEY_ID=your-access-key
   AWS_SECRET_ACCESS_KEY=your-secret-key
   AWS_DEFAULT_REGION=us-east-1
   ```

## 🛠️ Deployment Checklist

- [ ] Update `.env` with production email settings
- [ ] Run database migrations: `php artisan migrate`
- [ ] Set up queue worker (Supervisor/Systemd/Manual)
- [ ] Test email sending with a sample template
- [ ] Monitor logs for any errors
- [ ] Set up log rotation for queue worker logs

## 🚨 Troubleshooting Production Issues

### If emails aren't sending:
1. Check queue worker is running
2. Verify email credentials in `.env`
3. Check `storage/logs/laravel.log` for errors
4. Test SMTP connection manually

### If queue worker stops:
1. Restart with `./start-email-service.sh`
2. Check server resources (memory/disk space)
3. Review error logs

## Summary

**Yes, emails will work after deployment!** You just need to:
1. Configure production email settings
2. Start the queue worker on your production server
3. Optionally set up Supervisor for automatic restarts

The email system is production-ready and will work seamlessly once properly configured on your server.
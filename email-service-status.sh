#!/bin/bash

# Check Laravel Email Service Status

echo "Laravel Email Service Status"
echo "============================"

# Get the directory where this script is located
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$SCRIPT_DIR"

# Check if PID file exists
if [ -f "storage/logs/queue-worker.pid" ]; then
    PID=$(cat storage/logs/queue-worker.pid)
    
    # Check if process is running
    if ps -p $PID > /dev/null 2>&1; then
        echo "✅ Email service is RUNNING (PID: $PID)"
        
        # Show recent log entries
        if [ -f "storage/logs/queue-worker.log" ]; then
            echo ""
            echo "Recent activity (last 10 lines):"
            echo "--------------------------------"
            tail -n 10 storage/logs/queue-worker.log
        fi
    else
        echo "❌ Email service is NOT RUNNING (stale PID file found)"
        echo "Run ./start-email-service.sh to start the service"
    fi
else
    echo "❌ Email service is NOT RUNNING (no PID file found)"
    echo "Run ./start-email-service.sh to start the service"
fi

# Check queue status
echo ""
echo "Queue Status:"
echo "------------"
php artisan tinker --execute="
echo 'Jobs in emails queue: ' . DB::table('jobs')->where('queue', 'emails')->count() . PHP_EOL;
echo 'Failed jobs: ' . DB::table('failed_jobs')->count() . PHP_EOL;
"
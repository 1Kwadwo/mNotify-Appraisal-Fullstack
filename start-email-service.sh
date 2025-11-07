#!/bin/bash

# Laravel Email Service - Runs queue worker in background
# This script starts the queue worker as a background service

echo "Starting Laravel Email Service..."

# Get the directory where this script is located
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$SCRIPT_DIR"

# Check if Laravel is available
if [ ! -f "artisan" ]; then
    echo "Error: Laravel artisan command not found."
    exit 1
fi

# Create logs directory if it doesn't exist
mkdir -p storage/logs

# Function to start queue worker
start_queue_worker() {
    echo "Starting email queue worker in background..."
    
    # Start queue worker in background and redirect output to log file
    nohup php artisan queue:work \
        --queue=emails \
        --sleep=3 \
        --tries=3 \
        --max-time=3600 \
        --memory=512 \
        --timeout=60 \
        > storage/logs/queue-worker.log 2>&1 &
    
    # Get the process ID
    QUEUE_PID=$!
    echo $QUEUE_PID > storage/logs/queue-worker.pid
    
    echo "Email service started with PID: $QUEUE_PID"
    echo "Log file: storage/logs/queue-worker.log"
    echo "To stop the service, run: ./stop-email-service.sh"
}

# Check if queue worker is already running
if [ -f "storage/logs/queue-worker.pid" ]; then
    PID=$(cat storage/logs/queue-worker.pid)
    if ps -p $PID > /dev/null 2>&1; then
        echo "Email service is already running with PID: $PID"
        exit 0
    else
        echo "Removing stale PID file..."
        rm -f storage/logs/queue-worker.pid
    fi
fi

# Start the queue worker
start_queue_worker

echo "Email service is now running in the background."
echo "Emails will be processed automatically when templates are published."


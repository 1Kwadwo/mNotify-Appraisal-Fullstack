#!/bin/bash

# Stop Laravel Email Service

echo "Stopping Laravel Email Service..."

# Get the directory where this script is located
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$SCRIPT_DIR"

# Check if PID file exists
if [ ! -f "storage/logs/queue-worker.pid" ]; then
    echo "No email service PID file found. Service may not be running."
    exit 0
fi

# Read PID from file
PID=$(cat storage/logs/queue-worker.pid)

# Check if process is running
if ps -p $PID > /dev/null 2>&1; then
    echo "Stopping email service with PID: $PID"
    kill $PID
    
    # Wait a moment and check if it stopped
    sleep 2
    if ps -p $PID > /dev/null 2>&1; then
        echo "Process didn't stop gracefully, forcing termination..."
        kill -9 $PID
    fi
    
    echo "Email service stopped."
else
    echo "Process with PID $PID is not running."
fi

# Remove PID file
rm -f storage/logs/queue-worker.pid

echo "Email service cleanup complete."
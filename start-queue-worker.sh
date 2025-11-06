#!/bin/bash

# Laravel Queue Worker Startup Script
# This script starts the Laravel queue worker for email processing

echo "Starting Laravel Queue Worker for Email Processing..."

# Get the directory where this script is located
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"

# Change to the Laravel project directory
cd "$SCRIPT_DIR"

# Check if Laravel is available
if [ ! -f "artisan" ]; then
    echo "Error: Laravel artisan command not found. Make sure you're in the Laravel project directory."
    exit 1
fi

# Start the queue worker
echo "Starting queue worker for emails queue..."
echo "Press Ctrl+C to stop the queue worker"

# Run the queue worker with proper settings
php artisan queue:work \
    --queue=emails \
    --sleep=3 \
    --tries=3 \
    --max-time=3600 \
    --memory=512 \
    --timeout=60

echo "Queue worker stopped."
<div class="space-y-6">
    <!-- Bulk Resend Emails -->
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Bulk Email Actions</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Bulk Resend Configuration -->
            <div class="space-y-4">
                <div>
                    <label for="bulkResendType" class="block text-sm font-medium text-gray-700">Email Type to Resend</label>
                    <select wire:model="bulkResendType" id="bulkResendType" 
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        <option value="failed">Failed Emails Only</option>
                        <option value="pending">Pending Emails Only</option>
                        <option value="all">All Eligible Emails</option>
                    </select>
                </div>
                
                <div>
                    <label for="bulkResendDateRange" class="block text-sm font-medium text-gray-700">Date Range</label>
                    <select wire:model="bulkResendDateRange" id="bulkResendDateRange" 
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        <option value="1">Last 24 hours</option>
                        <option value="7">Last 7 days</option>
                        <option value="30">Last 30 days</option>
                        <option value="90">Last 90 days</option>
                        <option value="all">All time</option>
                    </select>
                </div>
                
                <button wire:click="bulkResendEmails" 
                        class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-orange-600 hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Bulk Resend Emails
                </button>
            </div>
            
            <!-- Bulk Actions Info -->
            <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="text-sm font-medium text-gray-900 mb-2">Bulk Action Information</h4>
                <div class="text-sm text-gray-600 space-y-2">
                    <p><strong>Failed Emails:</strong> Emails that failed to send and can be retried (retry count < 3)</p>
                    <p><strong>Pending Emails:</strong> Emails that are queued but not yet processed</p>
                    <p><strong>All Eligible:</strong> Both failed and pending emails that can be resent</p>
                </div>
                
                <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded">
                    <div class="flex">
                        <svg class="w-5 h-5 text-yellow-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <p class="text-sm text-yellow-800">Bulk actions will queue emails for background processing. Monitor the email logs to track progress.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Maintenance Actions -->
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Maintenance Actions</h3>
        
        <div class="space-y-4">
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                <div>
                    <h4 class="text-sm font-medium text-gray-900">Clear Old Email Logs</h4>
                    <p class="text-sm text-gray-600">Remove email logs older than 90 days to free up database space</p>
                </div>
                <button wire:click="clearOldLogs" 
                        onclick="return confirm('Are you sure you want to delete old email logs? This action cannot be undone.')"
                        class="inline-flex items-center px-3 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Clear Old Logs
                </button>
            </div>
        </div>
    </div>
</div>
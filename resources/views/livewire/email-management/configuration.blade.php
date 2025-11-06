<div class="space-y-6">
    <!-- Email Configuration Display -->
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Current Email Configuration</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">SMTP Host</label>
                <p class="mt-1 text-sm text-gray-900">{{ $emailConfig['host'] ?: 'Not configured' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">SMTP Port</label>
                <p class="mt-1 text-sm text-gray-900">{{ $emailConfig['port'] ?: 'Not configured' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Username</label>
                <p class="mt-1 text-sm text-gray-900">{{ $emailConfig['username'] ?: 'Not configured' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Encryption</label>
                <p class="mt-1 text-sm text-gray-900">{{ $emailConfig['encryption'] ?: 'None' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">From Address</label>
                <p class="mt-1 text-sm text-gray-900">{{ $emailConfig['from_address'] ?: 'Not configured' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">From Name</label>
                <p class="mt-1 text-sm text-gray-900">{{ $emailConfig['from_name'] ?: 'Not configured' }}</p>
            </div>
        </div>
    </div>

    <!-- Email Testing -->
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Test Email Configuration</h3>
        <div class="space-y-4">
            <div>
                <label for="testEmailAddress" class="block text-sm font-medium text-gray-700">Test Email Address</label>
                <input wire:model="testEmailAddress" type="email" id="testEmailAddress" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                       placeholder="Enter email address to test">
                @error('testEmailAddress') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            
            <div class="flex space-x-4">
                <button wire:click="testEmailConfiguration" 
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Send Test Email
                </button>
                
                <button wire:click="sendTestNotification" 
                        class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Send Test Notification
                </button>
            </div>
            
            @if($testEmailResult === 'success')
                <div class="text-green-600 text-sm">✓ Test email sent successfully</div>
            @elseif($testEmailResult === 'error')
                <div class="text-red-600 text-sm">✗ Test email failed</div>
            @endif
        </div>
    </div>

    <!-- Configuration Instructions -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
        <h3 class="text-lg font-medium text-blue-900 mb-2">Configuration Instructions</h3>
        <div class="text-sm text-blue-800 space-y-2">
            <p>To configure email settings, update your <code>.env</code> file with the following variables:</p>
            <pre class="bg-blue-100 p-3 rounded text-xs overflow-x-auto">
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host.com
MAIL_PORT=587
MAIL_USERNAME=your-email@domain.com
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@mnotify.com
MAIL_FROM_NAME="mNotify Appraisal System"</pre>
            <p class="mt-2">After updating the configuration, restart your application for changes to take effect.</p>
        </div>
    </div>
</div>
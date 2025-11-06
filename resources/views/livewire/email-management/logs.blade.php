<div class="space-y-6">
    <!-- Email Logs Header -->
    <div class="flex items-center justify-between">
        <h3 class="text-lg font-medium text-gray-900">Failed Email Logs</h3>
        
        @if(count($selectedEmailLogs) > 0)
            <div class="flex items-center space-x-2">
                <span class="text-sm text-gray-600">{{ count($selectedEmailLogs) }} selected</span>
                <button wire:click="resendSelectedEmails" 
                        class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-orange-600 hover:bg-orange-700">
                    Resend Selected
                </button>
            </div>
        @endif
    </div>

    <!-- Email Logs Table -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        @if($emailLogs && $emailLogs->count() > 0)
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left">
                            <input type="checkbox" wire:model.live="selectAll" 
                                   class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Recipient</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Failed At</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Error</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Retries</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($emailLogs as $log)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($log->canRetry())
                                    <input type="checkbox" wire:model.live="selectedEmailLogs" value="{{ $log->id }}" 
                                           class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $log->user->name ?? 'Unknown' }}</div>
                                <div class="text-sm text-gray-500">{{ $log->email_address }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ str_replace(['Notification', 'Appraisal'], ['', ''], $log->notification_type) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                    {{ $log->status === 'failed' ? 'bg-red-100 text-red-800' : 
                                       ($log->status === 'sent' ? 'bg-green-100 text-green-800' : 
                                        ($log->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800')) }}">
                                    {{ ucfirst($log->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $log->failed_at?->format('M j, Y H:i') ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500 max-w-xs">
                                <div class="truncate" title="{{ $log->error_message }}">
                                    {{ $log->error_message ?? '-' }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $log->retry_count }}/3
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                @if($log->canRetry())
                                    <button wire:click="retryFailedEmail({{ $log->id }})" 
                                            class="text-indigo-600 hover:text-indigo-900">
                                        Retry
                                    </button>
                                @endif
                                <button wire:click="deleteEmailLog({{ $log->id }})" 
                                        onclick="return confirm('Are you sure you want to delete this email log?')"
                                        class="text-red-600 hover:text-red-900">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
            <!-- Pagination -->
            <div class="px-6 py-3 border-t border-gray-200">
                {{ $emailLogs->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No failed emails</h3>
                <p class="mt-1 text-sm text-gray-500">All emails have been delivered successfully.</p>
            </div>
        @endif
    </div>
</div>
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Email Management</h2>
            <p class="text-sm text-gray-600">Monitor and manage email notifications</p>
        </div>
    </div>

    <!-- Section Navigation -->
    <div class="border-b border-gray-200">
        <nav class="-mb-px flex space-x-8">
            <button wire:click="switchSection('analytics')" 
                    class="py-2 px-1 border-b-2 font-medium text-sm
                    {{ $activeSection === 'analytics' ? 'border-orange-500 text-orange-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                Analytics
            </button>
            <button wire:click="switchSection('configuration')" 
                    class="py-2 px-1 border-b-2 font-medium text-sm
                    {{ $activeSection === 'configuration' ? 'border-orange-500 text-orange-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                Configuration
            </button>
            <button wire:click="switchSection('bulk_actions')" 
                    class="py-2 px-1 border-b-2 font-medium text-sm
                    {{ $activeSection === 'bulk_actions' ? 'border-orange-500 text-orange-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                Bulk Actions
            </button>
            <button wire:click="switchSection('logs')" 
                    class="py-2 px-1 border-b-2 font-medium text-sm
                    {{ $activeSection === 'logs' ? 'border-orange-500 text-orange-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                Email Logs
            </button>
        </nav>
    </div>

    <!-- Section Content -->
    @if($activeSection === 'analytics')
        <livewire:email-analytics />
    @elseif($activeSection === 'configuration')
        @include('livewire.email-management.configuration')
    @elseif($activeSection === 'bulk_actions')
        @include('livewire.email-management.bulk-actions')
    @elseif($activeSection === 'logs')
        @include('livewire.email-management.logs')
    @endif

    <!-- Flash Messages -->
    @if (session()->has('message'))
        <div class="rounded-md bg-green-50 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-800">{{ session('message') }}</p>
                </div>
            </div>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="rounded-md bg-red-50 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                </div>
            </div>
        </div>
    @endif
</div>
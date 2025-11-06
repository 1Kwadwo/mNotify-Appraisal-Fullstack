<div>
    <!-- HR Navigation Tabs -->
    <div class="mb-6">
        <nav class="flex space-x-8 overflow-x-auto">
            <button wire:click="switchTab('analytics')" 
                    class="py-2 px-1 border-b-2 font-medium text-sm whitespace-nowrap
                    {{ $activeTab === 'analytics' ? 'border-orange-500 text-orange-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v4"></path>
                    </svg>
                    Analytics & Insights
                </span>
            </button>
            <button wire:click="switchTab('bulk_actions')" 
                    class="py-2 px-1 border-b-2 font-medium text-sm whitespace-nowrap
                    {{ $activeTab === 'bulk_actions' ? 'border-orange-500 text-orange-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    Bulk Actions
                </span>
            </button>
            <button wire:click="switchTab('appraisals')" 
                    class="py-2 px-1 border-b-2 font-medium text-sm whitespace-nowrap
                    {{ $activeTab === 'appraisals' ? 'border-orange-500 text-orange-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                    </svg>
                    Appraisal Reviews
                </span>
            </button>
            <button wire:click="switchTab('employees')" 
                    class="py-2 px-1 border-b-2 font-medium text-sm whitespace-nowrap
                    {{ $activeTab === 'employees' ? 'border-orange-500 text-orange-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    Employee Management
                </span>
            </button>
            <button wire:click="switchTab('templates')" 
                    class="py-2 px-1 border-b-2 font-medium text-sm whitespace-nowrap
                    {{ $activeTab === 'templates' ? 'border-orange-500 text-orange-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Templates
                </span>
            </button>
            <button wire:click="switchTab('goals')" 
                    class="py-2 px-1 border-b-2 font-medium text-sm whitespace-nowrap
                    {{ $activeTab === 'goals' ? 'border-orange-500 text-orange-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                    </svg>
                    OKR Management
                </span>
            </button>
            <button wire:click="switchTab('emails')" 
                    class="py-2 px-1 border-b-2 font-medium text-sm whitespace-nowrap
                    {{ $activeTab === 'emails' ? 'border-orange-500 text-orange-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    Email Management
                </span>
            </button>
        </nav>
    </div>

    <!-- Tab Content -->
    @if($activeTab === 'analytics')
        <div>
            <livewire:h-r-analytics />
        </div>
    @elseif($activeTab === 'bulk_actions')
        <div>
            <livewire:h-r-bulk-actions />
        </div>
    @elseif($activeTab === 'appraisals')
        <div>
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Appraisal Reviews</h2>
            <livewire:appraisal-dashboard />
        </div>
    @elseif($activeTab === 'employees')
        <div>
            <livewire:h-r-user-manager />
        </div>
    @elseif($activeTab === 'templates')
        <div>
            <livewire:h-r-template-manager />
        </div>
    @elseif($activeTab === 'goals')
        <div>
            <livewire:h-r-goal-manager />
        </div>
    @elseif($activeTab === 'emails')
        <div>
            <livewire:email-management />
        </div>
    @endif
</div>
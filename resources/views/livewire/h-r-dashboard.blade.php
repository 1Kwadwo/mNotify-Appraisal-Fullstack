<div>
    <!-- HR Navigation Tabs -->
    <div class="mb-6">
        <nav class="flex space-x-8 overflow-x-auto">
            <button wire:click="switchTab('analytics')" 
                    class="py-2 px-1 border-b-2 font-medium text-sm whitespace-nowrap
                    {{ $activeTab === 'analytics' ? 'border-orange-500 text-orange-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                📊 Analytics & Insights
            </button>
            <button wire:click="switchTab('bulk_actions')" 
                    class="py-2 px-1 border-b-2 font-medium text-sm whitespace-nowrap
                    {{ $activeTab === 'bulk_actions' ? 'border-orange-500 text-orange-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                ⚡ Bulk Actions
            </button>
            <button wire:click="switchTab('appraisals')" 
                    class="py-2 px-1 border-b-2 font-medium text-sm whitespace-nowrap
                    {{ $activeTab === 'appraisals' ? 'border-orange-500 text-orange-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                📝 Appraisal Reviews
            </button>
            <button wire:click="switchTab('employees')" 
                    class="py-2 px-1 border-b-2 font-medium text-sm whitespace-nowrap
                    {{ $activeTab === 'employees' ? 'border-orange-500 text-orange-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                👥 Employee Management
            </button>
            <button wire:click="switchTab('templates')" 
                    class="py-2 px-1 border-b-2 font-medium text-sm whitespace-nowrap
                    {{ $activeTab === 'templates' ? 'border-orange-500 text-orange-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                📋 Templates
            </button>
            <button wire:click="switchTab('goals')" 
                    class="py-2 px-1 border-b-2 font-medium text-sm whitespace-nowrap
                    {{ $activeTab === 'goals' ? 'border-orange-500 text-orange-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                🎯 Goal Management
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
    @endif
</div>
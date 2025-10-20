<div class="max-w-5xl mx-auto py-6">
    <h2 class="text-2xl font-bold mb-4">Employee Self Evaluation - Part A: Key Performance Indicators</h2>

    @if (session()->has('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit.prevent="saveAppraisal" class="space-y-4">
        <div>
            <label class="block font-semibold mb-1">Appraisal Period</label>
            <input type="text" wire:model="period" class="w-full border rounded p-2">
            @error('period') <span class="text-red-600">{{ $message }}</span> @enderror
        </div>

        <div class="space-y-6">
            @foreach ($kpis as $index => $kpi)
                <div class="border rounded p-4 space-y-2">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold">Objective</label>
                            <input type="text" wire:model="kpis.{{ $index }}.objective" class="w-full border rounded p-2">
                            @error("kpis.$index.objective") <span class="text-red-600">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block font-semibold">Key Results</label>
                            <textarea wire:model="kpis.{{ $index }}.key_results" class="w-full border rounded p-2"></textarea>
                            @error("kpis.$index.key_results") <span class="text-red-600">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block font-semibold">Assessment of Performance</label>
                            <textarea wire:model="kpis.{{ $index }}.assessment_of_performance" class="w-full border rounded p-2"></textarea>
                        </div>

                        <div>
                            <label class="block font-semibold">Weight (%)</label>
                            <input type="number" wire:model="kpis.{{ $index }}.weight" class="w-full border rounded p-2">
                        </div>

                        <div>
                            <label class="block font-semibold">Rating</label>
                            <input type="number" wire:model="kpis.{{ $index }}.rating" class="w-full border rounded p-2">
                        </div>
                    </div>

                    <button type="button" wire:click="removeKpi({{ $index }})" class="text-red-600 hover:underline mt-2">Remove</button>
                </div>
            @endforeach
        </div>

        <button type="button" wire:click="addKpi" class="bg-gray-200 px-4 py-2 rounded hover:bg-gray-300">+ Add Another KPI</button>

        <div class="mt-6">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Save Appraisal</button>
        </div>
    </form>
</div>

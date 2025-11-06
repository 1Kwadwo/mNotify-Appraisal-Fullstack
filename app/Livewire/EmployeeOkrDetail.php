<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\EmployeeGoal;
use App\Models\GoalItem;
use App\Services\PerformanceDataService;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class EmployeeOkrDetail extends Component
{
    public $employeeId;
    public $quarter;
    public $employee;
    public $okrData = [];
    public $quarterGoals = [];
    public $goalItems = [];
    public $achievementStats = [];
    public $loading = false;
    public $error = null;

    public function mount($employeeId, $quarter)
    {
        // Verify HR access
        if (!Auth::user() || Auth::user()->role !== 'hr') {
            abort(403, 'Access denied. HR role required.');
        }

        $this->employeeId = $employeeId;
        $this->quarter = $quarter;
        
        $this->loadEmployee();
        $this->loadOkrData();
    }

    public function loadEmployee()
    {
        $this->employee = User::find($this->employeeId);
        
        if (!$this->employee) {
            $this->error = 'Employee not found.';
            return;
        }
    }

    public function loadOkrData()
    {
        if (!$this->employee) {
            return;
        }

        $this->loading = true;
        
        try {
            // Parse quarter (e.g., "2024-Q1")
            [$year, $quarterNum] = explode('-Q', $this->quarter);
            $quarterNum = (int) $quarterNum;
            
            // Calculate quarter date range
            $startMonth = ($quarterNum - 1) * 3 + 1;
            $endMonth = $quarterNum * 3;
            
            $startDate = Carbon::create($year, $startMonth, 1)->startOfMonth();
            $endDate = Carbon::create($year, $endMonth, 1)->endOfMonth();

            // Load employee goals for this quarter
            $this->quarterGoals = EmployeeGoal::where('user_id', $this->employeeId)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->with(['goalItems'])
                ->get();

            // Load all goal items for detailed analysis
            $goalIds = $this->quarterGoals->pluck('id');
            $this->goalItems = GoalItem::whereIn('employee_goal_id', $goalIds)
                ->orderBy('created_at')
                ->get()
                ->groupBy('employee_goal_id');

            // Calculate achievement statistics
            $this->calculateAchievementStats();
            
            // Load OKR performance data
            $this->okrData = PerformanceDataService::getEmployeeOkrDetails(
                $this->employeeId, 
                $this->quarter
            );

            $this->error = null;
        } catch (\Exception $e) {
            $this->error = 'Failed to load OKR data: ' . $e->getMessage();
            $this->resetData();
        } finally {
            $this->loading = false;
        }
    }

    private function calculateAchievementStats()
    {
        $totalGoals = $this->quarterGoals->count();
        $completedGoals = $this->quarterGoals->where('status', 'completed')->count();
        $inProgressGoals = $this->quarterGoals->where('status', 'in_progress')->count();
        $notStartedGoals = $this->quarterGoals->where('status', 'not_started')->count();

        // Calculate total goal items and their achievements
        $totalItems = 0;
        $achievedItems = 0;
        $totalAchievementPercentage = 0;

        foreach ($this->quarterGoals as $goal) {
            $items = $this->goalItems->get($goal->id, collect());
            $totalItems += $items->count();
            
            foreach ($items as $item) {
                if ($item->achievement_percentage) {
                    $totalAchievementPercentage += $item->achievement_percentage;
                }
                if ($item->achievement_percentage >= 100) {
                    $achievedItems++;
                }
            }
        }

        $this->achievementStats = [
            'total_goals' => $totalGoals,
            'completed_goals' => $completedGoals,
            'in_progress_goals' => $inProgressGoals,
            'not_started_goals' => $notStartedGoals,
            'completion_rate' => $totalGoals > 0 ? round(($completedGoals / $totalGoals) * 100, 1) : 0,
            'total_items' => $totalItems,
            'achieved_items' => $achievedItems,
            'item_achievement_rate' => $totalItems > 0 ? round(($achievedItems / $totalItems) * 100, 1) : 0,
            'average_achievement' => $totalItems > 0 ? round($totalAchievementPercentage / $totalItems, 1) : 0,
        ];
    }

    private function resetData()
    {
        $this->okrData = [];
        $this->quarterGoals = [];
        $this->goalItems = [];
        $this->achievementStats = [];
    }

    public function getStatusColor($status)
    {
        return match($status) {
            'completed' => 'text-green-600 bg-green-100',
            'in_progress' => 'text-yellow-600 bg-yellow-100',
            'not_started' => 'text-gray-600 bg-gray-100',
            default => 'text-gray-600 bg-gray-100'
        };
    }

    public function getAchievementColor($percentage)
    {
        if ($percentage >= 100) return 'text-green-600 bg-green-100';
        if ($percentage >= 75) return 'text-blue-600 bg-blue-100';
        if ($percentage >= 50) return 'text-yellow-600 bg-yellow-100';
        if ($percentage >= 25) return 'text-orange-600 bg-orange-100';
        return 'text-red-600 bg-red-100';
    }

    public function render()
    {
        return view('livewire.employee-okr-detail', [
            'hasData' => !empty($this->quarterGoals),
            'hasEmployee' => !is_null($this->employee),
        ]);
    }
}
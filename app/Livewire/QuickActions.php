<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Appraisal;
use App\Models\AppraisalTemplate;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class QuickActions extends Component
{
    public $upcomingDeadlines = [];
    public $draftAppraisals = [];
    public $recentActivity = [];

    public function mount()
    {
        $this->loadQuickActionData();
    }

    public function loadQuickActionData()
    {
        $user = Auth::user();

        // Get draft appraisals
        $this->draftAppraisals = Appraisal::where('user_id', $user->id)
            ->where('status', 'draft')
            ->with('template')
            ->get()
            ->toArray();

        // Get upcoming training deadlines
        $this->upcomingDeadlines = Appraisal::where('user_id', $user->id)
            ->with(['trainingNeeds' => function($query) {
                $query->where('deadline', '>=', Carbon::now())
                      ->where('deadline', '<=', Carbon::now()->addDays(30))
                      ->orderBy('deadline', 'asc');
            }])
            ->get()
            ->flatMap(function($appraisal) {
                return $appraisal->trainingNeeds->map(function($training) use ($appraisal) {
                    return [
                        'id' => $training->id,
                        'deadline' => $training->deadline,
                        'strategies' => $training->intervention_strategies,
                        'appraisal_period' => $appraisal->template->period ?? 'Unknown',
                        'days_remaining' => Carbon::parse($training->deadline)->diffInDays(Carbon::now())
                    ];
                });
            })
            ->toArray();

        // Get recent activity
        $this->recentActivity = Appraisal::where('user_id', $user->id)
            ->whereIn('status', ['submitted', 'manager_review', 'hr_review', 'ceo_review', 'completed'])
            ->with('template')
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function($appraisal) {
                return [
                    'id' => $appraisal->id,
                    'action' => $this->getActivityDescription($appraisal->status),
                    'period' => $appraisal->template->name,
                    'date' => $appraisal->updated_at->diffForHumans(),
                    'status' => $appraisal->status
                ];
            })
            ->toArray();
    }

    private function getActivityDescription($status)
    {
        return match($status) {
            'submitted' => 'Submitted for manager review',
            'manager_review' => 'Under HR review',
            'hr_review' => 'Under HR review',
            'ceo_review' => 'Under CEO review',
            'completed' => 'Approved by CEO',
            default => 'Status updated'
        };
    }

    public function render()
    {
        return view('livewire.quick-actions');
    }
}
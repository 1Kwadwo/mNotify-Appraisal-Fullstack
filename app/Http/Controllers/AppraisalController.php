<?php

namespace App\Http\Controllers;

use App\Models\Appraisal;
use App\Models\User;
use App\Models\AppraisalTemplate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AppraisalController extends Controller
{
    // Show appraisals filtered by role and status
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'employee') {
            $appraisals = Appraisal::where('user_id', $user->id)->get();
        } elseif ($user->role === 'manager') {
            $appraisals = Appraisal::where('manager_id', $user->id)
                                   ->where('status', 'submitted')
                                   ->get();
        } elseif ($user->role === 'hr') {
            $appraisals = Appraisal::where('status', 'hr_review')->get();
        }

        return view('appraisals.index', compact('appraisals'));
    }

    // Show form to create new appraisal
    public function create()
    {
        $user = Auth::user();
        
        // If user is HR, show the admin creation form
        if ($user->isHR()) {
            $templates = AppraisalTemplate::all();
            $employees = User::where('role', 'employee')->get();
            $managers = User::where('role', 'manager')->get();
            $hrs = User::where('role', 'hr')->get();

            return view('appraisals.create', compact('templates', 'employees', 'managers', 'hrs'));
        }
        
        // For employees/managers, check if they can create a new appraisal
        $activeTemplate = AppraisalTemplate::where('is_active', true)->first();
        if (!$activeTemplate) {
            return redirect()->route('dashboard')
                ->with('error', 'No active appraisal template available. Please contact HR.');
        }
        
        // Check if user already has an appraisal for this template
        $existingAppraisal = Appraisal::where('user_id', $user->id)
            ->where('template_id', $activeTemplate->id)
            ->first();
            
        if ($existingAppraisal) {
            return redirect()->route('appraisals.show', $existingAppraisal->id)
                ->with('info', 'You already have an appraisal for this period.');
        }
        
        // Create new appraisal for the user
        $appraisal = Appraisal::create([
            'user_id' => $user->id,
            'template_id' => $activeTemplate->id,
            'manager_id' => $user->manager_id,
            'status' => 'draft',
        ]);
        
        return redirect()->route('appraisals.show', $appraisal->id)
            ->with('success', 'New appraisal created successfully!');
    }

    // Store appraisal and assign to employees/managers
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'template_id' => 'required|exists:appraisal_templates,id',
            'manager_id' => 'required|exists:users,id',
            'hr_id' => 'required|exists:users,id',
            'status' => 'required|string',
            'comments' => 'nullable|string',
        ]);

        // Default total_score 0 for now
        $data['total_score'] = 0;

        $appraisal = Appraisal::create($data);

        return redirect()->route('appraisals.index')
                         ->with('success', 'Appraisal created successfully.');
    }

    // Show single appraisal (editable form)
    public function show($id)
    {
        $appraisal = Appraisal::with(['kpis', 'competencies', 'template', 'user'])->findOrFail($id);
        
        // Check if user can view this appraisal
        $user = Auth::user();
        if ($appraisal->user_id !== $user->id && 
            $appraisal->manager_id !== $user->id && 
            !$user->isHR() && !$user->isCEO()) {
            abort(403, 'Unauthorized access to this appraisal.');
        }
        
        return view('appraisals.show', compact('appraisal'));
    }

    // View single appraisal (read-only)
    public function view($id)
    {
        $appraisal = Appraisal::with(['kpis', 'competencies', 'trainingNeeds', 'managerialSkills', 'template', 'user', 'manager'])->findOrFail($id);
        
        // Check if user can view this appraisal
        $user = Auth::user();
        if ($appraisal->user_id !== $user->id && 
            $appraisal->manager_id !== $user->id && 
            !$user->isHR() && !$user->isCEO()) {
            abort(403, 'Unauthorized access to this appraisal.');
        }
        
        return view('appraisals.view', compact('appraisal'));
    }

    // Employee submits appraisal
    public function submitForReview($id)
    {
        $appraisal = Appraisal::findOrFail($id);

        if ($appraisal->status !== 'draft') {
            return redirect()->back()->with('error', 'Appraisal cannot be submitted.');
        }

        $appraisal->update(['status' => 'submitted']);

        return redirect()->back()->with('success', 'Appraisal submitted to manager.');
    }

    // Manager approves appraisal
    public function managerApprove($id)
    {
        $appraisal = Appraisal::findOrFail($id);

        if ($appraisal->status !== 'submitted') {
            return redirect()->back()->with('error', 'Appraisal not ready for manager approval.');
        }

        $appraisal->update(['status' => 'hr_review']);

        return redirect()->back()->with('success', 'Appraisal approved and sent to HR for review.');
    }

    // HR approves appraisal
    public function hrApprove($id)
    {
        $appraisal = Appraisal::findOrFail($id);

        if ($appraisal->status !== 'hr_review') {
            return redirect()->back()->with('error', 'Appraisal not ready for HR approval.');
        }

        $appraisal->update(['status' => 'completed']);

        return redirect()->back()->with('success', 'Appraisal finalized by HR.');
    }


}

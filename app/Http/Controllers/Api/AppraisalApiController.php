<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appraisal;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AppraisalApiController extends Controller
{
    /**
     * Get all appraisals for the authenticated user
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        if ($user->role === 'employee') {
            $appraisals = Appraisal::where('user_id', $user->id)
                ->with(['template', 'manager', 'hr'])
                ->get();
        } elseif ($user->role === 'manager') {
            $appraisals = Appraisal::where('manager_id', $user->id)
                ->where('status', 'submitted')
                ->with(['user', 'template'])
                ->get();
        } elseif ($user->role === 'hr') {
            $appraisals = Appraisal::where('status', 'hr_review')
                ->with(['user', 'manager', 'template'])
                ->get();
        } else {
            $appraisals = collect();
        }

        return response()->json([
            'success' => true,
            'data' => $appraisals,
            'user_role' => $user->role
        ]);
    }

    /**
     * Get a specific appraisal
     */
    public function show(Request $request, $id)
    {
        $user = $request->user();
        
        $appraisal = Appraisal::with([
            'kpis', 'competencies', 'trainingNeeds', 'managerialSkills',
            'template', 'user', 'manager', 'hr'
        ])->findOrFail($id);
        
        // Check authorization
        if ($appraisal->user_id !== $user->id && 
            $appraisal->manager_id !== $user->id && 
            !$user->isHR() && !$user->isCEO()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this appraisal'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $appraisal
        ]);
    }

    /**
     * Submit appraisal for review
     */
    public function submit(Request $request, $id)
    {
        $appraisal = Appraisal::findOrFail($id);
        
        if ($appraisal->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        if ($appraisal->status !== 'draft') {
            return response()->json([
                'success' => false,
                'message' => 'Appraisal cannot be submitted'
            ], 400);
        }

        $appraisal->update(['status' => 'submitted']);

        return response()->json([
            'success' => true,
            'message' => 'Appraisal submitted to manager',
            'data' => $appraisal
        ]);
    }

    /**
     * Manager approve appraisal
     */
    public function managerApprove(Request $request, $id)
    {
        $appraisal = Appraisal::findOrFail($id);
        
        if ($appraisal->manager_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        if ($appraisal->status !== 'submitted') {
            return response()->json([
                'success' => false,
                'message' => 'Appraisal not ready for manager approval'
            ], 400);
        }

        $validated = $request->validate([
            'manager_comments' => 'required|string|min:20',
            'manager_overall_rating' => 'required|integer|min:1|max:5',
            'development_recommendations' => 'nullable|string',
            'recommend_for_promotion' => 'boolean'
        ]);

        $appraisal->update([
            'manager_comments' => $validated['manager_comments'],
            'manager_overall_rating' => $validated['manager_overall_rating'],
            'development_recommendations' => $validated['development_recommendations'] ?? null,
            'recommend_for_promotion' => $validated['recommend_for_promotion'] ?? false,
            'status' => 'hr_review'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Appraisal approved and sent to HR',
            'data' => $appraisal
        ]);
    }

    /**
     * HR approve appraisal
     */
    public function hrApprove(Request $request, $id)
    {
        $user = $request->user();
        
        if (!$user->isHR()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized - HR access required'
            ], 403);
        }

        $appraisal = Appraisal::findOrFail($id);

        if ($appraisal->status !== 'hr_review') {
            return response()->json([
                'success' => false,
                'message' => 'Appraisal not ready for HR approval'
            ], 400);
        }

        $validated = $request->validate([
            'hr_comments' => 'required|string|min:20',
            'hr_overall_rating' => 'required|integer|min:1|max:5',
            'final_recommendation' => 'required|string',
            'salary_increase_percentage' => 'nullable|numeric|min:0|max:100',
            'training_budget_approved' => 'nullable|numeric|min:0'
        ]);

        $appraisal->update([
            'hr_comments' => $validated['hr_comments'],
            'hr_overall_rating' => $validated['hr_overall_rating'],
            'final_recommendation' => $validated['final_recommendation'],
            'salary_increase_percentage' => $validated['salary_increase_percentage'] ?? null,
            'training_budget_approved' => $validated['training_budget_approved'] ?? null,
            'status' => 'completed',
            'hr_id' => $user->id,
            'completed_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Appraisal completed and finalized by HR',
            'data' => $appraisal
        ]);
    }

    /**
     * Login and get API token
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'data' => [
                'user' => $user,
                'token' => $token
            ]
        ]);
    }

    /**
     * Logout and revoke token
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully'
        ]);
    }
}
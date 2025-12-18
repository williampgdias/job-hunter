<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobApplication;

class JobApplicationController extends Controller
{
    // Show the jobs roles
    public function index()
    {
        $applications = JobApplication::latest()->get();
        return view('job_hunter.index', ['applications' => $applications]);
    }

    // Save the new role
    public function store(REquest $request)
    {
        // Validating
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'job_description' => 'required|string',
        ]);

        // Save on Database
        $application = JobApplication::create([
            'title' => $validated['title'],
            'company_name' => $validated['company_name'],
            'job_description' => $validated['job_description'],
            'generated_letter' => 'Waiting for AI...',
        ]);

        // Return JSON
        return response()->json([
            'message' => 'Job saved successfully!',
            'application' => $application
        ], 201);
    }
}
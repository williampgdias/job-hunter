<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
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
            'generated_letter' => null,
        ]);

        // Return JSON
        return response()->json([
            'message' => 'Job saved successfully!',
            'application' => $application
        ], 201);
    }

    public function generate($id)
    {
        $application = JobApplication::findOrFail($id);

        $myResume = "I am a Fullstack Developer with 3 years of experience in PHP, Laravel, and TypeScript. I love building clean code and AI integrations.";

        $prompt = "You are a professional career coach. Write a compelling cover letter for me based on my resume and the job description below.\n\n" .
            "MY RESUME: " . $myResume . "\n\n" .
            "JOB DESCRIPTION: " . $application->job_description . "\n\n" .
            "Output ONLY the cover letter content, no conversational filler.";

        $apiKey = env('GEMINI_API_KEY');
        $response = Http::withHeaders(['Content-Type' => 'application/json'])
            ->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}", [
                "contents" => [
                    ["parts" => [["text" => $prompt]]]
                ]
            ]);

        if ($response->successful()) {
            $data = $response->json();
            $letter = $data['candidates'][0]['content']['parts'][0]['text'] ?? 'Error generating text.';

            $application->update([
                'generated_letter' => $letter
            ]);

            return response()->json(['message' => 'Letter generated!', 'letter' => $letter]);
        }

        return response()->json(['message' => 'AI Error'], 500);
    }
}
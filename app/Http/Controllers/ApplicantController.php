<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\Job;
use Illuminate\Http\Request;

class ApplicantController extends Controller
{
    // Show the application form
    public function create(Job $job)
    {
        return view('jobs.applicant', compact('job'));
    }

    // Process application
    public function store(Request $request, Job $job)
    {
        // prevent duplicate application
        $exists = Applicant::where('user_id', auth()->id())
            ->where('job_listing_id', $job->id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'You already applied for this job.');
        }

        $validated = $request->validate([
            'cover_letter' => 'required|min:10',
            'resume' => 'nullable|mimes:pdf,doc,docx|max:2048',
        ]);

        // upload resume if exists
        $resumePath = null;
        if ($request->hasFile('resume')) {
            $resumePath = $request->file('resume')->store('resumes', 'public');
        }

        Applicant::create([
            'user_id' => auth()->id(),
            'job_listing_id' => $job->id,
            'cover_letter' => $validated['cover_letter'],
            'resume' => $resumePath,
        ]);

        return redirect('/jobs/' . $job->id)->with('success', 'Application submitted successfully!');
    }
}

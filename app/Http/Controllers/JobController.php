<?php

namespace App\Http\Controllers;


use App\Models\Job;
use App\Http\Controllers\ApplicantController;
use App\Models\Employer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use App\Mail\JobPosted;
use Illuminate\Http\Request;



class JobController extends Controller
{
    public function index(Request $request)
    {
        // Get the search query from the request
        $search = $request->input('search');

        // Start a query builder
        $query = Job::with('employer');

        // If a search term exists, filter jobs
        if ($search) {
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
        }

        // Paginate the results
        $jobs = $query->latest()->simplePaginate(6);

        // Return the view with jobs and search term
        return view('jobs.index', [
            'jobs' => $jobs,
            'search' => $search
        ]);
    }
    public function create(){
      return view('jobs.create');
    }
    public function show(Job $job){
    return view('jobs.show',['job'=>$job]);
    }
    public function store(){request()->validate([
        'title'=> ['required','min:3'],
        'salary'=> ['required']
    ]);

   $job=Job::create([
    'title' => request('title'),
    'salary' => request('salary'),
    'employer_id' => auth()->user()->employer_id,
    'user_id' => auth()->id()
]);


Mail::to($job->employer->user)->queue(
         new JobPosted($job)
    );
    return redirect('/jobs');
    }
    public function edit(Job $job){
        Gate::authorize('edit-job',$job);
    return view('jobs.edit',['job'=>$job]);
    }
    public function update(Job $job){

        Gate::authorize('edit-job',$job);

        request()->validate([
        'title'=>['required','min:3'],
        'salary'=>['required']
    ]);

            Gate::authorize('edit-job',$job);


    //And persist
    $job->update([
    'title'=>request('title'),
    'salary'=>request('salary'),
   ]);

   //Redirect to the job page
    return redirect ('/jobs/'.$job->id);
    }
    public function destroy(Job $job){
        //Authorize the request(on hold)...
    //delete the job
    $job->delete();
    //persist
    //redirect
    return redirect('/jobs');
    }

    public function myJobs()
   {
    $jobs = auth()->user()->jobs ?? collect(); 
    return view('jobs.myJobs', [
        'heading' => 'My Jobs',
        'jobs' => $jobs,
    ]);
   }

public function home()
   {
    // Fetch the latest 6 jobs from database
    $jobs = Job::latest()->take(6)->get();

    return view('home', compact('jobs'));
}

}



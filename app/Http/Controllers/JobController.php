<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JOBSMODEL;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Providers\AuthServiceProvider;
use Illuminate\Support\Facades\Mail;
use App\Mail\JobPosted;

class JobController extends Controller
{
   public function index(){

     $jobs = JOBSMODEL::with('employer')->latest()->simplepaginate(3);
    return view('jobs.index', ['jobs' => $jobs]);
}


   public function create(){
     return view('jobs.create');
   }

   public function show(JOBSMODEL $job){
     if (!$job) {
        abort(404, 'Job not found');
    }

    return view('jobs.show', ['job' => $job]);
   }

   public function store(){
    
    request()->validate([
        'title' => ['required','min:3'],
        'Salary' => ['required']
    ]);



    $job = JOBSMODEL::create([
        'title' => request('title'),
        'Salary' => request('Salary'),
        'employer_id' => 1
    ]);

    Mail::to($job->employer->user)->queue(new JobPosted($job));

    return redirect('/jobs')->with('success', 'Job created successfully!');
   }

   public function edit(JOBSMODEL $job){

     if (!$job) {
        abort(404, 'Job not found');
    }

    return view('jobs.edit', ['job' => $job]);
    
   }

   public function update(JOBSMODEL $job){
      
        request()->validate([
        'title' => ['required','min:3'],
        'Salary' => ['required']
    ]);
  
   

    $job->update([
        'title' => request('title'),
        'Salary' => request('Salary'),


   
    ]);
     return redirect('/jobs/' . $job->id);

   }

   public function destroy(JOBSMODEL $job){
     $job->delete();
    return redirect('/jobs');

   }
}

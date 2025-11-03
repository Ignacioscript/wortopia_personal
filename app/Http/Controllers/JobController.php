<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class JobController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
//        $value = session()->get('test'); //just to reflect session
//        dd($value);

        $title = 'Available Jobs';
        $jobs = Job::all();

        return view('jobs.index', compact('title','jobs'));
    }

    public function create()
    {
//        if(!Auth::check()) {
//            return redirect()->route('login'); -> manual way good for small auth, big ones use middleware
//        }

        return view('jobs.create')->with('subtitle');
    }

    public function show(Job $job)
    {
        return view('jobs.show')->with('job', $job);
    }

    public function store(Request $request): RedirectResponse
    {
        $validateData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'salary' => 'required|integer',
            'tags' => 'nullable|string',
            'job_type' => 'required|string',
            'remote' => 'required|boolean',
            'requirements' => 'nullable|string',
            'benefits' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'zipcode' => 'nullable|string',
            'contact_email' => 'required|string',
            'contact_phone' => 'nullable|string',
            'company_name' => 'required|string',
            'company_description' => 'nullable|string',
            'company_logo' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048|',
            'company_website' => 'nullable|url'
        ]);

        //Hardcoded user ID
        $validateData['user_id'] = auth()->user()->id;

        //Check for image
        if($request->hasFile('company_logo')) {
            //store the file and get the path
            $path = $request->file('company_logo')->store('logos', 'public');

            //add path to valitadedData
            $validateData['company_logo'] = $path;
        }

        //Submit to database
      Job::create($validateData);
      return redirect()->route('jobs.index')->with('success', 'Job listing created successfully');
    }

    public function edit(Job $job): View
    {   $this->authorize('view', $job);
       return view('jobs.edit')->with('job', $job);
    }

    public function update(Request $request, Job $job)
    {
        $this->authorize('update', $job);

        $validateData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'salary' => 'required|integer',
            'tags' => 'nullable|string',
            'job_type' => 'required|string',
            'remote' => 'required|boolean',
            'requirements' => 'nullable|string',
            'benefits' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'zipcode' => 'nullable|string',
            'contact_email' => 'required|string',
            'contact_phone' => 'nullable|string',
            'company_name' => 'required|string',
            'company_description' => 'nullable|string',
            'company_logo' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048|',
            'company_website' => 'nullable|url'
        ]);

        //Check for image
        if($request->hasFile('company_logo')) {
            //Delete old logo
            Storage::delete('public/logos/' . basename($job->company_logo));

            //store the file and get the path
            $path = $request->file('company_logo')->store('logos', 'public');

            //add path to valitadedData
            $validateData['company_logo'] = $path;
        }

        //Submit to database
        $job->update($validateData);
        return redirect()->route('jobs.index')->with('success', 'Job listing updated successfully');
    }

    public function destroy(Job $job): RedirectResponse
    {
        $this->authorize('delete', $job);

        //if logo delete it
        if($job->company_logo) {
            Storage::delete('public/logos/' . basename($job->company_logo));
        }

        $job->delete();
        return redirect()->route('jobs.index')->with('success', 'Job listing deleted successfully');
    }
}

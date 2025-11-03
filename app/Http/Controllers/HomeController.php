<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
//        session()->put('test', '123'); Just to test how a session works
//        session()->forget('test');

        $jobs = Job::latest()->limit(3)->get();
        return view('pages.home')->with('jobs', $jobs);
    }
}

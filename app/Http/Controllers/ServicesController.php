<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfiles;
use App\Models\ProcessSteps;
use App\Models\Services;
use App\Models\Testimonials;

class ServicesController extends Controller
{
    public function index()
    {
        $company = CompanyProfiles::first(); 
        $steps = ProcessSteps::orderByRaw('order_number')->get();
        $services = Services::orderBy('id')->get();
        $testimonials = Testimonials::all();
        return view('services', compact('company','steps','services','testimonials'));
    }
}

 
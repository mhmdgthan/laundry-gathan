<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfiles;
use App\Models\AboutSections;
use App\Models\FunFacts;
use App\Models\ProcessSteps;
use App\Models\Testimonials;

class AboutController extends Controller
{
    public function index()
    {
        $company = CompanyProfiles::first(); 
        $about = AboutSections::first();
        $funfacts = FunFacts::all(); 
        $steps = ProcessSteps::orderByRaw('order_number')->get();
        $testimonials = Testimonials::all();
        return view('about', compact('company','about', 'funfacts','steps','testimonials'));
    }
}
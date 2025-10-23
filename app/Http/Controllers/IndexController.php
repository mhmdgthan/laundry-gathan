<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfiles;
use App\Models\HeroSections;
use App\Models\AboutSections;
use App\Models\FunFacts;
use App\Models\ProcessSteps;
use App\Models\Services;
use App\Models\Testimonials;

class IndexController extends Controller
{
    public function index()
    {
        $company = CompanyProfiles::first(); 
        $hero = HeroSections::first();
        $about = AboutSections::first(); 
        $funfacts = FunFacts::all(); 
        $steps = ProcessSteps::orderByRaw('order_number')->get();
        $services = Services::orderBy('id')->get();
        $testimonials = Testimonials::all();

        return view('index', compact('hero','company','about','funfacts','steps','services','testimonials'));
    }
}

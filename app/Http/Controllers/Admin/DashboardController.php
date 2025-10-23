<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HeroSections;
use App\Models\AboutSections;
use App\Models\Services;
use App\Models\ProcessSteps;
use App\Models\FunFacts;
use App\Models\Testimonials;
use App\Models\Blogs;
use App\Models\BlogCategories;
use App\Models\Contact;
use App\Models\CompanyProfiles;
use App\Models\Mens;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'heroCount' => HeroSections::count(),
            'aboutCount' => AboutSections::count(),
            'serviceCount' => Services::count(),
            'processCount' => ProcessSteps::count(),
            'funfactCount' => FunFacts::count(),
            'testimonialCount' => Testimonials::count(),
            'blogCount' => Blogs::count(),
            'categoryCount' => BlogCategories::count(),
            'contactCount' => Contact::count(),
            'companyCount' => CompanyProfiles::count(),
            'menCount' => Mens::count(),
        ];
        
        $unreadContactCount = Contact::whereDate('created_at', today())->count();
        $latestContacts = Contact::latest()
                                ->take(5)
                                ->get();

        $latestBlogs = Blogs::with('category')
                                    ->latest()
                                    ->take(5)
                                    ->get();

        $data['unreadContactCount'] = $unreadContactCount; 
        $data['latestContacts'] = $latestContacts;
        $data['latestBlogs'] = $latestBlogs;
        return view('Admin.dashboard', $data);
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Faq;
use App\Models\Lead;
use App\Models\Offer;
use App\Models\Slider;
use App\Models\Testimonial;
use App\Models\Video;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'stats' => [
                'sliders' => Slider::where('is_active', true)->count(),
                'cars' => Car::count(),
                'offers' => Offer::where('is_active', true)->count(),
                'videos' => Video::where('is_active', true)->count(),
                'testimonials' => Testimonial::where('is_active', true)->count(),
                'faqs' => Faq::where('is_active', true)->count(),
                'leads' => Lead::count(),
                'newLeads' => Lead::where('status', 'new')->count(),
                'crmSynced' => Lead::where('crm_status', 'synced')->count(),
                'spamLeads' => Lead::where('status', 'spam')->count(),
            ],
            'recentLeads' => Lead::latest()->limit(8)->get(),
        ]);
    }
}

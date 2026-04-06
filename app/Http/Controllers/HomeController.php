<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Portfolio;
use App\Models\Testimonial;
use App\Helpers\WhatsAppHelper;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $services     = Service::active()->with('packages')->get();
        $portfolios   = Portfolio::active()->featured()->with('service')->take(6)->get();
        $testimonials = Testimonial::active()->with('service')->take(6)->get();
        $waUrl        = WhatsAppHelper::quickUrl();

        $stats = [
            'clients'    => '150+',
            'corporate'  => '20+',
            'projects'   => '200+',
            'rating'     => '4.9',
        ];

        return view('home', compact(
            'services', 'portfolios', 'testimonials', 'waUrl', 'stats'
        ));
    }

    public function about(): View
    {
        $waUrl = WhatsAppHelper::quickUrl('Halo kak 👋 Saya ingin tahu lebih lanjut tentang Digital Creative Value.');
        return view('about', compact('waUrl'));
    }
}

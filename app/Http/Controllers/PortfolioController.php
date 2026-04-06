<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $services   = Service::active()->get();
        $portfolios = Portfolio::active()->with('service')->paginate(12);
        return view('portfolio.index', compact('services', 'portfolios'));
    }

    public function show(Portfolio $portfolio): View
    {
        $portfolio->load('service');
        $relatedPortfolios = Portfolio::active()
            ->where('service_id', $portfolio->service_id)
            ->where('id', '!=', $portfolio->id)
            ->take(3)
            ->get();

        return view('portfolio.show', compact('portfolio', 'relatedPortfolios'));
    }
}

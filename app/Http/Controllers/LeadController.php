<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Service;
use App\Models\Package;
use App\Helpers\WhatsAppHelper;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LeadController extends Controller
{
    public function create(): View
    {
        $services = Service::active()->with('packages')->get();
        return view('contact', compact('services'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'email'       => 'nullable|email|max:150',
            'phone'       => 'nullable|string|max:20',
            'university'  => 'nullable|string|max:150',
            'service_id'  => 'nullable|exists:services,id',
            'package_id'  => 'nullable|exists:packages,id',
            'budget'      => 'nullable|string|max:100',
            'description' => 'nullable|string|max:2000',
        ]);

        // Save lead to DB
        $lead = Lead::create(array_merge($validated, ['source' => 'contact_form']));

        // Build WhatsApp data
        $service = $lead->service?->name ?? 'Belum dipilih';
        $package = $lead->package?->name ?? 'Belum dipilih';

        $waUrl = WhatsAppHelper::buildUrl([
            'name'        => $lead->name,
            'service'     => $service,
            'package'     => $package,
            'budget'      => $lead->budget,
            'description' => $lead->description,
        ]);

        return redirect()->away($waUrl);
    }
}

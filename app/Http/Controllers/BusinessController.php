<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Invoice; // Needed for counting usage
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <--- THIS WAS MISSING
use Illuminate\Support\Facades\Storage;

class BusinessController extends Controller
{
    // Show Create Form
    public function create()
    {
        // If user already has a business, redirect to dashboard
        if (Auth::user()->business_id) {
            return redirect()->route('dashboard');
        }
        return view('business.create');
    }

    // Store New Business
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'currency' => 'required|string|max:3',
            'logo' => 'nullable|image|max:2048', // 2MB Max
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logos', 'public');
        }

        $business = Business::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'address' => $request->address,
            'phone' => $request->phone,
            'email' => Auth::user()->email,
            'currency' => $request->currency,
            'logo_path' => $logoPath,
            'tier' => 'free', // Default
            'template_style' => 'simple', // Default
        ]);

        // Link User to Business
        $user = Auth::user();
        $user->business_id = $business->id;
        $user->save();

        return redirect()->route('dashboard')->with('success', 'Business profile created!');
    }

    // Edit Settings
    public function edit()
    {
        $business = Auth::user()->business;

        // Usage Stats for the Settings Page
        $usage = Invoice::where('business_id', $business->id)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        return view('business.edit', compact('business', 'usage'));
    }

    // Update Settings
    public function update(Request $request)
    {
        $business = Auth::user()->business;

        // Validation
        $data = $request->validate([
            'name' => 'required',
            'address' => 'nullable',
            'phone' => 'nullable',
            'currency' => 'required|max:3',
            'logo' => 'nullable|image|max:2048',
            // Allow template change ONLY if not free
            'template_style' => $business->tier !== 'free' ? 'required|in:simple,modern,classic,premium' : 'nullable'
        ]);

        // Handle Logo Upload
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($business->logo_path && Storage::disk('public')->exists($business->logo_path)) {
                Storage::disk('public')->delete($business->logo_path);
            }
            $data['logo_path'] = $request->file('logo')->store('logos', 'public');
        }

        // Clean up data array (remove template_style if null)
        if (!isset($data['template_style'])) {
            unset($data['template_style']);
        }

        $business->update($data);

        return redirect()->back()->with('success', 'Settings updated.');
    }
}

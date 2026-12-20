<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Lead;
use App\Models\Appointment;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index()
    {
        $properties = Property::latest()->paginate(10);
        return view('properties.index', compact('properties'));
    }

    public function create()
    {
        return view('properties.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'location'    => 'required|string|max:150',
            'bhk'         => 'required|integer|min:1|max:10',
            'price'       => 'required|integer|min:100000',
            'status'      => 'required|in:available,sold,rented',
            'description' => 'nullable|string',
        ]);

        Property::create($validated);

        return redirect()->route('admin.properties.index')
            ->with('success', 'Property added successfully!');
    }

    public function destroy(Property $property)
    {
        $property->delete();
        return back()->with('success', 'Property deleted.');
    }
    public function leads()
{
    $leads = Lead::withCount('messages')->latest('last_interacted_at')->paginate(15);
    return view('properties.leads', compact('leads'));
}

public function appointments()
{
    $appointments = Appointment::with(['lead', 'property'])->latest()->paginate(15);
    return view('properties.appointments', compact('appointments'));
}
}

<?php

namespace App\Http\Controllers;
use App\Models\Property;
use App\Models\Lead;
use App\Services\PropertyAiService;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::where('status', 'available');

        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }
        if ($request->filled('bhk')) {
            $query->where('bhk', $request->bhk);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $properties = $query->latest()->paginate(6)->withQueryString();

        return view('frontend.home', compact('properties'));
    }

    public function inquire(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'phone'    => 'required|string|max:20',
            'location' => 'nullable|string|max:150',
            'budget'   => 'nullable|integer',
        ]);

        Lead::updateOrCreate(
            ['telegram_chat_id' => 'web_' . $validated['phone']],
            [
                'name'               => $validated['name'],
                'preferred_location' => $validated['location'] ?? 'Any',
                'budget'             => $validated['budget'] ?? null,
                'lead_score'         => 'warm',
                'last_interacted_at' => now(),
            ]
        );

        return back()->with('success', 'Thank you! Our AI Assistant & Property Advisor will reach out shortly.');
    }

    public function chat(Request $request, PropertyAiService $aiService)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:500',
        ]);

        // Identify browser visitor by unique Laravel session ID
        $sessionId = 'web_' . $request->session()->getId();

        $lead = Lead::firstOrCreate(
            ['telegram_chat_id' => $sessionId],
            ['name' => 'Website Visitor', 'lead_score' => 'cold']
        );

        $reply = $aiService->processMessage($lead, $validated['message']);

        return response()->json(['reply' => $reply]);
    }

}

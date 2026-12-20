<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Lead;
use App\Models\Message;
use App\Models\Property;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PropertyAiService
{
    public function processMessage(Lead $lead, string $userMessage): string
    {
        // 1. Save incoming user message
        Message::create([
            'lead_id'      => $lead->id,
            'sender'       => 'user',
            'message_text' => $userMessage,
        ]);

        $lead->update(['last_interacted_at' => now()]);

        // 2. Fetch live available properties & recent chat history for context
        $properties = Property::where('status', 'available')
            ->get(['id', 'title', 'location', 'bhk', 'price', 'description'])
            ->toJson();

        $recentChats = $lead->messages()
            ->latest()
            ->take(6)
            ->get()
            ->reverse()
            ->map(fn ($m) => strtoupper($m->sender) . ": " . $m->message_text)
            ->implode("\n");

        // 3. Build System Prompt instructing Gemini to return strict JSON
        $today = now()->format('Y-m-d');
        $systemPrompt = <<<PROMPT
You are SmartProp AI, a helpful, concise real estate assistant in India (Today's date: {$today}).
Use ONLY the following live property inventory to recommend homes:
{$properties}

Conversation History:
{$recentChats}

Analyze the user's latest message and respond ONLY with a valid JSON object matching this exact schema:
{
  "reply": "Friendly, concise response to the user (format prices in Cr or Lac, e.g., ₹1.15 Cr). Use plain text or basic bold.",
  "budget": null or integer in INR (e.g., 15000000 for 1.5 Cr),
  "preferred_location": null or string (e.g., "Dwarka"),
  "lead_score": "cold" | "warm" | "hot" ("hot" if asking to book a visit or sharing budget+location),
  "book_visit": {
    "should_book": true or false,
    "property_id": null or matching integer id from inventory,
    "visit_date": null or "YYYY-MM-DD HH:MM:SS" (default to 11:00:00 if time not specified)
  }
}
PROMPT;

        // 4. Call Google Gemini API
        $aiData = $this->callGemini($systemPrompt, $userMessage);

        // 5. Automatically update Lead CRM fields in MySQL
        $lead->update([
            'budget'             => $aiData['budget'] ?? $lead->budget,
            'preferred_location' => $aiData['preferred_location'] ?? $lead->preferred_location,
            'lead_score'         => $aiData['lead_score'] ?? $lead->lead_score,
        ]);

        // 6. Automatically book site visit if requested
        if (!empty($aiData['book_visit']['should_book']) && !empty($aiData['book_visit']['property_id'])) {
            $propertyExists = Property::find($aiData['book_visit']['property_id']);
            if ($propertyExists) {
                Appointment::create([
                    'lead_id'     => $lead->id,
                    'property_id' => $propertyExists->id,
                    'visit_date'  => $aiData['book_visit']['visit_date'] ?? now()->addDay()->setTime(11, 0),
                    'status'      => 'scheduled',
                ]);
            }
        }

        $replyText = $aiData['reply'] ?? "Thank you! Could you share your preferred location and budget?";

        // 7. Save bot reply to database
        Message::create([
            'lead_id'      => $lead->id,
            'sender'       => 'bot',
            'message_text' => $replyText,
        ]);

        return $replyText;
    }

    private function callGemini(string $systemPrompt, string $userMessage): array
    {
        $apiKey = config('services.gemini.key');
        $model  = config('services.gemini.model', 'gemini-3.5-flash-lite');

        $domain = 'generativelanguage' . '.googleapis.com';
        $url    = "https://{$domain}/v1beta/models/{$model}:generateContent?key={$apiKey}";


        $response = Http::timeout(15)->post($url, [
            'systemInstruction' => [
                'parts' => [['text' => $systemPrompt]]
            ],
            'contents' => [
                [
                    'role'  => 'user',
                    'parts' => [['text' => $userMessage]]
                ]
            ],
            'generationConfig' => [
                'responseMimeType' => 'application/json',
                'temperature'      => 0.3,
            ],
        ]);

        if ($response->failed()) {
            Log::error('Gemini API Error', $response->json() ?? ['status' => $response->status()]);
            return [
                'reply' => 'Sorry, our AI advisor is briefly busy. Please share your budget and sector, and an agent will assist you right away!'
            ];
        }

        $rawText = $response->json('candidates.0.content.parts.0.text', '{}');
        $decoded = json_decode($rawText, true);

        return is_array($decoded) ? $decoded : ['reply' => $rawText];
    }
}

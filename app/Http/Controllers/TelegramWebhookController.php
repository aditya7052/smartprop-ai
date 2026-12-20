<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Services\PropertyAiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramWebhookController extends Controller
{
    public function handle(Request $request, PropertyAiService $aiService)
    {
        $secretToken = $request->header('X-Telegram-Bot-Api-Secret-Token');
        if ($secretToken !== config('services.telegram.secret')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $update = $request->all();
        if (!isset($update['message']['text'])) {
            return response()->json(['status' => 'ignored']);
        }

        $chatId   = (string) $update['message']['chat']['id'];
        $userName = $update['message']['from']['first_name'] ?? 'Buyer';
        $text     = trim($update['message']['text']);

        $lead = Lead::firstOrCreate(
            ['telegram_chat_id' => $chatId],
            ['name' => $userName, 'lead_score' => 'cold']
        );

        // Let Gemini AI handle matching, lead scoring, and visit booking!
        $replyText = $aiService->processMessage($lead, $text);

        $this->sendTelegramMessage($chatId, $replyText);

        return response()->json(['status' => 'ok']);
    }

    private function sendTelegramMessage(string $chatId, string $text): void
    {
        $token = config('services.telegram.token');
        $url   = 'https://' . 'api.telegram.org/bot' . $token . '/sendMessage';

        $response = Http::post($url, [
            'chat_id' => $chatId,
            'text'    => $text,
        ]);

        if ($response->failed()) {
            Log::error('Telegram sendMessage failed', $response->json());
        }
    }
}

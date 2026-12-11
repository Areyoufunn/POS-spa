<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    protected $token;
    protected $chatId;

    public function __construct()
    {
        // Mengambil langsung dari env atau config dengan fallback
        $this->token = env('TELEGRAM_BOT_TOKEN', config('services.telegram.bot_token'));
        $this->chatId = env('TELEGRAM_CHAT_ID', config('services.telegram.chat_id'));
    }

    public function sendMessage($message)
    {
        if (!$this->token || !$this->chatId) {
            Log::warning('Telegram bot token atau chat ID kosong.');
            return false;
        }

        $url = "https://api.telegram.org/bot{$this->token}/sendMessage";

        try {
            $response = Http::post($url, [
                'chat_id' => $this->chatId,
                'text' => $message,
                'parse_mode' => 'Markdown',
            ]);

            // Cek apakah response dari Telegram sukses (ok => true)
            if ($response->successful()) {
                return true;
            }

            // Jika gagal, catat error dari Telegram ke log Laravel
            Log::error('Telegram API Error: ' . $response->body());
            return false;

        } catch (\Exception $e) {
            Log::error('Gagal mengirim pesan Telegram (Exception): ' . $e->getMessage());
            return false;
        }
    }
}
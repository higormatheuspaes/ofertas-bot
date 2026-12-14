<?php

namespace App\Services\Telegram;

use Illuminate\Support\Facades\Http;

class TelegramClient
{
    /** Texto em HTML do Telegram (<b>, <s>, <a>). Lança RequestException se o Telegram recusar. */
    public function sendMessage(string $html, ?string $chatId = null): array
    {
        return $this->call('sendMessage', [
            'chat_id' => $chatId ?? config('services.telegram.chat_id'),
            'text' => $html,
            'parse_mode' => 'HTML',
        ]);
    }

    /** Foto por URL pública; a legenda aceita no máximo 1024 caracteres. */
    public function sendPhoto(string $photoUrl, string $captionHtml, ?string $chatId = null): array
    {
        return $this->call('sendPhoto', [
            'chat_id' => $chatId ?? config('services.telegram.chat_id'),
            'photo' => $photoUrl,
            'caption' => $captionHtml,
            'parse_mode' => 'HTML',
        ]);
    }

    private function call(string $method, array $params): array
    {
        $token = config('services.telegram.token');

        return Http::asForm()
            ->timeout(15)
            ->retry(3, 1000, throw: false)
            ->post("https://api.telegram.org/bot{$token}/{$method}", $params)
            ->throw()
            ->json('result');
    }
}

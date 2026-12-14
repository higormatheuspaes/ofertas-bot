<?php

use App\Services\Telegram\TelegramClient;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Artisan;

Artisan::command('telegram:teste', function (TelegramClient $telegram) {
    if (! config('services.telegram.token')) {
        $this->error('Preencha TELEGRAM_BOT_TOKEN no .env');

        return 1;
    }

    try {
        $telegram->sendMessage('✅ <b>Ofertas Bot</b> conectado ao canal.');
        $this->info('Mensagem enviada para '.config('services.telegram.chat_id'));
    } catch (RequestException $e) {
        $this->error('Telegram recusou: '.$e->response->json('description', $e->getMessage()));

        return 1;
    }
})->purpose('Confere token e canal do Telegram enviando uma mensagem');

<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TelegramClientTest extends TestCase
{
    public function test_envia_para_o_canal_configurado(): void
    {
        config(['services.telegram.token' => 'TOKEN', 'services.telegram.chat_id' => '@canal']);
        Http::fake(['api.telegram.org/*' => Http::response(['ok' => true, 'result' => ['message_id' => 1]])]);

        $this->artisan('telegram:teste')->assertSuccessful();

        Http::assertSent(fn ($r) => $r->url() === 'https://api.telegram.org/botTOKEN/sendMessage'
            && $r['chat_id'] === '@canal'
            && $r['parse_mode'] === 'HTML');
    }

    public function test_mostra_o_erro_do_telegram(): void
    {
        config(['services.telegram.token' => 'TOKEN', 'services.telegram.chat_id' => '@canal']);
        Http::fake(['api.telegram.org/*' => Http::response(['ok' => false, 'description' => 'Bad Request: chat not found'], 400)]);

        $this->artisan('telegram:teste')
            ->expectsOutputToContain('chat not found')
            ->assertFailed();
    }
}

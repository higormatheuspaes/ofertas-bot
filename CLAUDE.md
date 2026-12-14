# Ofertas Bot

Busca ofertas de hardware/periféricos no Mercado Livre, gera o link de afiliado do dono e posta no canal do Telegram @ofertashmp. 100% automático (sem aprovação manual).

## Regras
- Nunca colocar `Co-Authored-By` nem qualquer menção ao Claude em commits ou PRs.
- Push vai para a conta pessoal: remote `git@github.com-pessoal:higormatheuspaes/ofertas-bot.git`.
- Segredos (tokens, client secret) só no `.env`, nunca no chat nem no git.

## Onde paramos (atualize ao fim de cada sessão)
Feito:
- [x] Projeto Laravel 13 + SQLite
- [x] `App\Services\Telegram\TelegramClient` (`sendMessage`, `sendPhoto` com HTML) + comando `php artisan telegram:teste` (routes/console.php) + testes
- [x] Bot @ofertas_hmp_bot é admin do canal @ofertashmp (ID `-1005690171331`); envio de texto e foto testado

Pendente (do dono):
- [ ] Revogar o token antigo no @BotFather (vazou no chat) e pôr o novo em `TELEGRAM_BOT_TOKEN`
- [ ] Criar app em developers.mercadolivre.com.br e preencher `ML_CLIENT_ID` / `ML_CLIENT_SECRET` no `.env`
- [ ] Gerar um link de afiliado de exemplo no painel de afiliados do ML

Próximas etapas:
1. Cliente do ML. `/sites/MLB/search` responde 403 para apps comuns desde ~abr/2025. Testar `/products/search` com token `client_credentials` e ver se devolve preço original/desconto. Se não devolver, decidir outra fonte com o dono.
2. ML não tem API de link de afiliado: montar o link a partir do formato do link de exemplo.
3. Filtro (desconto mínimo, faixa de preço, categorias de informática) + tabela de ofertas postadas para não repetir.
4. Post com foto: preço antigo riscado, preço novo, % e link.
5. Agendar no scheduler (ex.: a cada 30 min, limite de posts por hora).

<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>

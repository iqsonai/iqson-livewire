# IQ Son for Laravel Livewire

A ready chat component for [Laravel Livewire](https://livewire.laravel.com) that talks to the [IQ Son API](https://iqson.ai/developer). Put one tag in a Blade page and your visitors can chat with an AI model, with the answer appearing word by word.

- One tag: `<livewire:iqson-chat />`
- Streaming answers
- Your API key stays on the server
- Per-visitor rate limit, so one visitor cannot spend your whole balance
- Light and dark look, right-to-left languages, no CSS framework needed
- English and Persian texts, easy to translate

Works with Livewire 3 and 4, Laravel 11 to 13, PHP 8.2 or newer.

## Install

```sh
composer require iqson/livewire
```

Create an API key at <https://iqson.ai/developer> and add it to `.env`:

```dotenv
IQSON_API_KEY=iq-...
```

## Use

```blade
<livewire:iqson-chat />
```

With your own instructions and texts:

```blade
<livewire:iqson-chat
    system="You answer questions about our shop. Be short and friendly."
    model="iq-son-nova"
    title="Shop help"
    greeting="Hi! Ask me anything about your order."
    placeholder="Type your question…"
    theme="auto"
/>
```

| Attribute | What it does |
| --- | --- |
| `system` | Instructions for the assistant. Default: `iqson.chat.system` from the config |
| `model` | Model to use. Default: `IQSON_MODEL`, else the first model of your key |
| `title` | Heading of the chat |
| `greeting` | First message shown before the visitor writes |
| `placeholder` | Hint in the message box |
| `theme` | `light` (default), `dark` or `auto` (follows the visitor's device) |

These attributes are set in your page only. A visitor cannot change them from the browser.

## Settings

Publish the config file to change the defaults:

```sh
php artisan vendor:publish --tag=iqson-config
```

```php
// config/iqson.php
'chat' => [
    'system' => env('IQSON_CHAT_SYSTEM'),
    'max_messages' => 30,   // latest messages sent with each question
    'max_chars' => 4000,    // longest message
    'rate_limit' => 20,     // answers per minute for one visitor, 0 = no limit
    'options' => [],        // e.g. ['temperature' => 0.3, 'max_tokens' => 800]
],
```

The rate limit counts per signed-in user, else per IP address.

## Look

The component brings its own small stylesheet. Change the colours with CSS variables:

```css
.iqson-chat {
    --iqson-accent: #7c3aed;
    --iqson-radius: 8px;
    height: 640px;
}
```

To change the markup, publish the view:

```sh
php artisan vendor:publish --tag=iqson-views
```

Texts are in `resources/lang`. Publish them with `--tag=iqson-lang` to edit or add a language.

## Events

After each answer the component dispatches `iqson-answered` with the answer text:

```blade
<div x-on:iqson-answered.window="console.log($event.detail.text)"></div>
```

## Your own component

Extend the class to keep chats, add checks, or change what is sent:

```php
use IQSon\Livewire\Chat;

class SupportChat extends Chat
{
    public function mount(): void
    {
        $this->system = 'The customer is ' . auth()->user()->name . '.';
    }

    protected function options(): array
    {
        return ['temperature' => 0.2] + parent::options();
    }
}
```

## The client

The package also gives you the [IQ Son PHP client](https://github.com/iqsonai/iqson-php), set up with your key:

```php
use IQSon\Livewire\Facades\IQSon;

$answer = IQSon::ask('Why is the sky blue?');
echo $answer->text;

// or by injection
public function show(\IQSon\Client $iqson) { ... }
```

## Streaming on your server

Answers are streamed. If the whole answer shows at once instead of piece by piece, your web server is buffering the response. For nginx, turn buffering off for the Livewire address:

```nginx
location /livewire {
    proxy_buffering off;
    fastcgi_buffering off;
    # ...your usual PHP settings
}
```

## Tests

```sh
composer install
composer test
```

## Related

- PHP client: [`iqson/iqson`](https://github.com/iqsonai/iqson-php)
- Python: [`pip install iqson`](https://pypi.org/project/iqson/)
- API docs: <https://iqson.ai/developer>

MIT License.

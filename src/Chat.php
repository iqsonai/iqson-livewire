<?php

declare(strict_types=1);

namespace IQSon\Livewire;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\RateLimiter;
use IQSon\Client;
use IQSon\IQSonException;
use IQSon\RateLimitException;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * A chat with an IQ Son model.
 *
 *     <livewire:iqson-chat />
 *     <livewire:iqson-chat system="You answer questions about our shop." model="iq-son-nova" />
 */
class Chat extends Component
{
    /** @var array<int,array{role:string,content:string}> */
    public array $messages = [];

    public string $prompt = '';

    public bool $waiting = false;

    public ?string $error = null;

    // Set in the page only. A visitor cannot change these from the browser.
    #[Locked]
    public ?string $model = null;

    #[Locked]
    public ?string $system = null;

    #[Locked]
    public ?string $title = null;

    #[Locked]
    public ?string $placeholder = null;

    #[Locked]
    public ?string $greeting = null;

    /** light, dark or auto (follows the visitor's device). */
    #[Locked]
    public string $theme = 'light';

    public function send(): void
    {
        $text = trim($this->prompt);
        if ($text === '' || $this->waiting) {
            return;
        }
        $this->messages = $this->history();
        $this->messages[] = ['role' => 'user', 'content' => mb_substr($text, 0, $this->maxChars())];
        $this->prompt = '';
        $this->begin();
    }

    /** Ask again after an error. */
    public function retry(): void
    {
        $history = $this->history();
        if ($this->waiting || $history === [] || end($history)['role'] !== 'user') {
            return;
        }
        $this->messages = $history;
        $this->begin();
    }

    /** Gets the answer, sending each piece to the page as it arrives. Called by the page after send(). */
    public function answer(): void
    {
        $history = $this->history();
        if (! $this->waiting || $history === [] || end($history)['role'] !== 'user') {
            $this->waiting = false;

            return;
        }
        $this->messages = $history;
        $this->error = null;
        $text = '';
        try {
            $this->checkRateLimit();
            @set_time_limit((int) config('iqson.timeout', 180) + 30);
            foreach (app(Client::class)->chatStream($this->outgoing($history), $this->options()) as $piece) {
                $text .= $piece;
                // The page inserts streamed content as HTML, so it is escaped here.
                $this->stream(to: $this->streamName(), content: e($piece));
            }
        } catch (RateLimitException $e) {
            $this->error = __('iqson::chat.busy');
        } catch (IQSonException $e) {
            report($e);
            $this->error = __('iqson::chat.unavailable');
        } finally {
            $this->waiting = false;
        }
        if ($text !== '') {
            $this->messages[] = ['role' => 'assistant', 'content' => $text];
            $this->dispatch('iqson-answered', text: $text);
        } elseif ($this->error === null) {
            $this->error = __('iqson::chat.unavailable');
        }
    }

    public function clear(): void
    {
        if ($this->waiting) {
            return;
        }
        $this->messages = [];
        $this->error = null;
    }

    public function render(): View
    {
        return view('iqson::chat', [
            'items' => $this->history(),
            'streamName' => $this->streamName(),
        ]);
    }

    protected function begin(): void
    {
        $this->error = null;
        $this->waiting = true;
        // A second request, so the question shows before the answer starts to arrive.
        $this->js('$wire.answer()');
    }

    protected function streamName(): string
    {
        return 'iqson-answer-' . $this->getId();
    }

    /**
     * The conversation, cleaned: the browser can change $messages, so only
     * plain user and assistant texts are kept.
     *
     * @return array<int,array{role:string,content:string}>
     */
    protected function history(): array
    {
        $kept = [];
        foreach ($this->messages as $message) {
            if (! is_array($message)) {
                continue;
            }
            $role = $message['role'] ?? null;
            $content = $message['content'] ?? null;
            if (! in_array($role, ['user', 'assistant'], true) || ! is_string($content) || trim($content) === '') {
                continue;
            }
            $kept[] = ['role' => $role, 'content' => mb_substr($content, 0, $this->maxChars())];
        }

        return $kept;
    }

    /**
     * @param array<int,array{role:string,content:string}> $history
     * @return array<int,array{role:string,content:string}>
     */
    protected function outgoing(array $history): array
    {
        $messages = array_slice($history, -max(1, (int) config('iqson.chat.max_messages', 30)));
        $system = trim((string) ($this->system ?? config('iqson.chat.system') ?? ''));
        if ($system !== '') {
            array_unshift($messages, ['role' => 'system', 'content' => $system]);
        }

        return $messages;
    }

    /** @return array<string,mixed> */
    protected function options(): array
    {
        $options = (array) config('iqson.chat.options', []);
        if ($this->model !== null && $this->model !== '') {
            $options['model'] = $this->model;
        }

        return $options;
    }

    protected function maxChars(): int
    {
        return max(1, (int) config('iqson.chat.max_chars', 4000));
    }

    protected function checkRateLimit(): void
    {
        $limit = (int) config('iqson.chat.rate_limit', 20);
        if ($limit <= 0) {
            return;
        }
        $key = 'iqson-chat:' . (auth()->id() ?? request()->ip() ?? 'guest');
        if (RateLimiter::tooManyAttempts($key, $limit)) {
            throw new RateLimitException('Too many messages.', 429);
        }
        RateLimiter::hit($key, 60);
    }
}

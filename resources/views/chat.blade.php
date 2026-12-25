<div
    class="iqson-chat"
    data-theme="{{ $theme }}"
    x-data="{
        down() { this.$refs.log.scrollTop = this.$refs.log.scrollHeight },
        grow(el) { el.style.height = 'auto'; el.style.height = Math.min(el.scrollHeight, 160) + 'px' },
    }"
    x-init="down(); new MutationObserver(() => down()).observe($refs.log, { childList: true, subtree: true, characterData: true })"
>
    @once
        <style>
            .iqson-chat {
                --iqson-bg: #ffffff;
                --iqson-fg: #16181d;
                --iqson-muted: #6b7280;
                --iqson-line: #e5e7eb;
                --iqson-soft: #f3f4f6;
                --iqson-accent: #2563eb;
                --iqson-accent-fg: #ffffff;
                --iqson-danger: #b42318;
                --iqson-danger-bg: #fef3f2;
                --iqson-radius: 14px;
                box-sizing: border-box;
                display: flex;
                flex-direction: column;
                width: 100%;
                max-width: 720px;
                height: 560px;
                max-height: 80vh;
                background: var(--iqson-bg);
                color: var(--iqson-fg);
                border: 1px solid var(--iqson-line);
                border-radius: var(--iqson-radius);
                font: inherit;
                font-size: 15px;
                line-height: 1.6;
                overflow: hidden;
            }
            .iqson-chat[data-theme="dark"] {
                --iqson-bg: #111318;
                --iqson-fg: #eceef2;
                --iqson-muted: #9aa1ad;
                --iqson-line: #2a2e37;
                --iqson-soft: #1c1f27;
                --iqson-accent: #4f8cff;
                --iqson-accent-fg: #0b0d12;
                --iqson-danger: #ffb4ab;
                --iqson-danger-bg: #3a1614;
            }
            @media (prefers-color-scheme: dark) {
                .iqson-chat[data-theme="auto"] {
                    --iqson-bg: #111318;
                    --iqson-fg: #eceef2;
                    --iqson-muted: #9aa1ad;
                    --iqson-line: #2a2e37;
                    --iqson-soft: #1c1f27;
                    --iqson-accent: #4f8cff;
                    --iqson-accent-fg: #0b0d12;
                    --iqson-danger: #ffb4ab;
                    --iqson-danger-bg: #3a1614;
                }
            }
            .iqson-chat *, .iqson-chat *::before, .iqson-chat *::after { box-sizing: border-box; }
            .iqson-head {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                padding: 12px 16px;
                border-bottom: 1px solid var(--iqson-line);
            }
            .iqson-title { margin: 0; font-size: 15px; font-weight: 600; }
            .iqson-clear {
                border: 0;
                background: none;
                color: var(--iqson-muted);
                font: inherit;
                font-size: 13px;
                padding: 4px 8px;
                border-radius: 8px;
                cursor: pointer;
            }
            .iqson-clear:hover { background: var(--iqson-soft); color: var(--iqson-fg); }
            .iqson-log {
                flex: 1;
                min-height: 0;
                overflow-y: auto;
                padding: 16px;
                display: flex;
                flex-direction: column;
                gap: 10px;
            }
            .iqson-msg { display: flex; max-width: 85%; }
            .iqson-user { align-self: flex-end; }
            .iqson-assistant { align-self: flex-start; }
            .iqson-text {
                padding: 9px 13px;
                border-radius: var(--iqson-radius);
                white-space: pre-wrap;
                overflow-wrap: anywhere;
                unicode-bidi: plaintext;
                text-align: start;
            }
            .iqson-user .iqson-text { background: var(--iqson-accent); color: var(--iqson-accent-fg); }
            .iqson-assistant .iqson-text { background: var(--iqson-soft); }
            .iqson-pending .iqson-text:empty { display: none; }
            .iqson-dots {
                display: none;
                align-items: center;
                gap: 4px;
                padding: 15px 13px;
                border-radius: var(--iqson-radius);
                background: var(--iqson-soft);
            }
            .iqson-pending .iqson-text:empty + .iqson-dots { display: inline-flex; }
            .iqson-dots span {
                width: 6px;
                height: 6px;
                border-radius: 50%;
                background: var(--iqson-muted);
                animation: iqson-blink 1.2s infinite ease-in-out;
            }
            .iqson-dots span:nth-child(2) { animation-delay: .15s; }
            .iqson-dots span:nth-child(3) { animation-delay: .3s; }
            @keyframes iqson-blink { 0%, 80%, 100% { opacity: .25; } 40% { opacity: 1; } }
            @media (prefers-reduced-motion: reduce) { .iqson-dots span { animation: none; opacity: .6; } }
            .iqson-error {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                margin: 0 16px 10px;
                padding: 8px 12px;
                border-radius: 10px;
                background: var(--iqson-danger-bg);
                color: var(--iqson-danger);
                font-size: 14px;
            }
            .iqson-error button {
                border: 0;
                background: none;
                color: inherit;
                font: inherit;
                font-weight: 600;
                text-decoration: underline;
                cursor: pointer;
                white-space: nowrap;
            }
            .iqson-form {
                display: flex;
                align-items: flex-end;
                gap: 8px;
                padding: 12px;
                border-top: 1px solid var(--iqson-line);
            }
            .iqson-input {
                flex: 1;
                min-width: 0;
                resize: none;
                max-height: 160px;
                padding: 9px 12px;
                border: 1px solid var(--iqson-line);
                border-radius: 10px;
                background: var(--iqson-bg);
                color: inherit;
                font: inherit;
                line-height: 1.5;
            }
            .iqson-input:focus { outline: 2px solid var(--iqson-accent); outline-offset: -1px; }
            .iqson-send {
                border: 0;
                border-radius: 10px;
                padding: 9px 16px;
                background: var(--iqson-accent);
                color: var(--iqson-accent-fg);
                font: inherit;
                font-weight: 600;
                cursor: pointer;
            }
            .iqson-send:disabled { opacity: .5; cursor: default; }
            .iqson-send:focus-visible, .iqson-clear:focus-visible, .iqson-error button:focus-visible {
                outline: 2px solid var(--iqson-accent);
                outline-offset: 2px;
            }
        </style>
    @endonce

    <div class="iqson-head">
        <h2 class="iqson-title">{{ $title ?? __('iqson::chat.title') }}</h2>
        @if ($items !== [] && ! $waiting)
            <button type="button" class="iqson-clear" wire:click="clear">{{ __('iqson::chat.clear') }}</button>
        @endif
    </div>

    <div class="iqson-log" x-ref="log" role="log" aria-live="polite">
        @if ($items === [] && filled($greeting))
            <div class="iqson-msg iqson-assistant" wire:key="greeting">
                <div class="iqson-text" dir="auto">{{ $greeting }}</div>
            </div>
        @endif

        @foreach ($items as $index => $item)
            <div class="iqson-msg iqson-{{ $item['role'] }}" wire:key="message-{{ $index }}">
                <div class="iqson-text" dir="auto">{{ $item['content'] }}</div>
            </div>
        @endforeach

        @if ($waiting)
            <div class="iqson-msg iqson-assistant iqson-pending" wire:key="pending">
                <div class="iqson-text" dir="auto" wire:stream="{{ $streamName }}"></div><span class="iqson-dots" aria-label="{{ __('iqson::chat.thinking') }}"><span></span><span></span><span></span></span>
            </div>
        @endif
    </div>

    @if ($error)
        <div class="iqson-error" role="alert">
            <span>{{ $error }}</span>
            <button type="button" wire:click="retry">{{ __('iqson::chat.retry') }}</button>
        </div>
    @endif

    <form class="iqson-form" wire:submit="send">
        <textarea
            class="iqson-input"
            wire:model="prompt"
            rows="1"
            dir="auto"
            maxlength="{{ (int) config('iqson.chat.max_chars', 4000) }}"
            placeholder="{{ $placeholder ?? __('iqson::chat.placeholder') }}"
            aria-label="{{ $placeholder ?? __('iqson::chat.placeholder') }}"
            x-on:input="grow($el)"
            x-on:keydown.enter="if (! $event.shiftKey && ! $event.isComposing) { $event.preventDefault(); $wire.send().then(() => grow($el)) }"
        ></textarea>
        <button type="submit" class="iqson-send" @disabled($waiting)>{{ __('iqson::chat.send') }}</button>
    </form>
</div>

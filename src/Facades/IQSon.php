<?php

declare(strict_types=1);

namespace IQSon\Livewire\Facades;

use Illuminate\Support\Facades\Facade;
use IQSon\Client;

/**
 * @method static \IQSon\Answer ask(string $prompt, array $options = [])
 * @method static \IQSon\Answer chat(array $messages, array $options = [])
 * @method static \Generator stream(string $prompt, array $options = [])
 * @method static \Generator chatStream(array $messages, array $options = [])
 * @method static \IQSon\Model[] models()
 * @method static \IQSon\Wallet wallet()
 *
 * @see \IQSon\Client
 */
class IQSon extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return Client::class;
    }
}

<?php

declare(strict_types=1);

namespace IQSon\Livewire\Tests;

use IQSon\Livewire\IQSonServiceProvider;
use Livewire\LivewireServiceProvider;
use Orchestra\Testbench\TestCase as Testbench;

abstract class TestCase extends Testbench
{
    /** @var resource|null */
    private static $server = null;

    private static int $port = 0;

    public static function setUpBeforeClass(): void
    {
        parent::setUpBeforeClass();
        if (self::$server !== null) {
            return;
        }
        $socket = stream_socket_server('tcp://127.0.0.1:0');
        self::$port = (int) substr(strrchr((string) stream_socket_get_name($socket, false), ':'), 1);
        fclose($socket);

        self::$server = proc_open(
            [PHP_BINARY, '-S', '127.0.0.1:' . self::$port, __DIR__ . '/api.php'],
            [['file', PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null', 'r'], ['file', PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null', 'w'], ['file', PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null', 'w']],
            $pipes,
        );
        for ($try = 0; $try < 100; $try++) {
            $open = @fsockopen('127.0.0.1', self::$port);
            if ($open) {
                fclose($open);
                break;
            }
            usleep(50000);
        }
        register_shutdown_function(static function (): void {
            if (is_resource(self::$server)) {
                proc_terminate(self::$server);
            }
        });
    }

    protected function getPackageProviders($app): array
    {
        return [LivewireServiceProvider::class, IQSonServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:' . base64_encode(str_repeat('k', 32)));
        $app['config']->set('iqson.api_key', 'good-key');
        $app['config']->set('iqson.base_url', 'http://127.0.0.1:' . self::$port);
        $app['config']->set('iqson.model', 'm-one');
        $app['config']->set('iqson.timeout', 20);
    }
}

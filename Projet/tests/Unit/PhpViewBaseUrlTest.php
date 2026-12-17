<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Utils\Config;
use flight\Engine;
use PHPUnit\Framework\TestCase;

class PhpViewBaseUrlTest extends TestCase
{
    /**
     * @runInSeparateProcess
     * @preserveGlobalState disabled
     */
    public function testBaseUrlConstantIsAvailableToPhpViews(): void
    {
        $app = new Engine();
        $config = new Config([
            'app' => [
                'debug' => false,
                'base_url' => '/subapp',
            ],
            'database' => [
                'driver' => '',
            ],
            'session' => [
                'prefix' => 'flight_test_',
            ],
        ]);
        $projectRoot = dirname(__DIR__, 2);
        $ds = DIRECTORY_SEPARATOR;
        $nonce = str_repeat('a', 32);

        require $projectRoot . '/app/config/services.php';

        $_SERVER['REQUEST_METHOD'] = 'GET';
        $app->render('Authentification/inscription');
        $body = $app->response()->getBody();

        $this->assertSame('/subapp/', BASE_URL);
        $this->assertStringContainsString('action="/subapp/inscription"', $body);
        $this->assertStringContainsString('src="/subapp/js/inscription.js"', $body);
    }
}

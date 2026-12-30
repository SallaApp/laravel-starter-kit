<?php

namespace Tests\Feature;

use App\Console\Commands\Setup;
use Dotenv\Dotenv;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SetupCommandTest extends TestCase
{
    private string $directory;

    protected function setUp(): void
    {
        parent::setUp();

        // Work on a copy, so the developer's own .env is never touched.
        $this->directory = sys_get_temp_dir().'/setup-command-'.uniqid();
        mkdir($this->directory);
        copy(base_path('.env.example'), $this->directory.'/.env');
        $this->app->useEnvironmentPath($this->directory);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->directory);

        parent::tearDown();
    }

    /** SAL-12491: setup saves every value so that it is read back exactly as typed. */
    #[DataProvider('values')]
    public function test_it_saves_the_value_as_typed(string $key, string $value): void
    {
        $command = new class extends Setup
        {
            public function write(string $value, string $key): void
            {
                $this->writeNewEnvironmentFileWith($value, $key);
            }
        };
        $command->setLaravel($this->app);

        $command->write('first', $key);
        $command->write($value, $key);

        $content = file_get_contents($this->directory.'/.env');

        $this->assertSame($value, Dotenv::parse($content)[$key]);
        $this->assertSame(1, preg_match_all("/^#?\s*{$key}=/m", $content));
    }

    public static function values(): array
    {
        return [
            'plain secret' => ['SALLA_WEBHOOK_SECRET', 'abc123'],
            'setting commented out in .env.example' => ['DB_DATABASE', 'my_app'],
            'dollar sign' => ['DB_PASSWORD', 'pa$1ss${APP_NAME}'],
            'backslash' => ['DB_PASSWORD', 'a\\1b'],
            'space' => ['DB_PASSWORD', 'has space'],
            'hash' => ['DB_PASSWORD', 'has#hash'],
            'quotes' => ['DB_PASSWORD', 'a"b\'c'],
        ];
    }
}

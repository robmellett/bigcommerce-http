<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Tests;

use Illuminate\Database\Eloquent\Factories\Factory;
use Orchestra\Testbench\TestCase as Orchestra;
use RobMellett\BigcommerceHttp\BigcommerceHttpServiceProvider;

class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();

        Factory::guessFactoryNamesUsing(
            fn (string $modelName) => 'RobMellett\\BigcommerceHttp\\Database\\Factories\\'.class_basename($modelName).'Factory'
        );
    }

    protected function getPackageProviders($app)
    {
        return [
            BigcommerceHttpServiceProvider::class,
        ];
    }

    public function getEnvironmentSetUp($app)
    {
        config()->set('database.default', 'testing');

        /*
         foreach (\Illuminate\Support\Facades\File::allFiles(__DIR__ . '/../database/migrations') as $migration) {
            (include $migration->getRealPath())->up();
         }
         */
    }

    /**
     * Decode a JSON response body from tests/Fixtures.
     *
     * @return array<array-key, mixed>
     */
    protected function fixture(string $path): array
    {
        return json_decode((string) file_get_contents(__DIR__."/Fixtures/{$path}"), true, flags: JSON_THROW_ON_ERROR);
    }
}

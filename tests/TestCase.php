<?php

namespace Sigmarius\LaravelDevtools\Tests;

use Sigmarius\LaravelDevtools\Providers\LaravelDevtoolsProvider;

class TestCase extends \Orchestra\Testbench\TestCase
{
    /**
     * Register package providers for tests
     *
     * @param $app
     * @return array|class-string[]
     */
    protected function getPackageProviders($app): array
    {
        return [
            LaravelDevtoolsProvider::class,
        ];
    }
}
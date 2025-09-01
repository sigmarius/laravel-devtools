<?php

namespace Sigmarius\LaravelDevtools\Tests\Unit;

use Sigmarius\LaravelDevtools\Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_it_can_get_first_example(): void
    {
        $this->assertTrue(true);
    }

    public function test_it_can_fail_first_example(): void
    {
        $this->assertFalse(false);
    }
}
<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Inertia pages reference the Vite manifest. Unit/feature tests should
        // not depend on a compiled asset build.
        $this->withoutVite();
    }
}

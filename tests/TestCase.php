<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /** RefreshDatabase rolls back both the default connection and the Elections one after each test. */
    protected $connectionsToTransact = [null, 'elections'];
}

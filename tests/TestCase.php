<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    // Refuses to run against anything except a throwaway database.
    public function createApplication(): \Illuminate\Foundation\Application
    {
        $app = parent::createApplication();

        $connection = $app['config']->get('database.default');
        $database = (string) $app['config']->get("database.connections.{$connection}.database");

        if ($database !== ':memory:' && ! str_ends_with($database, '_test')) {
            throw new \RuntimeException("Refusing to run tests against database [{$database}].");
        }

        return $app;
    }
}
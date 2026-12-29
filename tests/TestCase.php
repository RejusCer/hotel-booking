<?php

namespace Tests;

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use LogicException;

abstract class TestCase extends BaseTestCase
{
    public function createApplication(): Application
    {
        $app = parent::createApplication();

        // Check the write connection before any database testing traits run.
        $connection = $app['db']->connection();
        if (! $app->environment('testing')
            || $connection->getDriverName() !== 'mysql'
            || $connection->getDatabaseName() !== 'testing'
            || $connection->selectOne('SELECT DATABASE() AS db', [], false)->db !== 'testing') {
            throw new LogicException('Feature tests require the isolated MySQL testing database.');
        }

        return $app;
    }
}

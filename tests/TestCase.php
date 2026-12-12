<?php

namespace Tests;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\HttpFactory;
use GuzzleHttp\Psr7\Response;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Sneakyx\MotisLaravelClient\MotisManager;
use Sneakyx\MotisPhpClient\MotisClient;

abstract class TestCase extends BaseTestCase
{
    /**
     * Replaces the MOTIS client with one answering from queued responses.
     *
     * @param  array<int, Response>  $responses
     */
    protected function fakeMotis(array $responses): MotisClient
    {
        $client = new MotisClient(
            'https://api.transitous.org',
            new GuzzleClient(['handler' => HandlerStack::create(new MockHandler($responses))]),
            new HttpFactory(),
        );

        $this->app->singleton(MotisManager::class, fn () => new MotisManager(
            $this->app->make('config'),
            $this->app->make('cache'),
            $client,
        ));

        return $client;
    }

    protected function fixtureResponse(string $name): Response
    {
        $content = file_get_contents(__DIR__.'/fixtures/'.$name);

        return new Response(200, ['Content-Type' => 'application/json'], $content === false ? '' : $content);
    }
}

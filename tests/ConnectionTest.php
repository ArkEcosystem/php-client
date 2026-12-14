<?php

declare(strict_types=1);

/*
 * This file is part of Ark PHP Client.
 *
 * (c) Ark Ecosystem <info@ark.io>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace ArkEcosystem\Tests\Client;

use ArkEcosystem\Client\API\AbstractAPI;
use ArkEcosystem\Client\Connection;
use ArkEcosystem\Client\ConnectionManager;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;

/**
 * This is the connection manager test class.
 *
 * @author Brian Faust <brian@ark.io>
 */
#[CoversClass(Connection::class)]
class ConnectionTest extends TestCase
{
    #[Test]
    public function it_should_return_an_api()
    {
        $connection = $this->getConnection();

        $this->assertInstanceOf(AbstractAPI::class, $connection->api('blocks'));
    }

    #[Test]
    public function should_call_on_api_if_exists()
    {
        $connection = $this->getConnection();

        $actual = $connection->blocks();

        $this->assertInstanceOf(AbstractAPI::class, $actual);
    }

    #[Test]
    public function should_call_and_throw_if_not_exists()
    {
        $connection = $this->getConnection();

        $this->expectException(\BadMethodCallException::class);

        $connection->dummy();
    }

    #[Test]
    public function should_get_an_api()
    {
        $connection = $this->getConnection();

        $actual = $connection->api('blocks');

        $this->assertInstanceOf(AbstractAPI::class, $actual);
    }

    #[Test]
    public function it_should_use_the_given_handler()
    {
        $mockHandler = new MockHandler([new Response(200)]);

        $connection = new Connection(['host' => $this->host], HandlerStack::create($mockHandler));

        $this->assertInstanceOf(Client::class, $connection->getHttpClient());

        $connection->getHttpClient()->get('blocks');

        $this->assertCount(0, $mockHandler);
    }

    /**
     * Get a new connection instance.
     *
     * @return Connection
     */
    private function getConnection(): Connection
    {
        return (new ConnectionManager())->connect([
            'host'        => $this->host,
        ]);
    }
}

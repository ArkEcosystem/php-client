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

namespace ArkEcosystem\Tests\Client\API;

use ArkEcosystem\Client\API\Node;
use ArkEcosystem\Tests\Client\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;

/**
 * This is the node resource test class.
 *
 * @author Brian Faust <brian@ark.io>
 */
#[CoversClass(Node::class)]
class NodeTest extends TestCase
{
    #[Test]
    public function status_calls_correct_url()
    {
        $this->assertResponse('GET', 'node/status', function ($connection) {
            return $connection->node()->status();
        });
    }

    #[Test]
    public function syncing_calls_correct_url()
    {
        $this->assertResponse('GET', 'node/syncing', function ($connection) {
            return $connection->node()->syncing();
        });
    }

    #[Test]
    public function configuration_calls_correct_url()
    {
        $this->assertResponse('GET', 'node/configuration', function ($connection) {
            return $connection->node()->configuration();
        });
    }

    #[Test]
    public function crypto_calls_correct_url()
    {
        $this->assertResponse('GET', 'node/configuration/crypto', function ($connection) {
            return $connection->node()->crypto();
        });
    }

    #[Test]
    public function fees_calls_correct_url()
    {
        $this->assertResponse('GET', 'node/fees', function ($connection) {
            return $connection->node()->fees();
        });
    }
}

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

use ArkEcosystem\Client\API\Transactions;
use ArkEcosystem\Tests\Client\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;

/**
 * This is the transactions resource test class.
 *
 * @author Brian Faust <brian@ark.io>
 */
#[CoversClass(Transactions::class)]
class TransactionsTest extends TestCase
{
    #[Test]
    public function all_calls_correct_url()
    {
        $this->assertResponse('GET', 'transactions', function ($connection) {
            return $connection->transactions()->all();
        });
    }

    #[Test]
    public function create_calls_correct_url()
    {
        $this->assertResponse('POST', 'transactions', function ($connection) {
            return $connection->transactions()->create(['transactions' => []]);
        });
    }

    #[Test]
    public function show_calls_correct_url()
    {
        $this->assertResponse('GET', 'transactions/dummy', function ($connection) {
            return $connection->transactions()->show('dummy');
        });
    }

    #[Test]
    public function all_unconfirmed_calls_correct_url()
    {
        $this->assertResponse('GET', 'transactions/unconfirmed', function ($connection) {
            return $connection->transactions()->allUnconfirmed();
        });
    }

    #[Test]
    public function show_unconfirmed_calls_correct_url()
    {
        $this->assertResponse('GET', 'transactions/unconfirmed/dummy', function ($connection) {
            return $connection->transactions()->showUnconfirmed('dummy');
        });
    }

    #[Test]
    public function types_calls_correct_url()
    {
        $this->assertResponse('GET', 'transactions/types', function ($connection) {
            return $connection->transactions()->types();
        });
    }

    #[Test]
    public function fees_calls_correct_url()
    {
        $this->assertResponse('GET', 'transactions/fees', function ($connection) {
            return $connection->transactions()->fees();
        });
    }
}

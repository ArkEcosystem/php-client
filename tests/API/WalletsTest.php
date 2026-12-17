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

use ArkEcosystem\Client\API\Wallets;
use ArkEcosystem\Tests\Client\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;

/**
 * This is the wallets resource test class.
 *
 * @author Brian Faust <brian@ark.io>
 */
#[CoversClass(Wallets::class)]
class WalletsTest extends TestCase
{
    #[Test]
    public function all_calls_correct_url()
    {
        $this->assertResponse('GET', 'wallets', function ($connection) {
            return $connection->wallets()->all();
        });
    }

    #[Test]
    public function top_calls_correct_url()
    {
        $this->assertResponse('GET', 'wallets/top', function ($connection) {
            return $connection->wallets()->top();
        });
    }

    #[Test]
    public function show_calls_correct_url()
    {
        $this->assertResponse('GET', 'wallets/dummy', function ($connection) {
            return $connection->wallets()->show('dummy');
        });
    }

    #[Test]
    public function locks_calls_correct_url()
    {
        $this->assertResponse('GET', 'wallets/dummy/locks', function ($connection) {
            return $connection->wallets()->locks('dummy');
        });
    }

    #[Test]
    public function transactions_calls_correct_url()
    {
        $this->assertResponse('GET', 'wallets/dummy/transactions', function ($connection) {
            return $connection->wallets()->transactions('dummy');
        });
    }

    #[Test]
    public function sent_transactions_calls_correct_url()
    {
        $this->assertResponse('GET', 'wallets/dummy/transactions/sent', function ($connection) {
            return $connection->wallets()->sentTransactions('dummy');
        });
    }

    #[Test]
    public function received_transactions_calls_correct_url()
    {
        $this->assertResponse('GET', 'wallets/dummy/transactions/received', function ($connection) {
            return $connection->wallets()->receivedTransactions('dummy');
        });
    }

    #[Test]
    public function votes_calls_correct_url()
    {
        $this->assertResponse('GET', 'wallets/dummy/votes', function ($connection) {
            return $connection->wallets()->votes('dummy');
        });
    }

    /**
     * @return string
     */
    protected function getApiClass()
    {
        return Wallets::class;
    }
}

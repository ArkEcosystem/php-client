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

use ArkEcosystem\Client\API\Delegates;
use ArkEcosystem\Tests\Client\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;

/**
 * This is the delegates resource test class.
 *
 * @author Brian Faust <brian@ark.io>
 */
#[CoversClass(Delegates::class)]
class DelegatesTest extends TestCase
{
    #[Test]
    public function all_calls_correct_url()
    {
        $this->assertResponse('GET', 'delegates', function ($connection) {
            return $connection->delegates()->all();
        });
    }

    #[Test]
    public function show_calls_correct_url()
    {
        $this->assertResponse('GET', 'delegates/dummy', function ($connection) {
            return $connection->delegates()->show('dummy');
        });
    }

    #[Test]
    public function blocks_calls_correct_url()
    {
        $this->assertResponse('GET', 'delegates/dummy/blocks', function ($connection) {
            return $connection->delegates()->blocks('dummy');
        });
    }

    #[Test]
    public function voters_calls_correct_url()
    {
        $this->assertResponse('GET', 'delegates/dummy/voters', function ($connection) {
            return $connection->delegates()->voters('dummy');
        });
    }
}

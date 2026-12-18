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

use ArkEcosystem\Client\API\Locks;
use ArkEcosystem\Tests\Client\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;

/**
 * This is the locks resource test class.
 *
 * @author Brian Faust <brian@ark.io>
 */
#[CoversClass(Locks::class)]
class LocksTest extends TestCase
{
    #[Test]
    public function all_calls_correct_url()
    {
        $this->assertResponse('GET', 'locks', function ($connection) {
            return $connection->locks()->all();
        });
    }

    #[Test]
    public function show_calls_correct_url()
    {
        $this->assertResponse('GET', 'locks/dummy', function ($connection) {
            return $connection->locks()->show('dummy');
        });
    }

    #[Test]
    public function unlocked_calls_correct_url()
    {
        $this->assertResponse('POST', 'locks/unlocked', function ($connection) {
            return $connection->locks()->unlocked(['address' => 'dummy']);
        });
    }
}

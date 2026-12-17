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

use ArkEcosystem\Client\API\Votes;
use ArkEcosystem\Tests\Client\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;

/**
 * This is the votes resource test class.
 *
 * @author Brian Faust <brian@ark.io>
 */
#[CoversClass(Votes::class)]
class VotesTest extends TestCase
{
    #[Test]
    public function all_calls_correct_url()
    {
        $this->assertResponse('GET', 'votes', function ($connection) {
            return $connection->votes()->all();
        });
    }

    #[Test]
    public function show_calls_correct_url()
    {
        $this->assertResponse('GET', 'votes/dummy', function ($connection) {
            return $connection->votes()->show('dummy');
        });
    }

    /**
     * @return string
     */
    protected function getApiClass()
    {
        return Votes::class;
    }
}

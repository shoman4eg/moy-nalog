<?php
declare(strict_types=1);

namespace Shoman4eg\Nalog\Tests\Http;

use GuzzleHttp\Psr7\Response;
use Shoman4eg\Nalog\Exception\Domain\UnauthorizedException;
use Shoman4eg\Nalog\Service\Util\JSON;
use Shoman4eg\Nalog\Tests\ApiTestCase;
use Testo\Assert;
use Testo\Expect;
use Testo\Test;

/**
 * @internal
 */
#[Test]
final class AuthenticationPluginTest extends ApiTestCase
{
    public function testExpiredTokenIsRefreshedAndRequestRetried(): void
    {
        $newToken = JSON::encode(['token' => 'newToken', 'refreshToken' => 'newRefresh']);
        $this->mock->append(new Response(401));
        $this->mock->append(new Response(200, ['Content-Type' => 'application/json'], $newToken));
        $this->appendSuccessJson(JSON::decode(self::getAccessToken())['profile']);

        $user = $this->client->user()->get();

        Assert::same($user->id, 1000000);
        Assert::same($this->client->getAccessToken(), $newToken);
        Assert::same($this->mock->getLastRequest()?->getHeaderLine('Authorization'), 'Bearer newToken');
    }

    public function testFailedRefreshReturnsUnauthorized(): never
    {
        Expect::exception(UnauthorizedException::class);

        $this->mock->append(new Response(401));
        $this->mock->append(new Response(401));

        $this->client->user()->get();
    }

    public function testRequestIsRetriedOnlyOnceAfterRefresh(): void
    {
        $this->mock->append(new Response(401));
        $this->mock->append(new Response(200, [], JSON::encode(['token' => 'newToken', 'refreshToken' => 'r'])));
        $this->mock->append(new Response(401));
        $this->mock->append(new Response(200)); // must stay unused

        try {
            $this->client->user()->get();
            Assert::fail('UnauthorizedException expected');
        } catch (UnauthorizedException) {
        }

        Assert::count($this->mock, 1);
    }
}

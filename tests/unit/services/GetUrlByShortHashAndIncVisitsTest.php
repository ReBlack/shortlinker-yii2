<?php

namespace tests\unit\services;

use app\services\GetUrlByShortHashAndIncVisits;
use app\services\models\IUrlModel;
use PHPUnit\Framework\TestCase;

class GetUrlByShortHashAndIncVisitsTest extends TestCase
{
    /**
     * @dataProvider validShortHashProvider
     */
    public function testReturnsUrlAndIncrementsVisits(string $shortHash, string $expectedUrl): void
    {
        $urlEntity = $this->createMock(IUrlModel::class);
        $urlEntity->expects($this->once())
            ->method('incVisits');
        $urlEntity->expects($this->once())
            ->method('getUrlString')
            ->willReturn($expectedUrl);

        $urlModel = $this->createMock(IUrlModel::class);
        $urlModel->expects($this->once())
            ->method('getByShortHash')
            ->with($shortHash)
            ->willReturn($urlEntity);

        $service = new GetUrlByShortHashAndIncVisits($shortHash, $urlModel);
        $result = $service->handle();

        $this->assertSame($expectedUrl, $result);
    }

    public static function validShortHashProvider(): array
    {
        return [
            'simple hash' => ['abc123', 'https://example.com'],
            'short hash' => ['a1', 'https://example.com/short'],
            'long hash' => ['abcdef123456', 'https://example.com/very/long/path?q=1'],
            'alphanumeric hash' => ['Zz9Yy8', 'http://another-site.org/page'],
        ];
    }

    /**
     * @dataProvider notFoundShortHashProvider
     */
    public function testReturnsNullWhenShortHashNotFound(string $shortHash): void
    {
        $urlModel = $this->createMock(IUrlModel::class);
        $urlModel->expects($this->once())
            ->method('getByShortHash')
            ->with($shortHash)
            ->willReturn(null);

        $service = new GetUrlByShortHashAndIncVisits($shortHash, $urlModel);
        $result = $service->handle();

        $this->assertNull($result);
    }

    public static function notFoundShortHashProvider(): array
    {
        return [
            'random hash' => ['nonexistent'],
            'empty hash' => [''],
            'special chars hash' => ['!@#$%'],
            'numeric hash' => ['999999'],
        ];
    }

    /**
     * @dataProvider notFoundShortHashProvider
     */
    public function testDoesNotIncrementVisitsWhenNotFound(string $shortHash): void
    {
        $urlModel = $this->createMock(IUrlModel::class);
        $urlModel->method('getByShortHash')->willReturn(null);

        $service = new GetUrlByShortHashAndIncVisits($shortHash, $urlModel);
        $service->handle();

        // If getByShortHash returns null, no entity exists to call incVisits on.
        // This test verifies handle() returns early without error.
        $this->assertNull($service->handle());
    }

    /**
     * @dataProvider visitCountProvider
     */
    public function testIncVisitsCalledWithCorrectReturn(string $shortHash, int $newVisitCount): void
    {
        $urlEntity = $this->createMock(IUrlModel::class);
        $urlEntity->expects($this->once())
            ->method('incVisits')
            ->willReturn($newVisitCount);
        $urlEntity->method('getUrlString')
            ->willReturn('https://example.com');

        $urlModel = $this->createMock(IUrlModel::class);
        $urlModel->method('getByShortHash')
            ->with($shortHash)
            ->willReturn($urlEntity);

        $service = new GetUrlByShortHashAndIncVisits($shortHash, $urlModel);
        $result = $service->handle();

        $this->assertSame('https://example.com', $result);
    }

    public static function visitCountProvider(): array
    {
        return [
            'first visit' => ['hash1', 1],
            'tenth visit' => ['hash2', 10],
            'millionth visit' => ['hash3', 1000000],
        ];
    }
}

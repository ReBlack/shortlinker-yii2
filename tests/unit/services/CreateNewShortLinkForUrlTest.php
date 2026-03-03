<?php

namespace tests\unit\services;

use app\services\CreateNewShortLinkForUrl;
use app\services\models\IUrlModel;
use Codeception\Test\Unit;

class CreateNewShortLinkForUrlTest extends Unit
{
    /**
     * @dataProvider existingUrlProvider
     */
    public function testReturnsExistingUrlWhenAlreadyExists(string $url, string $shortHash): void
    {
        $existingModel = $this->createMock(IUrlModel::class);
        $existingModel->method('getUrlString')->willReturn($url);

        $urlModel = $this->createMock(IUrlModel::class);
        $urlModel->expects($this->once())
            ->method('getByUrl')
            ->with($url)
            ->willReturn($existingModel);

        $urlModel->expects($this->never())
            ->method('generateUniqueShortHash');

        $urlModel->expects($this->never())
            ->method('insertUrl');

        $service = new CreateNewShortLinkForUrl($url, $urlModel);
        $result = $service->handle();

        $this->assertSame($existingModel, $result);
    }

    public static function existingUrlProvider(): array
    {
        return [
            'simple url' => ['https://example.com', 'abc123'],
            'url with path' => ['https://example.com/some/path', 'def456'],
            'url with query' => ['https://example.com?foo=bar&baz=1', 'ghi789'],
            'url with fragment' => ['https://example.com/page#section', 'jkl012'],
        ];
    }

    /**
     * @dataProvider newUrlProvider
     */
    public function testCreatesNewShortLinkWhenUrlNotExists(string $url, string $generatedHash): void
    {
        $newModel = $this->createMock(IUrlModel::class);

        $urlModel = $this->createMock(IUrlModel::class);
        $urlModel->expects($this->once())
            ->method('getByUrl')
            ->with($url)
            ->willReturn(null);

        $urlModel->expects($this->once())
            ->method('generateUniqueShortHash')
            ->willReturn($generatedHash);

        $urlModel->expects($this->once())
            ->method('insertUrl')
            ->with($url, $generatedHash)
            ->willReturn($newModel);

        $service = new CreateNewShortLinkForUrl($url, $urlModel);
        $result = $service->handle();

        $this->assertSame($newModel, $result);
    }

    public static function newUrlProvider(): array
    {
        return [
            'simple url' => ['https://newsite.com', 'aaa111'],
            'long url' => ['https://example.com/very/long/path/to/resource?with=params', 'bbb222'],
            'http url' => ['http://insecure.com/page', 'ccc333'],
        ];
    }

    /**
     * @dataProvider failedHashGenerationProvider
     */
    public function testReturnsNullWhenHashGenerationFails(string $url, $hashResult): void
    {
        $urlModel = $this->createMock(IUrlModel::class);
        $urlModel->method('getByUrl')
            ->with($url)
            ->willReturn(null);

        $urlModel->method('generateUniqueShortHash')
            ->willReturn($hashResult);

        $urlModel->expects($this->never())
            ->method('insertUrl');

        $service = new CreateNewShortLinkForUrl($url, $urlModel);
        $result = $service->handle();

        $this->assertNull($result);
    }

    public static function failedHashGenerationProvider(): array
    {
        return [
            'null hash' => ['https://example.com', null],
            'empty string hash' => ['https://example.com/page', ''],
            'false hash' => ['https://example.com/other', false],
        ];
    }

    public function testReturnsNullWhenInsertFails(): void
    {
        $url = 'https://example.com/fail';
        $hash = 'xyz999';

        $urlModel = $this->createMock(IUrlModel::class);
        $urlModel->method('getByUrl')->willReturn(null);
        $urlModel->method('generateUniqueShortHash')->willReturn($hash);
        $urlModel->method('insertUrl')
            ->with($url, $hash)
            ->willReturn(null);

        $service = new CreateNewShortLinkForUrl($url, $urlModel);
        $result = $service->handle();

        $this->assertNull($result);
    }
}

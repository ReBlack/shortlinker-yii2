<?php

namespace tests\unit\services;

use app\services\bridges\IQrCodeForUrl;
use app\services\CreateQrForShortHash;
use app\services\models\IUrlModel;
use Codeception\Test\Unit;

class CreateQrForShortHashTest extends Unit
{
    /**
     * @dataProvider validQrGenerationProvider
     */
    public function testGeneratesQrCodeForExistingHash(
        string $shortHash,
        string $shortUrlTemplate,
        string $shortUrl,
        string $expectedQrData,
    ): void {
        $urlEntity = $this->createMock(IUrlModel::class);
        $urlEntity->expects($this->once())
            ->method('getShortUrlString')
            ->with($shortUrlTemplate)
            ->willReturn($shortUrl);

        $urlModel = $this->createMock(IUrlModel::class);
        $urlModel->expects($this->once())
            ->method('getByShortHash')
            ->with($shortHash)
            ->willReturn($urlEntity);

        $qrForUrl = $this->createMock(IQrCodeForUrl::class);
        $qrForUrl->expects($this->once())
            ->method('generate')
            ->with($shortUrl)
            ->willReturn($expectedQrData);

        $service = new CreateQrForShortHash($shortHash, $shortUrlTemplate, $urlModel, $qrForUrl);
        $result = $service->handle();

        $this->assertSame($expectedQrData, $result);
    }

    public static function validQrGenerationProvider(): array
    {
        return [
            'basic template' => [
                'abc123',
                'https://short.ly/{hash}',
                'https://short.ly/abc123',
                'data:image/png;base64,iVBORw0KGgo=',
            ],
            'template with path' => [
                'def456',
                'https://example.com/go/{hash}',
                'https://example.com/go/def456',
                'data:image/png;base64,QrCodeDataHere=',
            ],
            'short domain' => [
                'x1',
                'https://s.co/{hash}',
                'https://s.co/x1',
                '<svg>qr-code</svg>',
            ],
        ];
    }

    /**
     * @dataProvider notFoundHashProvider
     */
    public function testReturnsNullWhenHashNotFound(string $shortHash, string $template): void
    {
        $urlModel = $this->createMock(IUrlModel::class);
        $urlModel->expects($this->once())
            ->method('getByShortHash')
            ->with($shortHash)
            ->willReturn(null);

        $qrForUrl = $this->createMock(IQrCodeForUrl::class);
        $qrForUrl->expects($this->never())
            ->method('generate');

        $service = new CreateQrForShortHash($shortHash, $template, $urlModel, $qrForUrl);
        $result = $service->handle();

        $this->assertNull($result);
    }

    public static function notFoundHashProvider(): array
    {
        return [
            'nonexistent hash' => ['zzz999', 'https://short.ly/{hash}'],
            'empty hash' => ['', 'https://short.ly/{hash}'],
            'special chars' => ['!@#', 'https://example.com/{hash}'],
        ];
    }

    /**
     * @dataProvider templateVariationsProvider
     */
    public function testWorksWithDifferentUrlTemplates(string $template, string $shortHash): void
    {
        $generatedShortUrl = "resolved-url-for-{$shortHash}";
        $expectedQr = "qr-for-{$generatedShortUrl}";

        $urlEntity = $this->createMock(IUrlModel::class);
        $urlEntity->method('getShortUrlString')
            ->with($template)
            ->willReturn($generatedShortUrl);

        $urlModel = $this->createMock(IUrlModel::class);
        $urlModel->method('getByShortHash')
            ->willReturn($urlEntity);

        $qrForUrl = $this->createMock(IQrCodeForUrl::class);
        $qrForUrl->expects($this->once())
            ->method('generate')
            ->with($generatedShortUrl)
            ->willReturn($expectedQr);

        $service = new CreateQrForShortHash($shortHash, $template, $urlModel, $qrForUrl);
        $result = $service->handle();

        $this->assertSame($expectedQr, $result);
    }

    public static function templateVariationsProvider(): array
    {
        return [
            'https with subdomain' => ['https://go.example.com/{hash}', 'abc'],
            'http template' => ['http://localhost:8080/{hash}', 'local1'],
            'nested path template' => ['https://example.com/r/go/{hash}', 'nested'],
            'trailing slash template' => ['https://example.com/{hash}/', 'trail'],
        ];
    }
}

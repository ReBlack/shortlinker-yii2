<?php

namespace tests\unit\models;

use app\models\UrlForm;
use Codeception\Test\Unit;

class UrlFormTest extends Unit
{
    private function createUrlForm(?string $ip = null, ?int $httpCode = null): UrlForm
    {
        $methods = [];
        if ($ip !== null) {
            $methods[] = 'resolveHostIp';
        }
        if ($httpCode !== null) {
            $methods[] = 'fetchHttpCode';
        }

        if (empty($methods)) {
            return new UrlForm();
        }

        $model = $this->getMockBuilder(UrlForm::class)
            ->onlyMethods($methods)
            ->getMock();

        if ($ip !== null) {
            $model->method('resolveHostIp')->willReturn($ip);
        }
        if ($httpCode !== null) {
            $model->method('fetchHttpCode')->willReturn($httpCode);
        }

        return $model;
    }

    // ========================
    // Required validation
    // ========================

    /**
     * @dataProvider emptyUrlProvider
     */
    public function testRequiredRule($url): void
    {
        $model = new UrlForm();
        $model->url = $url;

        $model->validate();

        $this->assertTrue($model->hasErrors('url'));
        $this->assertStringContainsString('введите URL', $model->getFirstError('url'));
    }

    public static function emptyUrlProvider(): array
    {
        return [
            'null' => [null],
            'empty string' => [''],
        ];
    }

    // ========================
    // URL format validation
    // ========================

    /**
     * @dataProvider invalidUrlProvider
     */
    public function testUrlFormatRule(string $url): void
    {
        $model = new UrlForm();
        $model->url = $url;

        $model->validate();

        $this->assertTrue($model->hasErrors('url'));
    }

    public static function invalidUrlProvider(): array
    {
        return [
            'random text' => ['not-a-valid-url'],
            'ftp scheme' => ['ftp://files.example.com/file.pdf'],
            'javascript scheme' => ['javascript:alert(1)'],
        ];
    }

    // ================================================
    // validateUrlIsReachable — custom filter tests
    // ================================================

    public function testRejectsUrlWithNoHost(): void
    {
        $model = new UrlForm();
        $model->url = '/relative/path';

        $model->validateUrlIsReachable('url');

        $this->assertTrue($model->hasErrors('url'));
        $this->assertEquals('Введенный URL недоступен', $model->getFirstError('url'));
    }

    /**
     * @dataProvider dnsFailureProvider
     */
    public function testRejectsDnsResolutionFailure(string $url, string $returnedIp): void
    {
        $model = $this->createUrlForm(ip: $returnedIp);
        $model->url = $url;

        $model->validateUrlIsReachable('url');

        $this->assertTrue($model->hasErrors('url'));
        $this->assertEquals('Введенный URL недоступен', $model->getFirstError('url'));
    }

    public static function dnsFailureProvider(): array
    {
        return [
            'unresolved host' => ['https://nonexistent.invalid', 'nonexistent.invalid'],
            'unresolved subdomain' => ['https://sub.fake.test', 'sub.fake.test'],
        ];
    }

    /**
     * @dataProvider privateIpProvider
     */
    public function testRejectsPrivateAndReservedIp(string $ip): void
    {
        $model = $this->createUrlForm(ip: $ip);
        $model->url = 'https://example.com';

        $model->validateUrlIsReachable('url');

        $this->assertTrue($model->hasErrors('url'));
        $this->assertEquals('Введенный URL недоступен', $model->getFirstError('url'));
    }

    public static function privateIpProvider(): array
    {
        return [
            'loopback' => ['127.0.0.1'],
            'private class A' => ['10.0.0.1'],
            'private class B' => ['172.16.0.1'],
            'private class C' => ['192.168.1.1'],
            'reserved' => ['0.0.0.0'],
        ];
    }

    /**
     * @dataProvider errorHttpCodeProvider
     */
    public function testRejectsErrorHttpCodes(int $httpCode): void
    {
        $model = $this->createUrlForm(ip: '93.184.216.34', httpCode: $httpCode);
        $model->url = 'https://example.com';

        $model->validateUrlIsReachable('url');

        $this->assertTrue($model->hasErrors('url'));
        $this->assertEquals('Введенный URL недоступен', $model->getFirstError('url'));
    }

    public static function errorHttpCodeProvider(): array
    {
        return [
            'connection failed' => [0],
            'not found' => [404],
            'server error' => [500],
            'bad gateway' => [502],
            'service unavailable' => [503],
        ];
    }

    /**
     * @dataProvider successHttpCodeProvider
     */
    public function testAcceptsSuccessHttpCodes(int $httpCode): void
    {
        $model = $this->createUrlForm(ip: '93.184.216.34', httpCode: $httpCode);
        $model->url = 'https://example.com';

        $model->validateUrlIsReachable('url');

        $this->assertFalse($model->hasErrors('url'));
    }

    public static function successHttpCodeProvider(): array
    {
        return [
            'ok' => [200],
            'created' => [201],
            'moved permanently' => [301],
            'found' => [302],
            'not modified' => [304],
        ];
    }

    // ========================
    // Full validation flow
    // ========================

    /**
     * @dataProvider validUrlProvider
     */
    public function testFullValidationPasses(string $url): void
    {
        $model = $this->createUrlForm(ip: '93.184.216.34', httpCode: 200);
        $model->url = $url;

        $this->assertTrue($model->validate());
        $this->assertFalse($model->hasErrors());
    }

    public static function validUrlProvider(): array
    {
        return [
            'https' => ['https://example.com'],
            'http' => ['http://example.com'],
            'with path' => ['https://example.com/page'],
            'with query' => ['https://example.com?q=1'],
        ];
    }

    public function testDefaultSchemeIsApplied(): void
    {
        $model = $this->createUrlForm(ip: '93.184.216.34', httpCode: 200);
        $model->url = 'example.com';

        $this->assertTrue($model->validate());
        $this->assertStringStartsWith('https://', $model->url);
    }
}

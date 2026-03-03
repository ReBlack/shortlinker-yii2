<?php

namespace app\bridges;

use app\services\bridges\IQrCodeForUrl;
use PHPQRCode\Constants;
use PHPQRCode\QRcode;

class QrCodeCodeForUrl implements IQrCodeForUrl
{
    public function generate(string $url): string
    {
        ob_start();
        QRcode::png($url, false, Constants::QR_ECLEVEL_L, 4, 2);

        return ob_get_clean();
    }
}

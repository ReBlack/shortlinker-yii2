<?php

namespace app\services\bridges;

interface IQrCodeForUrl
{
    public function generate(string $url): string;
}

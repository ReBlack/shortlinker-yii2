<?php

namespace app\models;

use yii\base\Model;

class UrlForm extends Model
{
    public $url;

    public function rules()
    {
        return [
            [['url'], 'required', 'message' => 'Пожалуйста, введите URL адрес.'],
            [['url'], 'url', 'defaultScheme' => 'https', 'validSchemes' => ['http', 'https'], 'message' => 'Введите корректный URL (например, https://example.com).'],
            [['url'], 'validateUrlIsReachable'],
        ];
    }

    public function validateUrlIsReachable($attribute)
    {
        $url = $this->$attribute;
        $host = parse_url($url, PHP_URL_HOST);

        if (!$host) {
            $this->addError($attribute, 'Введенный URL недоступен');

            return;
        }

        $ip = $this->resolveHostIp($host);
        if ($ip === $host || !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            $this->addError($attribute, 'Введенный URL недоступен');

            return;
        }

        $httpCode = $this->fetchHttpCode($url);

        if ($httpCode < 200 || $httpCode >= 400) {
            $this->addError($attribute, 'Введенный URL недоступен');
        }
    }

    protected function resolveHostIp(string $host): string
    {
        return gethostbyname($host);
    }

    protected function fetchHttpCode(string $url): int
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_NOBODY => true,
            CURLOPT_TIMEOUT => 5,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 3,
            CURLOPT_RETURNTRANSFER => true,
        ]);
        curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return $httpCode;
    }
}

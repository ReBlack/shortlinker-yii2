<?php

namespace app\models;

use app\services\models\IUrlModel;
use yii\db\ActiveRecord;

class Url extends ActiveRecord implements IUrlModel
{
    public const GENERATE_SHORT_ATTEMPTS = 5;

    public static function tableName()
    {
        return 'urls';
    }

    public function insertUrl(string $url, string $shortHash, int $visits_cnt = 0): ?IUrlModel
    {
        $this->url = $url;
        $this->short_hash = $shortHash;
        $this->visits_cnt = $visits_cnt;
        $result = $this->insert();

        return $result ? $this : null;
    }

    public function getByUrl(string $url): ?IUrlModel
    {
        return self::findOne(['url' => $url]);
    }

    public function getByShortHash(string $shortHash): ?IUrlModel
    {
        return self::findOne(['short_hash' => $shortHash]);
    }

    public function generateUniqueShortHash($attempts = self::GENERATE_SHORT_ATTEMPTS): ?string
    {
        $attempt = 0;
        while ($attempt++ < $attempts) {
            $md5Hash = md5(uniqid(rand(), true));
            $shortHashes = str_split($md5Hash, 8);
            $existsShortHashes = $this->getExistingByShortHashes($shortHashes);
            $uniqueShortHashes = array_diff($shortHashes, $existsShortHashes);

            if (!empty($uniqueShortHashes)) {
                return current($uniqueShortHashes);
            }
        }

        return null;
    }

    public function incVisits(): int
    {
        $this->visits_cnt++;
        $this->save();

        return $this->visits_cnt;
    }

    protected function getExistingByShortHashes(array $shortHashes): array
    {
        if (!$shortHashes) {
            return [];
        }

        return self::find()
            ->select('short_hash')
            ->where(['short_hash' => $shortHashes])
            ->column();
    }

    public function getShortUrlString(string $template): string
    {
        return (string)str_replace('{short_hash}', $this->short_hash, $template);
    }

    public function getUrlString(): string
    {
        return $this->url;
    }
}

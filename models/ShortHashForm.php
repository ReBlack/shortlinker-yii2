<?php

namespace app\models;

use yii\base\Model;

class ShortHashForm extends Model
{
    public string $shortHash = '';

    public function rules()
    {
        return [
            ['shortHash', 'required'],
            ['shortHash', 'match', 'pattern' => '/^[a-zA-Z0-9]{8}$/'],
        ];
    }
}

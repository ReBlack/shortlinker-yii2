<?php

namespace app\assets;

use yii\web\AssetBundle;

class ToastrAsset extends AssetBundle
{
    public $sourcePath = '@npm/toastr';
    public $css = [
        'build/toastr.min.css',
    ];
    public $js = [
        'build/toastr.min.js',
    ];
    public $depends = [
        'yii\web\YiiAsset',
    ];
}

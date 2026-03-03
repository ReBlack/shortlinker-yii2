<?php

namespace app\assets;

use yii\web\AssetBundle;

class NProgressAsset extends AssetBundle
{
    public $sourcePath = '@npm/nprogress';
    public $css = [
        'css/nprogress.css',
    ];
    public $js = [
        'dist/nprogress.umd.js',
    ];
    public $depends = [
        'yii\web\YiiAsset',
    ];
}

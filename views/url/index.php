<?php
use yii\widgets\ActiveForm;
use yii\helpers\Html;

if (!isset($urlForm)) {
    throw new \yii\base\InvalidConfigException('urlForm is required.');
}

$this->title = 'Сервис коротких ссылок';
?>

<div class="main-container" id="nprogress-parent">
    <div class="icon-wrapper">
        🔗
    </div>
    <h1 class="page-title">Сервис коротких ссылок</h1>

    <div class="start-page-body">
        <p class="page-subtitle">Создайте короткую ссылку за секунды</p>

        <?php $form = ActiveForm::begin(['id' => 'shortenForm', 'method' => 'post', 'action' => '/url/shorten', 'enableAjaxValidation' => false, 'enableClientValidation' => false]); ?>
        <div class="input-wrapper">
            <div style="min-height: 100px">
                <?= $form->field($urlForm, 'url')
                        ->hint(null)
                        ->label('Введите URL адрес')
                        ->textInput(['autofocus' => true, 'placeholder' => 'https://example.com', 'id' => 'urlInput', 'class' => 'form-control url-input']) ?>
            </div>

            <div class="text-center" style="margin-top: 30px;">
                <?=  Html::submitButton('<span>Сократить ссылку</span>', ['class' => 'btn btn-shorten btn-lg']) ?>
            </div>
        </div>
        <?php ActiveForm::end(); ?>
    </div>

    <div class="result-page-body">
        <p class="page-subtitle">Ваша короткая ссылка готова!</p>
        <div class="input-wrapper">
            <div>
                <label class="form-label" for="originalUrlResult">Оригинальный URL</label>
                <div class="input-group">
                    <input type="text" id="originalUrlResult" class="form-control url-input" readonly>
                    <button class="btn btn-shorten" type="button" onclick="copyField('originalUrlResult', this)" title="Копировать">
                        <span>⧉</span>
                    </button>
                </div>
            </div>
            <div class="row" style="margin-top: 20px;">
                <div class="col-md-6">
                    <label class="form-label" for="shortUrlResult">Короткий URL</label>
                    <div class="input-group">
                        <input type="text" id="shortUrlResult" class="form-control url-input" readonly>
                        <button class="btn btn-shorten" type="button" id="copyBtn" onclick="copyField('shortUrlResult', this)" title="Копировать">
                            <span>⧉</span>
                        </button>
                    </div>
                </div>
                <div class="col-md-6 text-center">
                    <label class="form-label">QR код</label>
                    <div>
                        <img id="qrCodeImage" src="https://avatars.mds.yandex.net/get-entity_search/10844899/1244006284/S600xU_2x" alt="QR код" class="qr-code-img">
                    </div>
                </div>
            </div>
            <div class="text-center" style="margin-top: 30px;">
                <button class="btn btn-shorten btn-lg" type="button" onclick="goBack()">
                    <span>&#8592; Сократить ещё</span>
                </button>
            </div>
        </div>
    </div>



</div>

<?php

namespace app\controllers;

use app\models\ShortHashForm;
use app\models\UrlForm;
use app\services\CreateNewShortLinkForUrl;
use app\services\CreateQrForShortHash;
use app\services\GetUrlByShortHashAndIncVisits;
use yii\filters\AjaxFilter;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\Response;

class UrlController extends Controller
{
    use TControllable;

    public function behaviors()
    {
        return [
            'ajax' => [
                'class' => AjaxFilter::class,
                'only' => ['shorten'],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'shorten' => ['post'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        return $this->render('index', [
            'urlForm' => new UrlForm(),
        ]);
    }

    public function actionShorten()
    {
        $this->response()->format = Response::FORMAT_JSON;

        $modelForm = new UrlForm();
        $modelForm->load($this->request()->post(), 'UrlForm');

        if (!$modelForm->validate()) {
            return $this->errors(422, $modelForm->getErrors());
        }

        $service = $this->service(CreateNewShortLinkForUrl::class, ['url' => $modelForm->url]);
        $urlModelResult = $service->handle();

        if (!$urlModelResult) {
            return $this->errors(422, ['Произошла ошибка при генерации']);
        }

        $shortUrl = $urlModelResult->getShortUrlString($this->config('shortLinkTemplate'));

        return [
            'success' => true,
            'payload' => [
                'shortUrl' => $shortUrl,
                'shortHash' => $urlModelResult->short_hash,
                'url' => $urlModelResult->url,
            ],
        ];
    }

    public function actionQr(string $shortHash)
    {
        $this->response()->format = Response::FORMAT_JSON;

        $form = new ShortHashForm();
        $form->load(['shortHash' => $shortHash], '');

        if (!$form->validate()) {
            return $this->errors(422, ['Произошла ошибка при генерации QR кода']);
        }

        $service = $this->service(CreateQrForShortHash::class, [
            'shortHash' => $shortHash, 'shortUrlTemplate' => $this->config('shortLinkTemplate')]);

        $pngData = $service->handle();

        if (!$pngData) {
            return $this->errors(422, ['Произошла ошибка при генерации QR кода']);
        }

        $this->response()->format = Response::FORMAT_RAW;
        $this->response()->headers->set('Content-Type', 'image/png');

        return $pngData;
    }

    public function actionRedirect(string $shortHash)
    {
        $this->response()->format = Response::FORMAT_JSON;

        $form = new ShortHashForm();
        $form->load(['shortHash' => $shortHash], '');

        if (!$form->validate()) {
            $this->errors(404);
        }

        $service = $this->service(GetUrlByShortHashAndIncVisits::class, ['shortHash' => $shortHash]);
        $urlString = $service->handle();

        if (!$urlString) {
            $this->errors(404);
        }

        return $this->redirect($urlString);
    }
}

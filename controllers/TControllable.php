<?php

namespace app\controllers;

use app\services\IService;
use Yii;
use yii\web;

trait TControllable
{
    /**
     * @return web\Request
     */
    protected function request(): web\Request
    {
        return $this->app()->request;
    }

    /**
     * @return web\Response
     */
    protected function response(): web\Response
    {
        return $this->app()->response;
    }

    /**
     * @return web\Application
     */
    protected function app()
    {
        return Yii::$app;
    }

    /**
     * @param string $class
     * @param array $params
     * @return IService
     * @throws \Exception
     */
    protected function service(string $class, array $params = []): IService
    {
        $c = Yii::createObject($class, $params);

        if (!$c instanceof IService) {
            throw new \Exception("$class is not service");
        }

        return $c;
    }

    /**
     * @param int $status
     * @param array $errors
     * @return array[]
     */
    protected function errors(int $status, array $errors = [])
    {
        if ($status === 404) {
            throw new \yii\web\NotFoundHttpException('Страница не найдена');
        }

        $this->response()->statusCode = $status;

        return [
            'errors' => $errors,
        ];
    }

    /**
     * @param string $key
     * @param string|null $default
     * @param string $type
     * @return string|null
     */
    protected function config(string $key, ?string $default = '', string $type = 'params'): ?string
    {
        return ($this->app()->{$type}[$key] ?? $default);
    }
}

# Сервис коротких ссылок + QR

Сервис для создания коротких ссылок с генерацией QR-кодов на базе Yii2.

## Технический стек

- **PHP 8.1** / **Yii2** (Basic)
- **MariaDB**
- **Nginx** + **PHP-FPM**
- **Docker Compose**
- **jQuery** / **Bootstrap 5**

## Возможности

- Валидация URL (формат + проверка доступности, фильтрация приватных IP)
- Генерация короткой ссылки (8 символов) и QR-кода
- Редирект по короткой ссылке с подсчётом переходов и логированием IP
- AJAX-интерфейс без перезагрузки страницы
- Всё работает локально, без сторонних API

---

## Развёртывание проекта

### Требования

- Docker и Docker Compose

### 1. Клонирование и настройка окружения

```bash
git clone <repo-url> shortlinker_yii2
cd shortlinker_yii2
```

Скопируйте файлы окружения:

```bash
cp .env.example .env
cp docker/.env.example docker/.env
```

При необходимости отредактируйте `docker/.env`:

| Переменная           | По умолчанию        | Описание                  |
|----------------------|---------------------|---------------------------|
| `APP_DOMAIN`         | `short-linker.loc`  | Домен приложения          |
| `NGINX_PORT`         | `80`                | Порт Nginx                |
| `MARIADB_PORT`       | `3306`              | Порт MariaDB              |
| `MYSQL_ROOT_PASSWORD`| `1`                 | Пароль root MariaDB       |
| `MYSQL_DATABASE`     | `shortlinker`       | Имя базы данных           |

### 2. Запуск контейнеров

```bash
cd docker
docker-compose up -d
```

### 3. Установка зависимостей

```bash
docker exec shortlinker_php composer install
```

### 4. Применение миграций

```bash
docker exec shortlinker_php php yii migrate --interactive=0
```

### 5. Настройка hosts

Добавьте в файл hosts:

- **macOS / Linux:** `/etc/hosts`
- **Windows:** `C:\Windows\System32\drivers\etc\hosts`

```
127.0.0.1 short-linker.loc
```

### 6. Готово

Приложение доступно по адресу: http://short-linker.loc

---

## Качество кода

В проекте настроен **GrumPHP** — при каждом `git commit` автоматически запускаются:

- **php-cs-fixer** — проверка code style (PSR-12)
- **Codeception** — unit-тесты

Если проверки не проходят — коммит блокируется.

### Ручной запуск

```bash
# code style — проверка
docker exec shortlinker_php vendor/bin/php-cs-fixer fix --dry-run --diff

# code style — автоисправление
docker exec shortlinker_php vendor/bin/php-cs-fixer fix

# все проверки GrumPHP
docker exec shortlinker_php vendor/bin/grumphp run
```

---

## Тестирование

Тесты написаны на [Codeception](https://codeception.com/).

```bash
# все unit-тесты
docker exec shortlinker_php vendor/bin/codecept run unit

# конкретный тест
docker exec shortlinker_php vendor/bin/codecept run unit tests/unit/models/UrlFormTest.php
```

---

## Структура проекта

```
controllers/        контроллеры
models/             модели и формы
services/           сервисный слой (бизнес-логика)
  bridges/          адаптеры к внешним библиотекам
  models/           интерфейсы моделей для DI
views/              шаблоны
web/                точка входа и статика
config/             конфигурации (web, db, test)
migrations/         миграции БД
tests/              тесты (unit / functional / acceptance)
docker/             Docker-конфигурация (PHP, Nginx, MariaDB)
```

---

## Полезные команды

```bash
# остановить контейнеры
cd docker && docker-compose down

# логи
cd docker && docker-compose logs -f

# shell в PHP-контейнере
docker exec -it shortlinker_php bash

# консольная команда Yii
docker exec shortlinker_php php yii <command>
```

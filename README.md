# Symfony URL Shortener

**Современный сервис сокращения URL с аналитикой и QR-кодами**

[![PHP Version](https://img.shields.io/badge/PHP-8.4+-777BB4?logo=php&logoColor=white)](https://php.net)
[![Symfony](https://img.shields.io/badge/Symfony-8.0-black?logo=symfony)](https://symfony.com)
[![License](https://img.shields.io/badge/License-Proprietary-red)](LICENSE)

---

## 📖 Оглавление

- [О проекте](#-о-проекте)
- [Возможности](#-возможности)
- [Технологический стек](#-технологический-стек)
- [Архитектура](#-архитектура)
- [Быстрый старт](#-быстрый-старт)
- [API документация](#-api-документация)
- [Структура базы данных](#-структура-базы-данных)
- [Тестирование](#-тестирование)
- [Переменные окружения](#-переменные-окружения)
- [Вклад в проект](#-вклад-в-проект)

---

## 📌 О проекте

URL Shortener — это веб-приложение на **Symfony 8.0** для сокращения длинных URL с возможностью отслеживания статистики переходов и генерации QR-кодов.

**Основные сценарии использования:**
- Создание коротких ссылок для социальных сетей и маркетинговых кампаний
- Отслеживание кликов по ссылкам с аналитикой по датам
- Генерация QR-кодов для офлайн-материалов
- REST API для интеграции с внешними системами

---

## ✨ Возможности

| Функция | Описание |
|---------|----------|
| **Сокращение URL** | Создание уникальных коротких кодов (6 символов) для длинных ссылок |
| **Перенаправление** | Мгновенный редирект с короткой ссылки на оригинальный URL |
| **Аналитика кликов** | Подсчёт переходов с сохранением реферера, User-Agent и IP |
| **Статистика по датам** | График кликов за последние 7 дней для каждой ссылки |
| **QR-коды** | Автоматическая генерация PNG QR-кодов для каждой ссылки |
| **REST API** | Полноценное JSON API для создания и управления ссылками |
| **Web UI** | Интуитивный интерфейс для работы с ссылками |

---

## 🛠 Технологический стек

### Основные технологии
```
┌─────────────────────────────────────────────────────────────┐
│  PHP 8.4+        │  Symfony 8.0     │  SQLite 3           │
│  Типизированный  │  MVC фреймворк   │  Встраиваемая БД    │
│  язык            │                  │                     │
├─────────────────────────────────────────────────────────────┤
│  Doctrine ORM 3.6│  Twig            │  PHPUnit 13         │
│  ORM с атрибутами│  Шаблонизатор    │  Тестирование       │
├─────────────────────────────────────────────────────────────┤
│  Docker Compose  │  nginx           │  PHP-FPM            │
│  Контейнеризация │  Web-сервер      │  Приложение         │
└─────────────────────────────────────────────────────────────┘
```

### Зависимости

**Production:**
- `symfony/console` — CLI команды
- `symfony/framework-bundle` — ядро Symfony
- `symfony/dotenv` — управление окружением
- `symfony/yaml` — работа с YAML

**Development:**
- `doctrine/doctrine-bundle` — интеграция Doctrine
- `doctrine/doctrine-migrations-bundle` — миграции БД
- `doctrine/orm` — ORM
- `endroid/qr-code` — генерация QR-кодов
- `phpunit/phpunit` — тестирование
- `symfony/browser-kit` — тестирование контроллеров
- `symfony/css-selector` — CSS селекторы для тестов
- `symfony/maker-bundle` — генераторы кода
- `symfony/twig-bundle` — Twig интеграция

---

## 🏗 Архитектура

### Структура проекта

```
symfony-app/
├── bin/                        # Консольные скрипты
│   ├── console                 # Symfony CLI
│   └── phpunit                 # PHPUnit
├── config/                     # Конфигурация
│   ├── packages/               # Конфигурации пакетов
│   │   ├── doctrine.yaml       # Doctrine ORM
│   │   ├── framework.yaml      # Symfony framework
│   │   ├── routing.yaml        # Маршрутизация
│   │   └── twig.yaml           # Twig настройки
│   ├── routes/                 # Дополнительные маршруты
│   └── services.yaml           # DI контейнер
├── migrations/                 # Миграции Doctrine
├── public/                     # Веб-корень
│   └── index.php               # Entry point
├── src/
│   ├── Controller/             # HTTP контроллеры
│   │   ├── ApiController.php   # API endpoints
│   │   ├── LinkController.php  # Web UI контроллер
│   │   └── RedirectController.php # Редиректы
│   ├── Entity/                 # Doctrine сущности
│   │   ├── Link.php            # Сущность ссылки
│   │   └── ClickStat.php       # Статистика кликов
│   ├── Repository/             # Репозитории
│   │   ├── LinkRepository.php  # Репозиторий ссылок
│   │   └── ClickStatRepository.php # Репозиторий статистики
│   └── Service/                # Бизнес-логика
│       ├── LinkService.php     # Основной сервис
│       └── ApiLinkService.php  # API сервис
├── templates/                  # Twig шаблоны
│   ├── link/
│   │   ├── index.html.twig     # Главная страница
│   │   └── stats.html.twig     # Статистика
│   └── base.html.twig          # Базовый шаблон
├── tests/                      # PHPUnit тесты
│   ├── Controller/
│   │   └── ApiLinkServiceTest.php  # 7 тестов API
│   ├── Entity/
│   │   ├── ClickStatTest.php   # 10 тестов сущности
│   │   └── LinkTest.php        # 13 тестов сущности
│   └── Service/
│       └── LinkServiceTest.php # 18 тестов сервиса
├── var/                        # Кэш и данные
├── vendor/                     # Composer зависимости
├── compose.yaml                # Docker Compose
├── composer.json               # PHP зависимости
└── .env                        # Переменные окружения
```

### Архитектурная схема

```
┌─────────────────────────────────────────────────────────────────────┐
│                              Client                                 │
│                    (Browser / API Consumer)                         │
└─────────────────────────────────────────────────────────────────────┘
                                   │
                                   ▼
┌─────────────────────────────────────────────────────────────────────┐
│                         nginx (Docker)                              │
│                      Reverse Proxy / Static                         │
└─────────────────────────────────────────────────────────────────────┘
                                   │
                                   ▼
┌─────────────────────────────────────────────────────────────────────┐
│                        PHP-FPM (Docker)                             │
│                         Symfony 8.0 Application                     │
│  ┌──────────────────────────────────────────────────────────────┐  │
│  │                      Controllers Layer                        │  │
│  │  ┌─────────────────┐ ┌─────────────────┐ ┌─────────────────┐ │  │
│  │  │ ApiController   │ │ LinkController  │ │ RedirectCtrl    │ │  │
│  │  │ /api/*          │ │ /, /shorten     │ │ /{shortCode}    │ │  │
│  │  └────────┬────────┘ └────────┬────────┘ └────────┬────────┘ │  │
│  └───────────│───────────────────│───────────────────│──────────┘  │
│              │                   │                   │             │
│  ┌───────────▼───────────────────▼───────────────────▼──────────┐  │
│  │                      Service Layer                            │  │
│  │  ┌─────────────────────────┐ ┌─────────────────────────────┐ │  │
│  │  │ LinkService             │ │ ApiLinkService              │ │  │
│  │  │ • generateShortCode()   │ │ • createLinkResponse()      │ │  │
│  │  │ • createLink()          │ │ • getLinkResponse()         │ │  │
│  │  │ • recordClick()         │ │ • getStatsResponse()        │ │  │
│  │  │ • generateQrCode()      │ │ • errorResponse()           │ │  │
│  │  └────────────┬────────────┘ └─────────────────────────────┘ │  │
│  └───────────────│──────────────────────────────────────────────┘  │
│                  │                                                  │
│  ┌───────────────▼──────────────────────────────────────────────┐  │
│  │                    Repository Layer                           │  │
│  │  ┌─────────────────────┐ ┌─────────────────────────────────┐ │  │
│  │  │ LinkRepository      │ │ ClickStatRepository             │ │  │
│  │  │ • findOneByShortCode│ │ • getClicksByDate()             │ │  │
│  │  │ • findAllWithStats()│ │                                 │ │  │
│  │  └──────────┬──────────┘ └─────────────────────────────────┘ │  │
│  └─────────────│────────────────────────────────────────────────┘  │
│                │                                                    │
│  ┌─────────────▼────────────────────────────────────────────────┐  │
│  │                       Entity Layer                            │  │
│  │  ┌─────────────────────┐ ┌─────────────────────────────────┐ │  │
│  │  │ Link                │ │ ClickStat                       │ │  │
│  │  │ • id, originalUrl   │ │ • id, clickedAt                 │ │  │
│  │  │ • shortCode, clicks │ │ • referer, userAgent            │ │  │
│  │  │ • createdAt         │ │ • country, ipAddress, link      │ │  │
│  │  └─────────────────────┘ └─────────────────────────────────┘ │  │
│  └───────────────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────────────┘
                                   │
                                   ▼
┌─────────────────────────────────────────────────────────────────────┐
│                    SQLite 3 (файл var/data.db)                      │
│  ┌─────────────────────────────────────────────────────────────┐   │
│  │ links                                                       │   │
│  │ • id (PK)                                                   │   │
│  │ • originalUrl                                               │   │
│  │ • shortCode (UNQ)                                           │   │
│  │ • clicks                                                    │   │
│  │ • createdAt                                                 │   │
│  └─────────────────────────────────────────────────────────────┘   │
│  ┌─────────────────────────────────────────────────────────────┐   │
│  │ click_stats                                                 │   │
│  │ • id (PK)                                                   │   │
│  │ • clickedAt                                                 │   │
│  │ • referer, userAgent                                        │   │
│  │ • country, ipAddress                                        │   │
│  │ • link_id (FK → links.id)                                   │   │
│  └─────────────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────────────┘
```

### Поток данных

#### Создание ссылки (POST /api/shorten)
```
Request → ApiController::shorten() → ApiLinkService::createLinkResponse()
                                      ↓
                              LinkService::createLink()
                                      ↓
                              LinkRepository::persist()
                                      ↓
                              EntityManager::flush()
                                      ↓
Response JSON {success, data: {id, short_code, short_url, ...}}
```

#### Перенаправление (GET /{shortCode})
```
Request → RedirectController → LinkService::findOneByShortCode()
                                      ↓
                              LinkService::recordClick()
                                      ↓
                              ClickStat::persist()
                                      ↓
Response RedirectResponse (302) → Original URL
```

---

## 🚀 Быстрый старт

### Предварительные требования

| Компонент | Версия | Проверка |
|-----------|--------|----------|
| PHP | 8.4+ | `php -v` |
| Composer | 2.x | `composer -V` |
| Docker | 20.x+ | `docker --version` |
| Docker Compose | 2.x+ | `docker compose version` |

**Необходимые PHP расширения:**
- `ext-ctype`
- `ext-iconv`
- `ext-pdo`
- `ext-pdo_sqlite` (для SQLite)

### Шаг 1: Клонирование и установка зависимостей

```bash
# Перейдите в директорию проекта
cd D:\docker-projects\symfony-app\src

# Установите PHP зависимости
composer install
```

### Шаг 2: Настройка окружения

```bash
# Скопируйте файл окружения (если не существует)
cp .env .env.local

# Отредактируйте .env.local при необходимости
# По умолчанию используется SQLite:
# DATABASE_URL="sqlite:///%kernel.project_dir%/var/data.db"
```

### Шаг 3: Запуск Docker сервисов

```bash
# Запустите nginx и php-fpm в Docker
docker compose up -d

# Проверьте статус контейнеров
docker compose ps

# Просмотр логов (при необходимости)
docker compose logs -f
```

### Шаг 4: Инициализация базы данных

```bash
# Создайте базу данных SQLite
php bin/console doctrine:database:create

# Выполните миграции
php bin/console doctrine:migrations:migrate

# (Опционально) Загрузите fixtures для тестирования
php bin/console doctrine:fixtures:load
```

**Примечание:** SQLite создаёт файл `var/data.db` автоматически при выполнении первой миграции.

### Шаг 5: Запуск приложения

**Вариант A: Docker (рекомендуется)**
```bash
# Запустите nginx и php-fpm
docker compose up -d

# Приложение доступно на http://localhost:27000
```

**Вариант B: Symfony CLI**
```bash
symfony server:start
# Приложение доступно на https://127.0.0.1:8000
```

**Вариант C: PHP встроенный сервер**
```bash
php -S localhost:8000 -t public
# Приложение доступно на http://localhost:8000
```

### Шаг 6: Проверка работы

Откройте браузер и перейдите:
- **Главная страница:** `http://localhost:27000/` (Docker) или `http://localhost:8000/` (CLI)
- **API тест:** `curl -X POST http://localhost:27000/api/shorten -d '{"url":"https://example.com"}' -H "Content-Type: application/json"`

---

## 📡 API документация

### Обзор

API следует REST-конвенциям и возвращает ответы в формате JSON.

**Base URL:** `http://localhost:27000/api` (Docker) или `http://localhost:8000/api` (CLI)

### Аутентификация

В текущей версии API не требует аутентификации. Для production рекомендуется добавить:
- API Keys
- JWT токены
- OAuth 2.0

### Endpoints

#### 1. Создать сокращённую ссылку

```http
POST /api/shorten
Content-Type: application/json
```

**Request Body:**
```json
{
  "url": "https://example.com/very/long/url"
}
```

**Response 200 OK:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "original_url": "https://example.com/very/long/url",
    "short_code": "aB3xY9",
    "short_url": "http://localhost:8000/aB3xY9",
    "clicks": 0,
    "created_at": "2026-03-25 10:30:00"
  }
}
```

**Response 400 Bad Request:**
```json
{
  "error": "URL is required"
}
```

```json
{
  "error": "Invalid URL"
}
```

**cURL пример:**
```bash
curl -X POST http://localhost:8000/api/shorten \
  -H "Content-Type: application/json" \
  -d '{"url":"https://example.com"}'
```

**PHP пример:**
```php
$ch = curl_init('http://localhost:8000/api/shorten');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['url' => 'https://example.com']));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);
```

**JavaScript пример:**
```javascript
fetch('http://localhost:8000/api/shorten', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({ url: 'https://example.com' })
})
  .then(res => res.json())
  .then(data => console.log(data));
```

---

#### 2. Получить информацию о ссылке

```http
GET /api/link/{shortCode}
```

**Path Parameters:**
| Параметр | Тип | Описание |
|----------|-----|----------|
| `shortCode` | string | Уникальный код ссылки (6 символов) |

**Response 200 OK:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "original_url": "https://example.com",
    "short_code": "aB3xY9",
    "clicks": 42,
    "created_at": "2026-03-25 10:30:00"
  }
}
```

**Response 404 Not Found:**
```json
{
  "error": "Link not found"
}
```

**cURL пример:**
```bash
curl http://localhost:8000/api/link/aB3xY9
```

---

#### 3. Получить общую статистику

```http
GET /api/stats
```

**Response 200 OK:**
```json
{
  "success": true,
  "data": {
    "total_links": 150,
    "total_clicks": 3542
  }
}
```

**cURL пример:**
```bash
curl http://localhost:8000/api/stats
```

---

### Web Endpoints (не API)

| Метод | Маршрут | Описание |
|-------|---------|----------|
| GET | `/` | Главная страница со списком всех ссылок |
| POST | `/shorten` | Форма создания ссылки (Web UI) |
| GET | `/{shortCode}` | Перенаправление на оригинальный URL |
| GET | `/stats/{shortCode}` | Страница статистики ссылки |
| GET | `/qr/{shortCode}` | PNG изображение QR-кода |

---

## 🗄 Структура базы данных

### Схема данных

```
┌─────────────────────────────────────┐
│              links                  │
├─────────────────────────────────────┤
│ id              │ INTEGER PRIMARY   │
│ original_url    │ VARCHAR(2048)     │
│ short_code      │ VARCHAR(10) UNIQUE│
│ clicks          │ INTEGER DEFAULT 0 │
│ created_at      │ TIMESTAMP         │
└─────────────────────────────────────┘
                    │
                    │ 1:N
                    ▼
┌─────────────────────────────────────┐
│           click_stats               │
├─────────────────────────────────────┤
│ id              │ INTEGER PRIMARY   │
│ clicked_at      │ TIMESTAMP         │
│ referer         │ VARCHAR(2048)     │
│ user_agent      │ VARCHAR(512)      │
│ country         │ VARCHAR(100)      │
│ ip_address      │ VARCHAR(45)       │
│ link_id         │ INTEGER FK        │
└─────────────────────────────────────┘
```

### Таблица `links`

| Колонка | Тип | Nullable | Default | Описание |
|---------|-----|----------|---------|----------|
| `id` | INTEGER | NO | AUTO INCREMENT | Первичный ключ |
| `original_url` | VARCHAR(2048) | NO | — | Оригинальный URL |
| `short_code` | VARCHAR(10) | NO | — | Уникальный короткий код |
| `clicks` | INTEGER | NO | 0 | Счётчик переходов |
| `created_at` | TIMESTAMP | NO | CURRENT_TIMESTAMP | Дата создания |

**Индексы:**
- `PRIMARY KEY (id)`
- `UNIQUE INDEX (short_code)`

### Таблица `click_stats`

| Колонка | Тип | Nullable | Default | Описание |
|---------|-----|----------|---------|----------|
| `id` | INTEGER | NO | AUTO INCREMENT | Первичный ключ |
| `clicked_at` | TIMESTAMP | NO | CURRENT_TIMESTAMP | Время клика |
| `referer` | VARCHAR(2048) | YES | NULL | HTTP Referer |
| `user_agent` | VARCHAR(512) | YES | NULL | User-Agent строка |
| `country` | VARCHAR(100) | YES | NULL | Страна (будущее расширение) |
| `ip_address` | VARCHAR(45) | YES | NULL | IP адрес клиента |
| `link_id` | INTEGER | NO | — | Внешний ключ на links.id |

**Индексы:**
- `PRIMARY KEY (id)`
- `INDEX (link_id)`
- `INDEX (clicked_at)`

### Миграции

Миграции находятся в директории `migrations/`. Для управления миграциями:

```bash
# Создать новую миграцию
php bin/console make:migration

# Выполнить все миграции
php bin/console doctrine:migrations:migrate

# Откатить последнюю миграцию
php bin/console doctrine:migrations:migrate prev

# Просмотреть статус миграций
php bin/console doctrine:migrations:status
```

---

## 🧪 Тестирование

### Конфигурация тестирования

- **Фреймворк:** PHPUnit 13
- **База данных:** SQLite (изолированная, файл `var/data_test.db`)
- **Конфигурация:** `phpunit.xml.dist`
- **Окружение:** `APP_ENV=test`

### Запуск тестов

```bash
# Запустить все тесты
php bin/phpunit

# Запустить с выводом прогресса
php bin/phpunit --testdox

# Запустить конкретный тест-класс
php bin/phpunit tests/Service/LinkServiceTest.php

# Запустить тест по имени
php bin/phpunit --filter=testCreateLink

# Запустить с отчётом о покрытии
php bin/phpunit --coverage-html var/coverage

# Запустить с XDebug (подробный отчёт)
php -d xdebug.mode=coverage bin/phpunit --coverage-text
```

### Пирамида тестирования

Приложение следует классической пирамиде тестирования:

```
                    ┌─────────────┐
                    │   E2E       │  Минимум (нет автотестов)
                    │   тесты     │
                ┌───┴─────────────┴───┐
                │   Integration       │  31 тест (39%)
                │   (интеграционные)  │  с реальной БД
            ┌───┴───────────────────┴───┐
            │       Unit                │  48 тестов (61%)
            │   (изолированные)         │  с моками
            └───────────────────────────┘
```

### Типы тестов

#### 1. Unit-тесты (48 тестов)

**Назначение:** Проверка изолированной бизнес-логики без внешних зависимостей.

**Особенности:**
- Используют моки (MockObject) для зависимостей
- Не требуют базы данных
- Быстрые (~0.1 сек на тест)
- Тестируют отдельные классы

| Файл | Тестов | Объект тестирования |
|------|--------|---------------------|
| `tests/Service/LinkServiceTest.php` | 18 | Сервис `LinkService` |
| `tests/Entity/LinkTest.php` | 13 | Сущность `Link` |
| `tests/Entity/ClickStatTest.php` | 10 | Сущность `ClickStat` |
| `tests/Controller/ApiLinkServiceTest.php` | 7 | API сервис `ApiLinkService` |

**Пример Unit-теста:**
```php
#[CoversClass(LinkService::class)]
class LinkServiceTest extends TestCase
{
    private LinkRepository|MockObject $linkRepository;
    private LinkService $linkService;

    protected function setUp(): void
    {
        $this->linkRepository = $this->createMock(LinkRepository::class);
        $this->linkService = new LinkService(
            $this->createMock(EntityManagerInterface::class),
            $this->linkRepository,
            $this->createMock(ClickStatRepository::class),
            $this->createMock(RequestStack::class)
        );
    }

    public function testGenerateShortCodeReturnsUniqueCode(): void
    {
        $this->linkRepository
            ->method('findOneByShortCode')
            ->willReturn(null);

        $code = $this->linkService->generateShortCode();

        $this->assertEquals(6, strlen($code));
        $this->assertMatchesRegularExpression('/^[a-zA-Z0-9]+$/', $code);
    }
}
```

#### 2. Integration-тесты (31 тест)

**Назначение:** Проверка взаимодействия компонентов с реальной базой данных.

**Особенности:**
- Расширяют `WebTestCase` (Symfony)
- Используют реальную SQLite БД (очищается перед каждым тестом)
- Тестируют HTTP-запросы через KernelBrowser
- Медленнее Unit (~0.5-2 сек на тест)

| Файл | Тестов | Объект тестирования |
|------|--------|---------------------|
| `tests/Controller/ApiControllerTest.php` | 11 | API endpoints (`/api/*`) |
| `tests/Controller/LinkControllerTest.php` | 11 | Web UI контроллер |
| `tests/Controller/RedirectControllerTest.php` | 9 | Перенаправления |

**Пример Integration-теста:**
```php
class ApiControllerTest extends WebTestCase
{
    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        
        // Очищаем БД перед каждым тестом
        $container = static::getContainer();
        $entityManager = $container->get(EntityManagerInterface::class);
        $entityManager->getConnection()->executeStatement('DELETE FROM click_stats');
        $entityManager->getConnection()->executeStatement('DELETE FROM links');
        $entityManager->flush();
    }

    public function testShortenWithValidJsonUrl(): void
    {
        $this->client->request(
            'POST',
            '/api/shorten',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['url' => 'https://example.com/test'])
        );

        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('content-type', 'application/json');

        $response = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertTrue($response['success']);
        $this->assertArrayHasKey('short_code', $response['data']);
    }
}
```

### Структура тестов

```
tests/
├── bootstrap.php                   # Загрузчик тестов
├── Controller/
│   ├── ApiControllerTest.php       # 11 тестов (API интеграция)
│   ├── ApiLinkServiceTest.php      # 7 тестов (API сервис, unit)
│   ├── LinkControllerTest.php      # 11 тестов (Web UI интеграция)
│   └── RedirectControllerTest.php  # 9 тестов (редиректы интеграция)
├── Entity/
│   ├── ClickStatTest.php           # 10 тестов (сущность, unit)
│   └── LinkTest.php                # 13 тестов (сущность, unit)
└── Service/
    └── LinkServiceTest.php         # 18 тестов (сервис, unit)
```

### Статистика тестов

| Метрика | Значение |
|---------|----------|
| **Всего тестов** | 79 |
| **Всего assertions** | 191 |
| **Unit-тесты** | 48 (61%) |
| **Integration-тесты** | 31 (39%) |
| **Среднее время выполнения** | ~30-35 сек |
| **Покрытие контроллеров** | ~95% |
| **Покрытие сервисов** | ~90% |
| **Покрытие сущностей** | ~95% |

### Детальная статистика по файлам

| Файл | Тип | Тестов | Assertions | Время |
|------|-----|--------|------------|-------|
| `LinkServiceTest.php` | Unit | 18 | ~45 | ~2 сек |
| `LinkTest.php` | Unit | 13 | ~30 | ~1 сек |
| `ClickStatTest.php` | Unit | 10 | ~25 | ~1 сек |
| `ApiLinkServiceTest.php` | Unit | 7 | ~20 | ~1 сек |
| `ApiControllerTest.php` | Integration | 11 | ~30 | ~8 сек |
| `LinkControllerTest.php` | Integration | 11 | ~25 | ~8 сек |
| `RedirectControllerTest.php` | Integration | 9 | ~16 | ~8 сек |

### Покрытие кода

Для запуска с отчётом о покрытии:

```bash
# HTML отчёт (открыть в браузере)
php bin/phpunit --coverage-html var/coverage

# Текстовый отчёт в консоль
php bin/phpunit --coverage-text

# Clover XML для CI/CD
php bin/phpunit --coverage-clover=coverage.xml
```

**Целевые показатели покрытия:**
- Контроллеры: ≥90%
- Сервисы: ≥85%
- Сущности: ≥90%
- Репозитории: ≥80%

### Моки и стабы

В Unit-тестах используются моки для следующих зависимостей:

| Мокируемый класс | Описание | Методы |
|------------------|----------|--------|
| `EntityManagerInterface` | ORM менеджер | `persist()`, `flush()` |
| `LinkRepository` | Репозиторий ссылок | `findOneByShortCode()`, `findAllWithStats()` |
| `ClickStatRepository` | Репозиторий статистики | `getClicksByDate()` |
| `RequestStack` | HTTP запросы | `getCurrentRequest()` |

### CI/CD интеграция

```yaml
# .github/workflows/tests.yml
name: Tests

on: [push, pull_request]

jobs:
  tests:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4

      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.4'
          coverage: xdebug

      - name: Install dependencies
        run: composer install --no-progress

      - name: Run tests
        run: php bin/phpunit --coverage-clover=coverage.xml

      - name: Upload coverage
        uses: codecov/codecov-action@v4
        with:
          files: coverage.xml
```

---

## ⚙️ Переменные окружения

### Основные переменные

| Переменная | Описание | По умолчанию | Пример |
|------------|----------|--------------|--------|
| `APP_ENV` | Окружение приложения | `dev` | `dev`, `test`, `prod` |
| `APP_SECRET` | Секретный ключ для сессий, токенов | — | `a1b2c3d4e5f6...` |
| `APP_SHARE_DIR` | Директория для общих данных | `var/share` | `var/share` |
| `DEFAULT_URI` | URI для генерации URL в CLI | `http://localhost` | `https://example.com` |

### База данных

| Переменная | Описание | По умолчанию |
|------------|----------|--------------|
| `DATABASE_URL` | DSN подключения к БД | `sqlite:///var/data.db` |

**Примеры DATABASE_URL:**

```ini
# SQLite (development / default)
DATABASE_URL="sqlite:///%kernel.project_dir%/var/data.db"

# SQLite (абсолютный путь)
DATABASE_URL="sqlite:///var/data/app.db"

# PostgreSQL (при необходимости)
DATABASE_URL="postgresql://app:!ChangeMe!@127.0.0.1:5432/app?serverVersion=16&charset=utf8"

# MySQL (при необходимости)
DATABASE_URL="mysql://app:!ChangeMe!@127.0.0.1:3306/app?serverVersion=10.11.2-MariaDB&charset=utf8mb4"
```

### Docker переменные (compose.yaml)

| Переменная | Описание | По умолчанию |
|------------|----------|--------------|
| `NGINX_PORT` | Порт nginx | `27000` |
| `PHP_FPM_VERSION` | Версия PHP-FPM | `8.4` |

### Файлы окружения

Приложение загружает файлы в следующем порядке (последний имеет приоритет):

```
1. .env                    # Базовые значения по умолчанию
2. .env.local              # Локальные переопределения (в .gitignore)
3. .env.$APP_ENV           # Специфичные для окружения (dev, test, prod)
4. .env.$APP_ENV.local     # Локальные для окружения (в .gitignore)
```

**Пример структуры:**

```ini
# .env (базовый)
APP_ENV=dev
DATABASE_URL="sqlite:///%kernel.project_dir%/var/data.db"

# .env.dev (разработка - можно использовать другую БД)
DATABASE_URL="sqlite:///%kernel.project_dir%/var/data.dev.db"

# .env.test (тесты)
APP_ENV=test
DATABASE_URL="sqlite:///%kernel.project_dir%/var/data.test.db"

# .env.local (локальное, не коммитить)
APP_SECRET=my_local_secret
```

### Компиляция для production

```bash
# Скомпилировать .env для production
composer dump-env prod

# Создать оптимизированный autoload
composer dump-autoload --classmap-authoritative --no-dev
```

---

## 🤝 Вклад в проект

### Настройка окружения для разработки

```bash
# Форкните репозиторий и склонируйте
git clone git@github.com:your-username/symfony-url-shortener.git
cd symfony-url-shortener

# Установите зависимости
composer install

# Запустите Docker сервисы
docker compose up -d

# Создайте тестовую БД
php bin/console doctrine:database:create --env=test

# Запустите тесты для проверки
php bin/phpunit
```

### Процесс Pull Request

1. Создайте ветку от `main`: `git checkout -b feature/your-feature`
2. Внесите изменения и напишите тесты
3. Убедитесь что все тесты проходят: `php bin/phpunit`
4. Проверьте код-стиль (PSR-12)
5. Создайте Pull Request с описанием изменений

### Стандарты кода

- **PSR-4** — автозагрузка
- **PSR-12** — стиль кода
- **Типизация** — строгая типизация PHP 8.4
- **Атрибуты** — для маппинга Doctrine и маршрутизации
- **Внедрение зависимостей** — через конструктор

### Написание документации

- Обновляйте README.md при добавлении новых функций
- Документируйте public методы PHPDoc
- Добавляйте примеры использования в API документацию

---

## 📄 Лицензия

Proprietary. Все права защищены.

---

## 📞 Поддержка

- **Issues:** [GitHub Issues](https://github.com/your-org/symfony-url-shortener/issues)
- **Документация:** Этот файл

---

*Последнее обновление: 25 марта 2026*

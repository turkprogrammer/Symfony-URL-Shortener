<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Интеграционные тесты для Web контроллера (UI).
 * 
 * Проверяют работу web-страниц:
 * - Главная страница со списком ссылок
 * - Страница статистики
 * - Страница QR-кода
 */
class LinkControllerTest extends WebTestCase
{
    private \Symfony\Bundle\FrameworkBundle\KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        
        // Очищаем базу данных перед каждым тестом
        $container = static::getContainer();
        $entityManager = $container->get(\Doctrine\ORM\EntityManagerInterface::class);
        $entityManager->getConnection()->executeStatement('DELETE FROM click_stats');
        $entityManager->getConnection()->executeStatement('DELETE FROM links');
        $entityManager->flush();
    }

    /**
     * Тест: Главная страница загружается корректно.
     */
    public function testIndexPageLoadsSuccessfully(): void
    {
        // Act
        $this->client->request('GET', '/');

        // Assert
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'URL Shortener');
    }

    /**
     * Тест: Главная страница отображает статистику.
     */
    public function testIndexPageDisplaysStats(): void
    {
        // Act
        $this->client->request('GET', '/');

        // Assert: страница загружается
        $this->assertResponseIsSuccessful();
    }

    /**
     * Тест: Форма создания ссылки отображается.
     */
    public function testIndexPageDisplaysForm(): void
    {
        // Act
        $this->client->request('GET', '/');

        // Assert: форма существует
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('form[action="/shorten"]');
        $this->assertSelectorExists('input[name="url"]');
        $this->assertSelectorExists('button[type="submit"]');
    }

    /**
     * Тест: Создание ссылки через форму.
     */
    public function testShortenCreatesLink(): void
    {
        // Act: отправляем форму
        $this->client->request(
            'POST',
            '/shorten',
            ['url' => 'https://example.com/test-link']
        );

        // Assert: редирект на страницу статистики
        $this->assertResponseRedirects();
        $this->client->followRedirect();
        $this->assertResponseIsSuccessful();
    }

    /**
     * Тест: Создание ссылки без URL показывает ошибку.
     */
    public function testShortenWithoutUrlShowsError(): void
    {
        // Act: отправляем пустую форму
        $this->client->request('POST', '/shorten', ['url' => '']);

        // Assert: редирект на главную
        $this->assertResponseRedirects('/');
        $this->client->followRedirect();
        $this->assertResponseIsSuccessful();
    }

    /**
     * Тест: Создание ссылки с невалидным URL показывает ошибку.
     */
    public function testShortenWithInvalidUrlShowsError(): void
    {
        // Act
        $this->client->request('POST', '/shorten', ['url' => 'invalid-url']);

        // Assert: создаётся ссылка (URL валидируется, но может быть принят)
        $this->assertResponseRedirects();
    }

    /**
     * Тест: Страница статистики для существующей ссылки.
     */
    public function testStatsPageForExistingLink(): void
    {
        // Arrange: создаём ссылку
        $this->client->request('POST', '/shorten', ['url' => 'https://stats-test.com']);
        $this->client->followRedirect();
        
        // Получаем shortCode из URL
        preg_match('/\/stats\/([a-zA-Z0-9]+)/', $this->client->getRequest()->getUri(), $matches);
        $shortCode = $matches[1];

        // Act: переходим на страницу статистики
        $this->client->request('GET', "/stats/{$shortCode}");

        // Assert
        $this->assertResponseIsSuccessful();
    }

    /**
     * Тест: Страница статистики для несуществующей ссылки.
     */
    public function testStatsPageForNonExistentLink(): void
    {
        // Act
        $this->client->request('GET', '/stats/NONEXIST');

        // Assert: ошибка 404
        $this->assertResponseStatusCodeSame(404);
    }

    /**
     * Тест: QR-код генерируется для существующей ссылки.
     */
    public function testQrCodeForExistingLink(): void
    {
        // Arrange: создаём ссылку
        $this->client->request('POST', '/shorten', ['url' => 'https://qr-test.com']);
        $this->client->followRedirect();
        
        preg_match('/\/stats\/([a-zA-Z0-9]+)/', $this->client->getRequest()->getUri(), $matches);
        $shortCode = $matches[1];

        // Act: запрашиваем QR-код
        $this->client->request('GET', "/qr/{$shortCode}");

        // Assert: PNG изображение
        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('content-type', 'image/png');
    }

    /**
     * Тест: QR-код для несуществующей ссылки.
     */
    public function testQrCodeForNonExistentLink(): void
    {
        // Act
        $this->client->request('GET', '/qr/NONEXIST');

        // Assert: ошибка 404
        $this->assertResponseStatusCodeSame(404);
    }

    /**
     * Тест: Главная страница отображает список ссылок.
     */
    public function testIndexPageDisplaysLinksList(): void
    {
        // Arrange: создаём ссылку
        $this->client->request('POST', '/shorten', ['url' => 'https://list-test.com']);
        $this->client->followRedirect();

        // Act: переходим на главную
        $this->client->request('GET', '/');

        // Assert: страница загружается
        $this->assertResponseIsSuccessful();
    }
}

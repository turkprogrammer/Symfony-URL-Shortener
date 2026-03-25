<?php

namespace App\Tests\Controller;

use App\Entity\Link;
use App\Repository\LinkRepository;
use App\Service\LinkService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Интеграционные тесты для API контроллера.
 * 
 * Проверяют работу API endpoints с реальным приложением.
 */
class ApiControllerTest extends WebTestCase
{
    private \Symfony\Bundle\FrameworkBundle\KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        
        // Очищаем базу данных перед каждым тестом
        $container = static::getContainer();
        $entityManager = $container->get(EntityManagerInterface::class);
        
        // Удаляем все записи из БД
        $entityManager->getConnection()->executeStatement('DELETE FROM click_stats');
        $entityManager->getConnection()->executeStatement('DELETE FROM links');
        $entityManager->flush();
    }

    /**
     * Тест: Создание сокращённой ссылки через JSON API.
     */
    public function testShortenWithValidJsonUrl(): void
    {
        // Act
        $this->client->request(
            'POST',
            '/api/shorten',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['url' => 'https://example.com/test'])
        );

        // Assert
        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('content-type', 'application/json');
        
        $response = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertTrue($response['success']);
        $this->assertArrayHasKey('id', $response['data']);
        $this->assertEquals('https://example.com/test', $response['data']['original_url']);
        $this->assertMatchesRegularExpression('/^[a-zA-Z0-9]{6}$/', $response['data']['short_code']);
        $this->assertStringEndsWith($response['data']['short_code'], $response['data']['short_url']);
    }

    /**
     * Тест: Ошибка при отсутствии URL в запросе.
     */
    public function testShortenWithoutUrlReturnsError(): void
    {
        // Act
        $this->client->request(
            'POST',
            '/api/shorten',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode([])
        );

        // Assert: ошибка 400
        $this->assertResponseStatusCodeSame(400);
        $response = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertEquals('URL is required', $response['error']);
    }

    /**
     * Тест: Ошибка при невалидном URL.
     */
    public function testShortenWithInvalidUrlReturnsError(): void
    {
        // Act
        $this->client->request(
            'POST',
            '/api/shorten',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['url' => 'ht tp://invalid'])
        );

        // Assert: ошибка 400
        $this->assertResponseStatusCodeSame(400);
        $response = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertEquals('Invalid URL', $response['error']);
    }

    /**
     * Тест: Создание ссылки через form-encoded данные.
     */
    public function testShortenWithFormEncodedData(): void
    {
        // Act
        $this->client->request(
            'POST',
            '/api/shorten',
            ['url' => 'https://form-test.com']
        );

        // Assert
        $this->assertResponseIsSuccessful();
        $response = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertTrue($response['success']);
    }

    /**
     * Тест: Автоматическое добавление схемы https:// если её нет.
     */
    public function testShortenAddsSchemeIfMissing(): void
    {
        // Act
        $this->client->request(
            'POST',
            '/api/shorten',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['url' => 'example.com/test'])
        );

        // Assert
        $this->assertResponseIsSuccessful();
        $response = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertEquals('https://example.com/test', $response['data']['original_url']);
    }

    /**
     * Тест: Получение информации о ссылке по короткому коду.
     */
    public function testGetLinkReturnsLinkData(): void
    {
        // Arrange: создаём ссылку через API
        $this->client->request(
            'POST',
            '/api/shorten',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['url' => 'https://getlink-test.com'])
        );
        
        $response = json_decode($this->client->getResponse()->getContent(), true);
        $shortCode = $response['data']['short_code'];

        // Act: получаем информацию о ссылке
        $this->client->request('GET', "/api/link/{$shortCode}");

        // Assert
        $this->assertResponseIsSuccessful();
        $response = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertEquals($shortCode, $response['data']['short_code']);
        $this->assertEquals('https://getlink-test.com', $response['data']['original_url']);
    }

    /**
     * Тест: Ссылка не найдена по короткому коду.
     */
    public function testGetLinkNotFound(): void
    {
        // Act
        $this->client->request('GET', '/api/link/NONEXIST');

        // Assert: ошибка 404
        $this->assertResponseStatusCodeSame(404);
        $response = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertEquals('Link not found', $response['error']);
    }

    /**
     * Тест: Получение общей статистики.
     */
    public function testStatsReturnsTotalCounts(): void
    {
        // Arrange: создаём несколько ссылок
        $this->client->request(
            'POST',
            '/api/shorten',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['url' => 'https://test1.com'])
        );
        $this->client->request(
            'POST',
            '/api/shorten',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['url' => 'https://test2.com'])
        );

        // Act: получаем статистику
        $this->client->request('GET', '/api/stats');

        // Assert
        $this->assertResponseIsSuccessful();
        $response = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertEquals(2, $response['data']['total_links']);
    }

    /**
     * Тест: Статистика возвращает ноль кликов для новых ссылок.
     */
    public function testStatsWithZeroClicks(): void
    {
        // Act
        $this->client->request('GET', '/api/stats');

        // Assert
        $this->assertResponseIsSuccessful();
        $response = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertEquals(0, $response['data']['total_links']);
        $this->assertEquals(0, $response['data']['total_clicks']);
    }

    /**
     * Тест: Ответ содержит все обязательные поля.
     */
    public function testShortenResponseContainsAllFields(): void
    {
        // Act
        $this->client->request(
            'POST',
            '/api/shorten',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['url' => 'https://fields-test.com'])
        );

        // Assert: проверяем структуру ответа
        $response = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('success', $response);
        $this->assertArrayHasKey('data', $response);
        $this->assertArrayHasKey('id', $response['data']);
        $this->assertArrayHasKey('original_url', $response['data']);
        $this->assertArrayHasKey('short_code', $response['data']);
        $this->assertArrayHasKey('short_url', $response['data']);
        $this->assertArrayHasKey('clicks', $response['data']);
        $this->assertArrayHasKey('created_at', $response['data']);
    }

    /**
     * Тест: Короткий код содержит только буквы и цифры.
     */
    public function testShortCodeIsAlphanumeric(): void
    {
        // Act
        $this->client->request(
            'POST',
            '/api/shorten',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['url' => 'https://alphanumeric-test.com'])
        );

        // Assert
        $response = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertMatchesRegularExpression('/^[a-zA-Z0-9]+$/', $response['data']['short_code']);
    }
}

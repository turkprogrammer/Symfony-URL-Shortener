<?php

namespace App\Tests\Controller;

use App\Entity\Link;
use App\Service\ApiLinkService;
use App\Service\LinkService;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * Тесты для API сервиса (логика API контроллера).
 * 
 * Проверяют формирование JSON-ответов для API endpoints.
 * Тестируется сервис ApiLinkService, а не контроллер,
 * что позволяет избежать зависимости от Symfony контейнера.
 */
#[CoversClass(ApiLinkService::class)]
class ApiLinkServiceTest extends TestCase
{
    private LinkService&MockObject $linkService;
    private ApiLinkService $apiService;

    protected function setUp(): void
    {
        $this->linkService = $this->createMock(LinkService::class);
        $this->apiService = new ApiLinkService($this->linkService);
    }

    /**
     * Тест: Формирование успешного ответа о создании ссылки.
     * 
     * @return void
     */
    public function testCreateLinkResponse(): void
    {
        // Arrange
        $link = new Link();
        $link->setId(1);
        $link->setOriginalUrl('https://example.com/test');
        $link->setShortCode('abc123');
        $link->setClicks(0);
        $link->setCreatedAt(new \DateTimeImmutable());

        $this->linkService
            ->expects($this->once())
            ->method('createLink')
            ->with('https://example.com/test')
            ->willReturn($link);

        // Act
        $response = $this->apiService->createLinkResponse('https://example.com/test', 'http://localhost');

        // Assert
        $this->assertEquals(200, $response->getStatusCode());
        $data = json_decode($response->getContent(), true);
        $this->assertTrue($data['success']);
        $this->assertEquals('abc123', $data['data']['short_code']);
        $this->assertEquals('http://localhost/abc123', $data['data']['short_url']);
    }

    /**
     * Тест: Формирование ответа о найденной ссылке.
     * 
     * @return void
     */
    public function testGetLinkResponse(): void
    {
        // Arrange
        $link = new Link();
        $link->setId(1);
        $link->setOriginalUrl('https://example.com');
        $link->setShortCode('abc123');
        $link->setClicks(5);

        $this->linkService
            ->expects($this->once())
            ->method('findOneByShortCode')
            ->with('abc123')
            ->willReturn($link);

        // Act
        $response = $this->apiService->getLinkResponse('abc123', 'http://localhost');

        // Assert
        $this->assertEquals(200, $response->getStatusCode());
        $data = json_decode($response->getContent(), true);
        $this->assertEquals('abc123', $data['data']['short_code']);
    }

    /**
     * Тест: Формирование ответа когда ссылка не найдена.
     * 
     * @return void
     */
    public function testGetLinkResponseNotFound(): void
    {
        // Arrange
        $this->linkService
            ->expects($this->once())
            ->method('findOneByShortCode')
            ->with('notfound')
            ->willReturn(null);

        // Act
        $response = $this->apiService->getLinkResponse('notfound', 'http://localhost');

        // Assert: 404 ошибка
        $this->assertEquals(404, $response->getStatusCode());
        $data = json_decode($response->getContent(), true);
        $this->assertEquals('Link not found', $data['error']);
    }

    /**
     * Тест: Формирование ответа с общей статистикой.
     * 
     * @return void
     */
    public function testGetStatsResponse(): void
    {
        // Arrange
        $this->linkService
            ->expects($this->once())
            ->method('countTotalLinks')
            ->willReturn(10);
        $this->linkService
            ->expects($this->once())
            ->method('countTotalClicks')
            ->willReturn(50);

        // Act
        $response = $this->apiService->getStatsResponse();

        // Assert
        $this->assertEquals(200, $response->getStatusCode());
        $data = json_decode($response->getContent(), true);
        $this->assertEquals(10, $data['data']['total_links']);
        $this->assertEquals(50, $data['data']['total_clicks']);
    }

    /**
     * Тест: Формирование ответа об ошибке.
     * 
     * @return void
     */
    public function testErrorResponse(): void
    {
        // Act
        $response = $this->apiService->errorResponse('Test error', 400);

        // Assert
        $this->assertEquals(400, $response->getStatusCode());
        $data = json_decode($response->getContent(), true);
        $this->assertEquals('Test error', $data['error']);
    }

    /**
     * Тест: Ответ содержит все обязательные поля.
     * 
     * @return void
     */
    public function testCreateLinkResponseContainsAllFields(): void
    {
        // Arrange
        $link = new Link();
        $link->setId(1);
        $link->setShortCode('abc123');
        $link->setClicks(0);
        $link->setCreatedAt(new \DateTimeImmutable());

        $this->linkService
            ->expects($this->once())
            ->method('createLink')
            ->willReturn($link);

        // Act
        $response = $this->apiService->createLinkResponse('https://example.com', 'http://localhost');

        // Assert: проверяем структуру ответа
        $data = json_decode($response->getContent(), true);
        $this->assertArrayHasKey('success', $data);
        $this->assertArrayHasKey('data', $data);
        $this->assertArrayHasKey('id', $data['data']);
        $this->assertArrayHasKey('original_url', $data['data']);
        $this->assertArrayHasKey('short_code', $data['data']);
        $this->assertArrayHasKey('short_url', $data['data']);
        $this->assertArrayHasKey('clicks', $data['data']);
        $this->assertArrayHasKey('created_at', $data['data']);
    }

    /**
     * Тест: Короткий код в ответе содержит только буквы и цифры.
     * 
     * @return void
     */
    public function testShortCodeIsAlphanumeric(): void
    {
        // Arrange
        $link = new Link();
        $link->setId(1);
        $link->setShortCode('aB3xY9');

        $this->linkService
            ->expects($this->once())
            ->method('createLink')
            ->willReturn($link);

        // Act
        $response = $this->apiService->createLinkResponse('https://example.com', 'http://localhost');

        // Assert
        $data = json_decode($response->getContent(), true);
        $this->assertMatchesRegularExpression('/^[a-zA-Z0-9]+$/', $data['data']['short_code']);
    }
}

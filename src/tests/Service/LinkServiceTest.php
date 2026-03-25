<?php

namespace App\Tests\Service;

use App\Entity\ClickStat;
use App\Entity\Link;
use App\Repository\ClickStatRepository;
use App\Repository\LinkRepository;
use App\Service\LinkService;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * Тесты для сервиса работы со ссылками LinkService.
 * 
 * Проверяют бизнес-логику сервиса:
 * - Генерация уникальных коротких кодов
 * - Создание ссылок
 * - Поиск ссылок по короткому коду
 * - Подсчёт кликов и статистики
 * - Генерация QR-кодов
 */
#[CoversClass(LinkService::class)]
class LinkServiceTest extends TestCase
{
    private EntityManagerInterface|MockObject $entityManager;
    private LinkRepository|MockObject $linkRepository;
    private ClickStatRepository|MockObject $clickStatRepository;
    private RequestStack|MockObject $requestStack;
    private LinkService $linkService;

    protected function setUp(): void
    {
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->linkRepository = $this->createMock(LinkRepository::class);
        $this->clickStatRepository = $this->createMock(ClickStatRepository::class);
        $this->requestStack = $this->createMock(RequestStack::class);

        $this->linkService = new LinkService(
            $this->entityManager,
            $this->linkRepository,
            $this->clickStatRepository,
            $this->requestStack
        );
    }

    /**
     * Тест: Генерация короткого кода возвращает уникальную строку.
     */
    public function testGenerateShortCodeReturnsUniqueCode(): void
    {
        // Arrange: мок возвращает null (код свободен)
        $this->linkRepository
            ->method('findOneByShortCode')
            ->willReturn(null);

        // Act
        $code = $this->linkService->generateShortCode();

        // Assert: код - строка из 6 символов, только буквы и цифры
        $this->assertIsString($code);
        $this->assertEquals(6, strlen($code));
        $this->assertMatchesRegularExpression('/^[a-zA-Z0-9]+$/', $code);
    }

    /**
     * Тест: Генерация нового кода при коллизии (код уже существует).
     */
    public function testGenerateShortCodeGeneratesNewCodeIfExists(): void
    {
        // Arrange: первый код существует, второй - нет
        $existingLink = new Link();
        $existingLink->setShortCode('ABC123');

        $this->linkRepository
            ->method('findOneByShortCode')
            ->willReturnOnConsecutiveCalls($existingLink, null);

        // Act
        $code = $this->linkService->generateShortCode();

        // Assert: код отличается от существующего
        $this->assertNotEquals('ABC123', $code);
        $this->assertIsString($code);
    }

    /**
     * Тест: Создание новой ссылки с сохранением в БД.
     */
    public function testCreateLink(): void
    {
        // Arrange
        $originalUrl = 'https://example.com/long-url';

        $this->linkRepository
            ->method('findOneByShortCode')
            ->willReturn(null);

        $this->entityManager
            ->expects($this->once())
            ->method('persist')
            ->with($this->isInstanceOf(Link::class));

        $this->entityManager
            ->expects($this->once())
            ->method('flush');

        // Act
        $link = $this->linkService->createLink($originalUrl);

        // Assert: ссылка создана с правильным URL и коротким кодом
        $this->assertInstanceOf(Link::class, $link);
        $this->assertEquals($originalUrl, $link->getOriginalUrl());
        $this->assertIsString($link->getShortCode());
    }

    /**
     * Тест: Поиск ссылки по короткому коду - найдена.
     */
    public function testFindOneByShortCode(): void
    {
        // Arrange
        $link = new Link();
        $link->setShortCode('ABC123');

        $this->linkRepository
            ->method('findOneByShortCode')
            ->with('ABC123')
            ->willReturn($link);

        // Act
        $result = $this->linkService->findOneByShortCode('ABC123');

        // Assert
        $this->assertInstanceOf(Link::class, $result);
        $this->assertEquals('ABC123', $result->getShortCode());
    }

    /**
     * Тест: Поиск ссылки по короткому коду - не найдена.
     */
    public function testFindOneByShortCodeReturnsNullWhenNotFound(): void
    {
        // Arrange
        $this->linkRepository
            ->method('findOneByShortCode')
            ->willReturn(null);

        // Act
        $result = $this->linkService->findOneByShortCode('NOTFOUND');

        // Assert
        $this->assertNull($result);
    }

    /**
     * Тест: Запись клика увеличивает счётчик и создаёт запись статистики.
     */
    public function testRecordClickIncrementsClickCount(): void
    {
        // Arrange
        $link = new Link();
        $link->setShortCode('ABC123');
        $link->setClicks(5);

        $this->entityManager
            ->expects($this->once())
            ->method('persist')
            ->with($this->isInstanceOf(ClickStat::class));

        $this->entityManager
            ->expects($this->once())
            ->method('flush');

        // Act
        $this->linkService->recordClick($link);

        // Assert: счётчик увеличен на 1
        $this->assertEquals(6, $link->getClicks());
    }

    /**
     * Тест: Запись клика сохраняет данные из запроса (referer, user-agent, IP).
     */
    public function testRecordClickCreatesClickStatWithRequestData(): void
    {
        // Arrange
        $link = new Link();
        $link->setShortCode('ABC123');

        $request = new Request();
        $request->headers->set('referer', 'https://google.com');
        $request->headers->set('user-agent', 'Mozilla/5.0');
        $request->server->set('REMOTE_ADDR', '192.168.1.1');

        $this->requestStack
            ->method('getCurrentRequest')
            ->willReturn($request);

        $this->entityManager
            ->method('persist')
            ->willReturnCallback(function (ClickStat $clickStat) {
                // Проверяем что ClickStat создан с правильными данными
                $this->assertEquals('https://google.com', $clickStat->getReferer());
                $this->assertEquals('Mozilla/5.0', $clickStat->getUserAgent());
                $this->assertEquals('192.168.1.1', $clickStat->getIpAddress());
            });

        $this->entityManager
            ->expects($this->once())
            ->method('flush');

        // Act
        $this->linkService->recordClick($link);
    }

    /**
     * Тест: Запись клика без запроса (данные не сохраняются).
     */
    public function testRecordClickWithoutRequest(): void
    {
        // Arrange
        $link = new Link();
        $link->setShortCode('ABC123');

        $this->requestStack
            ->method('getCurrentRequest')
            ->willReturn(null);

        $this->entityManager
            ->expects($this->once())
            ->method('persist');

        $this->entityManager
            ->expects($this->once())
            ->method('flush');

        // Act
        $this->linkService->recordClick($link);

        // Assert: счётчик увеличен, но данные запроса не записаны
        $this->assertEquals(1, $link->getClicks());
    }

    /**
     * Тест: Генерация QR-кода возвращает PNG данные.
     */
    public function testGenerateQrCodeReturnsPngData(): void
    {
        // Arrange
        $url = 'http://localhost/ABC123';

        // Act - реальный вызов внешнего API
        $result = $this->linkService->generateQrCode($url);

        // Assert: данные не пустые (строка с PNG)
        $this->assertNotEmpty($result);
        $this->assertIsString($result);
    }

    /**
     * Тест: Подсчёт общего количества ссылок.
     */
    public function testCountTotalLinks(): void
    {
        // Arrange
        $this->linkRepository
            ->method('countTotalLinks')
            ->willReturn(42);

        // Act
        $result = $this->linkService->countTotalLinks();

        // Assert
        $this->assertEquals(42, $result);
    }

    /**
     * Тест: Подсчёт общего количества кликов.
     */
    public function testCountTotalClicks(): void
    {
        // Arrange
        $this->linkRepository
            ->method('countTotalClicks')
            ->willReturn(150);

        // Act
        $result = $this->linkService->countTotalClicks();

        // Assert
        $this->assertEquals(150, $result);
    }

    /**
     * Тест: Подсчёт кликов возвращает 0 если кликов нет.
     */
    public function testCountTotalClicksReturnsZeroWhenNoClicks(): void
    {
        // Arrange
        $this->linkRepository
            ->method('countTotalClicks')
            ->willReturn(0);

        // Act
        $result = $this->linkService->countTotalClicks();

        // Assert
        $this->assertEquals(0, $result);
    }

    /**
     * Тест: Получение всех ссылок со статистикой.
     */
    public function testFindAllWithStats(): void
    {
        // Arrange
        $link1 = new Link();
        $link1->setShortCode('ABC123');
        $link1->setOriginalUrl('https://example1.com');

        $link2 = new Link();
        $link2->setShortCode('DEF456');
        $link2->setOriginalUrl('https://example2.com');

        $this->linkRepository
            ->method('findAllWithStats')
            ->willReturn([$link1, $link2]);

        // Act
        $result = $this->linkService->findAllWithStats();

        // Assert
        $this->assertCount(2, $result);
        $this->assertEquals('ABC123', $result[0]->getShortCode());
        $this->assertEquals('DEF456', $result[1]->getShortCode());
    }

    /**
     * Тест: Получение всех ссылок возвращает пустой массив.
     */
    public function testFindAllWithStatsReturnsEmptyArray(): void
    {
        // Arrange
        $this->linkRepository
            ->method('findAllWithStats')
            ->willReturn([]);

        // Act
        $result = $this->linkService->findAllWithStats();

        // Assert
        $this->assertIsArray($result);
        $this->assertEmpty($result);
    }

    /**
     * Тест: Получение статистики кликов по датам.
     */
    public function testGetClicksByDate(): void
    {
        // Arrange
        $expectedData = [
            ['date' => '2024-01-01', 'clicks' => 5],
            ['date' => '2024-01-02', 'clicks' => 10],
            ['date' => '2024-01-03', 'clicks' => 15],
        ];

        $this->clickStatRepository
            ->method('getClicksByDate')
            ->with(1, 7)
            ->willReturn($expectedData);

        // Act
        $result = $this->linkService->getClicksByDate(1, 7);

        // Assert
        $this->assertEquals($expectedData, $result);
    }

    /**
     * Тест: Получение статистики кликов по умолчанию (7 дней).
     */
    public function testGetClicksByDateWithDefaultDays(): void
    {
        // Arrange
        $this->clickStatRepository
            ->expects($this->once())
            ->method('getClicksByDate')
            ->with($this->equalTo(1), $this->equalTo(7))
            ->willReturn([]);

        // Act
        $this->linkService->getClicksByDate(1);
    }

    /**
     * Тест: Статистика кликов возвращает пустой массив если нет данных.
     */
    public function testGetClicksByDateReturnsEmptyWhenNoClicks(): void
    {
        // Arrange
        $this->clickStatRepository
            ->method('getClicksByDate')
            ->willReturn([]);

        // Act
        $result = $this->linkService->getClicksByDate(999, 30);

        // Assert
        $this->assertIsArray($result);
        $this->assertEmpty($result);
    }

    /**
     * Тест: Создание ссылки с обработкой коллизии короткого кода.
     */
    public function testCreateLinkWithExistingShortCodeInDatabase(): void
    {
        // Arrange: эмулируем коллизию shortCode
        $existingLink = new Link();
        $existingLink->setShortCode('ABC123');

        $this->linkRepository
            ->method('findOneByShortCode')
            ->willReturnOnConsecutiveCalls($existingLink, null);

        $this->entityManager
            ->expects($this->once())
            ->method('persist');

        $this->entityManager
            ->expects($this->once())
            ->method('flush');

        // Act
        $link = $this->linkService->createLink('https://example.com');

        // Assert: создан новый код, отличный от существующего
        $this->assertInstanceOf(Link::class, $link);
        $this->assertNotEquals('ABC123', $link->getShortCode());
    }
}

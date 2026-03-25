<?php

namespace App\Tests\Entity;

use App\Entity\ClickStat;
use App\Entity\Link;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

/**
 * Тесты для сущности Link (сокращённая ссылка).
 * 
 * Проверяют:
 * - Инициализацию значений по умолчанию в конструкторе
 * - Корректность работы геттеров/сеттеров
 * - Логику работы с коллекцией ClickStat
 */
#[CoversClass(Link::class)]
class LinkTest extends TestCase
{
    /**
     * Тест: Конструктор инициализирует значения по умолчанию.
     */
    public function testConstructorInitializesDefaults(): void
    {
        // Act
        $link = new Link();

        // Assert: ID null, кликов 0, createdAt установлен
        $this->assertNull($link->getId());
        $this->assertEquals(0, $link->getClicks());
        $this->assertInstanceOf(\DateTimeImmutable::class, $link->getCreatedAt());
    }

    /**
     * Тест: Установка и получение оригинального URL.
     */
    public function testSetOriginalUrl(): void
    {
        // Arrange
        $link = new Link();
        $url = 'https://example.com/test';

        // Act
        $link->setOriginalUrl($url);

        // Assert
        $this->assertEquals($url, $link->getOriginalUrl());
    }

    /**
     * Тест: Установка и получение короткого кода.
     */
    public function testSetShortCode(): void
    {
        // Arrange
        $link = new Link();
        $code = 'ABC123';

        // Act
        $link->setShortCode($code);

        // Assert
        $this->assertEquals($code, $link->getShortCode());
    }

    /**
     * Тест: Установка счётчика кликов.
     */
    public function testSetClicks(): void
    {
        // Arrange
        $link = new Link();

        // Act
        $link->setClicks(100);

        // Assert
        $this->assertEquals(100, $link->getClicks());
    }

    /**
     * Тест: Инкремент счётчика кликов.
     */
    public function testIncrementClicks(): void
    {
        // Arrange: начинаем с 5 кликов
        $link = new Link();
        $link->setClicks(5);

        // Act
        $link->incrementClicks();

        // Assert: увеличено на 1
        $this->assertEquals(6, $link->getClicks());
    }

    /**
     * Тест: Инкремент счётчика кликов с нуля.
     */
    public function testIncrementClicksFromZero(): void
    {
        // Arrange: новый объект с 0 кликов
        $link = new Link();

        // Act
        $link->incrementClicks();

        // Assert
        $this->assertEquals(1, $link->getClicks());
    }

    /**
     * Тест: Установка даты создания.
     */
    public function testSetCreatedAt(): void
    {
        // Arrange
        $link = new Link();
        $date = new \DateTimeImmutable('2024-01-01 12:00:00');

        // Act
        $link->setCreatedAt($date);

        // Assert
        $this->assertEquals($date, $link->getCreatedAt());
    }

    /**
     * Тест: Добавление записи статистики клика.
     */
    public function testAddClickStat(): void
    {
        // Arrange
        $link = new Link();
        $clickStat = new ClickStat();

        // Act
        $result = $link->addClickStat($clickStat);

        // Assert: метод возвращает $this для fluent interface
        $this->assertSame($link, $result);
        $this->assertTrue($link->getClickStats()->contains($clickStat));
        $this->assertSame($link, $clickStat->getLink());
    }

    /**
     * Тест: Добавление одной и той же записи статистики не создаёт дубликат.
     */
    public function testAddClickStatDoesNotAddDuplicate(): void
    {
        // Arrange
        $link = new Link();
        $clickStat = new ClickStat();
        $link->addClickStat($clickStat);

        // Act: пытаемся добавить ещё раз
        $link->addClickStat($clickStat);

        // Assert: всё ещё одна запись
        $this->assertCount(1, $link->getClickStats());
    }

    /**
     * Тест: Удаление записи статистики.
     */
    public function testRemoveClickStat(): void
    {
        // Arrange
        $link = new Link();
        $clickStat = new ClickStat();
        $link->addClickStat($clickStat);

        // Act
        $result = $link->removeClickStat($clickStat);

        // Assert: связь удалена с обеих сторон
        $this->assertSame($link, $result);
        $this->assertEmpty($link->getClickStats());
        $this->assertNull($clickStat->getLink());
    }

    /**
     * Тест: Удаление несуществующей записи статистики.
     */
    public function testRemoveClickStatWhenNotAssociated(): void
    {
        // Arrange
        $link = new Link();
        $clickStat = new ClickStat();

        // Act
        $result = $link->removeClickStat($clickStat);

        // Assert: метод не падает, коллекция пуста
        $this->assertSame($link, $result);
        $this->assertEmpty($link->getClickStats());
    }

    /**
     * Тест: Получение коллекции записей статистики.
     */
    public function testGetClickStatsReturnsCollection(): void
    {
        // Arrange
        $link = new Link();

        // Act
        $stats = $link->getClickStats();

        // Assert: возвращает коллекцию Doctrine
        $this->assertInstanceOf(\Doctrine\Common\Collections\Collection::class, $stats);
        $this->assertCount(0, $stats);
    }

    /**
     * Тест: Добавление нескольких записей статистики.
     */
    public function testLinkWithMultipleClickStats(): void
    {
        // Arrange
        $link = new Link();
        $stat1 = new ClickStat();
        $stat2 = new ClickStat();
        $stat3 = new ClickStat();

        // Act
        $link->addClickStat($stat1);
        $link->addClickStat($stat2);
        $link->addClickStat($stat3);

        // Assert: все три записи добавлены
        $this->assertCount(3, $link->getClickStats());
        $this->assertTrue($link->getClickStats()->contains($stat1));
        $this->assertTrue($link->getClickStats()->contains($stat2));
        $this->assertTrue($link->getClickStats()->contains($stat3));
    }
}

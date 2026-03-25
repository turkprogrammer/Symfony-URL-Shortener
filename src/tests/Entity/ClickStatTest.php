<?php

namespace App\Tests\Entity;

use App\Entity\ClickStat;
use App\Entity\Link;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

/**
 * Тесты для сущности ClickStat (статистика клика).
 * 
 * Проверяют:
 * - Инициализацию значений по умолчанию в конструкторе
 * - Корректность работы геттеров/сеттеров
 * - Связь с сущностью Link
 */
#[CoversClass(ClickStat::class)]
class ClickStatTest extends TestCase
{
    /**
     * Тест: Конструктор инициализирует значения по умолчанию.
     */
    public function testConstructorInitializesDefaults(): void
    {
        // Act
        $clickStat = new ClickStat();

        // Assert: ID null, clickedAt установлен, остальные поля null
        $this->assertNull($clickStat->getId());
        $this->assertInstanceOf(\DateTimeImmutable::class, $clickStat->getClickedAt());
        $this->assertNull($clickStat->getReferer());
        $this->assertNull($clickStat->getUserAgent());
        $this->assertNull($clickStat->getCountry());
        $this->assertNull($clickStat->getIpAddress());
        $this->assertNull($clickStat->getLink());
    }

    /**
     * Тест: Установка и получение Referer (источник перехода).
     */
    public function testSetReferer(): void
    {
        // Arrange
        $clickStat = new ClickStat();
        $referer = 'https://google.com';

        // Act
        $clickStat->setReferer($referer);

        // Assert
        $this->assertEquals($referer, $clickStat->getReferer());
    }

    /**
     * Тест: Установка и получение User Agent (браузер пользователя).
     */
    public function testSetUserAgent(): void
    {
        // Arrange
        $clickStat = new ClickStat();
        $userAgent = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)';

        // Act
        $clickStat->setUserAgent($userAgent);

        // Assert
        $this->assertEquals($userAgent, $clickStat->getUserAgent());
    }

    /**
     * Тест: Установка и получение страны.
     */
    public function testSetCountry(): void
    {
        // Arrange
        $clickStat = new ClickStat();
        $country = 'RU';

        // Act
        $clickStat->setCountry($country);

        // Assert
        $this->assertEquals($country, $clickStat->getCountry());
    }

    /**
     * Тест: Установка и получение IP-адреса (IPv4).
     */
    public function testSetIpAddress(): void
    {
        // Arrange
        $clickStat = new ClickStat();
        $ip = '192.168.1.1';

        // Act
        $clickStat->setIpAddress($ip);

        // Assert
        $this->assertEquals($ip, $clickStat->getIpAddress());
    }

    /**
     * Тест: Установка и получение IP-адреса (IPv6).
     */
    public function testSetIpAddressV6(): void
    {
        // Arrange
        $clickStat = new ClickStat();
        $ip = '2001:0db8:85a3:0000:0000:8a2e:0370:7334';

        // Act
        $clickStat->setIpAddress($ip);

        // Assert
        $this->assertEquals($ip, $clickStat->getIpAddress());
    }

    /**
     * Тест: Установка и получение связи с Link.
     */
    public function testSetLink(): void
    {
        // Arrange
        $clickStat = new ClickStat();
        $link = new Link();

        // Act
        $clickStat->setLink($link);

        // Assert
        $this->assertSame($link, $clickStat->getLink());
    }

    /**
     * Тест: Установка времени клика.
     */
    public function testSetClickedAt(): void
    {
        // Arrange
        $clickStat = new ClickStat();
        $date = new \DateTimeImmutable('2024-01-01 12:00:00');

        // Act
        $clickStat->setClickedAt($date);

        // Assert
        $this->assertEquals($date, $clickStat->getClickedAt());
    }

    /**
     * Тест: Время клика устанавливается в конструкторе автоматически.
     */
    public function testClickedAtIsSetInConstructor(): void
    {
        // Arrange
        $before = new \DateTimeImmutable();
        
        // Act
        $clickStat = new ClickStat();
        
        // Assert
        $after = new \DateTimeImmutable();
        $this->assertGreaterThanOrEqual($before, $clickStat->getClickedAt());
        $this->assertLessThanOrEqual($after, $clickStat->getClickedAt());
    }

    /**
     * Тест: Установка всех полей сущности одновременно.
     */
    public function testClickStatWithAllFields(): void
    {
        // Arrange
        $clickStat = new ClickStat();
        $link = new Link();

        // Act
        $clickStat
            ->setReferer('https://google.com')
            ->setUserAgent('Mozilla/5.0')
            ->setCountry('US')
            ->setIpAddress('10.0.0.1')
            ->setLink($link);

        // Assert: все поля установлены корректно
        $this->assertEquals('https://google.com', $clickStat->getReferer());
        $this->assertEquals('Mozilla/5.0', $clickStat->getUserAgent());
        $this->assertEquals('US', $clickStat->getCountry());
        $this->assertEquals('10.0.0.1', $clickStat->getIpAddress());
        $this->assertSame($link, $clickStat->getLink());
    }
}

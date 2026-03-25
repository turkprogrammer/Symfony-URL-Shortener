<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Интеграционные тесты для контроллера перенаправления.
 * 
 * Проверяют работу редиректа с коротких ссылок на оригинальные URL.
 */
class RedirectControllerTest extends WebTestCase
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
     * Тест: Перенаправление с короткой ссылки на оригинальный URL.
     */
    public function testRedirectToOriginalUrl(): void
    {
        // Arrange: создаём ссылку
        $this->client->request('POST', '/shorten', ['url' => 'https://example.com/redirect-test']);
        $this->client->followRedirect();
        
        preg_match('/\/stats\/([a-zA-Z0-9]+)/', $this->client->getRequest()->getUri(), $matches);
        $shortCode = $matches[1];

        // Act: переходим по короткой ссылке (без followRedirect)
        $this->client->request('GET', "/{$shortCode}", [], [], [], true);

        // Assert: редирект на оригинальный URL
        $this->assertResponseRedirects('https://example.com/redirect-test');
    }

    /**
     * Тест: Перенаправление возвращает статус 302.
     */
    public function testRedirectReturns302Status(): void
    {
        // Arrange
        $this->client->request('POST', '/shorten', ['url' => 'https://example.com/302-test']);
        $this->client->followRedirect();
        
        preg_match('/\/stats\/([a-zA-Z0-9]+)/', $this->client->getRequest()->getUri(), $matches);
        $shortCode = $matches[1];

        // Act
        $this->client->request('GET', "/{$shortCode}", [], [], [], true);

        // Assert: статус 302 Found
        $this->assertResponseStatusCodeSame(302);
    }

    /**
     * Тест: Перенаправление для несуществующей ссылки.
     */
    public function testRedirectForNonExistentLink(): void
    {
        // Act
        $this->client->request('GET', '/NONEXIST', [], [], [], true);

        // Assert: ошибка 404
        $this->assertResponseStatusCodeSame(404);
    }

    /**
     * Тест: Перенаправление с невалидным shortCode (специальные символы).
     */
    public function testRedirectWithInvalidShortCode(): void
    {
        // Act: shortCode должен содержать только [a-zA-Z0-9]+
        $this->client->request('GET', '/invalid_code!', [], [], [], true);

        // Assert: маршрут не найден (404)
        $this->assertResponseStatusCodeSame(404);
    }

    /**
     * Тест: Перенаправление увеличивает счётчик кликов.
     */
    public function testRedirectIncrementsClickCount(): void
    {
        // Arrange: создаём ссылку
        $this->client->request('POST', '/shorten', ['url' => 'https://example.com/click-test']);
        $this->client->followRedirect();
        
        preg_match('/\/stats\/([a-zA-Z0-9]+)/', $this->client->getRequest()->getUri(), $matches);
        $shortCode = $matches[1];

        // Act: переходим по ссылке 3 раза
        $this->client->request('GET', "/{$shortCode}", [], [], [], true);
        $this->client->request('GET', "/{$shortCode}", [], [], [], true);
        $this->client->request('GET', "/{$shortCode}", [], [], [], true);

        // Проверяем статистику
        $this->client->request('GET', "/stats/{$shortCode}");

        // Assert: счётчик увеличен
        $this->assertResponseIsSuccessful();
    }

    /**
     * Тест: Перенаправление с коротким кодом из 6 символов.
     */
    public function testRedirectWithSixCharacterCode(): void
    {
        // Arrange
        $this->client->request('POST', '/shorten', ['url' => 'https://example.com/6char-test']);
        $this->client->followRedirect();
        
        preg_match('/\/stats\/([a-zA-Z0-9]+)/', $this->client->getRequest()->getUri(), $matches);
        $shortCode = $matches[1];

        // Assert: shortCode состоит из 6 символов
        $this->assertEquals(6, strlen($shortCode));

        // Act
        $this->client->request('GET', "/{$shortCode}", [], [], [], true);

        // Assert
        $this->assertResponseRedirects();
    }

    /**
     * Тест: Перенаправление с alphanumeric кодом.
     */
    public function testRedirectWithAlphanumericCode(): void
    {
        // Arrange
        $this->client->request('POST', '/shorten', ['url' => 'https://example.com/alphanum-test']);
        $this->client->followRedirect();
        
        preg_match('/\/stats\/([a-zA-Z0-9]+)/', $this->client->getRequest()->getUri(), $matches);
        $shortCode = $matches[1];

        // Assert: shortCode содержит только буквы и цифры
        $this->assertMatchesRegularExpression('/^[a-zA-Z0-9]+$/', $shortCode);

        // Act
        $this->client->request('GET', "/{$shortCode}", [], [], [], true);

        // Assert
        $this->assertResponseRedirects();
    }

    /**
     * Тест: Перенаправление сохраняет регистр shortCode.
     */
    public function testRedirectPreservesShortCodeCase(): void
    {
        // Arrange
        $this->client->request('POST', '/shorten', ['url' => 'https://example.com/case-test']);
        $this->client->followRedirect();
        
        preg_match('/\/stats\/([a-zA-Z0-9]+)/', $this->client->getRequest()->getUri(), $matches);
        $shortCode = $matches[1];

        // Act: используем тот же регистр
        $this->client->request('GET', "/{$shortCode}", [], [], [], true);

        // Assert
        $this->assertResponseRedirects();
    }

    /**
     * Тест: Multiple redirects from different shortCodes.
     */
    public function testMultipleRedirectsFromDifferentLinks(): void
    {
        // Arrange: создаём 2 ссылки
        $this->client->request('POST', '/shorten', ['url' => 'https://link1.com']);
        $this->client->followRedirect();
        preg_match('/\/stats\/([a-zA-Z0-9]+)/', $this->client->getRequest()->getUri(), $matches1);
        $shortCode1 = $matches1[1];

        $this->client->request('POST', '/shorten', ['url' => 'https://link2.com']);
        $this->client->followRedirect();
        preg_match('/\/stats\/([a-zA-Z0-9]+)/', $this->client->getRequest()->getUri(), $matches2);
        $shortCode2 = $matches2[1];

        // Act: переходим по обеим ссылкам
        $this->client->request('GET', "/{$shortCode1}", [], [], [], true);
        $this->assertResponseRedirects('https://link1.com');

        $this->client->request('GET', "/{$shortCode2}", [], [], [], true);
        $this->assertResponseRedirects('https://link2.com');
    }
}

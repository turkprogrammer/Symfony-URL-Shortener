<?php

namespace App\Service;

use App\Entity\Link;
use Symfony\Component\HttpFoundation\JsonResponse;

/**
 * Сервис для API операций с ссылками.
 * Вынесен из контроллера для возможности юнит-тестирования.
 */
class ApiLinkService
{
    public function __construct(
        private LinkService $linkService
    ) {
    }

    /**
     * Создать сокращённую ссылку.
     */
    public function createLinkResponse(string $originalUrl, string $baseUrl): JsonResponse
    {
        $link = $this->linkService->createLink($originalUrl);

        return new JsonResponse([
            'success' => true,
            'data' => [
                'id' => $link->getId(),
                'original_url' => $link->getOriginalUrl(),
                'short_code' => $link->getShortCode(),
                'short_url' => $baseUrl . '/' . $link->getShortCode(),
                'clicks' => $link->getClicks(),
                'created_at' => $link->getCreatedAt()->format('Y-m-d H:i:s'),
            ],
        ]);
    }

    /**
     * Получить информацию о ссылке.
     */
    public function getLinkResponse(string $shortCode, string $baseUrl): JsonResponse
    {
        $link = $this->linkService->findOneByShortCode($shortCode);

        if (!$link) {
            return new JsonResponse([
                'error' => 'Link not found',
            ], 404);
        }

        return new JsonResponse([
            'success' => true,
            'data' => [
                'id' => $link->getId(),
                'original_url' => $link->getOriginalUrl(),
                'short_code' => $link->getShortCode(),
                'clicks' => $link->getClicks(),
                'created_at' => $link->getCreatedAt()->format('Y-m-d H:i:s'),
            ],
        ]);
    }

    /**
     * Получить общую статистику.
     */
    public function getStatsResponse(): JsonResponse
    {
        return new JsonResponse([
            'success' => true,
            'data' => [
                'total_links' => $this->linkService->countTotalLinks(),
                'total_clicks' => $this->linkService->countTotalClicks(),
            ],
        ]);
    }

    /**
     * Ответ об ошибке.
     */
    public function errorResponse(string $message, int $statusCode = 400): JsonResponse
    {
        return new JsonResponse([
            'error' => $message,
        ], $statusCode);
    }
}

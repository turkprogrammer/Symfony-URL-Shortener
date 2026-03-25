<?php

namespace App\Controller;

use App\Service\ApiLinkService;
use App\Service\LinkService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class ApiController extends AbstractController
{
    public function __construct(
        private ApiLinkService $apiLinkService,
        private LinkService $linkService
    ) {
    }

    #[Route('/api/shorten', name: 'api_shorten', methods: ['POST'])]
    public function shorten(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $originalUrl = $data['url'] ?? $request->request->get('url');

        if (!$originalUrl) {
            return $this->apiLinkService->errorResponse('URL is required');
        }

        // Добавляем схему, если её нет
        if (!preg_match('~^(?:f|ht)tps?://~i', $originalUrl)) {
            $originalUrl = 'https://' . $originalUrl;
        }

        // Валидация URL
        if (!filter_var($originalUrl, FILTER_VALIDATE_URL)) {
            return $this->apiLinkService->errorResponse('Invalid URL');
        }

        return $this->apiLinkService->createLinkResponse($originalUrl, $request->getSchemeAndHttpHost());
    }

    #[Route('/api/link/{shortCode}', name: 'api_link', methods: ['GET'])]
    public function getLink(string $shortCode, Request $request): JsonResponse
    {
        return $this->apiLinkService->getLinkResponse($shortCode, $request->getSchemeAndHttpHost());
    }

    #[Route('/api/stats', name: 'api_stats', methods: ['GET'])]
    public function stats(): JsonResponse
    {
        return $this->apiLinkService->getStatsResponse();
    }
}

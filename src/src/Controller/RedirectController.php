<?php

namespace App\Controller;

use App\Service\LinkService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class RedirectController extends AbstractController
{
    #[Route('/{shortCode}', name: 'app_redirect', requirements: ['shortCode' => '[a-zA-Z0-9]+'])]
    public function __invoke(string $shortCode, LinkService $linkService): Response
    {
        $link = $linkService->findOneByShortCode($shortCode);

        if (!$link) {
            throw $this->createNotFoundException('Ссылка не найдена');
        }

        // Записываем клик (асинхронно можно через messenger)
        $linkService->recordClick($link);

        return new RedirectResponse($link->getOriginalUrl());
    }
}

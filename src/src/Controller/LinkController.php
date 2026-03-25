<?php

namespace App\Controller;

use App\Service\LinkService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class LinkController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(Request $request, LinkService $linkService): Response
    {
        $links = $linkService->findAllWithStats();
        $totalLinks = $linkService->countTotalLinks();
        $totalClicks = $linkService->countTotalClicks();

        return $this->render('link/index.html.twig', [
            'links' => $links,
            'totalLinks' => $totalLinks,
            'totalClicks' => $totalClicks,
            'currentUrl' => $request->getSchemeAndHttpHost(),
        ]);
    }

    #[Route('/shorten', name: 'app_shorten', methods: ['POST'])]
    public function shorten(Request $request, LinkService $linkService): Response
    {
        $originalUrl = $request->request->get('url');

        if (!$originalUrl) {
            $this->addFlash('error', 'Пожалуйста, введите URL');
            return $this->redirectToRoute('app_home');
        }

        // Добавляем схему, если её нет
        if (!preg_match('~^(?:f|ht)tps?://~i', $originalUrl)) {
            $originalUrl = 'https://' . $originalUrl;
        }

        // Валидация URL
        if (!filter_var($originalUrl, FILTER_VALIDATE_URL)) {
            $this->addFlash('error', 'Некорректный URL');
            return $this->redirectToRoute('app_home');
        }

        $link = $linkService->createLink($originalUrl);

        $this->addFlash('success', 'Ссылка успешно сокращена!');

        return $this->redirectToRoute('app_stats', ['shortCode' => $link->getShortCode()]);
    }

    #[Route('/stats/{shortCode}', name: 'app_stats')]
    public function stats(string $shortCode, LinkService $linkService): Response
    {
        $link = $linkService->findOneByShortCode($shortCode);

        if (!$link) {
            throw $this->createNotFoundException('Ссылка не найдена');
        }

        $clicksByDate = $linkService->getClicksByDate($link->getId(), 7);

        return $this->render('link/stats.html.twig', [
            'link' => $link,
            'clicksByDate' => $clicksByDate,
        ]);
    }

    #[Route('/qr/{shortCode}', name: 'app_qr')]
    public function qr(string $shortCode, LinkService $linkService): Response
    {
        $link = $linkService->findOneByShortCode($shortCode);

        if (!$link) {
            throw $this->createNotFoundException('Ссылка не найдена');
        }

        $qrCodeData = $linkService->generateQrCode($link->getShortCode());

        return new Response($qrCodeData, Response::HTTP_OK, [
            'Content-Type' => 'image/png',
        ]);
    }
}

<?php

namespace App\Service;

use App\Entity\ClickStat;
use App\Entity\Link;
use App\Repository\ClickStatRepository;
use App\Repository\LinkRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\RequestStack;

class LinkService
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private LinkRepository $linkRepository,
        private ClickStatRepository $clickStatRepository,
        private RequestStack $requestStack,
    ) {
    }

    public function generateShortCode(): string
    {
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $length = 6;
        $code = '';

        do {
            $code = '';
            for ($i = 0; $i < $length; $i++) {
                $code .= $characters[random_int(0, strlen($characters) - 1)];
            }
        } while ($this->linkRepository->findOneByShortCode($code) !== null);

        return $code;
    }

    public function createLink(string $originalUrl): Link
    {
        $link = new Link();
        $link->setOriginalUrl($originalUrl);
        $link->setShortCode($this->generateShortCode());

        $this->entityManager->persist($link);
        $this->entityManager->flush();

        return $link;
    }

    public function findOneByShortCode(string $shortCode): ?Link
    {
        return $this->linkRepository->findOneByShortCode($shortCode);
    }

    public function recordClick(Link $link): void
    {
        $link->incrementClicks();

        $clickStat = new ClickStat();
        $clickStat->setLink($link);

        $request = $this->requestStack->getCurrentRequest();
        if ($request) {
            $clickStat->setReferer($request->headers->get('referer'));
            $clickStat->setUserAgent($request->headers->get('user-agent'));
            $clickStat->setIpAddress($request->getClientIp());
        }

        $this->entityManager->persist($clickStat);
        $this->entityManager->flush();
    }

    public function generateQrCode(string $url): string
    {
        // Используем внешний API для генерации QR-кода (не требует GD)
        $qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($url);
        
        $qrCodeData = file_get_contents($qrCodeUrl);
        
        return $qrCodeData ?: '';
    }

    public function findAllWithStats(): array
    {
        return $this->linkRepository->findAllWithStats();
    }

    public function getClicksByDate(int $linkId, int $days = 7): array
    {
        return $this->clickStatRepository->getClicksByDate($linkId, $days);
    }

    public function countTotalLinks(): int
    {
        return $this->linkRepository->countTotalLinks();
    }

    public function countTotalClicks(): int
    {
        return $this->linkRepository->countTotalClicks();
    }
}

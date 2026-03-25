<?php

namespace App\Entity;

use App\Repository\LinkRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LinkRepository::class)]
#[ORM\Table(name: 'links')]
class Link
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 2048)]
    private ?string $originalUrl = null;

    #[ORM\Column(length: 10, unique: true)]
    private ?string $shortCode = null;

    #[ORM\Column]
    private int $clicks = 0;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\OneToMany(targetEntity: ClickStat::class, mappedBy: 'link', cascade: ['remove'])]
    private Collection $clickStats;

    public function __construct()
    {
        $this->clickStats = new ArrayCollection();
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;
        return $this;
    }

    public function getOriginalUrl(): ?string
    {
        return $this->originalUrl;
    }

    public function setOriginalUrl(string $originalUrl): static
    {
        $this->originalUrl = $originalUrl;

        return $this;
    }

    public function getShortCode(): ?string
    {
        return $this->shortCode;
    }

    public function setShortCode(string $shortCode): static
    {
        $this->shortCode = $shortCode;

        return $this;
    }

    public function getClicks(): int
    {
        return $this->clicks;
    }

    public function setClicks(int $clicks): static
    {
        $this->clicks = $clicks;

        return $this;
    }

    public function incrementClicks(): static
    {
        $this->clicks++;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    /**
     * @return Collection<int, ClickStat>
     */
    public function getClickStats(): Collection
    {
        return $this->clickStats;
    }

    public function addClickStat(ClickStat $clickStat): static
    {
        if (!$this->clickStats->contains($clickStat)) {
            $this->clickStats->add($clickStat);
            $clickStat->setLink($this);
        }

        return $this;
    }

    public function removeClickStat(ClickStat $clickStat): static
    {
        if ($this->clickStats->removeElement($clickStat)) {
            if ($clickStat->getLink() === $this) {
                $clickStat->setLink(null);
            }
        }

        return $this;
    }
}

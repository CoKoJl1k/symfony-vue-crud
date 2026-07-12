<?php

namespace App\Scheduler;

use App\Entity\Article;
use App\Repository\ArticleRepository;
use DateTimeImmutable;
use Symfony\Component\Scheduler\Attribute\AsPeriodicTask;

#[AsPeriodicTask('1 minute')]
final readonly class DeleteOldArticlesTask
{
    public function __construct(private ArticleRepository $articleRepository) {}

    public function __invoke(): void
    {
        $articles = $this->articleRepository->findOlderThan(new DateTimeImmutable('-5 minutes'));

        foreach ($articles as $article) {
            /** @var $article Article */
            $article->softDelete();
        }

        $this->articleRepository->flush();
    }
}

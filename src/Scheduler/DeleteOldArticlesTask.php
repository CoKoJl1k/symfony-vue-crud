<?php

namespace App\Scheduler;

use App\Entity\Article;
use App\Repository\ArticleRepository;
use DateTimeImmutable;
use Psr\Log\LoggerInterface;
use Symfony\Component\Scheduler\Attribute\AsPeriodicTask;

#[AsPeriodicTask('1 minute')]
final readonly class DeleteOldArticlesTask
{
    public function __construct(
        private ArticleRepository $articleRepository,
        private LoggerInterface $logger,
    ) {}

    public function __invoke(): void
    {
        $articles = $this->articleRepository->findOlderThan(new DateTimeImmutable('-5 minutes'));

        foreach ($articles as $article) {
            /** @var $article Article */
            $article->softDelete();
        }

        $this->articleRepository->flush();

        if (count($articles) > 0) {
            $this->logger->info('Soft-deleted {count} old article(s)', ['count' => count($articles)]);
        }
    }
}

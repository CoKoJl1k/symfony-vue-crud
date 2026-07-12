<?php

namespace App\Controller\Api;

use App\Entity\Article;
use App\Repository\ArticleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/articles')]
final class ArticleController extends AbstractController
{
    #[Route('', name: 'api_article_index', methods: ['GET'])]
    public function index(ArticleRepository $articleRepository): JsonResponse
    {
        return $this->json($articleRepository->findNotDeleted(), context: ['groups' => ['article:read']]);
    }

    #[Route('', name: 'api_article_new', methods: ['POST'])]
    public function new(Request $request, ArticleRepository $articleRepository, ValidatorInterface $validator): JsonResponse
    {
        $payload = json_decode($request->getContent(), true);

        $article = new Article();
        $article->setTitle($payload['title'] ?? '');
        $article->setContent($payload['content'] ?? '');

        $errors = $validator->validate($article);
        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], Response::HTTP_BAD_REQUEST);
        }

        $articleRepository->save($article, true);

        return $this->json($article, Response::HTTP_CREATED, context: ['groups' => ['article:read']]);
    }

    #[Route('/{id}', name: 'api_article_show', methods: ['GET'])]
    public function show(Article $article): JsonResponse
    {
        if ($article->isDeleted()) {
            return $this->json(null, Response::HTTP_NOT_FOUND);
        }

        return $this->json($article, context: ['groups' => ['article:read']]);
    }

    #[Route('/{id}', name: 'api_article_edit', methods: ['PUT'])]
    public function edit(Request $request, Article $article, ArticleRepository $articleRepository, ValidatorInterface $validator): JsonResponse
    {
        if ($article->isDeleted()) {
            return $this->json(null, Response::HTTP_NOT_FOUND);
        }

        $payload = json_decode($request->getContent(), true);

        $article->setTitle($payload['title'] ?? $article->getTitle());
        $article->setContent($payload['content'] ?? $article->getContent());

        $errors = $validator->validate($article);
        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], Response::HTTP_BAD_REQUEST);
        }

        $articleRepository->save($article, true);

        return $this->json($article, context: ['groups' => ['article:read']]);
    }

    #[Route('/{id}', name: 'api_article_delete', methods: ['DELETE'])]
    public function delete(Article $article, ArticleRepository $articleRepository): JsonResponse
    {
        $article->softDelete();
        $articleRepository->flush();

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }
}

<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\ArticlesController;
use App\Repository\ArticlesRepository;
use App\Service\ArticlesService;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class Testالمنشورات extends TestCase
{
    private $controller;
    private $repository;
    private $service;
    private $router;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock('PDO');
        $this->repository = $this->createMock(ArticlesRepository::class);
        $this->service = $this->createMock(ArticlesService::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->controller = new ArticlesController($this->repository, $this->service, $this->router);
    }

    public function testGetAllArticles()
    {
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([
                ['id' => 1, 'title' => 'Article 1'],
                ['id' => 2, 'title' => 'Article 2'],
            ]);

        $response = $this->controller->getAllArticles();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertJson($response->getContent());
    }

    public function testCreateArticle()
    {
        $article = ['title' => 'New Article', 'content' => 'This is a new article'];

        $this->service->expects($this->once())
            ->method('createArticle')
            ->with($article)
            ->willReturn(['id' => 3, 'title' => 'New Article']);

        $response = $this->controller->createArticle($article);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertJson($response->getContent());
    }

    public function testUpdateArticle()
    {
        $articleId = 1;
        $article = ['title' => 'Updated Article', 'content' => 'This is an updated article'];

        $this->service->expects($this->once())
            ->method('updateArticle')
            ->with($articleId, $article)
            ->willReturn(['id' => 1, 'title' => 'Updated Article']);

        $response = $this->controller->updateArticle($articleId, $article);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertJson($response->getContent());
    }

    public function testDeleteArticle()
    {
        $articleId = 1;

        $this->service->expects($this->once())
            ->method('deleteArticle')
            ->with($articleId)
            ->willReturn(true);

        $response = $this->controller->deleteArticle($articleId);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


Note: This is a basic example and you may need to adjust it according to your specific requirements and the implementation of the `ArticlesController`, `ArticlesRepository`, and `ArticlesService` classes.
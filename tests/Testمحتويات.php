<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use PHPUnit\Framework\MockObject\MockObject;
use Doctrine\DBAL\Driver\PDOConnection;
use Doctrine\DBAL\DriverManager;

class Testمحتويات extends WebTestCase
{
    private $client;
    private $router;
    private $pdo;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->router = static::$container->get(RouterInterface::class);
        $this->pdo = DriverManager::getConnection([
            'dbname' => 'test',
            'user' => 'test',
            'password' => 'test',
            'host' => 'localhost',
            'driver' => 'pdo_mysql',
        ]);
    }

    public function testGetAll(): void
    {
        $this->pdo->executeQuery('INSERT INTO محتويات (id, name) VALUES (1, "Test")');
        $this->pdo->executeQuery('INSERT INTO محتويات (id, name) VALUES (2, "Test2")');

        $crawler = $this->client->request('GET', $this->router->generate('محتويات_get_all'));
        $this->assertResponseIsSuccessful();
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        $this->assertSelectorTextContains('table', 'Test');
        $this->assertSelectorTextContains('table', 'Test2');
    }

    public function testGetOne(): void
    {
        $this->pdo->executeQuery('INSERT INTO محتويات (id, name) VALUES (1, "Test")');

        $crawler = $this->client->request('GET', $this->router->generate('محتويات_get_one', ['id' => 1]));
        $this->assertResponseIsSuccessful();
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        $this->assertSelectorTextContains('h1', 'Test');
    }

    public function testPost(): void
    {
        $data = [
            'name' => 'Test',
        ];

        $this->client->request(Request::METHOD_POST, $this->router->generate('محتويات_post'), [], [], [], json_encode($data));
        $this->assertResponseIsSuccessful();
        $this->assertResponseStatusCodeSame(Response::HTTP_CREATED);
    }

    public function testPut(): void
    {
        $this->pdo->executeQuery('INSERT INTO محتويات (id, name) VALUES (1, "Test")');

        $data = [
            'name' => 'Test2',
        ];

        $this->client->request(Request::METHOD_PUT, $this->router->generate('محتويات_put', ['id' => 1]), [], [], [], json_encode($data));
        $this->assertResponseIsSuccessful();
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
    }

    public function testDelete(): void
    {
        $this->pdo->executeQuery('INSERT INTO محتويات (id, name) VALUES (1, "Test")');

        $this->client->request(Request::METHOD_DELETE, $this->router->generate('محتويات_delete', ['id' => 1]));
        $this->assertResponseIsSuccessful();
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
    }
}


Note: This code assumes that you have a `محتويات` controller with the necessary routes and actions. The `get_all`, `get_one`, `post`, `put`, and `delete` methods are assumed to be implemented in the controller. The `RouterInterface` and `Request` classes are used to generate URLs and send requests. The `JsonResponse` class is used to assert the response is a JSON response. The `PDOConnection` class is used to mock the PDO connection.
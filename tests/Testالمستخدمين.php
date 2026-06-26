<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\UsersController;
use App\Repository\UsersRepository;
use App\Service\UsersService;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class Testالمستخدمين extends TestCase
{
    private $usersController;
    private $usersRepository;
    private $usersService;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->usersRepository = $this->createMock(UsersRepository::class);
        $this->usersService = $this->createMock(UsersService::class);
        $this->usersController = new UsersController($this->usersRepository, $this->usersService);
    }

    public function testGetUsers()
    {
        $this->usersRepository->expects($this->once())
            ->method('getAllUsers')
            ->willReturn([
                ['id' => 1, 'name' => 'User 1'],
                ['id' => 2, 'name' => 'User 2'],
            ]);

        $response = $this->usersController->getUsers();
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals([
            ['id' => 1, 'name' => 'User 1'],
            ['id' => 2, 'name' => 'User 2'],
        ], json_decode($response->getContent(), true));
    }

    public function testCreateUser()
    {
        $this->usersService->expects($this->once())
            ->method('createUser')
            ->with(['name' => 'User 1', 'email' => 'user1@example.com'])
            ->willReturn(['id' => 1, 'name' => 'User 1']);

        $response = $this->usersController->createUser(['name' => 'User 1', 'email' => 'user1@example.com']);
        $this->assertEquals(201, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'User 1'], json_decode($response->getContent(), true));
    }

    public function testUpdateUser()
    {
        $this->usersService->expects($this->once())
            ->method('updateUser')
            ->with(1, ['name' => 'User 1 Updated'])
            ->willReturn(['id' => 1, 'name' => 'User 1 Updated']);

        $response = $this->usersController->updateUser(1, ['name' => 'User 1 Updated']);
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'User 1 Updated'], json_decode($response->getContent(), true));
    }

    public function testDeleteUser()
    {
        $this->usersService->expects($this->once())
            ->method('deleteUser')
            ->with(1)
            ->willReturn(true);

        $response = $this->usersController->deleteUser(1);
        $this->assertEquals(204, $response->getStatusCode());
    }
}


Note: This code assumes that the `UsersController`, `UsersRepository`, and `UsersService` classes exist and are properly configured. The `createMock` method is used to create mock objects for the `PDO`, `UsersRepository`, and `UsersService` classes. The `expects` method is used to specify the expected behavior of the mock objects. The `willReturn` method is used to specify the return value of the mock objects. The `getStatusCode` and `getContent` methods are used to retrieve the status code and content of the response, respectively.
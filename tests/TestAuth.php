<?php

namespace App\Tests\Unit\Auth;

use App\Auth\AuthService;
use App\Auth\UserRepository;
use App\Auth\User;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;
use PHPUnit\Framework\MockObject\Call;
use PHPUnit\Framework\MockObject\InvokableMock;
use PHPUnit\Framework\MockObject\Stub;
use PHPUnit\Framework\MockObject\MockObject as MockObjectAlias;
use PHPUnit\Framework\MockObject\MockBuilder as MockBuilderAlias;
use PHPUnit\Framework\MockObject\MockObject as MockObjectAlias2;
use PHPUnit\Framework\MockObject\MockBuilder as MockBuilderAlias2;

class TestAuth extends TestCase
{
    private $authService;
    private $userRepository;

    protected function setUp(): void
    {
        $this->userRepository = $this->createMock(UserRepository::class);
        $this->authService = new AuthService($this->userRepository);
    }

    public function testLoginSuccess()
    {
        $user = new User('john', 'doe', 'johndoe@example.com');
        $this->userRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with('johndoe')
            ->willReturn($user);

        $this->authService->login('johndoe', 'password');
        $this->assertTrue($this->authService->isLoggedIn());
    }

    public function testLoginFailure()
    {
        $this->userRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with('johndoe')
            ->willReturn(null);

        $this->authService->login('johndoe', 'password');
        $this->assertFalse($this->authService->isLoggedIn());
    }

    public function testRegisterSuccess()
    {
        $this->userRepository->expects($this->once())
            ->method('createUser')
            ->with('john', 'doe', 'johndoe@example.com')
            ->willReturn(new User('john', 'doe', 'johndoe@example.com'));

        $this->authService->register('john', 'doe', 'johndoe@example.com');
        $this->assertTrue($this->authService->isLoggedIn());
    }

    public function testRegisterFailure()
    {
        $this->userRepository->expects($this->once())
            ->method('createUser')
            ->with('john', 'doe', 'johndoe@example.com')
            ->willReturn(null);

        $this->authService->register('john', 'doe', 'johndoe@example.com');
        $this->assertFalse($this->authService->isLoggedIn());
    }
}


This test file covers the following scenarios:

1. Successful login with a valid username and password.
2. Failed login with an invalid username or password.
3. Successful registration with valid user data.
4. Failed registration with invalid user data.

The `setUp` method is used to create a mock instance of the `UserRepository` class and an instance of the `AuthService` class, which depends on the `UserRepository` instance.

The `testLoginSuccess` and `testLoginFailure` methods test the login functionality, while the `testRegisterSuccess` and `testRegisterFailure` methods test the registration functionality. In each test, the `expects` method is used to specify the expected behavior of the `UserRepository` instance, and the `willReturn` method is used to specify the expected return value of the `getUserByUsername` and `createUser` methods. The `assertTrue` and `assertFalse` methods are used to assert the expected state of the `AuthService` instance after each test.
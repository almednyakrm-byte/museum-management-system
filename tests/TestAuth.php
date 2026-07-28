<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Auth\Auth;
use App\Auth\User;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;
use PHPUnit\Framework\MockObject\MockObject;

class TestAuth extends TestCase
{
    private $auth;

    protected function setUp(): void
    {
        $this->auth = new Auth();
    }

    /**
     * @test
     */
    public function testLoginSuccess(): void
    {
        // Mock database connection
        $user = new User();
        $user->setId(1);
        $user->setUsername('test_user');
        $user->setPassword('test_password');

        $mockDb = $this->createMock('App\Database\Database');
        $mockDb->method('getUserByUsername')->willReturn($user);

        // Set mock database connection
        $this->auth->setDatabase($mockDb);

        // Login with correct credentials
        $this->auth->login('test_user', 'test_password');

        // Assert session is set
        $this->assertTrue($this->auth->getSession()->has('user_id'));
        $this->assertEquals(1, $this->auth->getSession()->get('user_id'));
    }

    /**
     * @test
     */
    public function testLoginFailure(): void
    {
        // Mock database connection
        $mockDb = $this->createMock('App\Database\Database');
        $mockDb->method('getUserByUsername')->willReturn(null);

        // Set mock database connection
        $this->auth->setDatabase($mockDb);

        // Login with incorrect credentials
        $this->auth->login('test_user', 'wrong_password');

        // Assert session is not set
        $this->assertFalse($this->auth->getSession()->has('user_id'));
    }

    /**
     * @test
     */
    public function testRegisterSuccess(): void
    {
        // Mock database connection
        $mockDb = $this->createMock('App\Database\Database');
        $mockDb->method('insertUser')->willReturn(true);

        // Set mock database connection
        $this->auth->setDatabase($mockDb);

        // Register new user
        $this->auth->register('new_user', 'new_password');

        // Assert session is set
        $this->assertTrue($this->auth->getSession()->has('user_id'));
        $this->assertEquals(1, $this->auth->getSession()->get('user_id'));
    }

    /**
     * @test
     */
    public function testRegisterFailure(): void
    {
        // Mock database connection
        $mockDb = $this->createMock('App\Database\Database');
        $mockDb->method('insertUser')->willReturn(false);

        // Set mock database connection
        $this->auth->setDatabase($mockDb);

        // Register new user
        $this->auth->register('new_user', 'new_password');

        // Assert session is not set
        $this->assertFalse($this->auth->getSession()->has('user_id'));
    }
}
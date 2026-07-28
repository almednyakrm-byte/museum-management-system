<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\VolunteersController;
use App\Repository\VolunteersRepository;
use App\Entity\Volunteer;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class Testالمتطوعين extends TestCase
{
    private $controller;
    private $repository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock('PDO');
        $this->repository = $this->createMock(VolunteersRepository::class);
        $this->controller = new VolunteersController($this->repository);
    }

    public function testGetVolunteers(): void
    {
        $volunteers = [
            new Volunteer('John Doe', 'john@example.com'),
            new Volunteer('Jane Doe', 'jane@example.com'),
        ];

        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($volunteers);

        $response = $this->controller->getVolunteers();
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($volunteers), $response->getContent());
    }

    public function testGetVolunteer(): void
    {
        $volunteer = new Volunteer('John Doe', 'john@example.com');

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($volunteer);

        $response = $this->controller->getVolunteer(1);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($volunteer), $response->getContent());
    }

    public function testGetVolunteerNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->controller->getVolunteer(1);
    }

    public function testCreateVolunteer(): void
    {
        $volunteer = new Volunteer('John Doe', 'john@example.com');

        $this->repository->expects($this->once())
            ->method('save')
            ->with($volunteer);

        $request = $this->createMock(Request::class);
        $request->expects($this->once())
            ->method('request')
            ->with('json')
            ->willReturn(json_encode(['name' => 'John Doe', 'email' => 'john@example.com']));

        $response = $this->controller->createVolunteer($request);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdateVolunteer(): void
    {
        $volunteer = new Volunteer('John Doe', 'john@example.com');

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($volunteer);

        $this->repository->expects($this->once())
            ->method('save')
            ->with($volunteer);

        $request = $this->createMock(Request::class);
        $request->expects($this->once())
            ->method('request')
            ->with('json')
            ->willReturn(json_encode(['name' => 'John Doe', 'email' => 'john@example.com']));

        $response = $this->controller->updateVolunteer(1, $request);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testUpdateVolunteerNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $request = $this->createMock(Request::class);
        $request->expects($this->once())
            ->method('request')
            ->with('json')
            ->willReturn(json_encode(['name' => 'John Doe', 'email' => 'john@example.com']));

        $this->controller->updateVolunteer(1, $request);
    }

    public function testDeleteVolunteer(): void
    {
        $volunteer = new Volunteer('John Doe', 'john@example.com');

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($volunteer);

        $this->repository->expects($this->once())
            ->method('remove')
            ->with($volunteer);

        $response = $this->controller->deleteVolunteer(1);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteVolunteerNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->controller->deleteVolunteer(1);
    }
}
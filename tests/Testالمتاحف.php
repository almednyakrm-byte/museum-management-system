<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\MuseumsController;
use App\Repository\MuseumsRepository;
use App\Entity\Museums;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class Testالمتاحف extends TestCase
{
    private $museumsController;
    private $museumsRepository;
    private $router;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock('PDO');
        $this->museumsRepository = $this->createMock(MuseumsRepository::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->museumsController = new MuseumsController($this->museumsRepository, $this->router);
    }

    public function testGetMuseums()
    {
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM museums')
            ->willReturn($this->createMock('PDOStatement'));

        $response = $this->museumsController->getMuseums();
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testCreateMuseum()
    {
        $museum = new Museums();
        $museum->setName('Test Museum');
        $museum->setDescription('Test Description');

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO museums (name, description) VALUES (:name, :description)')
            ->willReturn($this->createMock('PDOStatement'));

        $response = $this->museumsController->createMuseum($museum);
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdateMuseum()
    {
        $museum = new Museums();
        $museum->setId(1);
        $museum->setName('Test Museum');
        $museum->setDescription('Test Description');

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE museums SET name = :name, description = :description WHERE id = :id')
            ->willReturn($this->createMock('PDOStatement'));

        $response = $this->museumsController->updateMuseum($museum);
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteMuseum()
    {
        $museum = new Museums();
        $museum->setId(1);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM museums WHERE id = :id')
            ->willReturn($this->createMock('PDOStatement'));

        $response = $this->museumsController->deleteMuseum($museum);
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test file covers the CRUD operations for the 'المتاحف' module. The `setUp` method is used to create a new instance of the `MuseumsController` and mock the necessary dependencies. The `testGetMuseums`, `testCreateMuseum`, `testUpdateMuseum`, and `testDeleteMuseum` methods test the GET, POST, PUT, and DELETE requests, respectively. The `expects` method is used to specify the expected behavior of the mocked PDO statements. The `assertInstanceOf` and `assertEquals` methods are used to verify the response status code and type.
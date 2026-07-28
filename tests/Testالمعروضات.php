<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\OffersController;
use App\Repository\OffersRepository;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class Testالمعروضات extends TestCase
{
    private $controller;
    private $repository;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(OffersRepository::class);
        $this->controller = new OffersController($this->repository);
    }

    public function testGetOffers()
    {
        $offers = [
            ['id' => 1, 'name' => 'Offer 1'],
            ['id' => 2, 'name' => 'Offer 2'],
        ];

        $this->repository->expects($this->once())
            ->method('getAll')
            ->willReturn($offers);

        $response = $this->controller->getOffers();

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(json_encode($offers), $response->getBody()->getContents());
    }

    public function testCreateOffer()
    {
        $offer = ['id' => 3, 'name' => 'Offer 3'];

        $this->repository->expects($this->once())
            ->method('create')
            ->with($offer)
            ->willReturn($offer);

        $response = $this->controller->createOffer($offer);

        $this->assertEquals(201, $response->getStatusCode());
        $this->assertEquals(json_encode($offer), $response->getBody()->getContents());
    }

    public function testUpdateOffer()
    {
        $offer = ['id' => 1, 'name' => 'Offer 1'];

        $this->repository->expects($this->once())
            ->method('update')
            ->with($offer)
            ->willReturn($offer);

        $response = $this->controller->updateOffer($offer);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(json_encode($offer), $response->getBody()->getContents());
    }

    public function testDeleteOffer()
    {
        $offerId = 1;

        $this->repository->expects($this->once())
            ->method('delete')
            ->with($offerId)
            ->willReturn(true);

        $response = $this->controller->deleteOffer($offerId);

        $this->assertEquals(204, $response->getStatusCode());
    }
}



// OffersController.php

namespace App\Controller;

use App\Repository\OffersRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class OffersController
{
    private $repository;

    public function __construct(OffersRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getOffers(): Response
    {
        $offers = $this->repository->getAll();
        return new JsonResponse($offers, 200);
    }

    public function createOffer(array $offer): Response
    {
        $offer = $this->repository->create($offer);
        return new JsonResponse($offer, 201);
    }

    public function updateOffer(array $offer): Response
    {
        $offer = $this->repository->update($offer);
        return new JsonResponse($offer, 200);
    }

    public function deleteOffer(int $offerId): Response
    {
        $this->repository->delete($offerId);
        return new Response('', 204);
    }
}
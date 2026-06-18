<?php

namespace App\Controller\Api;

use App\Entity\Country;
use App\Repository\CountryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/countries', name: 'api_countries_')]
class CountryController extends AbstractController
{
    public function __construct(
        private CountryRepository $countryRepository,
        private EntityManagerInterface $entityManager,
    ) {}

    private function countryToArray(Country $country): array
    {
        return [
            'id' => $country->getId(),
            'name' => $country->getName(),
            'code' => $country->getCode(),
            'capital' => $country->getCapital(),
            'population' => $country->getPopulation(),
            'createdAt' => $country->getCreatedAt()?->format('Y-m-d H:i:s'),
            'updatedAt' => $country->getUpdatedAt()?->format('Y-m-d H:i:s'),
        ];
    }

    #[Route('', name: 'index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $countries = $this->countryRepository->findAll();
        return new JsonResponse([
            'success' => true, 
            'data' => array_map([$this, 'countryToArray'], $countries), 
            'count' => count($countries)
        ]);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $country = $this->countryRepository->find($id);
        if (!$country) {
            return new JsonResponse(['success' => false, 'message' => 'Country not found'], 404);
        }
        return new JsonResponse(['success' => true, 'data' => $this->countryToArray($country)]);
    }

    #[Route('', name: 'store', methods: ['POST'])]
    public function store(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        if (!$data) return new JsonResponse(['success' => false, 'message' => 'Invalid JSON'], 400);

        $required = ['name', 'code', 'capital'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                return new JsonResponse(['success' => false, 'message' => 'Validation failed', 'errors' => [$field => ['Required']]], 422);
            }
        }

        if ($this->countryRepository->findByName($data['name']) || $this->countryRepository->findByCode($data['code'])) {
            return new JsonResponse(['success' => false, 'message' => 'Already exists'], 422);
        }

        $country = new Country();
        $country->setName($data['name']);
        $country->setCode($data['code']);
        $country->setCapital($data['capital']);
        $country->setPopulation((int)($data['population'] ?? 0));

        $this->entityManager->persist($country);
        $this->entityManager->flush();

        return new JsonResponse(['success' => true, 'message' => 'Created', 'data' => $this->countryToArray($country)], 201);
    }

    #[Route('/{id}', name: 'update', methods: ['PATCH'])]
    public function update(Request $request, int $id): JsonResponse
    {
        $country = $this->countryRepository->find($id);
        if (!$country) return new JsonResponse(['success' => false, 'message' => 'Not found'], 404);

        $data = json_decode($request->getContent(), true);
        if (isset($data['name'])) $country->setName($data['name']);
        if (isset($data['code'])) $country->setCode($data['code']);
        if (isset($data['capital'])) $country->setCapital($data['capital']);
        if (isset($data['population'])) $country->setPopulation((int)$data['population']);
        
        $country->setUpdatedAt(new \DateTime());
        $this->entityManager->flush();

        return new JsonResponse(['success' => true, 'data' => $this->countryToArray($country)]);
    }

    #[Route('/{id}', name: 'destroy', methods: ['DELETE'])]
    public function destroy(int $id): JsonResponse
    {
        $country = $this->countryRepository->find($id);
        if (!$country) return new JsonResponse(['success' => false, 'message' => 'Not found'], 404);

        $this->entityManager->remove($country);
        $this->entityManager->flush();

        return new JsonResponse(['success' => true, 'message' => 'Deleted']);
    }
}
<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/api/tokens", name="api_tokens_")
 */
class TokenController extends AbstractController
{
    /**
     * @Route("", name="index", methods={"GET"})
     */
    public function index(): JsonResponse
    {
        return new JsonResponse([
            ['id' => 1, 'token' => 'symfony_jwt_access_example_789', 'type' => 'access', 'status' => 'active'],
            ['id' => 2, 'token' => 'symfony_jwt_refresh_example_012', 'type' => 'refresh', 'status' => 'expired']
        ], 200);
    }

    /**
     * @Route("", name="store", methods={"POST"})
     */
    public function store(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $type = $data['type'] ?? 'access';

        return new JsonResponse([
            'message' => 'Token created successfully in Symfony!',
            'data' => [
                'id' => rand(3, 999),
                'token' => bin2hex(random_bytes(16)),
                'type' => $type,
                'status' => 'active'
            ]
        ], 201);
    }

    /**
     * @Route("/{id}", name="show", methods={"GET"})
     */
    public function show(int $id): JsonResponse
    {
        return new JsonResponse([
            'id' => $id,
            'token' => 'symfony_mock_token_' . $id,
            'type' => 'access',
            'status' => 'active'
        ], 200);
    }

    /**
     * @Route("/{id}", name="update", methods={"PATCH"})
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        return new JsonResponse([
            'message' => "Token {$id} updated in Symfony",
            'updated_data' => $data
        ], 200);
    }

    /**
     * @Route("/{id}", name="destroy", methods={"DELETE"})
     */
    public function destroy(int $id): JsonResponse
    {
        return new JsonResponse([
            'message' => "Token {$id} has been deleted from Symfony"
        ], 200);
    }
}
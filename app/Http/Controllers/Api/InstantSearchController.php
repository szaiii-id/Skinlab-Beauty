<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Catalog\ProductRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InstantSearchController extends Controller
{
    protected ProductRepository $productRepository;

    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = $request->query('q');
        if (! is_string($query) || trim($query) === '') {
            return response()->json([]);
        }

        $result = $this->productRepository->getInstantSearchResult($query, 8);

        return response()->json($result);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\LocaleRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    protected $localeRepository;

    public function __construct(LocaleRepositoryInterface $localeRepository)
    {
        $this->localeRepository = $localeRepository;
    }

    /**
     * Display a listing of locales.
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->query('per_page', 15);
        $locales = $this->localeRepository->paginate($perPage);

        return response()->json($locales);
    }

    /**
     * Store a newly created locale.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:10|unique:locales,code',
            'name' => 'required|string|max:100',
            'is_active' => 'sometimes|boolean',
        ]);

        $locale = $this->localeRepository->create($validated);

        return response()->json($locale, 201);
    }

    /**
     * Display the specified locale.
     */
    public function show(int $id): JsonResponse
    {
        $locale = $this->localeRepository->find($id);

        if (!$locale) {
            return response()->json(['message' => 'Locale not found'], 404);
        }

        return response()->json($locale);
    }

    /**
     * Update the specified locale.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'code' => 'sometimes|string|max:10|unique:locales,code,' . $id,
            'name' => 'sometimes|string|max:100',
            'is_active' => 'sometimes|boolean',
        ]);

        $locale = $this->localeRepository->update($id, $validated);

        return response()->json($locale);
    }

    /**
     * Remove the specified locale.
     */
    public function destroy(int $id): JsonResponse
    {
        $this->localeRepository->delete($id);

        return response()->json(['message' => 'Locale deleted successfully']);
    }

    /**
     * Get only active locales.
     */
    public function active(): JsonResponse
    {
        $locales = $this->localeRepository->getActive();

        return response()->json($locales);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTranslationRequest;
use App\Http\Requests\UpdateTranslationRequest;
use App\Repositories\Contracts\TranslationRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TranslationController extends Controller
{
    protected $translationRepository;

    public function __construct(TranslationRepositoryInterface $translationRepository)
    {
        $this->translationRepository = $translationRepository;
    }

    /**
     * @OA\Get(
     *     path="/translations",
     *     tags={"Translations"},
     *     summary="Get all translations",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="key",
     *         in="query",
     *         description="Filter by key",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="value",
     *         in="query",
     *         description="Filter by value",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="locale_id",
     *         in="query",
     *         description="Filter by locale ID",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Items per page",
     *         @OA\Schema(type="integer", default=15)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Translations list",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Translation"))
     *         )
     *     )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['key', 'value', 'locale_id', 'tag_ids', 'per_page']);
        
        $translations = $this->translationRepository->getTranslationsWithFilters($filters);

        return response()->json($translations);
    }

    /**
     * @OA\Post(
     *     path="/translations",
     *     tags={"Translations"},
     *     summary="Create a new translation",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"key","value","locale_id"},
     *             @OA\Property(property="key", type="string", example="auth.login"),
     *             @OA\Property(property="value", type="string", example="Login"),
     *             @OA\Property(property="locale_id", type="integer", example=1),
     *             @OA\Property(property="tag_ids", type="array", @OA\Items(type="integer"))
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Translation created",
     *         @OA\JsonContent(ref="#/components/schemas/Translation")
     *     ),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function store(StoreTranslationRequest $request): JsonResponse
    {
        $translation = $this->translationRepository->create($request->validated());

        return response()->json($translation, 201);
    }

    /**
     * Display the specified translation.
     */
    public function show(int $id): JsonResponse
    {
        $translation = $this->translationRepository->find($id);

        if (!$translation) {
            return response()->json(['message' => 'Translation not found'], 404);
        }

        return response()->json($translation);
    }

    /**
     * Update the specified translation.
     */
    public function update(UpdateTranslationRequest $request, int $id): JsonResponse
    {
        $translation = $this->translationRepository->update($id, $request->validated());

        return response()->json($translation);
    }

    /**
     * Remove the specified translation.
     */
    public function destroy(int $id): JsonResponse
    {
        $this->translationRepository->delete($id);

        return response()->json(['message' => 'Translation deleted successfully']);
    }

    /**
     * Search translations by key.
     */
    public function searchByKey(Request $request): JsonResponse
    {
        $request->validate([
            'key' => 'required|string',
        ]);

        $translations = $this->translationRepository->searchByKey($request->key);

        return response()->json($translations);
    }

    /**
     * Search translations by value.
     */
    public function searchByValue(Request $request): JsonResponse
    {
        $request->validate([
            'value' => 'required|string',
        ]);

        $translations = $this->translationRepository->searchByValue($request->value);

        return response()->json($translations);
    }

    /**
     * Filter translations by tags.
     */
    public function filterByTags(Request $request): JsonResponse
    {
        $request->validate([
            'tag_ids' => 'required|array',
            'tag_ids.*' => 'exists:tags,id',
        ]);

        $translations = $this->translationRepository->filterByTags($request->tag_ids);

        return response()->json($translations);
    }

    /**
     * @OA\Get(
     *     path="/translations/export",
     *     tags={"Translations"},
     *     summary="Export translations for frontend",
     *     @OA\Parameter(
     *         name="locale",
     *         in="query",
     *         description="Filter by locale code",
     *         @OA\Schema(type="string", example="en")
     *     ),
     *     @OA\Parameter(
     *         name="tags",
     *         in="query",
     *         description="Filter by tag names - comma-separated (e.g., mobile,web)",
     *         @OA\Schema(type="string", example="mobile,web")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Exported translations",
     *         @OA\JsonContent(
     *             type="object",
     *             example={"en": {"auth.login": "Login", "auth.logout": "Logout"}}
     *         )
     *     )
     * )
     */
    public function export(Request $request): JsonResponse
    {
        $request->validate([
            'locale' => 'sometimes|string|exists:locales,code',
            'tags' => 'sometimes|string',
        ]);

        $locale = $request->query('locale');
        $tagsInput = $request->query('tags');
        
        // Convert comma-separated string to array
        $tags = $tagsInput ? array_map('trim', explode(',', $tagsInput)) : null;

        $translations = $this->translationRepository->exportForFrontend($locale, $tags);

        return response()->json($translations);
    }
}

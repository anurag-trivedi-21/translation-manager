<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\TagRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TagController extends Controller
{
    protected $tagRepository;

    public function __construct(TagRepositoryInterface $tagRepository)
    {
        $this->tagRepository = $tagRepository;
    }

    /**
     * Display a listing of tags.
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->query('per_page', 15);
        $tags = $this->tagRepository->paginate($perPage);

        return response()->json($tags);
    }

    /**
     * Store a newly created tag.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:tags,name',
            'description' => 'sometimes|string|max:255',
        ]);

        $tag = $this->tagRepository->create($validated);

        return response()->json($tag, 201);
    }

    /**
     * Display the specified tag.
     */
    public function show(int $id): JsonResponse
    {
        $tag = $this->tagRepository->find($id);

        if (!$tag) {
            return response()->json(['message' => 'Tag not found'], 404);
        }

        return response()->json($tag);
    }

    /**
     * Update the specified tag.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:50|unique:tags,name,' . $id,
            'description' => 'sometimes|string|max:255',
        ]);

        $tag = $this->tagRepository->update($id, $validated);

        return response()->json($tag);
    }

    /**
     * Remove the specified tag.
     */
    public function destroy(int $id): JsonResponse
    {
        $this->tagRepository->delete($id);

        return response()->json(['message' => 'Tag deleted successfully']);
    }
}

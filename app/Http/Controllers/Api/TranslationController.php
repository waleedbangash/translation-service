<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\TranslationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Api\OpenApi as OA;
use Exception;

class TranslationController extends Controller
{
    protected $translationService;

    public function __construct(TranslationService $translationService)
    {
        $this->translationService = $translationService;
    }

    /**
     * Get all translations with filters and pagination
     *
     * @OA\Get(
     *     path="/api/translations",
     *     summary="Get translations with filters",
     *     tags={"Translations"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="translation_key", in="query", description="Filter by translation key", required=false, @OA\Schema(type="string")),
     *     @OA\Parameter(name="locale", in="query", description="Filter by locale", required=false, @OA\Schema(type="string")),
     *     @OA\Parameter(name="tags[]", in="query", description="Filter by tags", required=false, @OA\Schema(type="array", @OA\Items(type="string"))),
     *     @OA\Parameter(name="page", in="query", description="Page number", required=false, @OA\Schema(type="integer")),
     *     @OA\Parameter(name="per_page", in="query", description="Items per page", required=false, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Translations fetched successfully"),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=500, description="Server error")
     * )
     */
    public function index(Request $request)
    {
        try {
            $filters = $request->only(['translation_key', 'locale', 'tags', 'page', 'per_page']);
            $cacheKey = 'translations_' . md5(json_encode($filters));

            $translations = $this->translationService->getAll($filters);

            return response()->json([
                'success' => true,
                'data' => $translations
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch translations',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create a new translation
     *
     * @OA\Post(
     *     path="/api/translations",
     *     summary="Create a new translation",
     *     tags={"Translations"},
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"key","locale","content"},
     *             @OA\Property(property="key", type="string", example="welcome"),
     *             @OA\Property(property="locale", type="string", example="en"),
     *             @OA\Property(property="content", type="string", example="Welcome"),
     *             @OA\Property(property="tags", type="array", @OA\Items(type="string"))
     *         )
     *     ),
     *     @OA\Response(response=201, description="Translation created successfully"),
     *     @OA\Response(response=422, description="Validation failed"),
     *     @OA\Response(response=500, description="Server error")
     * )
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'key' => 'required|string|max:255',
            'locale' => 'required|string|max:10',
            'content' => 'required|string',
            'tags' => 'array'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            $translation = $this->translationService->create($request->all());
            return response()->json(['success' => true, 'data' => $translation], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Translation creation failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get a single translation
     *
     * @OA\Get(
     *     path="/api/translations/{id}",
     *     summary="Get a single translation",
     *     tags={"Translations"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Translation found"),
     *     @OA\Response(response=404, description="Translation not found"),
     *     @OA\Response(response=500, description="Server error")
     * )
     */
    public function show(int $id)
    {
        try {
            $translation = $this->translationService->find($id);
            if (!$translation) {
                return response()->json(['success' => false, 'message' => 'Translation not found'], 404);
            }
            return response()->json(['success' => true, 'data' => $translation]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch translation',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update a translation
     *
     * @OA\Put(
     *     path="/api/translations/{id}",
     *     summary="Update a translation",
     *     tags={"Translations"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"key","locale","content"},
     *             @OA\Property(property="key", type="string", example="welcome"),
     *             @OA\Property(property="locale", type="string", example="en"),
     *             @OA\Property(property="content", type="string", example="Welcome"),
     *             @OA\Property(property="tags", type="array", @OA\Items(type="string"))
     *         )
     *     ),
     *     @OA\Response(response=200, description="Translation updated successfully"),
     *     @OA\Response(response=422, description="Validation failed"),
     *     @OA\Response(response=500, description="Server error")
     * )
     */
    public function update(Request $request, int $id)
    {
        $validator = Validator::make($request->all(), [
            'key' => 'required|string|max:255',
            'locale' => 'required|string|max:10',
            'content' => 'required|string',
            'tags' => 'array'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            $translation = $this->translationService->update($id, $request->all());
            return response()->json(['success' => true, 'data' => $translation, 'message' => 'Translation updated successfully']);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Translation update failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export translations by locale
     *
     * @OA\Get(
     *     path="/api/translations/export/{locale}",
     *     summary="Export translations by locale",
     *     tags={"Translations"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="locale", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\Response(response=200, description="Export successful"),
     *     @OA\Response(response=500, description="Export failed")
     * )
     */
    public function export(string $locale)
    {
        try {
            $translations = $this->translationService->export($locale);
            return response()->json([
                'success' => true,
                'message' => 'Translations exported successfully',
                'data' => $translations
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Export failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Resources\TranslationResource;
use App\Models\Translation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class TranslationController extends Controller
{
    // filepath: app/Http/Controllers/Api/v1/TranslationController.php
    /**
     * @OA\Get(
     *     path="/api/translations",
     *     summary="Get a list of translations",
     *     tags={"Translations"},
     *
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */

    // 1. List/Search Translations
    public function index(Request $request)
    {
        $query = Translation::query();

        // Filters
        $is_paginate = true;
        if ($request->has('tags')) {
            $is_paginate = false;
            $query->where('tags', 'like', '%'.$request->tags.'%');
        }
        if ($request->has('key')) {
            $is_paginate = false;
            $query->where('key', $request->key);
        }
        if ($request->has('content')) {
            $is_paginate = false;
            $query->where('content', 'like', '%'.$request->content.'%');
        }
        if ($is_paginate) {
            return TranslationResource::collection($query->paginate(100));
        } else {
            return TranslationResource::collection($query->get());
        }
    }

    /**
     * @OA\Post(
     *     path="/api/translations",
     *     summary="Create a translation",
     *     tags={"Translations"},
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *             required={"locale","key","content"},
     *
     *             @OA\Property(property="locale", type="string"),
     *             @OA\Property(property="key", type="string"),
     *             @OA\Property(property="content", type="string"),
     *             @OA\Property(property="tags", type="string")
     *         )
     *     ),
     *
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    // 2. Create Translation
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'locale' => 'required|string',
            'key' => 'required|string|unique:translations,key',
            'content' => 'required|string',
            'tags' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $translation = Translation::create($request->all());

        return new TranslationResource($translation);
        // return response()->json($translation, 201);
    }

    // filepath: app/Http/Controllers/Api/v1/TranslationController.php
    /**
     * @OA\Post(
     *     path="/api/translations/{id}",
     *     summary="Update translation",
     *     tags={"Translations"},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="locale", type="string"),
     *             @OA\Property(property="key", type="string"),
     *             @OA\Property(property="content", type="string"),
     *             @OA\Property(property="tags", type="string")
     *         )
     *     ),
     *
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */

    // 3. Update Translation
    public function update(Request $request, $id)
    {
        $translation = Translation::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'locale' => 'sometimes|required|string',
            'key' => 'sometimes|required|string|unique:translations,key,'.$id,
            'content' => 'sometimes|required|string',
            'tags' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $translation->update($request->all());

        return new TranslationResource($translation);

        return response()->json($translation);
    }

    /**
     * @OA\Get(
     *     path="/api/translations/export",
     *     summary="Export translations",
     *     tags={"Translations"},
     *
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    // 5. Export Translations
    public function export(Request $request)
    {

        $groupedTranslations = Cache::remember('grouped_translations', 3600, function () {
            return Translation::query()
                ->select(['locale', 'key', 'content'])
                ->get()
                ->groupBy('locale')
                ->map(function ($translations) {
                    return $translations->pluck('content', 'key');
                });
        });

        return response()->json($groupedTranslations);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Resources\Translations\TranslationResource;
use App\Services\Translation\TranslationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;

class TranslationController extends Controller
{
    /**
     * @OA\Get(
     *      path="/api/translations/{locale}",
     *      operationId="getTranslations",
     *      tags={"Translations"},
     *      summary="Get translations by locale",
     *      description="Get translations by locale",
     *      @OA\Parameter(
     *              name="locale",
     *              description="locale",
     *              required=true,
     *              in="query",
     *              @OA\Schema(
     *                  type="string"
     *              )
     *       ),
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *       )
     *     )
     * @throws Exception
     */
    public function getTranslations(TranslationService $translationService): JsonResponse| TranslationResource
    {
        try {
            $translations = $translationService->handle();
        } catch (BadRequestException $e) {
            $response = ['message' => $e->getMessage(), 'code' => $e->getCode()];

            return response()->json($response, 400);
        }

        return new TranslationResource($translations);
    }
}

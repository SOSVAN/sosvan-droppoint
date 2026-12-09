<?php

namespace App\Http\Controllers;

use App\Models\BusinessOrderDraft;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class BusinessOrderDraftController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }

    public function show(Request $request): JsonResponse
    {
        $user = Auth::user();
        $businessSender = $user->businessSender;

        if (!$businessSender) {
            return response()->json([
                'status' => 'error',
                'message' => 'Business sender not found.',
            ], 403);
        }

        $draftId = $request->query('draft_id');

        $draftQuery = BusinessOrderDraft::where('user_id', $user->id)
            ->where('business_sender_id', $businessSender->id)
            ->where(function ($query) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            });

        if ($draftId) {
            $draftQuery->where('draft_id', $draftId);
        } else {
            $draftQuery->whereIn('status', [
                BusinessOrderDraft::STATUS_DRAFT,
                BusinessOrderDraft::STATUS_SUBMITTED,
            ]);
        }

        $draft = $draftQuery->latest('updated_at')->first();

        return response()->json([
            'status' => 'success',
            'data' => $draft ? $this->formatDraft($draft) : null,
        ]);
    }

    public function upsert(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'draft_id' => 'nullable|string|max:80',
            'payload' => 'required|array',
            'event' => 'nullable|string|max:120',
            'last_error' => 'nullable|string|max:1000',
        ]);

        $user = Auth::user();
        $businessSender = $user->businessSender;

        if (!$businessSender) {
            return response()->json([
                'status' => 'error',
                'message' => 'Business sender not found.',
            ], 403);
        }

        $draftId = $validated['draft_id'] ?? Str::uuid()->toString();
        $existingDraft = BusinessOrderDraft::where('draft_id', $draftId)->first();

        if (
            $existingDraft &&
            ((int) $existingDraft->user_id !== (int) $user->id ||
                (int) $existingDraft->business_sender_id !== (int) $businessSender->id)
        ) {
            return response()->json([
                'status' => 'error',
                'message' => 'Juodraštis nepriklauso prisijungusiam verslo siuntėjui.',
            ], 403);
        }

        if ($existingDraft && $existingDraft->status === BusinessOrderDraft::STATUS_COMPLETED) {
            return response()->json([
                'status' => 'success',
                'data' => $this->formatDraft($existingDraft),
            ]);
        }

        $draft = BusinessOrderDraft::updateOrCreate(
            [
                'draft_id' => $draftId,
            ],
            [
                'user_id' => $user->id,
                'business_sender_id' => $businessSender->id,
                'payload' => $this->sanitizePayload($validated['payload']),
                'status' => BusinessOrderDraft::STATUS_DRAFT,
                'last_event' => $validated['event'] ?? 'draft_saved',
                'last_error' => $validated['last_error'] ?? null,
                'user_agent' => $request->userAgent(),
                'expires_at' => now()->addDays(14),
            ]
        );

        return response()->json([
            'status' => 'success',
            'data' => $this->formatDraft($draft),
        ]);
    }

    public function destroy(string $draftId): JsonResponse
    {
        $user = Auth::user();
        $businessSender = $user->businessSender;

        $draft = BusinessOrderDraft::where('draft_id', $draftId)
            ->where('user_id', $user->id)
            ->when($businessSender, fn ($query) => $query->where('business_sender_id', $businessSender->id))
            ->first();

        if ($draft && $draft->status !== BusinessOrderDraft::STATUS_COMPLETED) {
            $draft->update([
                'status' => BusinessOrderDraft::STATUS_ABANDONED,
                'last_event' => 'draft_cleared',
                'expires_at' => now(),
            ]);
        }

        return response()->json(['status' => 'success']);
    }

    public function telemetry(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'event' => 'required|string|max:120',
            'draft_id' => 'nullable|string|max:80',
            'context' => 'nullable|array',
            'error' => 'nullable|string|max:1000',
        ]);

        $user = Auth::user();
        $businessSender = $user->businessSender;
        $context = $this->sanitizePayload($validated['context'] ?? []);

        if (!empty($validated['draft_id'])) {
            BusinessOrderDraft::where('draft_id', $validated['draft_id'])
                ->where('user_id', $user->id)
                ->when($businessSender, fn ($query) => $query->where('business_sender_id', $businessSender->id))
                ->update([
                    'last_event' => $validated['event'],
                    'last_error' => $validated['error'] ?? null,
                    'user_agent' => $request->userAgent(),
                ]);
        }

        Log::info('Business order form telemetry', [
            'event' => $validated['event'],
            'draft_id' => $validated['draft_id'] ?? null,
            'user_id' => $user->id,
            'business_sender_id' => $businessSender?->id,
            'context' => $context,
            'error' => $validated['error'] ?? null,
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json(['status' => 'success']);
    }

    private function formatDraft(BusinessOrderDraft $draft): array
    {
        return [
            'draft_id' => $draft->draft_id,
            'payload' => $draft->payload,
            'order_ids' => $draft->order_ids,
            'status' => $draft->status,
            'last_event' => $draft->last_event,
            'updated_at' => $draft->updated_at?->toIso8601String(),
            'completed_at' => $draft->completed_at?->toIso8601String(),
        ];
    }

    private function sanitizePayload(array $payload): array
    {
        return $this->sanitizeArray($payload);
    }

    private function sanitizeArray(array $payload): array
    {
        $result = [];

        foreach ($payload as $key => $value) {
            if (in_array($key, ['images', 'imageFiles', 'uploadedImages'], true)) {
                $result[$key . '_count'] = is_array($value) ? count($value) : 0;
                continue;
            }

            if (is_array($value)) {
                $result[$key] = $this->sanitizeArray($value);
                continue;
            }

            $result[$key] = is_string($value) && strlen($value) > 2000
                ? substr($value, 0, 2000)
                : $value;
        }

        return $result;
    }
}

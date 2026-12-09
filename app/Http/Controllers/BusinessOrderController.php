<?php

namespace App\Http\Controllers;

use App\Http\Requests\BusinessOrder\CreateBusinessOrderRequest;
use App\Services\Order\CreateBusinessOrderService;
use App\Services\Billing\BusinessMonthlyBillingService;
use App\Models\BusinessOrderDraft;
use App\Models\Order;
use App\Models\Payment;
use App\Events\OrderPaymentEvent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;

class BusinessOrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }

    /**
     * Create a new business order
     */
    public function createOrder(
        CreateBusinessOrderRequest $request,
        CreateBusinessOrderService $createBusinessOrderService,
        BusinessMonthlyBillingService $businessMonthlyBillingService
    ): JsonResponse
    {
        $draft = null;

        try {
            $user = Auth::user();
            
            $businessSender = $user->businessSender;

            // Check if user is a business sender
            if (!$businessSender) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'You do not have permission to create business orders.'
                ], 403);
            }

            $orderData = $request->validated();
            $draftId = $request->input('draft_id');

            if ($draftId) {
                $draftResult = $this->prepareDraftForSubmit($draftId, $user->id, $businessSender->id, $orderData, $request->userAgent());

                if ($draftResult instanceof JsonResponse) {
                    return $draftResult;
                }

                $draft = $draftResult;
            }

            \Log::debug('BusinessOrderController: Request data before order creation', [
                'request_data' => $this->sanitizeOrderPayload($request->all()),
                'user_id' => $user->id
            ]);
            
            \Log::debug('BusinessOrderController: Validated data', [
                'validated_data' => $this->sanitizeOrderPayload($orderData),
                'user_id' => $user->id
            ]);
            
            $orderIds = $createBusinessOrderService->handle($orderData, $user);

            if ($businessSender->monthly_billing_enabled) {
                $invoice = $businessMonthlyBillingService->activateOrdersForCurrentInvoice($businessSender, $orderIds);
                $this->markDraftCompleted($draft, $orderIds);

                return response()->json([
                    'status' => 'success',
                    'message' => 'Business order added to monthly invoice successfully',
                    'data' => [
                        'order_ids' => $orderIds,
                        'requires_payment' => false,
                        'monthly_billing' => true,
                        'invoice' => [
                            'id' => $invoice->id,
                            'invoice_number' => $invoice->invoice_number,
                            'period_start' => $invoice->period_start?->toDateString(),
                            'period_end' => $invoice->period_end?->toDateString(),
                            'total_amount' => $invoice->total_amount,
                        ],
                    ]
                ]);
            }

            $this->markDraftCompleted($draft, $orderIds);

            return response()->json([
                'status' => 'success',
                'message' => 'Business order created successfully',
                'data' => [
                    'order_ids' => $orderIds,
                    'requires_payment' => true,
                    'monthly_billing' => false,
                ]
            ]);

        } catch (BadRequestException $e) {
            $this->markDraftFailed($draft, $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        } catch (\Exception $e) {
            $this->markDraftFailed($draft, $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while creating the order: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark business orders as paid without external payment (admin only)
     */
    public function adminPay(Request $request): JsonResponse
    {
        $user = Auth::user();

        if ($user->email !== 'sosvanltd@gmail.com') {
            return response()->json([
                'status' => 'error',
                'message' => 'You do not have permission to perform admin payments.'
            ], 403);
        }

        $validatedData = $request->validate([
            'order_ids' => 'required|array|min:1',
            'order_ids.*' => 'integer'
        ]);

        $orderIds = $validatedData['order_ids'];

        $orders = Order::whereIn('id', $orderIds)->get();

        if ($orders->count() !== count($orderIds)) {
            return response()->json([
                'status' => 'error',
                'message' => 'One or more orders were not found.'
            ], 404);
        }

        $businessSenderId = $orders->first()->business_sender_id;

        if (!$businessSenderId) {
            return response()->json([
                'status' => 'error',
                'message' => 'Orders do not belong to a business sender.'
            ], 400);
        }

        // Ensure all orders belong to same business sender and are unpaid
        foreach ($orders as $order) {
            if ($order->business_sender_id !== $businessSenderId) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'All orders must belong to the same business sender.'
                ], 400);
            }

            if ($order->status !== Order::STATUS_UNPAYED) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Only unpaid orders can be marked as paid manually.'
                ], 400);
            }
        }

        if ($user->businessSender && $user->businessSender->id !== $businessSenderId) {
            return response()->json([
                'status' => 'error',
                'message' => 'You do not have access to these orders.'
            ], 403);
        }

        DB::transaction(function () use ($orders, $businessSenderId, $orderIds) {
            $orderInfo = $orders->map(function ($order) {
                return [
                    'code' => $order->shipment_code,
                    'price' => $order->price,
                ];
            })->toArray();

            $totalPrice = $orders->sum('price');
            $paymentRef = 'ADMIN-' . Str::uuid()->toString();

            Payment::create([
                Payment::COL_BUSINESS_SENDER_ID => $businessSenderId,
                Payment::COL_SENDER_ID => null,
                Payment::COL_PAYER_TYPE => 'admin',
                Payment::COL_ORDER_ID => $orders->first()->order_id,
                Payment::COL_PAYMENT_REF => $paymentRef,
                Payment::COL_PRICE => $totalPrice,
                Payment::COL_RESPONSE => json_encode(['mode' => 'admin_manual']),
                Payment::COL_ORDERS => json_encode($orderInfo),
            ]);

            foreach ($orders as $order) {
                OrderPaymentEvent::dispatch($order);
            }
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Apmokėti užsakymai sėkmingai.',
            'data' => [
                'order_ids' => $orderIds
            ]
        ]);
    }

    /**
     * Get business orders with filtering and pagination
     */
    public function getOrders(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            
            if (!$user->businessSender) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'You do not have permission to view business orders.'
                ], 403);
            }

            $businessSender = $user->businessSender;
            if (!$businessSender) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Business sender not found.'
                ], 404);
            }

            $page = $request->get('page', 1);
            $perPage = $request->get('per_page', 10);
            $status = $request->get('status');
            $search = $request->get('search');
            $dateFrom = $request->get('date_from');
            $dateTo = $request->get('date_to');

            $query = Order::where('business_sender_id', $businessSender->id)
                ->where('status', '!=', Order::STATUS_UNPAYED)
                ->with([
                    'pickupCity', 
                    'deliveryCity', 
                    'pickupDropPoint', 
                    'deliveryDropPoint',
                    'orderDetails',
                    'orderCodes'
                ]);

            // Apply filters
            if ($status) {
                $query->where('status', $status);
            }

            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('order_ref', 'like', "%{$search}%")
                      ->orWhere('sender_phone', 'like', "%{$search}%")
                      ->orWhere('recipient_phone', 'like', "%{$search}%");
                });
            }

            if ($dateFrom) {
                $query->whereDate('created_at', '>=', $dateFrom);
            }

            if ($dateTo) {
                $query->whereDate('created_at', '<=', $dateTo);
            }

            $orders = $query->orderBy('created_at', 'desc')
                ->paginate($perPage, ['*'], 'page', $page);

            $formattedOrders = $orders->getCollection()->map(function ($order) {
                return [
                    'id' => $order->id,
                    'order_ref' => $order->order_ref,
                    'status' => $this->mapOrderStatus($order->status),
                    'status_raw' => $order->status,
                    'created_at' => $order->created_at->format('Y-m-d H:i:s'),
                    'created_at_formatted' => $order->created_at->format('d.m.Y H:i'),
                    'pickup_info' => [
                        'city' => $order->pickupCity?->name,
                        'address' => $order->pickup_address,
                        'drop_point' => $order->pickupDropPoint?->name,
                    ],
                    'delivery_info' => [
                        'city' => $order->deliveryCity?->name ?? $order->drop_off_address_city,
                        'address' => $order->drop_off_address,
                        'apartment' => $order->drop_off_apartment,
                        'drop_point' => $order->deliveryDropPoint?->name,
                    ],
                    'contact_info' => [
                        'sender_phone' => $order->sender_phone,
                        'recipient_phone' => $order->recipient_phone,
                    ],
                    'package_info' => [
                        'weight' => $order->orderDetails?->order_weight,
                        'price' => $order->orderDetails?->item_price,
                        'description' => $order->orderDetails?->order_description,
                        'fragile' => $order->fragile,
                        'udrop_size' => $order->orderDetails?->udrop_size,
                    ],
                    'codes' => [
                        'sender_code' => $order->orderCodes?->sender_code,
                        'recipient_code' => $order->orderCodes?->recipient_code,
                    ],
                    'price' => $order->price,
                    'delivery_type' => $order->deliveryType?->name,
                ];
            });

            return response()->json([
                'status' => 'success',
                'data' => $formattedOrders,
                'meta' => [
                    'current_page' => $orders->currentPage(),
                    'last_page' => $orders->lastPage(),
                    'per_page' => $orders->perPage(),
                    'total' => $orders->total(),
                    'from' => $orders->firstItem(),
                    'to' => $orders->lastItem(),
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while fetching orders: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Map order status to frontend format
     */
    private function prepareDraftForSubmit(string $draftId, int $userId, int $businessSenderId, array $orderData, ?string $userAgent)
    {
        return DB::transaction(function () use ($draftId, $userId, $businessSenderId, $orderData, $userAgent) {
            $draft = BusinessOrderDraft::where('draft_id', $draftId)->lockForUpdate()->first();

            if (
                $draft &&
                ((int) $draft->user_id !== (int) $userId ||
                    (int) $draft->business_sender_id !== (int) $businessSenderId)
            ) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Juodraštis nepriklauso prisijungusiam verslo siuntėjui.',
                ], 403);
            }

            if (!$draft) {
                return BusinessOrderDraft::create([
                    'draft_id' => $draftId,
                    'user_id' => $userId,
                    'business_sender_id' => $businessSenderId,
                    'payload' => $this->sanitizeOrderPayload($orderData),
                    'status' => BusinessOrderDraft::STATUS_SUBMITTED,
                    'last_event' => 'order_submit_started',
                    'user_agent' => $userAgent,
                    'submitted_at' => now(),
                    'expires_at' => now()->addDays(14),
                ]);
            }

            if ($draft->isCompleted()) {
                return $this->completedDraftResponse($draft);
            }

            if (
                $draft->status === BusinessOrderDraft::STATUS_SUBMITTED &&
                $draft->updated_at &&
                $draft->updated_at->gt(now()->subMinutes(2))
            ) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Užsakymas jau kuriamas. Palaukite kelias sekundes ir atnaujinkite puslapį.',
                    'data' => [
                        'draft_id' => $draft->draft_id,
                        'duplicate_submit' => true,
                    ],
                ], 409);
            }

            $draft->update([
                'payload' => $this->sanitizeOrderPayload($orderData),
                'status' => BusinessOrderDraft::STATUS_SUBMITTED,
                'last_event' => 'order_submit_started',
                'last_error' => null,
                'user_agent' => $userAgent,
                'submitted_at' => now(),
                'expires_at' => now()->addDays(14),
            ]);

            return $draft->fresh();
        });
    }

    private function completedDraftResponse(BusinessOrderDraft $draft): JsonResponse
    {
        $businessSender = $draft->businessSender;
        $monthlyBilling = (bool) $businessSender?->monthly_billing_enabled;

        return response()->json([
            'status' => 'success',
            'message' => 'Business order already created successfully',
            'data' => [
                'order_ids' => $draft->order_ids ?? [],
                'requires_payment' => !$monthlyBilling,
                'monthly_billing' => $monthlyBilling,
                'duplicate_submit' => true,
            ],
        ]);
    }

    private function markDraftCompleted(?BusinessOrderDraft $draft, array $orderIds): void
    {
        if (!$draft) {
            return;
        }

        $draft->update([
            'status' => BusinessOrderDraft::STATUS_COMPLETED,
            'order_ids' => array_values($orderIds),
            'last_event' => 'order_created',
            'last_error' => null,
            'completed_at' => now(),
        ]);
    }

    private function markDraftFailed(?BusinessOrderDraft $draft, string $message): void
    {
        if (!$draft) {
            return;
        }

        $draft->update([
            'status' => BusinessOrderDraft::STATUS_DRAFT,
            'last_event' => 'order_submit_failed',
            'last_error' => substr($message, 0, 1000),
        ]);
    }

    private function sanitizeOrderPayload(array $payload): array
    {
        $result = [];

        foreach ($payload as $key => $value) {
            if (in_array($key, ['images', 'imageFiles', 'uploadedImages'], true)) {
                $result[$key . '_count'] = is_array($value) ? count($value) : 0;
                continue;
            }

            if (is_array($value)) {
                $result[$key] = $this->sanitizeOrderPayload($value);
                continue;
            }

            $result[$key] = is_string($value) && strlen($value) > 2000
                ? substr($value, 0, 2000)
                : $value;
        }

        return $result;
    }

    private function mapOrderStatus(string $status): string
    {
        $statusMap = [
            'PENDING' => 'PENDING',
            'READY' => 'READY',
            'RESERVED' => 'RESERVED',
            'IN_TRANSIT' => 'IN_TRANSIT',
            'DELIVERED' => 'DELIVERED',
            'COLLECTED' => 'COLLECTED',
            'HIDDEN' => 'HIDDEN',
            'pending' => 'pending',
            'reserved' => 'active',
            'in_progress' => 'active',
            'delivered' => 'completed',
            'cancelled' => 'cancelled',
            'hidden' => 'hidden'
        ];
        
        return $statusMap[$status] ?? $status;
    }
}

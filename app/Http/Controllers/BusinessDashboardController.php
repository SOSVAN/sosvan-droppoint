<?php

namespace App\Http\Controllers;

use App\Models\BusinessSender;
use App\Models\BusinessInvoice;
use App\Models\Order;
use App\Mail\Order\ReadyToPickUpAdmin;
use App\Models\Payment;
use App\Traits\AdminEmailTrait;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use App\Models\User;
use App\Jobs\SendOrderNotificationsJob;

class BusinessDashboardController extends Controller
{
    use AdminEmailTrait;
    
    /**
     * Get business statistics
     */
    public function getStats(): JsonResponse
    {
        try {
            $user = Auth::user();
            $businessSender = BusinessSender::where('user_id', $user->id)->first();
            
            if (!$businessSender) {
                return response()->json([
                    'message' => 'business_sender_not_found'
                ], 404);
            }
            
            // Get orders for this business sender
            // Kiekvienam statistikos skaičiavimui reikia atskiro query, nes where() chain'ina sąlygas
            $stats = [
                'totalOrders' => Order::where('business_sender_id', $businessSender->id)
                    ->where('status', '!=', Order::STATUS_UNPAYED)
                    ->count(),
                'activeOrders' => Order::where('business_sender_id', $businessSender->id)
                    ->where('status', Order::STATUS_RESERVED)
                    ->count(),
                'completedOrders' => Order::where('business_sender_id', $businessSender->id)
                    ->where('status', Order::STATUS_DELIVERED)
                    ->count()
            ];
            
            return response()->json([
                'data' => $stats
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to fetch statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get business orders with pagination and filtering
     */
    public function getOrders(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $businessSender = BusinessSender::where('user_id', $user->id)->first();
            
            if (!$businessSender) {
                return response()->json([
                    'message' => 'business_sender_not_found'
                ], 404);
            }

            $page = $request->get('page', 1);
            $perPage = $request->get('per_page', 10);
            $status = $request->get('status');
            $search = $request->get('search');
            $dateFrom = $request->get('dateFrom');
            $dateTo = $request->get('dateTo');
            $pickupType = $request->get('pickupType');

            $query = Order::where('business_sender_id', $businessSender->id)
                ->where('status', '!=', Order::STATUS_UNPAYED)
                ->with([
                    'pickupCity', 
                    'deliveryCity', 
                    'pickupDropPoint', 
                    'dropOffDropPoint',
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

            if ($pickupType) {
                $query->where('pickup_type', $pickupType);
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
                        'zip_code' => $order->pickup_zip_code, // Add zip code for address
                        'drop_point' => $order->pickupDropPoint?->drop_point_code, // Use drop_point_code as name
                        'drop_point_address' => $order->pickupDropPoint?->address,
                        'drop_point_zip_code' => $order->pickupDropPoint?->zip_code,
                        'drop_point_city' => $order->pickupDropPoint?->cityRelation?->name,
                    ],
                    'delivery_info' => [
                        'city' => $order->deliveryCity?->name ?? $order->drop_off_address_city,
                        'address' => $order->drop_off_address,
                        'apartment' => $order->drop_off_apartment,
                        'zip_code' => $order->drop_off_zip_code, // Add zip code for address
                        'drop_point' => $order->dropOffDropPoint?->drop_point_code, // Use drop_point_code as name
                        'drop_point_address' => $order->dropOffDropPoint?->address,
                        'drop_point_zip_code' => $order->dropOffDropPoint?->zip_code,
                        'drop_point_city' => $order->dropOffDropPoint?->cityRelation?->name,
                        'droppoint_type' => $order->dropOffDropPoint?->type, // Add droppoint type
                    ],
                    'contact_info' => [
                        'sender_phone' => $order->sender_phone,
                        'recipient_phone' => $order->recipient_phone,
                    ],
                    'package_info' => [
                        'weight' => $order->orderDetails?->order_weight,
                        'length' => $order->orderDetails?->length,
                        'width' => $order->orderDetails?->width,
                        'height' => $order->orderDetails?->height,
                        'price' => $order->orderDetails?->item_price,
                        'description' => $order->orderDetails?->order_description,
                        'fragile' => $order->fragile,
                        'udrop_size' => $order->orderDetails?->udrop_size,
                        'udrop_info' => $this->getUdropInfo($order->orderDetails?->udrop_size),
                    ],
                    'codes' => [
                        'sender_code' => $order->orderCodes?->sender_code,
                        'recipient_code' => $order->orderCodes?->recipient_code,
                    ],
                    'shipment_code' => $order->shipment_code,
                    'price' => $order->price,
                    'delivery_type' => $order->deliveryType?->name,
                    'pickup_type' => $order->pickup_type,
                ];
            });

            return response()->json([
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
                'message' => 'Failed to fetch orders',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get business profile
     */
    public function getProfile(): JsonResponse
    {
        try {
            $user = Auth::user();
            $businessSender = BusinessSender::where('user_id', $user->id)->first();
            
            if (!$businessSender) {
                return response()->json([
                    'message' => 'business_sender_not_found'
                ], 404);
            }
            
            $profile = [
                'id' => $user->id,
                'name' => $user->name,
                'surname' => $user->surname,
                'email' => $user->email,
                'phone' => $user->phone,
                'business_name' => $businessSender->business_name,
                'business_code' => $businessSender->business_code,
                'business_address' => $businessSender->business_address,
                'business_city' => $businessSender->business_city,
                'business_zip_code' => $businessSender->business_zip_code,
                'vat_number' => $businessSender->vat_number,
                'company_registration_number' => $businessSender->company_registration_number,
                'monthly_billing_enabled' => $businessSender->monthly_billing_enabled,
            ];
            
            return response()->json([
                'data' => $profile
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to fetch profile',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Delete business order (only if status is pending)
     */
    public function deleteOrder(Request $request, $orderId): JsonResponse
    {
        try {
            $user = Auth::user();
            $businessSender = BusinessSender::where('user_id', $user->id)->first();
            
            if (!$businessSender) {
                return response()->json([
                    'message' => 'business_sender_not_found'
                ], 404);
            }

            $order = Order::where('id', $orderId)
                ->where('business_sender_id', $businessSender->id)
                ->first();

            if (!$order) {
                return response()->json([
                    'message' => 'Order not found'
                ], 404);
            }

            // Only allow deletion if status is pending
            if (strtoupper($order->status) !== 'PENDING') {
                return response()->json([
                    'message' => 'Only pending orders can be deleted'
                ], 400);
            }

            if ($order->hasLockedBusinessInvoice()) {
                return response()->json([
                    'message' => 'Užsakymo negalima ištrinti, nes jis jau įtrauktas į išrašytą arba apmokėtą mėnesinę sąskaitą.'
                ], 400);
            }

            $order->delete();

            return response()->json([
                'message' => 'Order deleted successfully'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete order',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Hide a visible business advertisement from drivers.
     */
    public function hideOrderAdvertisement(Request $request, $orderId): JsonResponse
    {
        try {
            $user = Auth::user();
            $businessSender = BusinessSender::where('user_id', $user->id)->first();

            if (!$businessSender) {
                return response()->json([
                    'message' => 'business_sender_not_found'
                ], 404);
            }

            $order = Order::where('id', $orderId)
                ->where('business_sender_id', $businessSender->id)
                ->first();

            if (!$order) {
                return response()->json([
                    'message' => 'Order not found'
                ], 404);
            }

            if ($order->status !== Order::STATUS_READY_TO_PICK_UP) {
                return response()->json([
                    'message' => 'Only active advertisements can be hidden'
                ], 400);
            }

            if ($order->driver_id !== null) {
                return response()->json([
                    'message' => 'Reserved advertisements cannot be hidden'
                ], 400);
            }

            $updated = Order::where('id', $order->id)
                ->where('status', Order::STATUS_READY_TO_PICK_UP)
                ->whereNull('driver_id')
                ->update(['status' => Order::STATUS_HIDDEN]);

            if (!$updated) {
                return response()->json([
                    'message' => 'Advertisement status changed. Please refresh the list.'
                ], 409);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Advertisement hidden successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to hide advertisement',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show a hidden business advertisement to drivers again.
     */
    public function showOrderAdvertisement(Request $request, $orderId): JsonResponse
    {
        try {
            $user = Auth::user();
            $businessSender = BusinessSender::where('user_id', $user->id)->first();

            if (!$businessSender) {
                return response()->json([
                    'message' => 'business_sender_not_found'
                ], 404);
            }

            $order = Order::where('id', $orderId)
                ->where('business_sender_id', $businessSender->id)
                ->first();

            if (!$order) {
                return response()->json([
                    'message' => 'Order not found'
                ], 404);
            }

            if ($order->status !== Order::STATUS_HIDDEN) {
                return response()->json([
                    'message' => 'Only hidden advertisements can be shown'
                ], 400);
            }

            if ($order->driver_id !== null) {
                return response()->json([
                    'message' => 'Reserved advertisements cannot be shown'
                ], 400);
            }

            $updated = Order::where('id', $order->id)
                ->where('status', Order::STATUS_HIDDEN)
                ->whereNull('driver_id')
                ->update(['status' => Order::STATUS_READY_TO_PICK_UP]);

            if (!$updated) {
                return response()->json([
                    'message' => 'Advertisement status changed. Please refresh the list.'
                ], 409);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Advertisement shown successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to show advertisement',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Call courier for selected shipments
     */
    public function callCourier(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'order_ids' => 'required|array|min:1',
                'order_ids.*' => 'required|integer|exists:orders,id',
                'pickup_deadline_note' => 'nullable|string|max:150'
            ]);
            
            $user = \App\Models\User::find(Auth::id());
            $businessSender = BusinessSender::where('user_id', $user->id)->first();
            
            if (!$businessSender) {
                return response()->json([
                    'message' => 'business_sender_not_found'
                ], 404);
            }
            
            $orderIds = $request->order_ids;
            $pickupDeadlineNote = $request->input('pickup_deadline_note');
            
            // Get orders that belong to this business sender, are PENDING, and are office shipments
            $orders = Order::where('business_sender_id', $businessSender->id)
                ->whereIn('id', $orderIds)
                ->where('status', Order::STATUS_PENDING)
                ->where('pickup_type', Order::PICKUP_TYPE_OFFICE)
                ->get();
            
            if ($orders->isEmpty()) {
                return response()->json([
                    'message' => 'No valid pending orders found'
                ], 400);
            }
            
            // Update status to READY_TO_PICK_UP and pickup_deadline_note
            $updateData = ['status' => Order::STATUS_READY_TO_PICK_UP];
            if ($pickupDeadlineNote) {
                $updateData['pickup_deadline_note'] = $pickupDeadlineNote;
            }
            
            $updatedCount = Order::whereIn('id', $orders->pluck('id'))
                ->update($updateData);

            // Refresh orders to get updated data
            $orders = $orders->fresh();
            
            // Siųsti email adminui apie kiekvieną užsakymą
            $admin = $this->getAdminEmail();
            if ($admin) {
                foreach ($orders as $order) {
                    Mail::to($admin)->queue(new ReadyToPickUpAdmin($order));
                }
            }

            // Siųsti PWA pranešimus per queue
            SendOrderNotificationsJob::dispatch($orders);
                
            return response()->json([
                'status' => 'success',
                'message' => "Courier called for {$updatedCount} shipments",
                'updated_count' => $updatedCount,
                'shipment_codes' => $orders->pluck('shipment_code')->filter()->values()
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to call courier: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Update business profile
     */
    public function updateProfile(Request $request): JsonResponse
    {
        try {
            $user = \App\Models\User::find(Auth::id());
            $businessSender = BusinessSender::where('user_id', $user->id)->first();
            
            if (!$businessSender) {
                return response()->json([
                    'message' => 'business_sender_not_found'
                ], 404);
            }
            
            $request->validate([
                'name' => 'sometimes|string|max:30',
                'surname' => 'sometimes|string|max:30',
                'phone' => 'sometimes|string|max:20',
                'business_name' => 'sometimes|string|max:255',
                'business_address' => 'sometimes|string|max:255',
                'business_city' => 'sometimes|string|max:100',
                'business_zip_code' => 'sometimes|string|max:20',
                'vat_number' => 'sometimes|nullable|string|max:50',
                'company_registration_number' => 'sometimes|nullable|string|max:50'
            ]);
            
            // Update user data
            $userUpdates = [];
            if ($request->has('name')) $userUpdates['name'] = $request->name;
            if ($request->has('surname')) $userUpdates['surname'] = $request->surname;
            if ($request->has('phone')) $userUpdates['phone'] = $request->phone;
            if (!empty($userUpdates)) {
                $user->update($userUpdates);
            }
            
            // Update business sender data
            if ($request->has('business_name')) $businessSender->business_name = $request->business_name;
            if ($request->has('business_address')) $businessSender->business_address = $request->business_address;
            if ($request->has('business_city')) $businessSender->business_city = $request->business_city;
            if ($request->has('business_zip_code')) $businessSender->business_zip_code = $request->business_zip_code;
            if ($request->has('vat_number')) $businessSender->vat_number = $request->vat_number;
            if ($request->has('company_registration_number')) $businessSender->company_registration_number = $request->company_registration_number;
            $businessSender->save();
            
            return response()->json([
                'message' => 'Profile updated successfully',
                'data' => $this->getProfile()->getData()->data
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update profile',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get verification status
     */
    public function getVerificationStatus(): JsonResponse
    {
        try {
            $user = Auth::user();
            $businessSender = BusinessSender::where('user_id', $user->id)->first();
            
            if (!$businessSender) {
                return response()->json([
                    'message' => 'business_sender_not_found'
                ], 404);
            }
            
            $status = [
                'is_verified' => (bool) $businessSender->admin_verified,
                'verified_at' => $businessSender->admin_verified_at?->format('Y-m-d H:i:s'),
                'message' => $businessSender->admin_verified 
                    ? 'Jūsų paskyra patvirtinta' 
                    : 'Jūsų paskyra dar nepatvirtinta administratoriaus'
            ];
            
            return response()->json([
                'data' => $status
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to fetch verification status',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get udrop pricing information
     */
    private function getUdropInfo($udropSizeId): ?array
    {
        if (!$udropSizeId) {
            return null;
        }
        // Get udrop pricing information for size and dimensions - same as DriverOrderResource
        // Since udrop_size is stored as string in database, we need to cast it to int to match pricing table ID
        $udropSizeId = (int) $udropSizeId;
        
        $udropPricing = \App\Models\Pricing::where('type', 'size')
            ->where('category', 'udrop')
            ->where('id', $udropSizeId)
            ->where('is_active', true)
            ->first();
        
        
        if (!$udropPricing) {
            return null;
        }
        
        return [
            'label' => $udropPricing->label,
            'description' => $udropPricing->description,
            'dimensions' => $udropPricing->description
        ];
    }
    
    /**
     * Get driver shipments for handover
     */
    public function getDriverShipments(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'driver_code' => 'required|string|max:255'
            ]);
            
            $user = \App\Models\User::find(Auth::id());
            $businessSender = BusinessSender::where('user_id', $user->id)->first();
            
            if (!$businessSender) {
                return response()->json([
                    'message' => 'business_sender_not_found'
                ], 404);
            }
            
            // Find driver by code
            $driver = \App\Models\Driver::where('driver_code', $request->driver_code)->first();
            
            if (!$driver) {
                return response()->json([
                    'message' => 'driver_not_found'
                ], 404);
            }
            
            // Get shipments that are RESERVED for this driver (to be handed over)
            $shipments = Order::where('business_sender_id', $businessSender->id)
                ->where('status', Order::STATUS_RESERVED)
                ->where('pickup_type', Order::PICKUP_TYPE_OFFICE)
                ->where('driver_id', $driver->id)
                ->get();
            
            if ($shipments->isEmpty()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'no_shipments_for_driver',
                    'data' => []
                ]);
            }
            
            return response()->json([
                'status' => 'success',
                'data' => $shipments->map(function ($order) {
                    return [
                        'id' => $order->id,
                        'shipment_code' => $order->shipment_code,
                        'order_ref' => $order->order_ref,
                        'status' => $order->status,
                        'created_at_formatted' => $order->created_at->format('Y-m-d H:i')
                    ];
                })
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to get driver shipments: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Confirm handover of shipments to driver
     */
    public function confirmHandover(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'driver_code' => 'required|string|max:255',
                'shipment_codes' => 'required|array|min:1',
                'shipment_codes.*' => 'required|string'
            ]);
            
            $user = \App\Models\User::find(Auth::id());
            $businessSender = BusinessSender::where('user_id', $user->id)->first();
            
            if (!$businessSender) {
                return response()->json([
                    'message' => 'business_sender_not_found'
                ], 404);
            }
            
            // Find driver by code
            $driver = \App\Models\Driver::where('driver_code', $request->driver_code)->first();
            
            if (!$driver) {
                return response()->json([
                    'message' => 'driver_not_found'
                ], 404);
            }
            
            $shipmentCodes = $request->shipment_codes;
            
            // Get orders that belong to this business sender and are ready for handover
            $orders = Order::where('business_sender_id', $businessSender->id)
                ->whereIn('shipment_code', $shipmentCodes)
                ->where('status', Order::STATUS_RESERVED)
                ->where('pickup_type', Order::PICKUP_TYPE_OFFICE)
                ->where('driver_id', $driver->id)
                ->with(['orderCodes', 'deliveryType'])
                ->get();
            
            if ($orders->isEmpty()) {
                return response()->json([
                    'message' => 'no_shipments_for_handover'
                ], 400);
            }
            
            // Update status to IN_TRANSIT (handed over to driver and on the way)
            $updatedCount = Order::whereIn('id', $orders->pluck('id'))
                ->update([
                    'status' => Order::STATUS_SHIPPING,
                    'driver_id' => $driver->id, // Assign driver to the shipment
                    'reservation_start' => now(),
                    'reservation_expires' => now()->addHour(),
                    'delivery_started_at' => now()
                ]);
            
            // Siųsti SMS gavėjui apie kiekvieną užsakymą (tik jei pristatymas į adresą)
            foreach ($orders as $order) {
                // Siųsti SMS tik jei pristatymas į adresą (jei į drop point, SMS siųs kai pristato)
                if ($order->deliveryType && $order->deliveryType->name === 'address') {
                    $recipientCode = $order->orderCodes->recipient_code ?? null;
                    
                    if ($recipientCode && $order->recipient_phone) {
                        dispatch(new \App\Jobs\SmsJob(
                            'Užsakymas nr.: ' . $order->shipment_code . ' yra vežamas ir su jumis susisieks vežėjas dėl pristatymo laiko. Jūsų atsiėmimo kodas: ' . $recipientCode,
                            $order->recipient_phone
                        ));
                        
                        \Log::info('SMS sent to recipient (business handover to address)', [
                            'phone' => $order->recipient_phone,
                            'order_id' => $order->id,
                            'shipment_code' => $order->shipment_code,
                            'recipient_code' => $recipientCode,
                            'business_sender_id' => $businessSender->id
                        ]);
                    }
                }
            }
            
            return response()->json([
                'status' => 'success',
                'message' => 'handover_successful',
                'updated_count' => $updatedCount,
                'shipment_codes' => $orders->pluck('shipment_code')->filter()->values()
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to confirm handover: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Map order status to frontend format
     */
    private function mapOrderStatus(string $status): string
    {
        $statusMap = [
            'PENDING' => 'PENDING',
            'READY' => 'READY',
            'RESERVED' => 'RESERVED',
            'IN_TRANSIT' => 'IN_TRANSIT',
            'DELIVERED' => 'DELIVERED',
            'COLLECTED' => 'COLLECTED',
            'HIDDEN' => 'HIDDEN'
        ];
        
        return $statusMap[strtoupper($status)] ?? $status;
    }

    /**
     * Get business sender notifications setting
     */
    public function getNotificationsSetting(): JsonResponse
    {
        try {
            $user = Auth::user();
            
            if (!$user->businessSender) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User is not a business sender'
                ], 403);
            }

            return response()->json([
                'status' => 'success',
                'data' => [
                    'notifications_enabled' => $user->businessSender->notifications_enabled
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Failed to get notifications setting', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Failed to get notifications setting'
            ], 500);
        }
    }

    /**
     * Toggle business sender notifications
     */
    public function toggleNotifications(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            
            if (!$user->businessSender) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User is not a business sender'
                ], 403);
            }

            $request->validate([
                'notifications_enabled' => 'required|boolean'
            ]);

            $user->businessSender->update([
                'notifications_enabled' => $request->notifications_enabled
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Notifications setting updated successfully',
                'data' => [
                    'notifications_enabled' => $user->businessSender->notifications_enabled
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Failed to toggle notifications', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update notifications setting'
            ], 500);
        }
    }

    /**
     * Get invoices for business sender
     */
    public function getInvoices(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            
            if (!$user->businessSender) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User is not a business sender'
                ], 403);
            }

            $businessSender = $user->businessSender;

            $monthlyInvoices = BusinessInvoice::query()
                ->where(BusinessInvoice::COL_BUSINESS_SENDER_ID, $businessSender->id)
                ->with(['orders' => function ($query) {
                    $query->select('orders.id', 'orders.shipment_code', 'orders.price', 'orders.created_at');
                }])
                ->orderByDesc(BusinessInvoice::COL_PERIOD_START)
                ->get()
                ->map(function (BusinessInvoice $invoice) {
                    return [
                        'payment_ref' => $invoice->invoice_number,
                        'invoice_ref' => $invoice->invoice_number,
                        'invoice_type' => 'monthly',
                        'status' => $invoice->status,
                        'period_start' => $invoice->period_start?->format('Y-m-d'),
                        'period_end' => $invoice->period_end?->format('Y-m-d'),
                        'invoice_sequence' => $invoice->sequence,
                        'period_label' => $invoice->period_start?->format('Y-m-d') . ' - ' . $invoice->period_end?->format('Y-m-d')
                            . (((int) $invoice->sequence > 1) ? ' (dalis #' . $invoice->sequence . ')' : ''),
                        'can_export' => in_array($invoice->status, [
                            BusinessInvoice::STATUS_ISSUED,
                            BusinessInvoice::STATUS_PAID,
                        ], true),
                        'orders' => $invoice->orders->map(function (Order $order) {
                            return [
                                'code' => $order->shipment_code,
                                'price' => $order->pivot->amount ?? $order->price,
                                'created_at' => $order->created_at?->format('Y-m-d H:i:s'),
                            ];
                        })->values(),
                        'total_price' => $invoice->total_amount,
                        'paid_at' => $invoice->paid_at?->format('Y-m-d H:i:s'),
                        'issued_at' => $invoice->issued_at?->format('Y-m-d H:i:s'),
                        'created_at' => $invoice->created_at?->format('Y-m-d H:i:s'),
                    ];
                });

            $payments = Payment::where(Payment::COL_BUSINESS_SENDER_ID, $businessSender->id)
                ->orderBy('created_at', 'desc')
                ->get();

            $invoices = $payments->map(function($payment) {
                // Parse orders JSON from payment
                $orderInfo = [];
                if ($payment->orders) {
                    $orderInfo = json_decode($payment->orders, true) ?: [];
                }

                return [
                    'payment_ref' => $payment->payment_ref,
                    'invoice_ref' => $payment->payment_ref,
                    'invoice_type' => 'payment',
                    'status' => 'paid',
                    'period_start' => null,
                    'period_end' => null,
                    'period_label' => null,
                    'can_export' => true,
                    'orders' => $orderInfo,
                    'total_price' => $payment->price,
                    'paid_at' => $payment->created_at->format('Y-m-d H:i:s'),
                    'issued_at' => $payment->created_at->format('Y-m-d H:i:s'),
                    'created_at' => $payment->created_at->format('Y-m-d H:i:s'),
                ];
            });

            $invoices = $monthlyInvoices
                ->concat($invoices)
                ->sortByDesc(fn ($invoice) => $invoice['created_at'] ?? $invoice['issued_at'] ?? $invoice['paid_at'])
                ->values();

            return response()->json([
                'status' => 'success',
                'data' => $invoices
            ]);

        } catch (\Exception $e) {
            \Log::error('Failed to get invoices', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Failed to load invoices'
            ], 500);
        }
    }
}

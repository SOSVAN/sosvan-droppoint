<?php

namespace App\Http\Controllers;

use App\Models\BusinessInvoice;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    public function exportBusinessInvoiceForAdmin(Request $request, BusinessInvoice $businessInvoice)
    {
        $user = $request->user();

        abort_unless($user && $user->canAccessPanel(Filament::getPanel('admin')), 403);

        $businessInvoice->loadMissing(['businessSender', 'orders']);
        $businessSender = $businessInvoice->businessSender;

        abort_unless($businessSender, 404);

        $orders = $businessInvoice->orders->map(function (Order $order) {
            return [
                'code' => $order->shipment_code,
                'price' => $order->pivot->amount ?? $order->price,
            ];
        })->toArray();

        $data = [
            'payment_ref' => $businessInvoice->invoice_number,
            'business_name' => $businessSender->business_name,
            'business_code' => $businessSender->business_code,
            'business_address' => $businessSender->business_address,
            'business_city' => $businessSender->business_city,
            'business_zip_code' => $businessSender->business_zip_code,
            'vat_number' => $businessSender->vat_number,
            'orders' => $orders,
            'total_price' => $businessInvoice->total_amount,
            'paid_at' => $businessInvoice->paid_at?->format('Y-m-d H:i:s'),
            'invoice_date' => ($businessInvoice->issued_at ?? $businessInvoice->created_at)->format('Y-m-d'),
            'invoice_type' => 'monthly',
            'status' => $businessInvoice->status,
            'period_start' => $businessInvoice->period_start?->format('Y-m-d'),
            'period_end' => $businessInvoice->period_end?->format('Y-m-d'),
        ];

        $pdf = Pdf::loadView('invoices.pdf', $data);

        $fileRef = $businessInvoice->invoice_number ?: ('business-invoice-' . $businessInvoice->id);

        return $pdf->download('saskaita_faktura_' . $fileRef . '.pdf');
    }

    /**
     * Export invoice as PDF
     */
    public function exportInvoice(Request $request, $paymentRef)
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

            $businessInvoice = BusinessInvoice::query()
                ->where(BusinessInvoice::COL_INVOICE_NUMBER, $paymentRef)
                ->where(BusinessInvoice::COL_BUSINESS_SENDER_ID, $businessSender->id)
                ->with('orders')
                ->first();

            if ($businessInvoice) {
                if (!in_array($businessInvoice->status, [
                    BusinessInvoice::STATUS_ISSUED,
                    BusinessInvoice::STATUS_PAID,
                ], true)) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Sąskaita dar neišrašyta'
                    ], 403);
                }

                $orders = $businessInvoice->orders->map(function (Order $order) {
                    return [
                        'code' => $order->shipment_code,
                        'price' => $order->pivot->amount ?? $order->price,
                    ];
                })->toArray();

                $data = [
                    'payment_ref' => $businessInvoice->invoice_number,
                    'business_name' => $businessSender->business_name,
                    'business_code' => $businessSender->business_code,
                    'business_address' => $businessSender->business_address,
                    'business_city' => $businessSender->business_city,
                    'business_zip_code' => $businessSender->business_zip_code,
                    'vat_number' => $businessSender->vat_number,
                    'orders' => $orders,
                    'total_price' => $businessInvoice->total_amount,
                    'paid_at' => $businessInvoice->paid_at?->format('Y-m-d H:i:s'),
                    'invoice_date' => ($businessInvoice->issued_at ?? $businessInvoice->created_at)->format('Y-m-d'),
                    'invoice_type' => 'monthly',
                    'status' => $businessInvoice->status,
                    'period_start' => $businessInvoice->period_start?->format('Y-m-d'),
                    'period_end' => $businessInvoice->period_end?->format('Y-m-d'),
                ];

                $pdf = Pdf::loadView('invoices.pdf', $data);

                return $pdf->download('saskaita_faktura_' . $paymentRef . '.pdf');
            }

            // Find payment by payment_ref and verify it belongs to this business sender
            $payment = Payment::where(Payment::COL_PAYMENT_REF, $paymentRef)
                ->where(Payment::COL_BUSINESS_SENDER_ID, $businessSender->id)
                ->first();

            if (!$payment) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invoice not found'
                ], 404);
            }

            // Parse orders JSON
            $orders = json_decode($payment->orders, true) ?: [];

            // Prepare data for PDF
            $data = [
                'payment_ref' => $payment->payment_ref,
                'business_name' => $businessSender->business_name,
                'business_code' => $businessSender->business_code,
                'business_address' => $businessSender->business_address,
                'business_city' => $businessSender->business_city,
                'business_zip_code' => $businessSender->business_zip_code,
                'vat_number' => $businessSender->vat_number,
                'orders' => $orders,
                'total_price' => $payment->price,
                'paid_at' => $payment->created_at->format('Y-m-d H:i:s'),
                'invoice_date' => $payment->created_at->format('Y-m-d'),
            ];

            // Generate PDF
            $pdf = Pdf::loadView('invoices.pdf', $data);

            // Download PDF
            return $pdf->download('saskaita_faktura_' . $paymentRef . '.pdf');

        } catch (\Exception $e) {
            \Log::error('Failed to export invoice', [
                'payment_ref' => $paymentRef,
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Failed to export invoice'
            ], 500);
        }
    }
}

<?php

namespace App\Services\Billing;

use App\Events\OrderPaymentEvent;
use App\Models\BusinessInvoice;
use App\Models\BusinessSender;
use App\Models\Order;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Facades\DB;

class BusinessMonthlyBillingService
{
    public function activateOrdersForCurrentInvoice(BusinessSender $businessSender, array $orderIds): BusinessInvoice
    {
        return DB::transaction(function () use ($businessSender, $orderIds) {
            $orders = Order::query()
                ->whereIn(Order::COL_ORDER_ID, $orderIds)
                ->where(Order::COL_BUSINESS_SENDER_ID, $businessSender->id)
                ->lockForUpdate()
                ->get();

            if ($orders->count() !== count($orderIds)) {
                throw new \RuntimeException('Nepavyko rasti visų mėnesinei sąskaitai priskiriamų užsakymų.');
            }

            $invoice = $this->getOrCreateCurrentInvoice($businessSender);

            $this->attachOrders($invoice, $orders);
            $this->recalculateTotal($invoice);

            foreach ($orders as $order) {
                if ($order->status === Order::STATUS_UNPAYED) {
                    OrderPaymentEvent::dispatch($order);
                }
            }

            return $invoice->fresh(['orders']);
        });
    }

    private function getOrCreateCurrentInvoice(BusinessSender $businessSender): BusinessInvoice
    {
        $periodStart = CarbonImmutable::now()->startOfMonth()->toDateString();
        $periodEnd = CarbonImmutable::now()->endOfMonth()->toDateString();

        $latestInvoice = BusinessInvoice::query()
            ->where(BusinessInvoice::COL_BUSINESS_SENDER_ID, $businessSender->id)
            ->where(BusinessInvoice::COL_PERIOD_START, $periodStart)
            ->where(BusinessInvoice::COL_PERIOD_END, $periodEnd)
            ->lockForUpdate()
            ->orderByDesc(BusinessInvoice::COL_SEQUENCE)
            ->first();

        if ($latestInvoice?->status === BusinessInvoice::STATUS_OPEN) {
            return $this->ensureInvoiceNumber($latestInvoice);
        }

        $invoice = BusinessInvoice::query()->create([
            BusinessInvoice::COL_BUSINESS_SENDER_ID => $businessSender->id,
            BusinessInvoice::COL_PERIOD_START => $periodStart,
            BusinessInvoice::COL_PERIOD_END => $periodEnd,
            BusinessInvoice::COL_SEQUENCE => ((int) ($latestInvoice?->sequence ?? 0)) + 1,
            BusinessInvoice::COL_STATUS => BusinessInvoice::STATUS_OPEN,
            BusinessInvoice::COL_TOTAL_AMOUNT => 0,
        ]);

        return $this->ensureInvoiceNumber($invoice);
    }

    private function ensureInvoiceNumber(BusinessInvoice $invoice): BusinessInvoice
    {
        if ($invoice->invoice_number) {
            return $invoice;
        }

        $invoice->forceFill([
            BusinessInvoice::COL_INVOICE_NUMBER => $this->makeInvoiceNumber($invoice),
        ])->save();

        return $invoice;
    }

    private function attachOrders(BusinessInvoice $invoice, EloquentCollection $orders): void
    {
        foreach ($orders as $order) {
            if ($invoice->orders()->where('orders.id', $order->id)->exists()) {
                continue;
            }

            $invoice->orders()->attach($order->id, [
                'amount' => $order->price,
            ]);
        }
    }

    private function recalculateTotal(BusinessInvoice $invoice): void
    {
        $invoice->recalculateTotal();
    }

    private function makeInvoiceNumber(BusinessInvoice $invoice): string
    {
        return sprintf(
            'BINV-%s-%06d',
            CarbonImmutable::parse($invoice->period_start)->format('Ym'),
            $invoice->id
        );
    }
}

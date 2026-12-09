<?php

namespace App\Services;

use App\Models\Driver;
use App\Models\Order;
use App\Models\DriverPayment;
use App\Models\DriverPaymentOrder;
use Illuminate\Support\Facades\DB;

class DriverPaymentService
{
    /**
     * Gauti vairuotojų mokėjimų sąrašą su statistika
     */
    public function getDriverPayments(string $paymentStatus = 'pending')
    {
        return Driver::query()
            ->select([
                'drivers.id',
                'drivers.driver_code',
                'drivers.bank_account_number',
                'drivers.user_id',
            ])
            ->join('users', 'drivers.user_id', '=', 'users.id')
            ->join('orders', 'orders.driver_id', '=', 'drivers.id')
            ->where('orders.driver_payment_status', $paymentStatus)
            ->whereIn('orders.status', [Order::STATUS_DELIVERED, Order::STATUS_COLLECTED]) // Pristatytos arba atsimtos siuntos
            ->whereNotNull('orders.driver_id')
            ->groupBy('drivers.id', 'drivers.driver_code', 'drivers.bank_account_number', 'drivers.user_id')
            ->selectRaw('users.phone as driver_phone')
            ->selectRaw('users.name as driver_name')
            ->selectRaw('users.surname as driver_surname')
            ->selectRaw('COUNT(orders.id) as orders_count')
            ->selectRaw('SUM(orders.driver_payment_amount) as total_amount')
            ->selectRaw('MIN(orders.delivery_completed_at) as first_delivery_date')
            ->selectRaw('MAX(orders.delivery_completed_at) as last_delivery_date')
            ->orderBy('total_amount', 'desc')
            ->get()
            ->map(function ($driver) {
                $driver->total_amount = number_format((float)$driver->total_amount, 2, '.', '');
                $driver->full_name = trim($driver->driver_name . ' ' . $driver->driver_surname);
                return $driver;
            });
    }

    /**
     * Sukurti mokėjimo įrašą su visais užsakymais
     */
    public function createPayment(int $driverId): DriverPayment
    {
        return DB::transaction(function () use ($driverId) {
            // Gauti visus neapmokėtus užsakymus
            $orders = Order::where('driver_id', $driverId)
                ->where('driver_payment_status', Order::DRIVER_PAYMENT_STATUS_PENDING)
                ->whereIn('status', [Order::STATUS_DELIVERED, Order::STATUS_COLLECTED])
                ->get();

            if ($orders->isEmpty()) {
                throw new \Exception('Nerastas nė vienas neapmokėtas užsakymas šiam vairuotojui.');
            }

            // Apskaičiuoti bendrą sumą
            $totalAmount = $orders->sum('driver_payment_amount');
            $ordersCount = $orders->count();

            // Sukurti pagrindinį mokėjimo įrašą
            $payment = DriverPayment::create([
                'driver_id' => $driverId,
                'total_amount' => $totalAmount,
                'orders_count' => $ordersCount,
                'paid_at' => now(),
            ]);

            // Sukurti įrašus kiekvienam užsakymui
            foreach ($orders as $order) {
                DriverPaymentOrder::create([
                    'payment_id' => $payment->id,
                    'order_id' => $order->id,
                    'amount' => $order->driver_payment_amount ?? 0,
                ]);
            }

            return $payment;
        });
    }

    /**
     * Pažymėti vairuotojo pervežimus kaip sumokėtus
     */
    public function markDriverOrdersAsPaid(int $driverId): int
    {
        return DB::transaction(function () use ($driverId) {
            // Sukurti mokėjimo įrašą
            $payment = $this->createPayment($driverId);

            // Pažymėti užsakymus kaip sumokėtus
            $updatedCount = Order::where('driver_id', $driverId)
                ->where('driver_payment_status', Order::DRIVER_PAYMENT_STATUS_PENDING)
                ->whereIn('status', [Order::STATUS_DELIVERED, Order::STATUS_COLLECTED])
                ->update([
                    'driver_payment_status' => Order::DRIVER_PAYMENT_STATUS_PAID,
                    'driver_paid_at' => now(),
                ]);

            return $updatedCount;
        });
    }

    /**
     * Gauti vairuotojo neapmokėtų pervežimų sąrašą
     */
    public function getDriverUnpaidOrders(int $driverId)
    {
        return Order::where('driver_id', $driverId)
            ->where('driver_payment_status', Order::DRIVER_PAYMENT_STATUS_PENDING)
            ->whereIn('status', [Order::STATUS_DELIVERED, Order::STATUS_COLLECTED])
            ->with(['pickupCity', 'deliveryCity', 'deliveryType'])
            ->orderBy('delivery_completed_at', 'desc')
            ->get();
    }

    /**
     * Apskaičiuoti ir atnaujinti driver_payment_amount visiems užsakymams, kur jo nėra
     */
    public function calculateMissingPaymentAmounts(): int
    {
        $orders = Order::whereNull('driver_payment_amount')
            ->whereNotNull('driver_id')
            ->whereIn('status', [Order::STATUS_DELIVERED, Order::STATUS_COLLECTED])
            ->with(['orderDetails'])
            ->get();

        $updated = 0;
        foreach ($orders as $order) {
            $driverPrice = $order->getDriverPrice();
            $order->update([
                'driver_payment_amount' => $driverPrice,
            ]);
            $updated++;
        }

        return $updated;
    }
}


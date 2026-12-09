@php
    use App\Filament\Resources\BusinessInvoiceResource;
    use App\Filament\Resources\OrderResource;

    $orders = $invoice->orders;
@endphp

<div class="space-y-6">
    <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-900">
            <p class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Būsena</p>
            <div class="mt-2">
                <x-filament::badge :color="BusinessInvoiceResource::getInvoiceStatusColor($invoice->status)">
                    {{ BusinessInvoiceResource::getInvoiceStatusLabel($invoice->status) }}
                </x-filament::badge>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-900">
            <p class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Laikotarpis</p>
            <p class="mt-2 text-sm font-semibold text-gray-950 dark:text-white">
                {{ BusinessInvoiceResource::formatPeriod($invoice) ?: '—' }}
            </p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-900">
            <p class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Užsakymų kiekis</p>
            <p class="mt-2 text-sm font-semibold text-gray-950 dark:text-white">
                {{ $orders->count() }}
            </p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-900">
            <p class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Suma</p>
            <p class="mt-2 text-sm font-semibold text-gray-950 dark:text-white">
                {{ number_format((float) $invoice->total_amount, 2, ',', ' ') }} €
            </p>
        </div>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-900">
        <div class="border-b border-gray-200 px-4 py-3 dark:border-gray-700">
            <h3 class="text-sm font-semibold text-gray-950 dark:text-white">
                Sąskaitos užsakymai
            </h3>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                Kiekvienas užsakymas atidaromas atskirame admin peržiūros puslapyje.
            </p>
        </div>

        @if ($orders->isEmpty())
            <div class="px-4 py-10 text-center text-sm text-gray-500 dark:text-gray-400">
                Šiai sąskaitai dar nėra priskirtų užsakymų.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full divide-y divide-gray-200 text-sm dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800/60">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Siunta</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Sukurta</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Paėmimas</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Pristatymas</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Būsena</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Kaina</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($orders as $order)
                            <tr class="align-top">
                                <td class="px-4 py-3">
                                    <a
                                        href="{{ OrderResource::getUrl('view', ['record' => $order]) }}"
                                        class="font-semibold text-primary-600 hover:text-primary-500 dark:text-primary-400"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >
                                        {{ $order->shipment_code ?: ('Užsakymas #' . $order->id) }}
                                    </a>
                                    @if ($order->order_id)
                                        <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                            Ref: {{ $order->order_id }}
                                        </div>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-gray-700 dark:text-gray-200">
                                    {{ $order->created_at?->format('Y-m-d H:i') ?: '—' }}
                                </td>
                                <td class="min-w-56 px-4 py-3 text-gray-700 dark:text-gray-200">
                                    {{ BusinessInvoiceResource::getPickupSummary($order) ?: '—' }}
                                </td>
                                <td class="min-w-56 px-4 py-3 text-gray-700 dark:text-gray-200">
                                    {{ BusinessInvoiceResource::getDeliverySummary($order) ?: '—' }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <x-filament::badge :color="BusinessInvoiceResource::getOrderStatusColor($order->status)">
                                        {{ BusinessInvoiceResource::getOrderStatusLabel($order->status) }}
                                    </x-filament::badge>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-right font-semibold text-gray-950 dark:text-white">
                                    {{ number_format((float) ($order->pivot->amount ?? $order->price), 2, ',', ' ') }} €
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

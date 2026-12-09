<div class="space-y-4">
    <div class="mb-4">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Užsakymų sąrašas ({{ $orders->count() }})</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400">Visi užsakymai priskirti šiam mokėjimui</p>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-800">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        Užsakymo Nr.
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        Maršrutas
                    </th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        Suma
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($orders as $order)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800">
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="font-mono text-sm font-semibold">{{ $order->shipment_code }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="text-sm">
                                <div class="font-medium">{{ $order->getRouteDescription() }}</div>
                                
                            </div>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap text-right">
                            <span class="text-sm font-semibold text-success-600 dark:text-success-400">
                                {{ number_format($order->pivot->amount, 2) }} €
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                            Užsakymų nerasta
                        </td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot class="bg-gray-50 dark:bg-gray-800">
                <tr>
                    <td colspan="2" class="px-4 py-3 text-right font-semibold">
                        IŠ VISO:
                    </td>
                    <td class="px-4 py-3 text-right">
                        <span class="text-lg font-bold text-success-600 dark:text-success-400">
                            {{ number_format($payment->total_amount, 2) }} €
                        </span>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>


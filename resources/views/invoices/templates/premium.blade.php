<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @page { margin: 0; }
        body { font-family: 'Helvetica', sans-serif; -webkit-print-color-adjust: exact; }
    </style>
</head>
<body>
    <div class="flex flex-col min-h-screen">
        <div class="bg-gradient-to-r from-gray-800 to-gray-900 text-white px-8 py-6">
            <div class="flex justify-between items-start">
                <div>
                    @if($invoice->business->logo_path && file_exists(public_path('storage/' . $invoice->business->logo_path)))
                        @php
                            $path = public_path('storage/' . $invoice->business->logo_path);
                            $type = pathinfo($path, PATHINFO_EXTENSION);
                            $data = file_get_contents($path);
                            $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                        @endphp
                        <img src="{{ $base64 }}" class="h-16 w-auto mb-3" alt="Logo" style="max-width: 200px; object-fit: contain;">
                    @else
                        <h2 class="text-lg font-bold">{{ $invoice->business->name }}</h2>
                    @endif
                    <div class="text-m font-semibold text-gray-300 mt-1">
                        <p>{{ $invoice->business->name }}</p>
                    </div>
                    <div class="text-xs text-gray-200 mt-1">
                        <p>{{ $invoice->business->address }}</p>
                        <p>{{ $invoice->business->phone }}</p>
                    </div>
                </div>

                <div class="text-right">
                    <h1 class="text-3xl font-bold tracking-wide">INVOICE</h1>
                    <div class="mt-2 text-xs">
                        <p class="font-semibold">{{ $invoice->invoice_number }}</p>
                        <p class="text-gray-300">{{ $invoice->created_at->format('M d, Y') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="px-8 py-6 flex-1">
            <div class="mb-6 bg-gray-50 p-4 border-l-2 border-gray-800">
                <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Invoice To</p>
                <h3 class="text-sm font-bold text-gray-900">{{ $invoice->customer->name }}</h3>
                <p class="text-xs text-gray-600 mt-1 whitespace-pre-line">{{ $invoice->customer->address }}</p>
            </div>

            <table class="w-full mb-6">
                <thead>
                    <tr class="bg-gray-800 text-white text-xs">
                        <th class="py-2 px-4 text-left font-semibold">Description</th>
                        <th class="py-2 px-3 text-right font-semibold">Qty</th>
                        <th class="py-2 px-3 text-right font-semibold">Unit Price</th>
                        <th class="py-2 px-4 text-right font-semibold">Amount</th>
                    </tr>
                </thead>
                <tbody class="text-xs">
                    @foreach($invoice->items as $index => $item)
                    <tr class="{{ $index % 2 == 0 ? 'bg-white' : 'bg-gray-50' }} border-b border-gray-200">
                        <td class="py-2 px-4 text-gray-800 font-medium">{{ $item->name }}</td>
                        <td class="py-2 px-3 text-right text-gray-700">{{ $item->quantity }}</td>
                        <td class="py-2 px-3 text-right text-gray-700">{{ number_format($item->price, 2) }}</td>
                        <td class="py-2 px-4 text-right text-gray-900 font-bold">{{ number_format($item->total, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="flex justify-end">
                <div class="w-80">
                    <div class="bg-gray-50 p-4">
                        <div class="flex justify-between py-1 text-xs text-gray-600">
                            <span>Subtotal</span>
                            <span class="font-medium">{{ number_format($invoice->subtotal, 2) }}</span>
                        </div>
                        @foreach($invoice->extras as $extra)
                        <div class="flex justify-between py-1 text-xs text-gray-600">
                            <span>{{ $extra->name }}</span>
                            <span class="font-medium">{{ number_format($extra->amount, 2) }}</span>
                        </div>
                        @endforeach
                        <div class="flex justify-between py-2 text-sm font-bold text-white bg-gray-800 px-4 -mx-4 -mb-4 mt-2">
                            <span>Total</span>
                            <span>{{ $invoice->business->currency }} {{ number_format($invoice->total, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-gray-800 text-center text-xs text-gray-300 py-4">
            <p>Thank you for your business</p>
        </div>
    </div>
</body>
</html>

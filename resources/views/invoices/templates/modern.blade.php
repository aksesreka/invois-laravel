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
    <div class="bg-gray-50">
        <div class="bg-gray-800 h-1"></div>

        <div class="p-8">
            <div class="bg-white p-8">
                <div class="flex justify-between items-start mb-8">
                    <div>
                        @if($invoice->business->logo_path && file_exists(public_path('storage/' . $invoice->business->logo_path)))
                            @php
                                $path = public_path('storage/' . $invoice->business->logo_path);
                                $type = pathinfo($path, PATHINFO_EXTENSION);
                                $data = file_get_contents($path);
                                $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                            @endphp
                            <img src="{{ $base64 }}" class="h-10 mb-2" alt="Logo">
                        @else
                            <h2 class="text-base font-bold text-gray-900">{{ $invoice->business->name }}</h2>
                        @endif
                        <div class="text-m font-semibold text-black-900 mt-1">
                            <p>{{ $invoice->business->name }}</p>
                        </div>
                        <div class="text-xs text-gray-600 mt-1">
                            <p>{{ $invoice->business->address }}</p>
                            <p>{{ $invoice->business->phone }}</p>
                        </div>
                    </div>

                    <div class="text-right">
                        <div class="bg-gray-800 text-white px-4 py-2 inline-block">
                            <h1 class="text-lg font-bold">INVOICE</h1>
                        </div>
                        <div class="mt-3 text-xs text-gray-700">
                            <p><span class="font-semibold">Number:</span> {{ $invoice->invoice_number }}</p>
                            <p><span class="font-semibold">Date:</span> {{ $invoice->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>

                <div class="mb-6">
                    <div class="bg-gray-50 p-4 border-l-2 border-gray-800">
                        <p class="text-xs font-bold text-gray-500 uppercase mb-1">Invoice To</p>
                        <h3 class="text-sm font-bold text-gray-900">{{ $invoice->customer->name }}</h3>
                        <p class="text-xs text-gray-600 mt-1 whitespace-pre-line">{{ $invoice->customer->address }}</p>
                    </div>
                </div>

                <table class="w-full mb-6">
                    <thead>
                        <tr class="bg-gray-100 text-xs text-gray-700">
                            <th class="py-2 px-3 text-left font-semibold">Item Description</th>
                            <th class="py-2 px-3 text-right font-semibold">Qty</th>
                            <th class="py-2 px-3 text-right font-semibold">Rate</th>
                            <th class="py-2 px-3 text-right font-semibold">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="text-xs">
                        @foreach($invoice->items as $index => $item)
                        <tr class="border-b border-gray-100">
                            <td class="py-2 px-3 text-gray-800">{{ $item->name }}</td>
                            <td class="py-2 px-3 text-right text-gray-700">{{ $item->quantity }}</td>
                            <td class="py-2 px-3 text-right text-gray-700">{{ number_format($item->price, 2) }}</td>
                            <td class="py-2 px-3 text-right text-gray-900 font-semibold">{{ number_format($item->total, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="flex justify-end">
                    <div class="w-72">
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
                        <div class="flex justify-between py-2 text-sm font-bold text-gray-900 bg-gray-800 text-white px-3 mt-2">
                            <span>Total Due</span>
                            <span>{{ $invoice->business->currency }} {{ number_format($invoice->total, 2) }}</span>
                        </div>
                    </div>
                </div>

                <div class="text-center text-xs text-gray-400 mt-8 pt-4 border-t border-gray-200">
                    <p>Thank you for your business</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

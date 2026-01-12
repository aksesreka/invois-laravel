<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\InvoiceExtra;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Browsershot\Browsershot;

class InvoiceController extends Controller
{
    // 1. LIST INVOICES (With Filter & Search)
    public function index(Request $request)
    {
        $query = Invoice::where('business_id', Auth::user()->business_id);

        if ($request->has('search') && $request->search != '') {
            $query->where('invoice_number', 'like', '%' . $request->search . '%');
        }

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        if ($request->has('customer_id') && $request->customer_id != '') {
            $query->where('customer_id', $request->customer_id);
        }

        $invoices = $query->latest()->paginate(10);
        $customers = Customer::where('business_id', Auth::user()->business_id)->get();

        return view('invoices.index', compact('invoices', 'customers'));
    }

    // 2. SHOW CREATE FORM
    public function create()
    {
        $user = Auth::user();
        $business = $user->business;

        // --- 1. DETERMINE EFFECTIVE TIER (Handle Expiration) ---
        $tier = $business->tier;

        // If not free, check if date has passed
        if ($tier !== 'free' && $business->subscription_expires_at) {
            if (now()->gt($business->subscription_expires_at)) {
                $tier = 'free'; // Downgrade for this check
                // Optional: Alert them
                session()->flash('error', 'Your subscription has expired. You are limited to Free tier usage.');
            }
        }

        // --- 2. CHECK LIMIT ---
        $limits = [
            'free' => 10,
            'regular' => 100,
            'premium' => 999999
        ];

        $currentUsage = Invoice::where('business_id', $business->id)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Use the $tier variable we calculated above, NOT $business->tier
        $limit = $limits[$tier] ?? 10;

        if ($currentUsage >= $limit) {
            return redirect()->route('invoices.index')
                ->with('limit_reached', true)
                ->with('tier', $tier)
                ->with('limit', $limit);
        }

        $customers = Customer::where('business_id', $business->id)->get();
        $products = Product::where('business_id', $business->id)->get();

        return view('invoices.create', compact('customers', 'products'));
    }

    // 3. STORE NEW INVOICE (With Tier Limit Check)
    public function store(Request $request) {
        $user = Auth::user();
        $business = $user->business;

        // --- TIER LIMIT LOGIC ---
        $limits = [
            'free' => 10,
            'regular' => 100,
            'premium' => 999999 // Unlimited
        ];

        // Count invoices created this month
        $currentUsage = Invoice::where('business_id', $business->id)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Check limit
        $limit = $limits[$business->tier] ?? 10;

        if ($currentUsage >= $limit) {
            return redirect()->back()->with('error', "You have reached your {$business->tier} tier limit of {$limit} invoices this month. Please upgrade.");
        }
        // -------------------------

        return $this->saveInvoice($request, new Invoice());
    }

    // 4. SHOW EDIT FORM
    public function edit($id) {
        $invoice = Invoice::with(['items', 'extras'])->findOrFail($id);

        if(Auth::user()->role !== 'super_admin' && $invoice->business_id !== Auth::user()->business_id) {
            abort(403);
        }

        $customers = Customer::where('business_id', $invoice->business_id)->get();
        $products = Product::where('business_id', $invoice->business_id)->get(); // For Quick Add

        return view('invoices.create', compact('invoice', 'customers', 'products'));
    }

    // 5. UPDATE INVOICE
    public function update(Request $request, $id) {
        $invoice = Invoice::findOrFail($id);

        if(Auth::user()->role !== 'super_admin' && $invoice->business_id !== Auth::user()->business_id) {
            abort(403);
        }

        // Handle simple status change (Paid/Sent button)
        if ($request->has('status_update')) {
            $invoice->update(['status' => $request->status]);
            return redirect()->back()->with('success', 'Status updated.');
        }

        // Handle full form edit
        return $this->saveInvoice($request, $invoice);
    }

    // 6. SHARED SAVING LOGIC
    private function saveInvoice(Request $request, Invoice $invoice) {
        $request->validate([
            'customer_id' => 'required',
            'items' => 'required|array|min:1',
            'extras' => 'nullable|array'
        ]);

        $businessId = Auth::user()->business_id;

        $invoice->business_id = $businessId;
        $invoice->customer_id = $request->customer_id;
        $invoice->due_date = $request->due_date;
        $invoice->notes = $request->notes;

        if (!$invoice->exists) {
            $count = Invoice::where('business_id', $businessId)->count() + 1;
            $invoice->invoice_number = 'INV' . date('Ym') . str_pad($count, 3, '0', STR_PAD_LEFT);
            $invoice->status = 'draft';
            $invoice->subtotal = 0;
            $invoice->total = 0;
            $invoice->tax = 0;
        }

        $invoice->save();

        // Process ITEMS
        $invoice->items()->delete();
        $subtotal = 0;

        foreach($request->items as $item) {
            $lineTotal = $item['quantity'] * $item['price'];
            $subtotal += $lineTotal;

            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'name' => $item['name'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'total' => $lineTotal
            ]);
        }

        // Process EXTRA CHARGES
        $invoice->extras()->delete();
        $totalExtras = 0;

        if ($request->extras) {
            foreach($request->extras as $extra) {
                $calculatedAmount = 0;
                if ($extra['type'] == 'fixed') {
                    $calculatedAmount = $extra['value'];
                } else {
                    $calculatedAmount = $subtotal * ($extra['value'] / 100);
                }
                $totalExtras += $calculatedAmount;

                InvoiceExtra::create([
                    'invoice_id' => $invoice->id,
                    'name' => $extra['name'],
                    'type' => $extra['type'],
                    'value' => $extra['value'],
                    'amount' => $calculatedAmount
                ]);
            }
        }

        $invoice->update([
            'subtotal' => $subtotal,
            'tax' => $totalExtras,
            'total' => $subtotal + $totalExtras
        ]);

        return redirect()->route('invoices.show', $invoice->id)->with('success', 'Invoice Saved');
    }

    // 7. DELETE INVOICE
    public function destroy($id) {
        $invoice = Invoice::findOrFail($id);

        if(Auth::user()->role === 'super_admin' || $invoice->business_id === Auth::user()->business_id) {
            $invoice->delete();
            return redirect()->route('invoices.index')->with('success', 'Invoice Deleted');
        }
        abort(403);
    }

    // 8. VIEW INVOICE PAGE
    public function show($id)
    {
        $invoice = Invoice::with(['items', 'customer', 'business', 'extras'])->findOrFail($id);
        if($invoice->business_id !== Auth::user()->business_id && Auth::user()->role !== 'super_admin') abort(403);

        return view('invoices.show', compact('invoice'));
    }

    // ==========================================
    // PDF GENERATION (BROWSERSHOT)
    // ==========================================

    // Helper: Choose Template based on settings
    private function getPdfView($invoice) {
        $style = $invoice->business->template_style ?? 'simple';

        // Safety check: if file doesn't exist, fallback to simple
        if (!view()->exists("invoices.templates.$style")) {
            $style = 'simple';
        }

        // We now map to the 'templates' folder we created earlier
        // Make sure you moved your views to resources/views/invoices/templates/
        return "invoices.templates.$style";
    }

    // Helper: Configure Browsershot for Mac/Linux
    private function getBrowsershot($html)
    {
        // Try to find Node path automatically
        $nodePath = file_exists('/opt/homebrew/bin/node')
            ? '/opt/homebrew/bin/node'
            : '/usr/local/bin/node';

        return Browsershot::html($html)
            ->setNodeBinary($nodePath)
            ->format('A4')
            ->margins(10, 10, 10, 10)
            ->showBackground();
    }

    // 9. DOWNLOAD PDF
    public function downloadPdf($id) {
        $invoice = Invoice::with(['items', 'customer', 'business', 'extras'])->findOrFail($id);
        if($invoice->business_id !== Auth::user()->business_id && Auth::user()->role !== 'super_admin') abort(403);

        // 1. Get Dynamic View
        $viewName = $this->getPdfView($invoice);

        // 2. Render HTML
        $html = view($viewName, compact('invoice'))->render();

        // 3. Generate PDF
        $pdf = $this->getBrowsershot($html)->pdf();

        return response($pdf)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="' . $invoice->invoice_number . '.pdf"');
    }

    // 10. PREVIEW PDF (Inline)
    public function previewPdf($id) {
        $invoice = Invoice::with(['items', 'customer', 'business', 'extras'])->findOrFail($id);
        if($invoice->business_id !== Auth::user()->business_id && Auth::user()->role !== 'super_admin') abort(403);

        // 1. Get Dynamic View
        $viewName = $this->getPdfView($invoice);

        // 2. Render HTML
        $html = view($viewName, compact('invoice'))->render();

        // 3. Generate PDF
        $pdf = $this->getBrowsershot($html)->pdf();

        return response($pdf)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="' . $invoice->invoice_number . '.pdf"');
    }
}

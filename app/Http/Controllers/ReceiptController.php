<?php

namespace App\Http\Controllers;

use App\Models\Receipt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReceiptController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // GET /receipts
    public function index(Request $request)
    {
        $receipts = $request->user()
            ->receipts()
            ->latest('date')
            ->paginate(15);

        return view('receipts.index', compact('receipts'));
    }

    // GET /receipts/create
    public function create()
    {
        return view('receipts.create');
    }

    // POST /receipts
    public function store(Request $request)
    {
        $validated = $request->validate([
            'vendor' => ['nullable','string','max:255'],
            'date' => ['nullable','date'],
            'currency' => ['required','string','max:10'],
            'total_amount' => ['required','numeric'],
            'tax_amount' => ['nullable','numeric'],
            'notes' => ['nullable','string'],
            'category' => ['nullable','string','max:100'],
            'items' => ['sometimes','array'],
            'items.*.description' => ['nullable','string','max:255'],
            'items.*.qty' => ['nullable','numeric'],
            'items.*.unit_price' => ['nullable','numeric'],
            'items.*.line_total' => ['nullable','numeric'],
        ]);

        $items = $validated['items'] ?? [];

        try {
            $receipt = DB::transaction(function () use ($validated, $items, $request) {
                $receipt = $request->user()->receipts()->create([
                    'vendor' => $validated['vendor'] ?? null,
                    'date' => $validated['date'] ?? null,
                    'currency' => $validated['currency'] ?? 'USD',
                    'total_amount' => $validated['total_amount'] ?? 0,
                    'tax_amount' => $validated['tax_amount'] ?? null,
                    'notes' => $validated['notes'] ?? null,
                    'category' => $validated['category'] ?? null,
                ]);

                foreach ($items as $item) {
                    // skip empty lines
                    if (empty($item) || (!isset($item['description']) && !isset($item['line_total']))) {
                        continue;
                    }

                    $receipt->items()->create([
                        'description' => $item['description'] ?? null,
                        'qty' => $item['qty'] ?? 1,
                        'unit_price' => $item['unit_price'] ?? 0,
                        'line_total' => $item['line_total'] ?? 0,
                    ]);
                }

                return $receipt;
            }, 5);

            return redirect()->route('receipts.show', $receipt)->with('success','Receipt created.');
        } catch (\Throwable $e) {
            \Log::error('Receipt store failed: '.$e->getMessage());
            return back()->withInput()->withErrors(['error'=>'Failed to create receipt.']);
        }
    }

    // GET /receipts/{receipt}
    public function show(Receipt $receipt)
    {
        $this->authorize('view', $receipt); // optional if you add policies
        $receipt->load('items', 'user');
        return view('receipts.show', compact('receipt'));
    }

    // GET /receipts/{receipt}/edit
    public function edit(Receipt $receipt)
    {
        $this->authorize('update', $receipt);
        $receipt->load('items');
        return view('receipts.edit', compact('receipt'));
    }

    // PUT /receipts/{receipt}
    public function update(Request $request, Receipt $receipt)
    {
        $this->authorize('update', $receipt);

        $validated = $request->validate([
            'vendor' => ['nullable','string','max:255'],
            'date' => ['nullable','date'],
            'currency' => ['required','string','max:10'],
            'total_amount' => ['required','numeric'],
            'tax_amount' => ['nullable','numeric'],
            'notes' => ['nullable','string'],
            'category' => ['nullable','string','max:100'],
            'items' => ['sometimes','array'],
            'items.*.id' => ['nullable','integer','exists:receipt_items,id'],
            'items.*.description' => ['nullable','string','max:255'],
            'items.*.qty' => ['nullable','numeric'],
            'items.*.unit_price' => ['nullable','numeric'],
            'items.*.line_total' => ['nullable','numeric'],
        ]);

        $items = $validated['items'] ?? [];

        try {
            DB::transaction(function () use ($validated, $items, $receipt) {
                $receipt->update([
                    'vendor' => $validated['vendor'] ?? null,
                    'date' => $validated['date'] ?? null,
                    'currency' => $validated['currency'] ?? 'USD',
                    'total_amount' => $validated['total_amount'] ?? 0,
                    'tax_amount' => $validated['tax_amount'] ?? null,
                    'notes' => $validated['notes'] ?? null,
                    'category' => $validated['category'] ?? null,
                ]);

                // simple approach: delete existing items and recreate
                $receipt->items()->delete();

                foreach ($items as $item) {
                    if (empty($item) || (!isset($item['description']) && !isset($item['line_total']))) {
                        continue;
                    }
                    $receipt->items()->create([
                        'description' => $item['description'] ?? null,
                        'qty' => $item['qty'] ?? 1,
                        'unit_price' => $item['unit_price'] ?? 0,
                        'line_total' => $item['line_total'] ?? 0,
                    ]);
                }
            }, 5);

            return redirect()->route('receipts.show', $receipt)->with('success','Receipt updated.');
        } catch (\Throwable $e) {
            \Log::error('Receipt update failed: '.$e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Failed to update receipt.']);
        }
    }

    // DELETE /receipts/{receipt}
    public function destroy(Receipt $receipt)
    {
        $this->authorize('delete', $receipt);

        try {
            DB::transaction(function () use ($receipt) {
                // delete items first (since you may not have DB FK)
                $receipt->items()->delete();
                $receipt->delete();
            });

            return redirect()->route('receipts.index')->with('success','Receipt deleted.');
        } catch (\Throwable $e) {
            \Log::error('Receipt delete failed: '.$e->getMessage());
            return back()->withErrors(['error'=>'Failed to delete receipt.']);
        }
    }
}

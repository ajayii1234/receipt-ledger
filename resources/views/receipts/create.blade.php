@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl mb-4">Create Receipt</h1>

    @if($errors->any())
        <div class="mb-4 p-2 bg-red-100">
            <ul>
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('receipts.store') }}">
        @csrf

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block">Vendor</label>
                <input type="text" name="vendor" value="{{ old('vendor') }}" class="w-full border p-2 rounded" />
            </div>
            <div>
                <label class="block">Date</label>
                <input type="date" name="date" value="{{ old('date') }}" class="w-full border p-2 rounded" />
            </div>
            <div>
                <label class="block">Currency</label>
                <input type="text" name="currency" value="{{ old('currency', 'USD') }}" class="w-full border p-2 rounded" />
            </div>
            <div>
                <label class="block">Total Amount</label>
                <input type="number" step="0.01" name="total_amount" value="{{ old('total_amount') }}" class="w-full border p-2 rounded" />
            </div>
            <div>
                <label class="block">Tax Amount</label>
                <input type="number" step="0.01" name="tax_amount" value="{{ old('tax_amount') }}" class="w-full border p-2 rounded" />
            </div>
            <div>
                <label class="block">Category</label>
                <input type="text" name="category" value="{{ old('category') }}" class="w-full border p-2 rounded" />
            </div>
        </div>

        <h2 class="mt-6 mb-2 text-lg">Items</h2>
        <table class="min-w-full mb-4 bg-white">
            <thead>
                <tr>
                    <th class="px-2 py-1 text-left">Description</th>
                    <th class="px-2 py-1 text-right">Qty</th>
                    <th class="px-2 py-1 text-right">Unit Price</th>
                    <th class="px-2 py-1 text-right">Line Total</th>
                    <th></th>
                </tr>
            </thead>
            <tbody id="items-rows">
                <tr class="item-row">
                    <td><input type="text" name="items[0][description]" class="w-full border p-1 rounded" /></td>
                    <td><input type="number" step="0.0001" name="items[0][qty]" class="w-full border p-1 rounded text-right" value="1" /></td>
                    <td><input type="number" step="0.01" name="items[0][unit_price]" class="w-full border p-1 rounded text-right" value="0" /></td>
                    <td><input type="number" step="0.01" name="items[0][line_total]" class="w-full border p-1 rounded text-right" value="0" /></td>
                    <td><button type="button" class="remove-row px-2 py-1 text-sm bg-gray-200 rounded">Remove</button></td>
                </tr>
            </tbody>
        </table>

        <button type="button" id="add-row" class="px-3 py-2 bg-gray-700 text-white rounded">+ Add item</button>

        <div class="mt-4">
            <label>Notes</label>
            <textarea name="notes" class="w-full border p-2 rounded">{{ old('notes') }}</textarea>
        </div>

        <div class="mt-4">
            <button class="px-4 py-2 bg-blue-600 text-white rounded">Save</button>
        </div>
    </form>
</div>

<script>
(function(){
    let idx = 1;
    document.getElementById('add-row').addEventListener('click', function(){
        const tbody = document.getElementById('items-rows');
        const tr = document.createElement('tr');
        tr.className = 'item-row';
        tr.innerHTML = `
            <td><input type="text" name="items[${idx}][description]" class="w-full border p-1 rounded" /></td>
            <td><input type="number" step="0.0001" name="items[${idx}][qty]" class="w-full border p-1 rounded text-right" value="1" /></td>
            <td><input type="number" step="0.01" name="items[${idx}][unit_price]" class="w-full border p-1 rounded text-right" value="0" /></td>
            <td><input type="number" step="0.01" name="items[${idx}][line_total]" class="w-full border p-1 rounded text-right" value="0" /></td>
            <td><button type="button" class="remove-row px-2 py-1 text-sm bg-gray-200 rounded">Remove</button></td>
        `;
        tbody.appendChild(tr);
        idx++;
    });

    document.addEventListener('click', function(e){
        if (e.target && e.target.classList.contains('remove-row')) {
            const tr = e.target.closest('tr');
            tr?.remove();
        }
    });
})();
</script>

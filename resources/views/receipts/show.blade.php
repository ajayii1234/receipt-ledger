@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl">Receipt #{{ $receipt->id }}</h1>
    <div class="mt-2">
        <strong>Date:</strong> {{ $receipt->date?->format('Y-m-d') }} |
        <strong>Vendor:</strong> {{ $receipt->vendor }} |
        <strong>Category:</strong> {{ $receipt->category }}
    </div>
    <div class="mt-2">
        <strong>Total:</strong> {{ number_format($receipt->total_amount, 2) }} {{ $receipt->currency }}
    </div>

    <h2 class="mt-4">Items</h2>
    <table class="min-w-full bg-white">
        <thead>
            <tr>
                <th class="px-4 py-2 text-left">Description</th>
                <th class="px-4 py-2 text-right">Qty</th>
                <th class="px-4 py-2 text-right">Unit Price</th>
                <th class="px-4 py-2 text-right">Line Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($receipt->items as $it)
                <tr class="border-t">
                    <td class="px-4 py-2">{{ $it->description }}</td>
                    <td class="px-4 py-2 text-right">{{ $it->qty }}</td>
                    <td class="px-4 py-2 text-right">{{ number_format($it->unit_price, 2) }}</td>
                    <td class="px-4 py-2 text-right">{{ number_format($it->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        <a href="{{ route('receipts.edit', $receipt) }}" class="px-3 py-2 bg-indigo-600 text-white rounded">Edit</a>
        <form action="{{ route('receipts.destroy', $receipt) }}" method="POST" style="display:inline">
            @csrf @method('DELETE')
            <button class="px-3 py-2 bg-red-600 text-white rounded" onclick="return confirm('Delete?')">Delete</button>
        </form>
    </div>
</div>
@endsection

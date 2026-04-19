@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Receipts</h1>
        <a href="{{ route('receipts.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">New Receipt</a>
    </div>

    @if(session('success')) <div class="mb-4 p-2 bg-green-100">{{ session('success') }}</div> @endif

    <table class="min-w-full bg-white">
        <thead>
            <tr>
                <th class="px-4 py-2 text-left">Date</th>
                <th class="px-4 py-2 text-left">Vendor</th>
                <th class="px-4 py-2 text-left">Category</th>
                <th class="px-4 py-2 text-right">Total</th>
                <th class="px-4 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($receipts as $r)
            <tr class="border-t">
                <td class="px-4 py-2">{{ $r->date?->format('Y-m-d') }}</td>
                <td class="px-4 py-2">{{ $r->vendor }}</td>
                <td class="px-4 py-2">{{ $r->category }}</td>
                <td class="px-4 py-2 text-right">{{ number_format($r->total_amount, 2) }} {{ $r->currency }}</td>
                <td class="px-4 py-2">
                    <a href="{{ route('receipts.show', $r) }}" class="text-blue-600 underline">View</a>
                    <a href="{{ route('receipts.edit', $r) }}" class="ml-2 text-indigo-600 underline">Edit</a>
                    <form action="{{ route('receipts.destroy', $r) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button onclick="return confirm('Delete?')" class="ml-2 text-red-600">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="p-4">No receipts yet.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $receipts->links() }}
    </div>
</div>
@endsection

@extends('layouts.admin')

@section('page_title', 'Customer Directory')

@section('content')
    <div class="mb-8">
        <form action="{{ route('admin.customers.index') }}" method="GET" class="flex items-center gap-3 max-w-md">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search customer name or email..."
                   class="flex-1 bg-[#E5D9C5] border border-[#302621]/25 px-4 py-2.5 text-xs focus:outline-none">
            <button type="submit" class="bg-[#302621] text-[#E5D9C5] text-[10px] tracking-[0.2em] uppercase px-5 py-3 cursor-pointer">Search</button>
        </form>
    </div>

    <div class="bg-[#E5D9C5] border border-[#302621]/20 overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead>
                <tr class="border-b border-[#302621]/20 text-[10px] tracking-[0.18em] uppercase text-[#743B45]">
                    <th class="p-4">Name</th>
                    <th class="p-4">Email</th>
                    <th class="p-4">Phone</th>
                    <th class="p-4">Orders</th>
                    <th class="p-4">Total Spend</th>
                    <th class="p-4 text-right">Dossier</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#302621]/10">
                @forelse ($customers as $customer)
                    <tr>
                        <td class="p-4 font-medium">{{ $customer->name }}</td>
                        <td class="p-4">{{ $customer->email }}</td>
                        <td class="p-4 text-[#743B45]">{{ $customer->phone ?? '—' }}</td>
                        <td class="p-4">{{ $customer->orders_count }}</td>
                        <td class="p-4 font-semibold">${{ number_format((float) ($customer->total_spent ?? 0), 2) }}</td>
                        <td class="p-4 text-right">
                            <a href="{{ route('admin.customers.show', $customer) }}" class="underline text-[10px] tracking-[0.16em] uppercase text-[#55232D]">Inspect</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-10 text-center text-[#743B45]">No customers found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $customers->links() }}
    </div>
@endsection

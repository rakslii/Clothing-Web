@if (session('success'))
    <div class="mb-6 bg-[#E5D9C5] border-l-4 border-[#55232D] text-[#302621] px-5 py-4 text-xs tracking-[0.12em] uppercase flex items-center justify-between gap-4">
        <span>{{ session('success') }}</span>
    </div>
@endif

@if (session('error'))
    <div class="mb-6 bg-[#743B45] border-l-4 border-[#302621] text-[#E5D9C5] px-5 py-4 text-xs tracking-[0.12em] uppercase flex items-center justify-between gap-4">
        <span>{{ session('error') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="mb-6 bg-[#743B45] border-l-4 border-[#302621] text-[#E5D9C5] px-5 py-4 text-xs">
        <p class="tracking-[0.14em] uppercase font-semibold mb-2">Please review the following:</p>
        <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

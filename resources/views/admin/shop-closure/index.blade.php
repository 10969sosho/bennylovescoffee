@extends('admin.layouts.admin')

@section('title', 'Status Toko')
@section('page-title', 'Status Toko')

@section('content')
<div class="mx-auto max-w-4xl px-4 pb-10 sm:px-6">
    <div class="mb-6">
        <p class="text-sm font-medium text-stone-500">Pengaturan penjualan</p>
        <h2 class="mt-1 text-2xl font-semibold text-stone-900 sm:text-3xl">Atur toko libur</h2>
        <p class="mt-2 max-w-2xl text-sm leading-6 text-stone-600">Jeda penerimaan pesanan kapan saja. Produk dan keranjang tetap bisa dilihat; checkout akan terkunci sampai toko dibuka kembali.</p>
    </div>

    @if(session('success'))
        <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $errors->first() }}</div>
    @endif

    <section class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
        <div class="grid gap-7 p-5 sm:p-8 md:grid-cols-[1fr_auto] md:items-center">
            <div class="flex gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $isClosed ? 'bg-amber-100 text-amber-900' : 'bg-emerald-100 text-emerald-800' }}" aria-hidden="true">
                    <i class="fas {{ $isClosed ? 'fa-mug-hot' : 'fa-store' }} text-lg"></i>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="text-lg font-semibold text-stone-900">{{ $isClosed ? 'Toko sedang libur' : 'Toko sedang buka' }}</h3>
                        <span class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold {{ $isClosed ? 'bg-amber-100 text-amber-900' : 'bg-emerald-100 text-emerald-900' }}">
                            <span class="h-2 w-2 rounded-full {{ $isClosed ? 'bg-amber-700' : 'bg-emerald-700' }}"></span>
                            {{ $isClosed ? 'Checkout terkunci' : 'Menerima pesanan' }}
                        </span>
                    </div>
                    <p class="mt-2 max-w-xl text-sm leading-6 text-stone-600">
                        {{ $isClosed ? 'Pembeli akan melihat halaman pemberitahuan libur. Permintaan checkout dan pembuatan pesanan ditolak di server.' : 'Pembeli dapat melanjutkan checkout seperti biasa.' }}
                    </p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.shop-closure.update') }}" class="w-full md:w-auto">
                @csrf
                <input type="hidden" name="closed" value="{{ $isClosed ? '0' : '1' }}">
                <button type="submit" class="flex min-h-12 w-full items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-semibold text-white transition-colors focus:outline-none focus:ring-4 {{ $isClosed ? 'bg-emerald-800 hover:bg-emerald-900 focus:ring-emerald-200' : 'bg-stone-900 hover:bg-stone-800 focus:ring-stone-300' }} md:min-w-48">
                    <i class="fas {{ $isClosed ? 'fa-door-open' : 'fa-pause' }}" aria-hidden="true"></i>
                    {{ $isClosed ? 'Buka kembali toko' : 'Aktifkan mode libur' }}
                </button>
            </form>
        </div>
        <div class="border-t border-stone-100 bg-stone-50 px-5 py-4 sm:px-8">
            <p class="flex items-start gap-2 text-xs leading-5 text-stone-600">
                <i class="fas fa-shield-alt mt-0.5 text-stone-500" aria-hidden="true"></i>
                <span>Perubahan berlaku langsung di halaman checkout dan endpoint pemesanan. Pesanan yang sudah dibuat tetap dapat dikelola.</span>
            </p>
        </div>
    </section>
</div>
@endsection

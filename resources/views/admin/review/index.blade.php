@extends('layouts.app')

@section('content')
<div class="p-4 sm:p-6 lg:p-8 fade-in h-full flex flex-col relative text-slate-800">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800 mb-1">Ulasan Pelanggan</h1>
        <p class="text-slate-500 text-sm">Lihat semua ulasan yang diberikan oleh pelanggan.</p>
    </div>

    @if($reviews->isEmpty())
        <div class="flex-1 flex flex-col items-center justify-center bg-white rounded-xl shadow-sm border border-slate-200 p-8 text-center min-h-[400px]">
            <div class="w-20 h-20 bg-[#faf6f2] rounded-full flex items-center justify-center mb-4 border border-[#f2e7dd]">
                <i class="fas fa-star text-4xl text-brand-gold"></i>
            </div>
            <h2 class="text-xl font-bold text-slate-800 mb-1">Belum ada ulasan</h2>
            <p class="text-slate-500 text-sm">Belum ada pelanggan yang memberikan ulasan.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($reviews as $review)
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 flex flex-col hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="font-bold text-slate-800">{{ $review->user->name }}</h3>
                            <p class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($review->created_at)->translatedFormat('d M Y, H:i') }}</p>
                        </div>
                        <div class="flex items-center gap-1 text-brand-gold text-sm">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star {{ $i <= $review->rating ? '' : 'text-slate-300' }}"></i>
                            @endfor
                        </div>
                    </div>
                    <div class="mb-4 flex-1">
                        <p class="text-sm text-slate-700 italic">"{{ $review->komentar ?: 'Tidak ada komentar.' }}"</p>
                    </div>
                    <div class="mt-auto pt-4 border-t border-slate-100 flex justify-between items-end gap-2">
                        <div class="min-w-0">
                            <p class="text-xs text-slate-500 mb-1">Pesanan: <span class="font-bold text-slate-700">{{ $review->order->order_code }}</span></p>
                            <p class="text-xs text-slate-500 truncate" title="{{ $review->order->items }}">Item: {{ $review->order->items }}</p>
                        </div>
                        <form action="{{ route('admin.review.destroy', $review->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus ulasan ini secara permanen?');" class="shrink-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-bold text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition-colors border border-red-100">
                                <i class="fas fa-trash-alt mr-1"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

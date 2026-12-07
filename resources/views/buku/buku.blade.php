@extends('layout')

@section('title', 'Daftar Buku')

@section('content')

    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-8">
        <div>
            <h1 class="font-serif text-3xl text-charcoal">Daftar Buku</h1>
            <div class="w-12 h-0.5 bg-gold mt-3"></div>
            <p class="text-muted text-sm mt-3">Data koleksi buku perpustakaan.</p>
        </div>
        <a href="/buku/create" class="inline-block px-6 py-2.5 bg-charcoal text-cream text-xs uppercase tracking-widest hover:bg-gold hover:text-charcoal transition">
            + Tambah Buku
        </a>
    </div>

    <div class="bg-white border border-line overflow-hidden">
        <div class="p-4 border-b border-line bg-cream/40">
            <form action="/buku" method="GET" class="flex flex-col sm:flex-row gap-2">
                <input type="text" name="cari" value="{{ $cari }}"
                       placeholder="Cari judul, penulis, atau penerbit..."
                       class="flex-1 px-4 py-2 text-sm bg-white border border-line focus:outline-none focus:border-gold transition">
                <button type="submit"
                        class="px-6 py-2 bg-charcoal text-cream text-xs uppercase tracking-widest hover:bg-gold hover:text-charcoal transition">
                    Cari
                </button>
                @if ($cari)
                    <a href="/buku"
                       class="px-6 py-2 text-xs uppercase tracking-widest border border-line text-muted hover:border-gold hover:text-gold transition text-center">
                        Reset
                    </a>
                @endif
            </form>
            @if ($cari)
                <p class="text-xs text-muted mt-2">Hasil pencarian untuk &ldquo;{{ $cari }}&rdquo; &mdash; {{ $buku->count() }} data ditemukan.</p>
            @endif
        </div>
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-charcoal text-cream">
                    <th class="px-4 py-3 text-left font-serif font-normal">No</th>
                    <th class="px-4 py-3 text-left font-serif font-normal">Judul</th>
                    <th class="px-4 py-3 text-left font-serif font-normal">Penulis</th>
                    <th class="px-4 py-3 text-left font-serif font-normal">Penerbit</th>
                    <th class="px-4 py-3 text-left font-serif font-normal">ISBN</th>
                    <th class="px-4 py-3 text-left font-serif font-normal">Tahun</th>
                    <th class="px-4 py-3 text-left font-serif font-normal">Stok</th>
                    <th class="px-4 py-3 text-center font-serif font-normal">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($buku as $index => $b)
                    <tr class="border-b border-line even:bg-cream/40 hover:bg-cream transition">
                        <td class="px-4 py-3 text-muted">{{ $index + 1 }}</td>
                        <td class="px-4 py-3 text-charcoal">{{ $b->judul }}</td>
                        <td class="px-4 py-3">{{ $b->penulis }}</td>
                        <td class="px-4 py-3">{{ $b->penerbit }}</td>
                        <td class="px-4 py-3 text-muted">{{ $b->isbn }}</td>
                        <td class="px-4 py-3">{{ $b->tahun }}</td>
                        <td class="px-4 py-3">{{ $b->stok }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-2">
                                <a href="/buku/{{ $b->id }}/edit"
                                   class="px-3 py-1 text-xs uppercase tracking-wider border border-gold text-gold hover:bg-gold hover:text-charcoal transition">
                                    Edit
                                </a>

                                <form action="/buku/{{ $b->id }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data buku ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1 text-xs uppercase tracking-wider border border-red-700 text-red-700 hover:bg-red-700 hover:text-white transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-10 text-center text-muted">
                            @if ($cari)
                                Tidak ada buku yang cocok dengan pencarian &ldquo;{{ $cari }}&rdquo;.
                            @else
                                Belum ada data buku.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection

@extends('layout')

@section('title', 'Tambah Buku')

@section('content')

    <div class="mb-8">
        <h1 class="font-serif text-3xl text-charcoal">Tambah Buku</h1>
        <div class="w-12 h-0.5 bg-gold mt-3"></div>
        <p class="text-muted text-sm mt-3">Isi data buku baru pada form di bawah ini.</p>
    </div>

    <div class="bg-white border border-line p-7 max-w-2xl">
        <form action="/buku" method="POST">
            @csrf

            <div class="mb-5">
                <label for="judul" class="block text-xs uppercase tracking-widest text-charcoal mb-2">Judul Buku</label>
                <input type="text" id="judul" name="judul" value="{{ old('judul') }}"
                       placeholder="Contoh: Bumi Manusia"
                       class="w-full px-3 py-2.5 bg-ivory border @error('judul') border-red-500 @else border-line @enderror focus:border-gold focus:bg-white outline-none text-sm">
                @error('judul')
                    <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label for="penulis" class="block text-xs uppercase tracking-widest text-charcoal mb-2">Penulis</label>
                <input type="text" id="penulis" name="penulis" value="{{ old('penulis') }}"
                       placeholder="Contoh: Pramoedya Ananta Toer"
                       class="w-full px-3 py-2.5 bg-ivory border @error('penulis') border-red-500 @else border-line @enderror focus:border-gold focus:bg-white outline-none text-sm">
                @error('penulis')
                    <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label for="penerbit" class="block text-xs uppercase tracking-widest text-charcoal mb-2">Penerbit</label>
                <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit') }}"
                       placeholder="Contoh: Lentera Dipantara"
                       class="w-full px-3 py-2.5 bg-ivory border @error('penerbit') border-red-500 @else border-line @enderror focus:border-gold focus:bg-white outline-none text-sm">
                @error('penerbit')
                    <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label for="isbn" class="block text-xs uppercase tracking-widest text-charcoal mb-2">ISBN</label>
                <input type="text" id="isbn" name="isbn" value="{{ old('isbn') }}"
                       placeholder="Contoh: 9789799731234"
                       class="w-full px-3 py-2.5 bg-ivory border @error('isbn') border-red-500 @else border-line @enderror focus:border-gold focus:bg-white outline-none text-sm">
                @error('isbn')
                    <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col md:flex-row gap-5 mb-7">
                <div class="flex-1">
                    <label for="tahun" class="block text-xs uppercase tracking-widest text-charcoal mb-2">Tahun Terbit</label>
                    <input type="number" id="tahun" name="tahun" value="{{ old('tahun') }}"
                           placeholder="Contoh: 1980"
                           class="w-full px-3 py-2.5 bg-ivory border @error('tahun') border-red-500 @else border-line @enderror focus:border-gold focus:bg-white outline-none text-sm">
                    @error('tahun')
                        <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex-1">
                    <label for="stok" class="block text-xs uppercase tracking-widest text-charcoal mb-2">Stok</label>
                    <input type="number" id="stok" name="stok" value="{{ old('stok') }}"
                           placeholder="Contoh: 10"
                           class="w-full px-3 py-2.5 bg-ivory border @error('stok') border-red-500 @else border-line @enderror focus:border-gold focus:bg-white outline-none text-sm">
                    @error('stok')
                        <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit"
                        class="px-6 py-2.5 bg-charcoal text-cream text-xs uppercase tracking-widest hover:bg-gold hover:text-charcoal transition">
                    Simpan
                </button>
                <a href="/buku" class="px-4 py-2.5 text-xs uppercase tracking-widest text-muted hover:text-charcoal">
                    Batal
                </a>
            </div>
        </form>
    </div>

@endsection

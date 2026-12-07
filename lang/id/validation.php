<?php

return [

    'required' => 'Kolom :attribute wajib diisi.',
    'max' => [
        'string' => 'Kolom :attribute tidak boleh lebih dari :max karakter.',
        'numeric' => 'Kolom :attribute tidak boleh lebih dari :max.',
    ],
    'min' => [
        'string' => 'Kolom :attribute minimal :min karakter.',
        'numeric' => 'Kolom :attribute minimal :min.',
    ],
    'unique' => 'Kolom :attribute sudah digunakan, silakan pakai nilai lain.',
    'numeric' => 'Kolom :attribute harus berupa angka.',
    'digits' => 'Kolom :attribute harus terdiri dari :digits digit.',
    'email' => 'Kolom :attribute harus berupa alamat surel yang valid.',
    'size' => [
        'string' => 'Kolom :attribute harus :size karakter.',
        'numeric' => 'Kolom :attribute harus berjumlah :size.',
    ],

    'attributes' => [
        'judul' => 'judul buku',
        'penulis' => 'penulis',
        'penerbit' => 'penerbit',
        'isbn' => 'ISBN',
        'tahun' => 'tahun terbit',
        'stok' => 'stok',
    ],

];

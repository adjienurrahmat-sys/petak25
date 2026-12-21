<?php

// Pesan validasi berbahasa Indonesia (dipakai bila APP_LOCALE=id).
return [
    'required' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'integer' => ':attribute harus berupa angka bulat.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'date' => ':attribute bukan tanggal yang valid.',
    'date_format' => ':attribute harus berformat :format.',
    'unique' => ':attribute sudah digunakan.',
    'exists' => ':attribute yang dipilih tidak valid.',
    'in' => ':attribute yang dipilih tidak valid.',
    'array' => ':attribute harus berupa daftar.',
    'regex' => 'Format :attribute tidak valid.',
    'after_or_equal' => ':attribute tidak boleh sebelum :date.',
    'before_or_equal' => ':attribute tidak boleh setelah :date.',
    'min' => [
        'numeric' => ':attribute minimal :min.',
        'string' => ':attribute minimal :min karakter.',
        'array' => ':attribute minimal :min item.',
    ],
    'max' => [
        'numeric' => ':attribute maksimal :max.',
        'string' => ':attribute maksimal :max karakter.',
        'array' => ':attribute maksimal :max item.',
    ],
    'custom' => [
        'tanggal' => ['after_or_equal' => 'Tanggal tidak boleh sebelum hari ini.'],
        'jam' => [
            'after_or_equal' => 'Jam buka mulai pukul 08.00.',
            'before_or_equal' => 'Jam buka sampai pukul 22.00.',
            'date_format' => 'Jam harus berformat JJ:MM, misalnya 19:30.',
        ],
    ],
    'attributes' => [
        'nama' => 'Nama', 'telepon' => 'Nomor telepon', 'jumlah_tamu' => 'Jumlah tamu', 'tanggal' => 'Tanggal',
        'jam' => 'Jam', 'meja_id' => 'Meja', 'items' => 'Menu', 'catatan' => 'Catatan',
        'metode_bayar' => 'Metode pembayaran', 'status' => 'Status', 'kode' => 'Kode reservasi',
        'kategori' => 'Kategori', 'harga' => 'Harga', 'stok' => 'Stok', 'nomor' => 'Nomor meja',
        'kapasitas' => 'Kapasitas', 'lantai' => 'Lantai', 'area' => 'Area', 'pos_x' => 'Posisi X', 'pos_y' => 'Posisi Y',
        'name' => 'Nama', 'email' => 'Email', 'password' => 'Password',
    ],
];

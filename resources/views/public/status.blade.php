@extends('layouts.pelanggan')
@section('title', 'Order Status')
@section('content')
@php
    $judul = ['menunggu_pembayaran' => 'WAITING FOR PAYMENT', 'diterima' => 'ORDER RECEIVED', 'diproses' => 'YOUR ORDER IS BEING PREPARED',
        'siap' => 'YOUR ORDER IS READY', 'selesai' => 'ORDER COMPLETED', 'dibatalkan' => 'ORDER CANCELLED'][$r->status];
    $langkah = ['diterima' => 'Received', 'diproses' => 'Preparing', 'siap' => 'Ready'];
    $urut = array_keys($langkah);
    $found = array_search($r->status, $urut);
    $pos = $r->status === 'selesai' ? 3 : ($found === false ? -1 : $found);
@endphp
<div class="pill-title">{{ $judul }}</div>
<div class="row g-4 justify-content-center">
    <div class="col-lg-6">
        @if($r->status === 'menunggu_pembayaran')
            <div class="alert alert-warning small">Belum dibayar. <a href="{{ route('bayar', $r->kode) }}">Bayar sekarang</a></div>
        @elseif($r->status === 'dibatalkan')
            <div class="alert alert-danger small">Reservasi ini dibatalkan.</div>
        @else
            <div class="cardx mb-3"><div class="stepper">
                @foreach($langkah as $k => $label)
                    <div class="step {{ $pos >= array_search($k, $urut) ? 'on' : '' }}"><b></b>{{ $label }}<small class="d-block text-secondary">@if(!empty($r->waktu_status[$k])){{ \Illuminate\Support\Carbon::parse($r->waktu_status[$k])->format('H:i') }}@elseif($pos >= array_search($k, $urut))–@else Est. {{ config('petak25.estimasi.' . $k) }}@endif</small></div>
                @endforeach
            </div></div>
        @endif
        <div class="cardx text-center">
            <div class="small text-secondary">Reservation code</div>
            <div class="fs-3 fw-bold" style="font-family:monospace;letter-spacing:.1em">{{ $r->kode }}</div>
            <div>Meja {{ $r->meja->nomor }} (Lantai {{ $r->meja->lantai }}) · {{ $r->tanggal->format('d M Y') }} {{ $r->jam }}</div>
            <div class="small text-secondary mt-1">Tunjukkan kode ini saat tiba di Petak25</div>
        </div>
    </div>
    <div class="col-lg-5">
        @php $rp = fn ($n) => number_format($n, 0, ',', '.'); @endphp
        <div class="struk">
            <img class="logo" src="{{ asset('img/logo-struk.png') }}" alt="Petak 25 Coffee & Artspace">
            <hr>
            <div class="c b mb-1">{{ $r->nama }}</div>
            <div class="kv"><span>No</span><span>: {{ $r->kode }}</span></div>
            <div class="kv"><span>Tanggal</span><span>: {{ $r->tanggal->format('d-m-Y') }} {{ $r->jam }}</span></div>
            <div class="kv"><span>No Meja</span><span>: {{ $r->meja->nomor }} (Lt {{ $r->meja->lantai }})</span></div>
            @if($r->telepon)<div class="kv"><span>Telepon</span><span>: {{ $r->telepon }}</span></div>@endif
            <div class="kv"><span>Tamu</span><span>: {{ $r->jumlah_tamu }}</span></div>
            <hr>
            @foreach($r->items as $i)
                <div>{{ $i->menu->nama }}</div>
                <div class="lr"><span>{{ $i->jumlah }}x {{ '@' . $rp($i->harga) }}</span><span>{{ $rp($i->subtotal) }}</span></div>
            @endforeach
            @if($r->catatan)<div class="mt-1">Note: {{ $r->catatan }}</div>@endif
            <hr>
            <div>{{ $r->items->sum('jumlah') }} item</div>
            <div class="lr sum gt"><span>Total :</span><span>{{ $rp($r->total) }}</span></div>
            <div class="lr sum"><span>{{ $r->metode_bayar ?: 'Belum dibayar' }}</span><span></span></div>
        </div>
        <div class="text-center mt-4 no-print"><button type="button" class="btn btn-mint btn-sm" onclick="window.print()">Print receipt</button></div>
    </div>
</div>
@endsection

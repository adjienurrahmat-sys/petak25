<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Reservasi extends Model
{
    public const STATUS = [
        'menunggu_pembayaran' => 'Menunggu pembayaran',
        'diterima' => 'Diterima (Received)',
        'diproses' => 'Diproses (Preparing)',
        'siap' => 'Siap (Ready)',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    protected $fillable = ['kode', 'nama', 'telepon', 'jumlah_tamu', 'tanggal', 'jam', 'meja_id', 'metode_bayar', 'catatan', 'sumber', 'total', 'status', 'waktu_status'];
    protected $casts = ['tanggal' => 'date', 'waktu_status' => 'array'];

    // Urutan tahap yang dicatat jamnya
    public const TAHAP = ['diterima', 'diproses', 'siap', 'selesai'];

    public function meja() { return $this->belongsTo(Meja::class); }
    public function items() { return $this->hasMany(ReservasiItem::class); }

    // Ubah status sekaligus mencatat jam tahap tersebut (dipanggil saat staf mengklik status).
    public function ubahStatus(string $status): void
    {
        $this->status = $status;
        $this->waktu_status = static::catatWaktu($this->waktu_status ?? [], $status);
        $this->save();
    }

    // Isi jam untuk tahap `$status` (dan tahap sebelumnya yang masih kosong); hapus jam tahap sesudahnya
    // bila status dimundurkan. Status lain (menunggu_pembayaran / dibatalkan) tidak mengubah catatan.
    public static function catatWaktu(array $w, string $status): array
    {
        $i = array_search($status, self::TAHAP, true);
        if ($i === false) return $w;
        $now = now()->format('Y-m-d H:i:s');
        foreach (self::TAHAP as $n => $t) {
            if ($n > $i) unset($w[$t]);
            elseif (empty($w[$t])) $w[$t] = $now;
        }
        return $w;
    }

    public static function buatKode(): string
    {
        do { $kode = 'RSV-' . strtoupper(Str::random(5)); }
        while (static::where('kode', $kode)->exists());
        return $kode;
    }
}

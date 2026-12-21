<?php
namespace App\Http\Controllers;

use App\Models\Reservasi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    private function query(Request $r)
    {
        $q = Reservasi::with('meja', 'items.menu')->where('status', '!=', 'menunggu_pembayaran');
        if ($r->filled('dari')) $q->whereDate('tanggal', '>=', $r->dari);
        if ($r->filled('sampai')) $q->whereDate('tanggal', '<=', $r->sampai);
        if ($r->filled('status')) $q->where('status', $r->status);
        if ($r->filled('q')) {
            $q->where(fn ($w) => $w->where('kode', 'like', "%{$r->q}%")->orWhere('nama', 'like', "%{$r->q}%")->orWhere('telepon', 'like', "%{$r->q}%"));
        }
        $sort = in_array($r->sort, ['tanggal', 'total', 'nama'], true) ? $r->sort : 'tanggal';
        $dir = $r->dir === 'asc' ? 'asc' : 'desc';
        return $q->orderBy($sort, $sort === 'nama' ? ($r->dir === 'desc' ? 'desc' : 'asc') : $dir)->orderBy('jam');
    }

    public function index(Request $r)
    {
        $data = $this->query($r)->get();
        $total = $data->where('status', '!=', 'dibatalkan')->sum('total');
        return view('admin.laporan', compact('data', 'total'));
    }

    // Amankan sel dari "CSV injection" (nilai diawali = + - @ dianggap rumus oleh Excel).
    private function sel($v): string
    {
        $v = trim(preg_replace('/\s+/', ' ', (string) $v));
        return $v !== '' && strpbrk($v[0], "=+-@") !== false ? "'" . $v : $v;
    }

    // Teks yang harus tetap berupa teks di Excel (nomor telepon berawalan 0 jangan jadi angka).
    private function teks(?string $v): string
    {
        $v = preg_replace('/[^0-9+]/', '', (string) $v);
        return $v === '' ? '' : '="' . $v . '"';
    }

    // Ekspor berupa satu tabel bersih: baris 1 = judul kolom, lalu data, lalu baris total.
    // Periode dan filter status ditulis pada nama berkas, bukan di dalam tabel.
    public function csv(Request $r)
    {
        $data = $this->query($r)->get();
        $dari = $r->filled('dari') ? date('Ymd', strtotime($r->dari)) : 'awal';
        $sampai = $r->filled('sampai') ? date('Ymd', strtotime($r->sampai)) : 'sekarang';
        $status = $r->filled('status') ? preg_replace('/[^a-z0-9_]/', '', (string) $r->status) : 'semua';
        $nama = "laporan-petak25_{$dari}-{$sampai}_{$status}.csv";

        return response()->streamDownload(function () use ($data) {
            $f = fopen('php://output', 'w');
            fwrite($f, "\xEF\xBB\xBF"); // BOM UTF-8 supaya Excel membaca karakter dengan benar
            fwrite($f, "sep=;\r\n");      // supaya Excel memisah kolom walau pengaturan regionalnya berbeda
            $w = fn (array $row) => fputcsv($f, $row, ';', '"');

            $w(['No', 'Kode', 'Tanggal', 'Jam', 'Nama', 'Telepon', 'Meja', 'Lantai', 'Tamu', 'Pesanan',
                'Metode Bayar', 'Status', 'Total (Rp)']);

            $sum = 0;
            $no = 0;
            foreach ($data as $x) {
                $batal = $x->status === 'dibatalkan';
                if (! $batal) $sum += $x->total;
                $pesanan = $x->items->map(fn ($i) => $i->menu->nama . ' x' . $i->jumlah)->implode(', ');
                $w([++$no, $x->kode, $x->tanggal->format('Y-m-d'), $x->jam, $this->sel($x->nama), $this->teks($x->telepon),
                    $x->meja->nomor, $x->meja->lantai, $x->jumlah_tamu, $this->sel($pesanan), $x->metode_bayar ?: '-',
                    Reservasi::STATUS[$x->status] ?? $x->status, (int) $x->total]);
            }
            $jumlah = $data->where('status', '!=', 'dibatalkan')->count();
            $w(['', '', '', '', '', '', '', '', '', '', '', "TOTAL ({$jumlah} transaksi, tanpa dibatalkan)", (int) $sum]);
            fclose($f);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Pengaduan #{{ $pengaduan->id }}</title>
    <style>
        @page { size: A4; margin: 22mm 18mm 22mm 18mm; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #111; }
        .kop { display:flex; align-items:center; gap:12px; }
        .kop img { height: 60px; }
        .kop-title { line-height:1.2; }
        .kop-title .instansi { font-weight:bold; font-size:16px; text-transform:uppercase; }
        .kop-title .alamat { font-size:11px; color:#444; }
        hr { border:0; border-top:1px solid #333; margin:10px 0 16px; }
        h1 { font-size:16px; margin:0 0 8px; }
        .meta { margin: 6px 0 16px; }
        .meta table { width:100%; border-collapse:collapse; }
        .meta td { padding:6px 0; vertical-align:top; }
        .meta td:first-child { width:32%; color:#555; }
        .box { border:1px solid #bbb; border-radius:6px; padding:12px; margin-top:8px; }
        .label { font-size:11px; color:#555; text-transform:uppercase; margin-bottom:6px; }
        .isi { white-space:pre-wrap; line-height:1.55; }
        .ttd { display:flex; justify-content:flex-end; margin-top:28px; }
        .ttd .col { width:260px; text-align:center; }
        .ttd .jab { margin-bottom:64px; }
        .muted { color:#666; font-size:11px; }
    </style>
</head>
<body>
    {{-- KOP SURAT --}}
    <div class="kop">
        <center><img src="{{ public_path('storage/asset/images/logo-cianjur.png') }}" alt="Logo">
        <div class="kop-title">
            <div class="instansi">Pemerintah Kabupaten Cianjur</div>
            <div class="alamat">Jl. Siliwangi No. 40, Cianjur • Telp (0263) xxx xxx • www.cianjurkab.go.id</div>
        </div>
        </center>
    </div>
    <hr>

    {{-- JUDUL --}}
    <h1>Berita Acara Penerimaan Pengaduan</h1>
    <div class="muted">Nomor: #{{ $pengaduan->id }} • Tanggal cetak: {{ now()->format('d-m-Y H:i') }}</div>

    {{-- DATA PELAPOR / KEJADIAN --}}
    <div class="meta">
        <table>
            <tr>
                <td>Nama Pelapor</td>
                <td>: <strong>{{ $pengaduan->nama_pelapor }}</strong></td>
            </tr>
            <tr>
                <td>No. Telepon</td>
                <td>: {{ $pengaduan->no_telp_pelapor }}</td>
            </tr>
            <tr>
                <td>Lokasi Kejadian</td>
                <td>: {{ $pengaduan->lokasi_kejadian }}</td>
            </tr>
            <tr>
                <td>Tanggal Kejadian</td>
                <td>: {{ \Carbon\Carbon::parse($pengaduan->tanggal_kejadian)->format('d-m-Y') }}</td>
            </tr>
            <tr>
                <td>Status</td>
                <td>: {{ ucfirst($pengaduan->status) }}</td>
            </tr>
            <tr>
                <td>Dibuat</td>
                <td>: {{ $pengaduan->created_at?->format('d-m-Y H:i') }}</td>
            </tr>
        </table>
    </div>

    {{-- ISI ADUAN --}}
    <div class="label">Uraian Aduan</div>
    <div class="box">
        <div class="isi">{{ $pengaduan->isi_aduan }}</div>
    </div>

    {{-- BUKTI (opsional teks saja, karena Dompdf kurang cocok untuk path asset relatif jika remote) --}}
    @if(!empty($pengaduan->bukti_aduan))
        <div class="label" style="margin-top:14px;">Bukti Aduan</div>
        <img src="{{ public_path('storage/' . $pengaduan->bukti_aduan) }}" alt="Bukti Aduan" style="max-width:25%; height:auto;"/>
    @endif

    {{-- TTD --}}
    <div class="ttd">
        <div class="col">
            <div class="jab">Petugas Penerima,</div>
            <div style="text-decoration:underline; font-weight:bold;">_____________________</div>
            <div class="muted">NIP/NIK: _____________________</div>
        </div>
    </div>
</body>
</html>

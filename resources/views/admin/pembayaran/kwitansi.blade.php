@php
function penyebut($nilai) {
    $nilai = abs($nilai);
    $huruf = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
    $temp = "";
    if ($nilai < 12) {
        $temp = " ". $huruf[$nilai];
    } else if ($nilai < 20) {
        $temp = penyebut($nilai - 10). " belas";
    } else if ($nilai < 100) {
        $temp = penyebut($nilai/10)." puluh". penyebut($nilai % 10);
    } else if ($nilai < 200) {
        $temp = " seratus" . penyebut($nilai - 100);
    } else if ($nilai < 1000) {
        $temp = penyebut($nilai/100) . " ratus" . penyebut($nilai % 100);
    } else if ($nilai < 2000) {
        $temp = " seribu" . penyebut($nilai - 1000);
    } else if ($nilai < 1000000) {
        $temp = penyebut($nilai/1000) . " ribu" . penyebut($nilai % 1000);
    } else if ($nilai < 1000000000) {
        $temp = penyebut($nilai/1000000) . " juta" . penyebut($nilai % 1000000);
    }
    return $temp;
}
function terbilang($nilai) {
    if($nilai < 0) {
        $hasil = "minus ". trim(penyebut($nilai));
    } else {
        $hasil = trim(penyebut($nilai));
    }     		
    return ucwords($hasil) . " Rupiah";
}
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi Pembayaran #INV-{{ date('Ym', strtotime($pembayaran->tanggal_bayar)) }}-{{ str_pad($pembayaran->id, 4, '0', STR_PAD_LEFT) }} - {{ $kosName }}</title>
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#142B4A',
                        secondary: '#2563EB',
                        accent: '#38BDF8',
                        textmain: '#172B4D',
                        textmuted: '#64748B',
                        lineborder: '#E2E8F0',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; padding: 0 !important; }
            .print-card { box-shadow: none !important; border: 1px solid #cbd5e1 !important; border-radius: 0 !important; }
        }
    </style>
</head>
<body class="bg-slate-100 py-10 px-4 text-textmain">
    
    <!-- Action Toolbar (Hidden in Print) -->
    <div class="max-w-3xl mx-auto mb-6 flex items-center justify-between no-print">
        <button onclick="window.history.back()" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-lineborder text-textmain text-xs font-bold rounded-xl shadow-sm hover:bg-slate-50 transition-all">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali</span>
        </button>

        <div class="flex items-center gap-3">
            <button onclick="window.print()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-secondary hover:bg-secondary-dark text-white text-xs font-bold rounded-xl shadow-md shadow-secondary/30 transition-all">
                <i class="fa-solid fa-print"></i>
                <span>Cetak / Simpan PDF</span>
            </button>
        </div>
    </div>

    <!-- Official Kwitansi Card -->
    <div class="max-w-3xl mx-auto bg-white rounded-3xl shadow-xl print-card border border-lineborder p-8 md:p-12 relative overflow-hidden">
        
        <!-- Watermark / Stamp LUNAS -->
        <div class="absolute right-10 top-32 transform rotate-[-18deg] pointer-events-none select-none">
            <div class="border-4 border-emerald-500/30 text-emerald-600/40 font-black text-2xl uppercase tracking-widest px-8 py-2 rounded-2xl">
                {{ strtoupper($pembayaran->status_bayar) }}
            </div>
        </div>

        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-6 border-b-2 border-primary gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-primary to-secondary text-white flex items-center justify-center text-xl shadow-md">
                    <i class="fa-solid fa-house-chimney-user text-accent"></i>
                </div>
                <div>
                    <h1 class="text-xl font-black text-primary tracking-tight">{{ $kosName }}</h1>
                    <p class="text-xs text-textmuted mt-0.5">{{ $kosAlamat }}</p>
                </div>
            </div>
            
            <div class="text-left sm:text-right">
                <span class="inline-flex items-center gap-1 text-[10px] font-black uppercase tracking-widest text-secondary bg-blue-50 px-2.5 py-0.5 rounded-full border border-blue-200">
                    <i class="fa-solid fa-certificate text-[9px]"></i> Kwitansi Pembayaran Sah
                </span>
                <p class="text-base font-black text-primary mt-1">#INV-{{ date('Ym', strtotime($pembayaran->tanggal_bayar)) }}-{{ str_pad($pembayaran->id, 4, '0', STR_PAD_LEFT) }}</p>
                <p class="text-[11px] text-textmuted">Tanggal: {{ tanggalIndo($pembayaran->tanggal_bayar) }}</p>
            </div>
        </div>

        <!-- Details Grid -->
        <div class="mt-8 space-y-4 text-xs">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-2 py-2.5 border-b border-lineborder">
                <span class="font-bold text-textmuted uppercase tracking-wider">Telah Diterima Dari</span>
                <span class="md:col-span-2 font-black text-primary text-sm">{{ $pembayaran->penyewa->nama_penyewa ?? '-' }}</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-2 py-2.5 border-b border-lineborder">
                <span class="font-bold text-textmuted uppercase tracking-wider">Guna Pembayaran</span>
                <span class="md:col-span-2 font-medium text-textmain leading-relaxed">
                    Sewa Kamar <strong class="text-primary font-black">Kamar {{ $pembayaran->kamar->nomor_kamar ?? '-' }}</strong> (Tipe {{ $pembayaran->kamar->tipe_kamar ?? 'Standar' }}) — Periode Bulan <strong class="text-primary">{{ $pembayaran->bulan_tagihan }}</strong>
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-2 py-2.5 border-b border-lineborder">
                <span class="font-bold text-textmuted uppercase tracking-wider">Metode Pembayaran</span>
                <span class="md:col-span-2 font-semibold text-textmain">{{ $pembayaran->metode_bayar ?? 'Transfer Bank' }}</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-2 py-2.5 border-b border-lineborder">
                <span class="font-bold text-textmuted uppercase tracking-wider">Terbilang</span>
                <span class="md:col-span-2 font-semibold italic text-secondary bg-blue-50/70 p-3 rounded-xl border border-blue-100">
                    "{{ terbilang($pembayaran->jumlah_bayar) }}"
                </span>
            </div>
        </div>

        <!-- Total Box & Signatures -->
        <div class="mt-8 pt-4 flex flex-col sm:flex-row items-center justify-between gap-6">
            <div class="bg-primary text-white p-5 rounded-2xl flex items-baseline gap-3 w-full sm:w-auto shadow-md">
                <span class="text-xs uppercase font-semibold text-slate-300">Total Nominal:</span>
                <span class="text-2xl font-black text-accent">{{ rupiah($pembayaran->jumlah_bayar) }}</span>
            </div>

            <div class="text-center w-full sm:w-56">
                <p class="text-[11px] text-textmuted mb-14">
                    Bengkalis, {{ tanggalIndo($pembayaran->tanggal_bayar) }}<br>
                    <span class="font-bold text-textmain">Pengelola Kos Griya Putri Berkat Yakin</span>
                </p>
                <p class="text-xs font-black text-primary border-b border-slate-300 pb-1">Pengelola / Kasir Kos Griya Putri Berkat Yakin</p>
                <p class="text-[10px] text-textmuted mt-0.5">Tercatat Sah di Sistem Informasi</p>
            </div>
        </div>

    </div>
</body>
</html>

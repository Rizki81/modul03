<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Dosen</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .bg-pattern {
            background-color: #f8fafc;
            background-image: radial-gradient(#e2e8f0 0.5px, transparent 0.5px);
            background-size: 24px 24px;
        }
    </style>
</head>
<body class="bg-pattern antialiased text-slate-800">

    <div class="relative min-h-screen py-16 px-4">
        <div class="max-w-5xl mx-auto">
            
            <div class="mb-10 flex items-center gap-6">
                <div class="h-16 w-1.5 bg-indigo-600 rounded-full"></div>
                <div>
                    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Data Dosen Fakultas Ilmu Komputer</h1>
                    <p class="text-slate-500 font-medium">Fakultas ILmu Komputer • Komputerisasi Akuntansi • Semester Genap 2026</p>
                </div>
            </div>

            <div class="bg-white rounded-[2rem] shadow-2xl shadow-slate-200/60 overflow-hidden border border-slate-100">
                <table class="min-w-full">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100">
                            <th class="px-8 py-5 text-left text-xs font-bold text-slate-400 uppercase tracking-widest">Identitas Dosen</th>
                            <th class="px-8 py-5 text-left text-xs font-bold text-slate-400 uppercase tracking-widest">Nomor Induk</th>
                            <th class="px-8 py-5 text-left text-xs font-bold text-slate-400 uppercase tracking-widest">Mata Kuliah</th>
                            <th class="px-8 py-5 text-center text-xs font-bold text-slate-400 uppercase tracking-widest">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($dosen as $d)
                        <tr class="hover:bg-slate-50/80 transition-all duration-200">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="h-12 w-12 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600 font-bold shadow-sm border border-indigo-100">
                                        {{ substr($d['nama'], 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-slate-900">{{ $d['nama'] }}</div>
                                        <div class="text-[10px] text-indigo-500 font-bold uppercase tracking-tighter">Pengajar</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <span class="text-sm font-mono text-slate-500 bg-slate-100 px-2 py-1 rounded-md">
                                    {{ $d['nip'] }}
                                </span>
                            </td>
                            <td class="px-8 py-6">
                                <span class="text-sm font-medium text-slate-600">{{ $d['matkul'] }}</span>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex justify-center">
                                    @if($d['status'] == 'Aktif')
                                        <div class="flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-100">
                                            <span class="relative flex h-2 w-2">
                                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                                            </span>
                                            <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest">Aktif</span>
                                        </div>
                                    @else
                                        <div class="flex items-center gap-2 px-3 py-1 rounded-full bg-slate-100 border border-slate-200">
                                            <span class="h-2 w-2 rounded-full bg-slate-400"></span>
                                            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Cuti</span>
                                        </div>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-8 flex justify-between items-center px-6">
                
                <div class="text-xs text-slate-400 font-bold uppercase tracking-widest">
                    Total: {{ count($dosen) }} Dosen Terdaftar
                </div>
            </div>
        </div>
    </div>

</body>
</html>
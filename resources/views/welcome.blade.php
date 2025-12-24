<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Platform DayOps – Ticketing SLA</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased bg-slate-100">
    <div class="min-h-screen flex flex-col">
        {{-- Top bar sederhana --}}
        <header class="w-full border-b border-slate-200 bg-white/80 backdrop-blur">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    {{-- Logo kecil pakai component yang sudah ada --}}
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <x-application-logo class="h-8 w-auto" />
                        <span class="hidden sm:inline text-sm font-semibold text-slate-800 tracking-wide">
                            Platform DayOps
                        </span>
                    </a>
                </div>

                <nav class="flex items-center gap-3 text-xs sm:text-sm">
                    @auth
                        <a href="{{ route('dashboard') }}"
                            class="px-3 py-1.5 rounded-md border border-indigo-500 text-indigo-600 hover:bg-indigo-50 font-medium">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="px-3 py-1.5 rounded-md border border-slate-300 text-slate-700 hover:bg-slate-50 font-medium">
                            Login
                        </a>

                    @endauth
                </nav>
            </div>
        </header>

        {{-- Hero section --}}
        <main class="flex-1 flex items-center">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
                <div class="grid md:grid-cols-2 gap-10 items-center">
                    {{-- Kiri: teks utama --}}
                    <div>
                        <p class="text-xs font-semibold tracking-[0.2em] text-indigo-600 uppercase mb-2">
                            Ticketing & Daily Operations
                        </p>

                        <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold text-slate-900 leading-tight mb-4">
                            Platform DayOps<br>
                            <span class="text-indigo-600">Ticketing SLA</span> untuk tim operasionalmu.
                        </h1>

                        <p class="text-sm sm:text-base text-slate-600 mb-6 max-w-xl">
                            Satu platform untuk mencatat tiket gangguan, memonitor SLA assign & work,
                            dan mengirim notifikasi otomatis ke WhatsApp menggunakan Fonnte.
                            Dibuat khusus untuk kebutuhan operasional harian di kantor.
                        </p>

                        <div class="flex flex-wrap gap-3 mb-6">
                            @auth
                                <a href="{{ route('dashboard') }}"
                                    class="inline-flex items-center px-5 py-2.5 rounded-md bg-indigo-600 text-white text-sm font-semibold shadow hover:bg-indigo-700">
                                    Buka Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}"
                                    class="inline-flex items-center px-5 py-2.5 rounded-md bg-indigo-600 text-white text-sm font-semibold shadow hover:bg-indigo-700">
                                    Masuk ke Platform DayOps
                                </a>

                            @endauth
                        </div>

                        <div class="grid sm:grid-cols-3 gap-3 text-xs sm:text-sm text-slate-700">
                            <div class="bg-white rounded-lg border border-slate-100 p-3 shadow-sm">
                                <p class="font-semibold text-slate-900 mb-1">SLA Assign & Work</p>
                                <p class="text-slate-500">
                                    Hitung otomatis SLA dari Open → In Progress dan In Progress → Done,
                                    lengkap dengan status MET / BREACH.
                                </p>
                            </div>
                            <div class="bg-white rounded-lg border border-slate-100 p-3 shadow-sm">
                                <p class="font-semibold text-slate-900 mb-1">Notifikasi WhatsApp</p>
                                <p class="text-slate-500">
                                    Integrasi dengan Fonnte untuk kirim update tiket ke engineer dan requester.
                                </p>
                            </div>
                            <div class="bg-white rounded-lg border border-slate-100 p-3 shadow-sm">
                                <p class="font-semibold text-slate-900 mb-1">Report Bulanan</p>
                                <p class="text-slate-500">
                                    Export PDF berdasarkan tanggal & SLA filter, siap kirim ke manajemen.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Kanan: kartu ringkasan --}}
                    <div>
                        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8">
                            <h2 class="text-lg font-semibold text-slate-900 mb-2">
                                Platform DayOps – Status Aplikasi
                            </h2>
                            <p class="text-xs text-slate-500 mb-4">
                                Laravel 11 & Ticketing SLA engine sudah berhasil dijalankan.
                            </p>

                            <ol class="text-sm text-slate-700 space-y-2 mb-4">
                                <li>Autentikasi & role user (Admin, Engineer, Requester)</li>
                                <li>Master Ticket Category & Assignment Group</li>
                                <li>Format nomor tiket <span class="font-mono text-xs">INC-IFG-301125-00001</span>
                                </li>
                                <li>SLA Assign & Work dengan status MET / BREACH</li>
                                <li>Notifikasi WhatsApp via Fonnte</li>
                                <li>Export PDF dengan filter tanggal + SLA</li>
                            </ol>

                            <p class="text-[11px] text-slate-500 mt-2">
                                Domain aktif: <span
                                    class="font-mono text-indigo-700">{{ request()->getHost() }}</span><br>
                                Aplikasi: <span class="font-semibold">Platform DayOps – Ticketing SLA</span>.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <footer class="border-t border-slate-200 bg-white">
            <div
                class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-col sm:flex-row items-center justify-between text-[11px] text-slate-500">
                <span>© {{ date('Y') }} Platform DayOps. All rights reserved.</span>
                <span class="mt-1 sm:mt-0">Built with Laravel 11 & Tailwind CSS.</span>
            </div>
        </footer>
    </div>
</body>

</html>

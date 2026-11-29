@extends('layouts.admin')

@section('content')
<div class="p-6 max-w-7xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-200 pb-4">
        <div>
            <div class="flex items-center gap-1.5 text-xs text-slate-400 font-medium">
                <span>ShuttleGO</span>
                <span>/</span>
                <span class="text-blue-600 font-semibold">Sistem Kontrol Shuttle</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-1">Laporan</h1>
            <p class="text-xs text-slate-500">Lihat laporan dan statistik pemesanan</p>
        </div>

        <div class="flex items-center gap-2 bg-slate-100 p-1.5 rounded-xl text-xs font-semibold text-slate-700 self-start sm:self-auto">
            <span><svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/></svg> 01 Nov 2026 – 30 Nov 2026</span>
        </div>
    </div>

    
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">TOTAL PEMESANAN</span>
            <div class="flex items-baseline gap-2 mt-1">
                <span class="text-3xl font-black text-slate-900">{{ number_format($totalPemesanan, 0, ',', '.') }}</span>
                <span class="text-xs text-emerald-600 font-bold">+12%</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Tiket terkonfirmasi lunas</p>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">TOTAL PENGGUNA</span>
            <div class="flex items-baseline gap-2 mt-1">
                <span class="text-3xl font-black text-slate-900">{{ $totalPengguna }}</span>
                <span class="text-xs text-emerald-600 font-bold">+8%</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Akun penumpang terdaftar</p>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">TOTAL PENDAPATAN</span>
            <div class="flex items-baseline gap-2 mt-1">
                <span class="text-2xl font-black text-blue-600">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</span>
                <span class="text-xs text-emerald-600 font-bold">+16%</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Bulan November 2026</p>
        </div>
    </div>

    
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-8 bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-base font-black text-slate-900 tracking-tight">Grafik Pemesanan</h3>
                    <p class="text-xs text-slate-500">Aktivitas tren reservasi harian dan mingguan</p>
                </div>
                <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2.5 py-1 rounded-lg">
                    Peak: 520 Pemesanan (Minggu 3)
                </span>
            </div>

            <div class="h-64 w-full relative">
                <canvas id="reportsWeeklyChart"></canvas>
            </div>
        </div>

        
        <div class="lg:col-span-4 space-y-5">
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                <h3 class="text-base font-black text-slate-900 pb-3 border-b border-slate-100">
                    Laporan Detail
                </h3>
                <p class="text-xs text-slate-500 mt-2">
                    Unduh data pembukuan dan manifest lengkap:
                </p>

                <div class="grid grid-cols-2 gap-3 mt-4">
                    <button onclick="window.print()" class="py-3 px-4 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs rounded-xl flex items-center justify-center gap-2 border border-rose-200 transition-colors">
                        <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/></svg>
                        <span>PDF</span>
                    </button>
                    <a href="{{ route('admin.reports.export_excel') }}" class="py-3 px-4 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold text-xs rounded-xl flex items-center justify-center gap-2 border border-emerald-200 transition-colors">
                        <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="20" y2="10"/><line x1="18" x2="18" y1="20" y2="4"/><line x1="6" x2="6" y1="20" y2="16"/></svg>
                        <span>Excel (CSV)</span>
                    </a>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 space-y-3 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Rute Terfavorit:</span>
                        <span class="font-bold text-slate-900">Purwokerto → Jakarta</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Tingkat Okupansi:</span>
                        <span class="font-bold text-emerald-600">{{ $okupansi }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Armada Beroperasi:</span>
                        <span class="font-bold text-slate-900">{{ $armadaBeroperasi }} Unit</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        initReportsWeeklyChart();
    });

    if (document.readyState === 'complete' || document.readyState === 'interactive') {
        setTimeout(initReportsWeeklyChart, 50);
    }

    function initReportsWeeklyChart() {
        const canvas = document.getElementById('reportsWeeklyChart');
        if (!canvas || typeof Chart === 'undefined') return;

        const ctx = canvas.getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 240);
        gradient.addColorStop(0, 'rgba(37, 99, 235, 0.28)');
        gradient.addColorStop(0.6, 'rgba(37, 99, 235, 0.08)');
        gradient.addColorStop(1, 'rgba(37, 99, 235, 0.00)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'],
                datasets: [{
                    label: 'Reservasi Mingguan',
                    data: [180, 320, 520, 230],
                    borderColor: '#2563EB',
                    borderWidth: 3.5,
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: '#FFFFFF',
                    pointBorderColor: '#2563EB',
                    pointBorderWidth: 3,
                    pointRadius: 6,
                    pointHoverRadius: 9,
                    pointHoverBackgroundColor: '#2563EB',
                    pointHoverBorderColor: '#FFFFFF',
                    pointHoverBorderWidth: 2.5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#0B132B',
                        titleFont: {
                            family: "'Plus Jakarta Sans', sans-serif",
                            size: 12,
                            weight: 'bold'
                        },
                        bodyFont: {
                            family: "'Plus Jakarta Sans', sans-serif",
                            size: 13,
                            weight: '600'
                        },
                        padding: 12,
                        cornerRadius: 12,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return ' ' + context.parsed.y + ' Pemesanan Selesai';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false
                        },
                        ticks: {
                            font: {
                                family: "'Plus Jakarta Sans', sans-serif",
                                size: 12,
                                weight: '600'
                            },
                            color: '#64748B'
                        }
                    },
                    y: {
                        min: 0,
                        max: 600,
                        ticks: {
                            stepSize: 100,
                            font: {
                                family: "'Plus Jakarta Sans', sans-serif",
                                size: 11
                            },
                            color: '#94A3B8'
                        },
                        grid: {
                            color: '#F1F5F9',
                            drawBorder: false
                        }
                    }
                }
            }
        });
    }
</script>
@endsection

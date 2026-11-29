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
            <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-1">Dashboard</h1>
        </div>
    </div>

    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <a href="{{ route('admin.vehicles.index') }}" class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-all group">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block mb-2">TOTAL ARMADA</span>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-black text-slate-900">{{ $totalArmada }}</span>
                <span class="text-xs text-emerald-600 font-bold">({{ $armadaAktif }} Aktif)</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Armada operasional terdaftar</p>
        </a>

        <a href="{{ route('admin.schedules.index') }}" class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-all group">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block mb-2">TOTAL JADWAL</span>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-black text-slate-900">{{ $totalJadwal }}</span>
                <span class="text-xs text-blue-600 font-bold">Keberangkatan</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Jadwal aktif harian</p>
        </a>

        <a href="{{ route('admin.bookings.index') }}" class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-all group">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block mb-2">TOTAL PESANAN</span>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-black text-slate-900">{{ number_format($totalPesanan, 0, ',', '.') }}</span>
                <span class="text-xs text-emerald-600 font-bold">+12% bln ini</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Tiket terkonfirmasi sistem</p>
        </a>

        <a href="{{ route('admin.reports.index') }}" class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-all group">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block mb-2">TOTAL PENDAPATAN</span>
            <div class="flex items-baseline gap-2">
                <span class="text-2xl font-black text-blue-600">Rp 250 Jt</span>
                <span class="text-xs text-emerald-600 font-bold">+16%</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Semester 2 - 2026</p>
        </a>
    </div>

    
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h3 class="text-base font-black text-slate-900 tracking-tight">Statistik Pemesanan</h3>
                <p class="text-xs text-slate-500">Aktivitas tren reservasi tiket harian dan bulanan secara interaktif</p>
            </div>
            <div class="flex items-center gap-2">
                <div class="flex bg-slate-100 p-1 rounded-xl text-xs font-semibold">
                    <button type="button" id="btn-period-sem2" onclick="setChartPeriod('sem2')" class="px-3 py-1.5 rounded-lg bg-white text-blue-600 font-bold shadow-sm transition-all">
                        Semester 2 - 2026
                    </button>
                    <button type="button" id="btn-period-sem1" onclick="setChartPeriod('sem1')" class="px-3 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 transition-all">
                        Semester 1 - 2026
                    </button>
                </div>
                <span id="chart-peak-badge" class="px-3 py-1.5 bg-blue-50 text-blue-700 rounded-xl text-xs font-bold">
                    Peak: 520 Tiket (Nov)
                </span>
            </div>
        </div>

        <div class="h-72 w-full relative">
            <canvas id="adminTicketChart"></canvas>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        initAdminTicketChart();
    });

    // Also run if DOMContentLoaded has already fired
    if (document.readyState === 'complete' || document.readyState === 'interactive') {
        setTimeout(initAdminTicketChart, 50);
    }

    let adminChartInstance = null;

    const chartDatasets = {
        sem2: {
            labels: ['Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            data: [180, 220, 190, 310, 520, 430],
            peakText: 'Peak: 520 Tiket (Nov)'
        },
        sem1: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
            data: [140, 195, 260, 340, 410, 380],
            peakText: 'Peak: 410 Tiket (Mei)'
        }
    };

    function initAdminTicketChart() {
        const canvas = document.getElementById('adminTicketChart');
        if (!canvas || typeof Chart === 'undefined') return;
        if (adminChartInstance) return;

        const ctx = canvas.getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 280);
        gradient.addColorStop(0, 'rgba(37, 99, 235, 0.28)');
        gradient.addColorStop(0.6, 'rgba(37, 99, 235, 0.08)');
        gradient.addColorStop(1, 'rgba(37, 99, 235, 0.00)');

        adminChartInstance = new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartDatasets.sem2.labels,
                datasets: [{
                    label: 'Pemesanan Tiket',
                    data: chartDatasets.sem2.data,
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
                                return ' ' + context.parsed.y + ' Tiket Terkonfirmasi';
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

    function setChartPeriod(period) {
        if (!adminChartInstance) {
            initAdminTicketChart();
        }
        if (!adminChartInstance) return;

        const ds = chartDatasets[period];
        if (!ds) return;

        adminChartInstance.data.labels = ds.labels;
        adminChartInstance.data.datasets[0].data = ds.data;
        adminChartInstance.update();

        // Update badge and buttons
        const badge = document.getElementById('chart-peak-badge');
        if (badge) badge.innerText = ds.peakText;

        const btnSem1 = document.getElementById('btn-period-sem1');
        const btnSem2 = document.getElementById('btn-period-sem2');

        if (period === 'sem2') {
            btnSem2.className = 'px-3 py-1.5 rounded-lg bg-white text-blue-600 font-bold shadow-sm transition-all';
            btnSem1.className = 'px-3 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 transition-all';
        } else {
            btnSem1.className = 'px-3 py-1.5 rounded-lg bg-white text-blue-600 font-bold shadow-sm transition-all';
            btnSem2.className = 'px-3 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 transition-all';
        }
    }
</script>
@endsection

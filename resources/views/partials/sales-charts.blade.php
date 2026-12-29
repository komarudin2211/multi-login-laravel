<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="font-semibold mb-4">Pendapatan Bulanan {{ $year }}</h2>
        <canvas id="monthlyChart" height="220"></canvas>
    </div>
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="font-semibold mb-4">Komposisi Pendapatan per Kategori</h2>
        <canvas id="categoryChart" height="220"></canvas>
    </div>
</div>

@push('scripts')
<script>
    const formatRupiah = (value) => 'Rp ' + Number(value).toLocaleString('id-ID');

    new Chart(document.getElementById('monthlyChart'), {
        type: @json($monthlyChartType ?? 'bar'),
        data: {
            labels: @json($monthLabels),
            datasets: [{
                label: 'Pendapatan',
                data: @json($monthlyRevenue),
                backgroundColor: 'rgba(79, 70, 229, 0.7)',
                borderColor: 'rgb(79, 70, 229)',
                borderWidth: 2,
                borderRadius: 6,
                fill: true,
                tension: 0.3,
            }],
        },
        options: {
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: (ctx) => formatRupiah(ctx.parsed.y) } },
            },
            scales: {
                y: { ticks: { callback: (value) => formatRupiah(value) } },
            },
        },
    });

    new Chart(document.getElementById('categoryChart'), {
        type: 'doughnut',
        data: {
            labels: @json($categoryLabels),
            datasets: [{
                data: @json($categoryRevenue),
                backgroundColor: ['#4f46e5', '#10b981', '#f59e0b', '#ef4444', '#06b6d4', '#8b5cf6'],
            }],
        },
        options: {
            plugins: {
                tooltip: { callbacks: { label: (ctx) => ctx.label + ': ' + formatRupiah(ctx.parsed) } },
            },
        },
    });
</script>
@endpush

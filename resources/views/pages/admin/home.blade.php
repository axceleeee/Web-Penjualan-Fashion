<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <!-- Ringkasan -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <a href="{{ route('product') }}" style="text-decoration: none">
                    <div class="bg-white p-4 rounded shadow">
                        <h3 class="text-lg font-semibold">Total Produk</h3>
                        <p class="text-2xl">{{ $product }}</p>
                    </div>
                </a>
                <a href="{{ route('transaction') }}" style="text-decoration: none">
                    <div class="bg-white p-4 rounded shadow">
                        <h3 class="text-lg font-semibold">Revenue</h3>
                        <p class="text-2xl">Rp.{{ number_format($revenue) }}</p>
                    </div>
                </a>
                <a href="{{ route('transaction') }}" style="text-decoration: none">
                    <div class="bg-white p-4 rounded shadow">
                        <h3 class="text-lg font-semibold">Pending Transaction</h3>
                        <p class="text-2xl">{{ $transactionPending }}</p>
                    </div>
                </a>
            </div>

            <!-- Grafik Pie & Bar -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <!-- Grafik Kategori -->
    <div class="bg-white rounded shadow p-4 min-h-[360px]">
        <label for="categoryFilter" class="font-medium">Filter Kategori:</label>
        <select id="categoryFilter" class="border border-gray-300 rounded px-5 py-1 ml-2 min-w-[12rem]">
            <option value="all">Semua Kategori</option>
            @foreach(\App\Models\Category::all() as $category)
                <option value="{{ $category->name }}">{{ $category->name }}</option>
            @endforeach
        </select>

        <div class="h-[300px]">
            <canvas id="categorySalesChart" class="w-full h-full"></canvas>
        </div>

        <div id="category-products" class="mt-4 p-4 bg-white shadow rounded hidden">
            <h4 class="text-lg font-semibold mb-2">Produk dalam Kategori: <span id="category-name"></span></h4>
            <ul id="product-list" class="list-disc ml-6 text-gray-700"></ul>
        </div>
    </div>

    <!-- Grafik Pie Transaksi -->
    <div class="bg-white p-4 rounded shadow min-h-[360px]">
        <h3 class="text-lg font-semibold mb-4">Grafik Transaksi</h3>
        <div class="h-[300px] flex justify-center items-center">
            <canvas id="salesChart" class="w-full h-full"></canvas>
        </div>
    </div>
</div>


            <!-- Grafik Transaksi per Hari -->
            <div class="bg-white p-6 rounded shadow">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">Grafik Penjualan per Periode</h3>
                    <div class="flex gap-2">
                        <input type="date" id="start_date" class="border rounded px-2 py-1" value="{{ date('Y-m-d', strtotime('-6 days')) }}">
                        <input type="date" id="end_date" class="border rounded px-2 py-1" value="{{ date('Y-m-d') }}">
                        <button onclick="loadSalesDailyChart()" class="bg-amber-800 text-white px-4 py-1 rounded">Filter</button>
                    </div>
                </div>

                <canvas id="dailySalesChart" height="100"></canvas>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-center mt-4" id="summary-stats"></div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

    <script>
    Chart.register(ChartDataLabels); // Aktifkan plugin untuk menampilkan label di atas bar chart

    // ========== GRAFIK PENJUALAN RINGKAS ==========
    // const salesChart = new Chart(document.getElementById('salesChart'), {
    //     type: 'bar',
    //     data: {
    //         labels: ['Pending', 'Terjual'],
    //         // labels: ['Produk', 'Pending', 'Terjual'],
    //         datasets: [{
    //             label: 'Jumlah',
    //             data: [{{ $transactionPending ?? 0 }}, {{ $totalSold ?? 0 }}],
    //             // data: [{{ $totalAvailable ?? 0 }}, {{ $transactionPending ?? 0 }}, {{ $totalSold ?? 0 }}],
    //             backgroundColor: ['#7a7362', '#ada590', '#ebdfc0'],
    //             borderRadius: 6
    //         }]
    //     },
    //     options: {
    //         responsive: true,
    //         plugins: { legend: { display: false } },
    //         scales: { y: { beginAtZero: true } }
    //     }
    // });
    const salesChart = new Chart(document.getElementById('salesChart'), {
    type: 'pie',
    data: {
        labels: ['Pending', 'Selesai'],
        datasets: [{
            label: 'Jumlah',
            data: [{{ $transactionPending ?? 0 }}, {{ $transactionCompleted ?? 0 }}],
            backgroundColor: ['#7a7362', '#ada590'],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: true,
                position: 'bottom'
            },
            datalabels: {
                color: '#fff',
                font: {
                    weight: 'bold'
                },
                formatter: function(value, context) {
                    // Sesuaikan keterangan jika perlu
                    return context.dataIndex === 0
                        ? value + ' transaksi'
                        : value + ' transaksi';
                }
            }
        }
    },
    plugins: [ChartDataLabels]
});



    // ========== GRAFIK STOK PER KATEGORI ==========
    let categorySalesChart;

    // Fungsi untuk memuat ulang grafik berdasarkan filter kategori
    function loadCategoryChart(filter = 'all') {
        fetch(`/dashboard/category-sales-chart?category=${filter}`)
            .then(res => res.json())
            .then(data => {
                const labels = data.map(item => item.name);
                const remainingStock = data.map(item => Number(item.remaining_stock ?? 0));
                const soldStock = data.map(item => Number(item.sold ?? 0));

                if (categorySalesChart) categorySalesChart.destroy();

                const ctx = document.getElementById('categorySalesChart').getContext('2d');
                categorySalesChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [
                            {
                                label: 'Terjual',
                                data: soldStock,
                                backgroundColor: '#ada590', 
                                stack: 'stack1'
                            },
                            {
                                label: 'Stok',
                                data: remainingStock,
                                backgroundColor: '#ebdfc0',
                                stack: 'stack1'
                            }
                            
                        ]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            x: { stacked: true },
                            y: { stacked: true, beginAtZero: true }
                        },
                        plugins: {
                            legend: { position: 'top' },
                            title: {
                                display: true,
                                text: filter === 'all' 
                                    ? 'Grafik Jumlah Barang Terjual dan Sisa Menurut Jenis Barang'
                                    : `Terjual dan Sisa per Produk (${filter})`
                            }
                        }
                    },
                    plugins: [ChartDataLabels]
                });
                // Setelah chart dimuat, panggil fungsi untuk tampilkan daftar produk
                loadCategoryProducts(filter);
            });
    }

    // Fungsi untuk menampilkan daftar produk dari kategori yang dipilih
    function loadCategoryProducts(category) {
        if (category === 'all') {
            document.getElementById('category-products').classList.add('hidden');
            return;
        }

        fetch(`/dashboard/products-by-category?category=${category}`)
            .then(res => res.json())
            .then(products => {
                const container = document.getElementById('category-products');
                const list = document.getElementById('product-list');
                const title = document.getElementById('category-name');

                list.innerHTML = ''; // Kosongkan isi list sebelumnya
                title.textContent = category;

                if (products.length === 0) {
                    list.innerHTML = '<li class="text-gray-500">Tidak ada produk dalam kategori ini.</li>';
                } else {
                    products.forEach(prod => {
                        const li = document.createElement('li');
                        li.textContent = `${prod.name} (Qty: ${prod.quantity})`;
                        list.appendChild(li);
                    });
                }

                container.classList.remove('hidden'); // Tampilkan container daftar produk
            });
    }

    // Ketika dropdown filter kategori berubah
    document.getElementById('categoryFilter').addEventListener('change', function () {
        loadCategoryChart(this.value); // Reload chart dan produk
    });

    // ========== Grafik Penjualan per Periode ==========
    let dailySalesChart;

    // Fungsi untuk menampilkan grafik penjualan harian berdasarkan tanggal filter
    function loadSalesDailyChart() {
        const start = document.getElementById('start_date').value;
        const end = document.getElementById('end_date').value;

        fetch(`/dashboard/sales-chart?start_date=${start}&end_date=${end}`)
            .then(res => res.json())
            .then(data => {
                const labels = data.chart.map(item => item.date);
                const totals = data.chart.map(item => item.total);

                if (dailySalesChart) dailySalesChart.destroy(); // Hapus chart sebelumnya

                const ctx = document.getElementById('dailySalesChart').getContext('2d');
                dailySalesChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Total Penjualan (Rp)',
                            data: totals,
                            borderColor: '#7a7362',
                            backgroundColor: 'rgba(174, 163, 130, 0.15)',
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: { y: { beginAtZero: true } }
                    }
                });

                // Update ringkasan total
                document.getElementById('summary-stats').innerHTML = `
                    <div class="bg-white shadow p-4 rounded">
                        <h4 class="text-md font-semibold">Total Pendapatan</h4>
                        <p class="text-xl font-bold text-amber-900">Rp. ${data.totalRevenue.toLocaleString()}</p>
                    </div>
                    <div class="bg-white shadow p-4 rounded">
                        <h4 class="text-md font-semibold">Total Barang Terjual</h4>
                        <p class="text-xl font-bold text-amber-900">${data.totalSold}</p>
                    </div>
                    <div class="bg-white shadow p-4 rounded">
                        <h4 class="text-md font-semibold">Total Transaksi</h4>
                        <p class="text-xl font-bold text-amber-900">${data.totalTransaction}</p>
                    </div>
                `;
            });
    }

    // Inisialisasi saat halaman pertama kali dimuat
    document.addEventListener('DOMContentLoaded', function () {
        loadSalesDailyChart();      // Tampilkan grafik harian
        loadCategoryChart();        // Tampilkan grafik kategori default (semua)
    });
</script>

</x-app-layout>

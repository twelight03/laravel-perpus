@extends('layouts.app')

@section('content')

<style>
    .welcome-banner {
        background: linear-gradient(135deg, #74b9ff, #a29bfe);
        border-radius: var(--radius-lg);
        padding: 40px;
        color: white;
        margin-bottom: 30px;
        box-shadow: var(--shadow-md);
        position: relative;
        overflow: hidden;
    }
    
    .welcome-banner h1 {
        margin: 0 0 10px 0;
        font-size: 32px;
        font-weight: 700;
        position: relative;
        z-index: 2;
    }
    
    .welcome-banner p {
        margin: 0;
        font-size: 16px;
        opacity: 0.9;
        position: relative;
        z-index: 2;
    }

    .welcome-banner::after {
        content: '📚';
        position: absolute;
        right: 40px;
        top: 20px;
        font-size: 100px;
        opacity: 0.2;
        transform: rotate(15deg);
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 25px;
    }

    .stat-card {
        background: white;
        border-radius: var(--radius-lg);
        padding: 30px;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: var(--shadow-sm);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        cursor: default;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-hover);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
    }

    .icon-buku { background: rgba(52, 152, 219, 0.1); color: #3498db; }
    .icon-siswa { background: rgba(46, 204, 113, 0.1); color: #2ecc71; }
    .icon-kategori { background: rgba(243, 156, 18, 0.1); color: #f39c12; }
    .icon-transaksi { background: rgba(155, 89, 182, 0.1); color: #9b59b6; }

    .stat-info h3 {
        margin: 0;
        font-size: 32px;
        font-weight: 700;
        color: var(--text-dark);
        line-height: 1;
    }

    .stat-info p {
        margin: 8px 0 0 0;
        color: var(--text-gray);
        font-size: 14px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Animations */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }

    .animate-in {
        animation: fadeInUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        opacity: 0;
    }

    .delay-1 { animation-delay: 0.1s; }
    .delay-2 { animation-delay: 0.2s; }
    .delay-3 { animation-delay: 0.3s; }
    .delay-4 { animation-delay: 0.4s; }
    .delay-5 { animation-delay: 0.5s; }

    .stat-card {
        animation: fadeInUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        opacity: 0;
    }
</style>

<div class="welcome-banner">
    <h1>Selamat Datang, {{ session('nama') ?? 'Admin' }}!</h1>
    <p>Kelola perpustakaan dengan lebih mudah dan cepat menggunakan panel cerdas kami.</p>
</div>

<div class="dashboard-grid">
    <div class="stat-card delay-1">
        <div class="stat-icon icon-buku">📖</div>
        <div class="stat-info">
            <h3>{{ $jumlahBuku ?? 0 }}</h3>
            <p>Total Buku</p>
        </div>
    </div>

    <div class="stat-card delay-2">
        <div class="stat-icon icon-siswa">🎓</div>
        <div class="stat-info">
            <h3>{{ $jumlahSiswa ?? 0 }}</h3>
            <p>Total Siswa</p>
        </div>
    </div>

    <div class="stat-card delay-3">
        <div class="stat-icon icon-kategori">🏷️</div>
        <div class="stat-info">
            <h3>{{ $jumlahKategori ?? 0 }}</h3>
            <p>Total Kategori</p>
        </div>
    </div>

    <div class="stat-card delay-4">
        <div class="stat-icon icon-transaksi">🔁</div>
        <div class="stat-info">
            <h3>{{ $jumlahTransaksi ?? 0 }}</h3>
            <p>Total Transaksi</p>
        </div>
    </div>
</div>

<div style="margin-top: 40px; display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px;">
    <!-- Chart Buku per Kategori -->
    <div class="card-container animate-in delay-5" style="margin: 0; padding: 30px; background: rgba(255, 255, 255, 0.8); 
    backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.3); box-shadow: 0 10px 40px rgba(0,0,0,0.03); border-radius: 24px;">
        <h3 style="margin: 0 0 25px 0; font-size: 18px; color: #2d3436;">📚 Koleksi per Kategori</h3>
        <div style="height: 300px; position: relative;">
            <canvas id="bookChart"></canvas>
        </div>
    </div>

    <!-- Chart Peminjaman -->
    <div class="card-container animate-in delay-5" style="margin: 0; padding: 30px; background: rgba(255, 255, 255, 0.8); 
    backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.3); box-shadow: 0 10px 40px rgba(0,0,0,0.03); border-radius: 24px;">
        <h3 style="margin: 0 0 25px 0; font-size: 18px; color: #2d3436;">📈 Tren Peminjaman</h3>
        <div style="height: 300px; position: relative;">
            <canvas id="loanChart"></canvas>
        </div>
    </div>

    <!-- Chart Buku Tamu -->
    <div class="card-container animate-in delay-5" style="margin: 0; padding: 30px; background: rgba(255, 255, 255, 0.8); 
    backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.3); box-shadow: 0 10px 40px rgba(0,0,0,0.03); border-radius: 24px;">
        <h3 style="margin: 0 0 25px 0; font-size: 18px; color: #2d3436;">👥 Kunjungan Tamu</h3>
        <div style="height: 300px; position: relative;">
            <canvas id="guestChart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const monthNames = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];
    
    function formatMonth(dateStr) {
        const [year, month] = dateStr.split('-');
        return monthNames[parseInt(month) - 1] + ' ' + year;
    }

    // Data Processing
    const bookLabels = {!! json_encode($chartBuku->pluck('nama_kategori')) !!};
    const bookData = {!! json_encode($chartBuku->pluck('total')) !!};

    const loanLabels = {!! json_encode($chartPeminjaman->pluck('bulan')) !!}.map(formatMonth);
    const loanData = {!! json_encode($chartPeminjaman->pluck('total')) !!};

    const guestLabels = {!! json_encode($chartBukuTamu->pluck('bulan')) !!}.map(formatMonth);
    const guestData = {!! json_encode($chartBukuTamu->pluck('total')) !!};

    // Global Chart Config
    Chart.defaults.animation = {
        duration: 2000,
        easing: 'easeOutQuart',
        delay: (context) => context.dataIndex * 100
    };

    // Book Doughnut Chart
    new Chart(document.getElementById('bookChart'), {
        type: 'doughnut',
        data: {
            labels: bookLabels,
            datasets: [{
                data: bookData,
                backgroundColor: ['#6c5ce7', '#0984e3', '#00b894', '#fdcb6e', '#e17055', '#d63031'],
                borderWidth: 0,
                hoverOffset: 20
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } }
            },
            cutout: '70%'
        }
    });

    // Loan Line Chart
    const loanCtx = document.getElementById('loanChart').getContext('2d');
    const loanGradient = loanCtx.createLinearGradient(0, 0, 0, 300);
    loanGradient.addColorStop(0, 'rgba(108, 92, 231, 0.4)');
    loanGradient.addColorStop(1, 'rgba(108, 92, 231, 0)');

    new Chart(loanCtx, {
        type: 'line',
        data: {
            labels: loanLabels,
            datasets: [{
                label: 'Total Peminjaman',
                data: loanData,
                borderColor: '#6c5ce7',
                borderWidth: 4,
                backgroundColor: loanGradient,
                fill: true,
                tension: 0.4,
                pointRadius: 6,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#6c5ce7',
                pointBorderWidth: 3
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, grid: { color: '#f1f2f6', drawBorder: false }, ticks: { stepSize: 1 } }
            }
        }
    });

    // Guest Bar Chart
    const guestCtx = document.getElementById('guestChart').getContext('2d');
    const guestGradient = guestCtx.createLinearGradient(0, 0, 0, 300);
    guestGradient.addColorStop(0, '#0984e3');
    guestGradient.addColorStop(1, '#74b9ff');

    new Chart(guestCtx, {
        type: 'bar',
        data: {
            labels: guestLabels,
            datasets: [{
                label: 'Total Kunjungan',
                data: guestData,
                backgroundColor: guestGradient,
                borderRadius: 12,
                barThickness: 30
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, grid: { color: '#f1f2f6', drawBorder: false }, ticks: { stepSize: 1 } }
            },
            animation: { y: { duration: 2000, from: 500 } }
        }
    });
</script>

@endsection
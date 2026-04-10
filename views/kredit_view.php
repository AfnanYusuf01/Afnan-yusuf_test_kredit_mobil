<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes, viewport-fit=cover">
    <meta name="theme-color" content="#0A0C10">
    <meta name="description" content="IMS Finance - Premium Credit Management System. Hitung angsuran kredit, jatuh tempo, dan denda keterlambatan.">
    <title>IMS Finance | Premium Credit Management</title>
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- ========== WELCOME ANIMATION OVERLAY ========== -->
<div id="welcomeOverlay" class="welcome-overlay">
    <div class="welcome-content">
        <div class="welcome-icon">
            <i class="fas fa-chart-line"></i>
        </div>
        <h1 class="welcome-title">IMS Finance</h1>
        <p class="welcome-subtitle">Premium Credit Management System</p>
        <div class="loading-bar">
            <div class="loading-progress"></div>
        </div>
        <p class="welcome-loading-text">Loading workspace...</p>
    </div>
</div>

<!-- ========== MAIN CONTENT ========== -->
<main id="mainContent" class="main-content">
    <div class="container">
        
        <!-- ========== HEADER SECTION ========== -->
        <div class="header-section">
            <div class="header-left">
                <div class="logo">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="header-text">
                    <h1>IMS Finance</h1>
                    <p>Kelola kredit & pantau angsuran</p>
                </div>
                <span class="live-badge">Live</span>
            </div>
            <div class="header-right">
                <!-- Theme Toggle Button -->
                <div class="theme-toggle" id="themeToggle">
                    <i class="fas fa-moon" id="themeIcon"></i>
                    <span id="themeText">Gelap</span>
                </div>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span>PAK SUGUS</span>
                </div>
                <div class="date-info">
                    <i class="fas fa-calendar-alt"></i>
                    <span>14 Agustus 2024</span>
                </div>
            </div>
        </div>

        <!-- ========== PROGRESS CARD ========== -->
        <div class="progress-card" data-aos="fade-up" data-aos-duration="500">
            <div class="progress-card-inner">
                <div class="progress-info">
                    <p class="progress-label">Progress Kredit</p>
                    <p class="progress-value" id="progressPercent">20% <span class="progress-sub">Terbayar</span></p>
                </div>
                <div class="progress-bar-wrapper">
                    <div class="progress-bar">
                        <div class="progress-fill" id="progressFill" style="width: 20%"></div>
                    </div>
                    <div class="progress-stats">
                        <span>DP</span>
                        <span id="tenorText">Tenor 18 bulan</span>
                        <span>Lunas</span>
                    </div>
                </div>
                <div class="progress-sisa">
                    <p class="sisa-label">Sisa Pinjaman</p>
                    <p class="sisa-value" id="sisaPinjaman">Rp 0</p>
                </div>
            </div>
        </div>

        <!-- ========== DESKTOP TABS NAVIGATION ========== -->
        <div class="tabs-container desktop-tabs">
            <button class="tab-btn tab-active" data-tab="tab1">
                <i class="fas fa-calculator"></i> Kalkulator Kredit
            </button>
            <button class="tab-btn tab-inactive" data-tab="tab2">
                <i class="fas fa-clock"></i> Jatuh Tempo
            </button>
            <button class="tab-btn tab-inactive" data-tab="tab3">
                <i class="fas fa-gavel"></i> Denda
            </button>
        </div>

        <!-- ========== MOBILE BOTTOM NAVIGATION ========== -->
        <div class="bottom-nav">
            <div class="bottom-nav-item active" data-tab="tab1">
                <i class="fas fa-calculator"></i>
                <span>Kalkulator</span>
            </div>
            <div class="bottom-nav-item" data-tab="tab2">
                <i class="fas fa-clock"></i>
                <span>Jatuh Tempo</span>
            </div>
            <div class="bottom-nav-item" data-tab="tab3">
                <i class="fas fa-gavel"></i>
                <span>Denda</span>
            </div>
        </div>

        <!-- ==================== TAB 1: KALKULATOR KREDIT ==================== -->
        <div id="tab1" class="tab-content active-tab">
            <div class="two-columns">
                
                <!-- Form Section Kiri -->
                <div class="glass-card form-card" data-aos="fade-right" data-aos-duration="500">
                    <div class="card-header">
                        <div class="card-icon blue">
                            <i class="fas fa-sliders-h"></i>
                        </div>
                        <h2 class="card-title">Parameter Kredit</h2>
                    </div>
                    
                    <form id="kreditForm" class="kredit-form">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-money-bill-wave"></i> Harga Mobil
                            </label>
                            <div class="input-wrapper">
                                <span class="input-prefix">Rp</span>
                                <input type="number" id="harga" class="input-modern" value="240000000" placeholder="Masukkan harga mobil">
                            </div>
                            <small class="text-muted" style="font-size: 0.6rem; color: var(--text-muted);">Contoh: 240000000</small>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-percent"></i> DP (%)
                                </label>
                                <input type="number" step="any" id="dpPersen" class="input-modern" value="20" placeholder="Uang muka dalam persen">
                            </div>
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-calendar-alt"></i> Tenor (Bulan)
                                </label>
                                <input type="number" id="tenor" class="input-modern" value="18" placeholder="Lama kredit">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-chart-line"></i> Bunga Flat (%/Tahun)
                            </label>
                            <input type="number" step="any" id="bunga" class="input-modern" value="6" placeholder="Suku bunga flat">
                        </div>
                        
                        <button type="button" id="hitungBtn" class="btn-primary btn-full">
                            <i class="fas fa-calculator"></i> Hitung Angsuran
                        </button>
                    </form>
                </div>

                <!-- Result Section Kanan -->
                <div class="glass-card result-card" data-aos="fade-left" data-aos-duration="500">
                    <div class="card-header">
                        <div class="card-icon green">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                        <h2 class="card-title">Ringkasan Kredit</h2>
                    </div>
                    
                    <div class="result-stats">
                        <div class="stat-item">
                            <div class="stat-label">KONTRAK / CLIENT</div>
                            <div class="stat-value font-mono" id="kontrakInfo">AGR00001 / SUGUS</div>
                        </div>
                        
                        <div class="stat-item">
                            <div class="stat-label">DP (Down Payment)</div>
                            <div class="stat-value large" id="dpNominal">Rp 48.000.000</div>
                            <div class="stat-desc" id="dpPersenText">20% dari harga mobil</div>
                        </div>
                        
                        <div class="stat-item">
                            <div class="stat-label">Pokok Pinjaman</div>
                            <div class="stat-value large" id="pokokPinjaman">Rp 192.000.000</div>
                        </div>
                        
                        <div class="stat-item highlight">
                            <div class="stat-label">Angsuran per Bulan</div>
                            <div class="stat-value highlight-value" id="angsuranPerBulan">Rp 12.906.667</div>
                            <div class="stat-desc" id="tenorInfo">Tenor 18 bulan | Bunga 6% flat</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== TAB 2: JATUH TEMPO ==================== -->
        <div id="tab2" class="tab-content">
            <div class="glass-card full-width" data-aos="fade-up" data-aos-duration="500">
                <div class="card-header-between">
                    <div class="flex-center">
                        <div class="contract-badge">
                            <span class="font-mono">AGR00001</span>
                        </div>
                        <div class="client-name">
                            <i class="fas fa-user"></i> SUGUS
                        </div>
                    </div>
                    <div class="cutoff-date">
                        <i class="fas fa-calendar-day"></i> Cutoff: 14 Aug 2024
                    </div>
                </div>
                
                <div class="jatuh-tempo-header">
                    <h3>Total Angsuran Jatuh Tempo</h3>
                    <div class="total-amount" id="totalJatuhTempo">Rp 90.346.669</div>
                </div>
                
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>KONTRAK NO</th>
                                <th>CLIENT NAME</th>
                                <th class="text-right">TOTAL ANGSURAN</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="font-mono">AGR00001</td>
                                <td>SUGUS</td>
                                <td class="text-right text-emerald" id="totalJatuhTempoTable">Rp 90.346.669</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <div class="info-box" id="jatuhTempoInfo">
                    <i class="fas fa-info-circle"></i> Sebanyak <strong>7 kali angsuran</strong> telah jatuh tempo per 14 Agustus 2024.
                </div>
            </div>
        </div>

        <!-- ==================== TAB 3: DENDA ==================== -->
        <div id="tab3" class="tab-content">
            <div class="glass-card full-width" data-aos="fade-up" data-aos-duration="500">
                <div class="denda-header">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>Denda keterlambatan 0.1% per hari (0.1% × angsuran)</span>
                </div>
                <div id="dendaContainer">
                    <!-- Denda table akan diisi oleh JavaScript -->
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>KONTRAK NO</th>
                                    <th>CLIENT NAME</th>
                                    <th class="text-center">INSTALLMENT</th>
                                    <th class="text-center">HARI</th>
                                    <th class="text-right">DENDA</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="font-mono">AGR00001</td>
                                    <td>SUGUS</td>
                                    <td class="text-center font-mono">6</td>
                                    <td class="text-center"><span class="badge-danger">50 hari</span></td>
                                    <td class="text-right text-red">Rp 645.333</td>
                                </tr>
                                <tr>
                                    <td class="font-mono">AGR00001</td>
                                    <td>SUGUS</td>
                                    <td class="text-center font-mono">7</td>
                                    <td class="text-center"><span class="badge-danger">20 hari</span></td>
                                    <td class="text-right text-red">Rp 258.133</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="mobile-denda-cards">
                        <div class="denda-card">
                            <div class="denda-card-row">
                                <span class="label">INSTALLMENT NO</span>
                                <span class="value font-mono">6</span>
                            </div>
                            <div class="denda-card-row">
                                <span class="label">HARI KETERLAMBATAN</span>
                                <span class="value text-red">50 hari</span>
                            </div>
                            <div class="denda-card-row highlight">
                                <span class="label">TOTAL DENDA</span>
                                <span class="value text-red large">Rp 645.333</span>
                            </div>
                        </div>
                        <div class="denda-card">
                            <div class="denda-card-row">
                                <span class="label">INSTALLMENT NO</span>
                                <span class="value font-mono">7</span>
                            </div>
                            <div class="denda-card-row">
                                <span class="label">HARI KETERLAMBATAN</span>
                                <span class="value text-red">20 hari</span>
                            </div>
                            <div class="denda-card-row highlight">
                                <span class="label">TOTAL DENDA</span>
                                <span class="value text-red large">Rp 258.133</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- ========== FOOTER ========== -->
        <footer class="footer">
            <i class="fas fa-database"></i> Database Mode: Simulated
            <i class="fas fa-code-branch"></i> MVC + AJAX Architecture
            <i class="fas fa-palette"></i> Dual Theme (Dark/Light)
        </footer>
    </div>
</main>

<!-- ========== TOAST NOTIFICATION ========== -->
<div id="toast" class="toast">
    <i class="fas fa-check-circle"></i>
    <span id="toastMessage">Data berhasil dihitung</span>
</div>

<!-- ========== FLOATING ACTION BUTTON ========== -->
<div class="fab" id="fab">
    <i class="fas fa-arrow-up"></i>
</div>

<!-- ========== SCRIPTS ========== -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="assets/js/script.js"></script>
<script>
    // Initialize AOS animation library
    AOS.init({
        duration: 800,
        once: true,
        offset: 50
    });
</script>
</body>
</html>
/**
 * IMS FINANCE - MAIN APPLICATION SCRIPT
 * Premium Credit Management System
 * 
 * Fitur:
 * - Real-time calculation (AJAX, no refresh)
 * - LocalStorage untuk menyimpan data
 * - Dark/Light theme toggle
 * - Tab switching (desktop & mobile)
 * - Toast notification
 * - Floating action button (scroll to top)
 * - Responsive design handler
 */

// ========== WAITING FOR DOM READY ==========
document.addEventListener('DOMContentLoaded', function() {
    
    // ========== WELCOME ANIMATION ==========
    const welcomeOverlay = document.getElementById('welcomeOverlay');
    const mainContent = document.getElementById('mainContent');
    
    if (welcomeOverlay && mainContent) {
        setTimeout(function() {
            welcomeOverlay.classList.add('hide');
            mainContent.classList.add('visible');
            showToast('Selamat datang di IMS Finance!', 'success');
        }, 2000);
    }
    
    // ========== THEME TOGGLE SYSTEM ==========
    function initTheme() {
        const savedTheme = localStorage.getItem('theme') || 'dark';
        document.documentElement.setAttribute('data-theme', savedTheme);
        updateThemeIcon(savedTheme);
    }
    
    function toggleTheme() {
        const currentTheme = document.documentElement.getAttribute('data-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        updateThemeIcon(newTheme);
        showToast(`Mode ${newTheme === 'dark' ? 'Gelap' : 'Terang'} aktif`, 'info');
    }
    
    function updateThemeIcon(theme) {
        const themeIcon = document.getElementById('themeIcon');
        const themeText = document.getElementById('themeText');
        if (themeIcon && themeText) {
            if (theme === 'dark') {
                themeIcon.className = 'fas fa-moon';
                themeText.textContent = 'Gelap';
            } else {
                themeIcon.className = 'fas fa-sun';
                themeText.textContent = 'Terang';
            }
        }
    }
    
    // ========== LOAD SAVED VALUES FROM LOCALSTORAGE ==========
    function loadSavedValues() {
        const savedHarga = localStorage.getItem('harga');
        const savedDpPersen = localStorage.getItem('dpPersen');
        const savedTenor = localStorage.getItem('tenor');
        const savedBunga = localStorage.getItem('bunga');
        
        if (savedHarga) document.getElementById('harga').value = savedHarga;
        if (savedDpPersen) document.getElementById('dpPersen').value = savedDpPersen;
        if (savedTenor) document.getElementById('tenor').value = savedTenor;
        if (savedBunga) document.getElementById('bunga').value = savedBunga;
        
        // Hitung ulang dengan nilai yang tersimpan
        hitungAngsuran();
    }
    
    // ========== SAVE VALUES TO LOCALSTORAGE ==========
    function saveValues() {
        localStorage.setItem('harga', document.getElementById('harga').value);
        localStorage.setItem('dpPersen', document.getElementById('dpPersen').value);
        localStorage.setItem('tenor', document.getElementById('tenor').value);
        localStorage.setItem('bunga', document.getElementById('bunga').value);
    }
    
    // ========== FORMAT RUPIAH ==========
    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID').format(Math.round(angka));
    }
    
    // ========== TOAST NOTIFICATION ==========
    function showToast(message, type = 'success') {
        const toast = document.getElementById('toast');
        const toastMessage = document.getElementById('toastMessage');
        const toastIcon = toast ? toast.querySelector('i') : null;
        
        if (toast && toastMessage) {
            toastMessage.textContent = message;
            
            // Change icon based on type
            if (toastIcon) {
                if (type === 'success') {
                    toastIcon.className = 'fas fa-check-circle';
                    toast.style.borderLeftColor = 'var(--accent-green)';
                } else if (type === 'error') {
                    toastIcon.className = 'fas fa-exclamation-circle';
                    toast.style.borderLeftColor = 'var(--accent-red)';
                } else if (type === 'info') {
                    toastIcon.className = 'fas fa-info-circle';
                    toast.style.borderLeftColor = 'var(--accent-blue)';
                }
            }
            
            toast.classList.add('show');
            setTimeout(function() {
                toast.classList.remove('show');
            }, 2000);
        }
    }
    
    // ========== HITUNG ANGSURAN (CORE LOGIC) ==========
    function hitungAngsuran() {
        // Ambil nilai dari input
        const harga = parseFloat(document.getElementById('harga').value) || 0;
        const dpPersen = parseFloat(document.getElementById('dpPersen').value) || 0;
        const tenor = parseInt(document.getElementById('tenor').value) || 1;
        const bungaPerTahun = parseFloat(document.getElementById('bunga').value) || 0;
        
        // Validasi input
        if (harga <= 0) {
            showToast('Harga mobil harus lebih dari 0', 'error');
            return;
        }
        if (dpPersen < 0 || dpPersen > 100) {
            showToast('DP harus antara 0-100%', 'error');
            return;
        }
        if (tenor <= 0) {
            showToast('Tenor harus lebih dari 0 bulan', 'error');
            return;
        }
        
        // Perhitungan kredit
        const dp = harga * dpPersen / 100;
        const pokok = harga - dp;
        const bungaTotal = pokok * (bungaPerTahun / 100) * (tenor / 12);
        const totalPinjaman = pokok + bungaTotal;
        const angsuranPerBulan = Math.round(totalPinjaman / tenor);
        
        // Update UI Tab 1 - Ringkasan Kredit
        const dpNominalElem = document.getElementById('dpNominal');
        const dpPersenTextElem = document.getElementById('dpPersenText');
        const pokokPinjamanElem = document.getElementById('pokokPinjaman');
        const angsuranPerBulanElem = document.getElementById('angsuranPerBulan');
        const tenorInfoElem = document.getElementById('tenorInfo');
        const kontrakInfoElem = document.getElementById('kontrakInfo');
        
        if (dpNominalElem) dpNominalElem.innerHTML = `Rp ${formatRupiah(dp)}`;
        if (dpPersenTextElem) dpPersenTextElem.innerHTML = `${dpPersen}% dari harga mobil`;
        if (pokokPinjamanElem) pokokPinjamanElem.innerHTML = `Rp ${formatRupiah(pokok)}`;
        if (angsuranPerBulanElem) angsuranPerBulanElem.innerHTML = `Rp ${formatRupiah(angsuranPerBulan)}`;
        if (tenorInfoElem) tenorInfoElem.innerHTML = `Tenor ${tenor} bulan | Bunga ${bungaPerTahun}% flat`;
        if (kontrakInfoElem) kontrakInfoElem.innerHTML = `AGR00001 / SUGUS`;
        
        // Update Progress Card
        const progressPercentElem = document.getElementById('progressPercent');
        const progressFillElem = document.getElementById('progressFill');
        const tenorTextElem = document.getElementById('tenorText');
        const sisaPinjamanElem = document.getElementById('sisaPinjaman');
        
        const progressPercent = (dp / harga) * 100;
        if (progressPercentElem) progressPercentElem.innerHTML = `${Math.round(progressPercent)}% <span class="progress-sub">Terbayar</span>`;
        if (progressFillElem) progressFillElem.style.width = `${progressPercent}%`;
        if (tenorTextElem) tenorTextElem.innerHTML = `Tenor ${tenor} bulan`;
        
        const sisaPinjaman = pokok - (angsuranPerBulan * 5);
        if (sisaPinjamanElem) sisaPinjamanElem.innerHTML = `Rp ${formatRupiah(sisaPinjaman > 0 ? sisaPinjaman : 0)}`;
        
        // Hitung Jatuh Tempo (angsuran yang sudah jatuh tempo per 14 Agustus 2024)
        const cutoffDate = new Date('2024-08-14');
        let totalJatuhTempo = 0;
        let jumlahJatuhTempo = 0;
        
        for (let i = 1; i <= tenor; i++) {
            const jatuhTempo = new Date(2024, 0, 25);
            jatuhTempo.setMonth(jatuhTempo.getMonth() + (i - 1));
            
            if (jatuhTempo <= cutoffDate) {
                totalJatuhTempo += angsuranPerBulan;
                jumlahJatuhTempo++;
            }
        }
        
        // Update Tab 2 - Jatuh Tempo
        const totalJatuhTempoElem = document.getElementById('totalJatuhTempo');
        const totalJatuhTempoTableElem = document.getElementById('totalJatuhTempoTable');
        const jatuhTempoInfoElem = document.getElementById('jatuhTempoInfo');
        
        if (totalJatuhTempoElem) totalJatuhTempoElem.innerHTML = `Rp ${formatRupiah(totalJatuhTempo)}`;
        if (totalJatuhTempoTableElem) totalJatuhTempoTableElem.innerHTML = `Rp ${formatRupiah(totalJatuhTempo)}`;
        if (jatuhTempoInfoElem) {
            jatuhTempoInfoElem.innerHTML = `<i class="fas fa-info-circle"></i> Sebanyak <strong>${jumlahJatuhTempo} kali angsuran</strong> telah jatuh tempo per 14 Agustus 2024.`;
        }
        
        // Hitung Denda (angsuran ke-6 dan ke-7)
        hitungDenda(angsuranPerBulan);
        
        // Simpan ke localStorage
        saveValues();
        
        // Tampilkan toast (opsional, bisa diaktifkan jika perlu)
        // showToast('Perhitungan berhasil diperbarui!', 'success');
    }
    
    // ========== HITUNG DENDA ==========
    function hitungDenda(angsuranPerBulan) {
        const cutoffDate = new Date('2024-08-14');
        const dendaPerHari = 0.001 * angsuranPerBulan;
        
        // Data angsuran yang belum dibayar (angsuran ke-6 dan ke-7)
        const angsuranBelum = [
            { no: 6, jatuhTempo: new Date(2024, 5, 25) }, // 25 Juni 2024
            { no: 7, jatuhTempo: new Date(2024, 6, 25) }  // 25 Juli 2024
        ];
        
        let dendaList = [];
        
        for (let a of angsuranBelum) {
            if (a.jatuhTempo < cutoffDate) {
                const hariTerlambat = Math.floor((cutoffDate - a.jatuhTempo) / (1000 * 60 * 60 * 24));
                const denda = hariTerlambat * dendaPerHari;
                dendaList.push({
                    installment: a.no,
                    hari: hariTerlambat,
                    denda: denda
                });
            }
        }
        
        // Render tabel denda
        const container = document.getElementById('dendaContainer');
        if (!container) return;
        
        if (dendaList.length > 0) {
            let html = `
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
            `;
            
            for (let d of dendaList) {
                html += `
                    <tr>
                        <td class="font-mono">AGR00001</td>
                        <td>SUGUS</td>
                        <td class="text-center font-mono">${d.installment}</td>
                        <td class="text-center"><span class="badge-danger">${d.hari} hari</span></td>
                        <td class="text-right text-red">Rp ${formatRupiah(d.denda)}</td>
                    </tr>
                `;
            }
            
            html += `
                        </tbody>
                    </table>
                </div>
                <div class="mobile-denda-cards">
            `;
            
            for (let d of dendaList) {
                html += `
                    <div class="denda-card">
                        <div class="denda-card-row">
                            <span class="label">INSTALLMENT NO</span>
                            <span class="value font-mono">${d.installment}</span>
                        </div>
                        <div class="denda-card-row">
                            <span class="label">HARI KETERLAMBATAN</span>
                            <span class="value text-red">${d.hari} hari</span>
                        </div>
                        <div class="denda-card-row highlight">
                            <span class="label">TOTAL DENDA</span>
                            <span class="value text-red large">Rp ${formatRupiah(d.denda)}</span>
                        </div>
                    </div>
                `;
            }
            
            html += `</div>`;
            container.innerHTML = html;
        } else {
            container.innerHTML = `<div class="empty-state"><i class="fas fa-check-circle"></i><p>Tidak ada denda keterlambatan</p></div>`;
        }
    }
    
    // ========== TAB SWITCHING ==========
    function switchTab(tabId) {
        // Hide all tab contents
        document.querySelectorAll('.tab-content').forEach(function(content) {
            content.classList.remove('active-tab');
        });
        
        // Show selected tab content
        const selectedTab = document.getElementById(tabId);
        if (selectedTab) {
            selectedTab.classList.add('active-tab');
        }
        
        // Update desktop tab buttons
        document.querySelectorAll('.desktop-tabs .tab-btn').forEach(function(btn) {
            btn.classList.remove('tab-active');
            btn.classList.add('tab-inactive');
            if (btn.getAttribute('data-tab') === tabId) {
                btn.classList.remove('tab-inactive');
                btn.classList.add('tab-active');
            }
        });
        
        // Update bottom nav items (mobile)
        document.querySelectorAll('.bottom-nav-item').forEach(function(item) {
            item.classList.remove('active');
            if (item.getAttribute('data-tab') === tabId) {
                item.classList.add('active');
            }
        });
        
        // Save to localStorage
        localStorage.setItem('activeTab', tabId);
    }
    
    // ========== RESPONSIVE HANDLER ==========
    function handleResponsive() {
        const isMobile = window.innerWidth < 768;
        document.body.classList.toggle('mobile-device', isMobile);
    }
    
    // ========== FLOATING ACTION BUTTON ==========
    function initFab() {
        const fab = document.getElementById('fab');
        if (fab) {
            fab.addEventListener('click', function() {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
            
            window.addEventListener('scroll', function() {
                if (window.scrollY > 300) {
                    fab.style.display = 'flex';
                } else {
                    fab.style.display = 'none';
                }
            });
            
            fab.style.display = 'none';
        }
    }
    
    // ========== EVENT LISTENERS ==========
    function initEventListeners() {
        // Tab switching
        document.querySelectorAll('.tab-btn, .bottom-nav-item').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const tabId = this.getAttribute('data-tab');
                if (tabId) {
                    switchTab(tabId);
                }
            });
        });
        
        // Real-time calculation on input change
        const inputIds = ['harga', 'dpPersen', 'tenor', 'bunga'];
        inputIds.forEach(function(id) {
            const input = document.getElementById(id);
            if (input) {
                input.addEventListener('input', function() {
                    hitungAngsuran();
                });
            }
        });
        
        // Hitung button (for manual trigger)
        const hitungBtn = document.getElementById('hitungBtn');
        if (hitungBtn) {
            hitungBtn.addEventListener('click', function() {
                hitungAngsuran();
                showToast('Perhitungan berhasil!', 'success');
            });
        }
        
        // Theme toggle button
        const themeToggleBtn = document.getElementById('themeToggle');
        if (themeToggleBtn) {
            themeToggleBtn.addEventListener('click', toggleTheme);
        }
    }
    
    // ========== RESTORE SAVED TAB ==========
    function restoreSavedTab() {
        const savedTab = localStorage.getItem('activeTab');
        if (savedTab && document.getElementById(savedTab)) {
            switchTab(savedTab);
        } else {
            switchTab('tab1');
        }
    }
    
    // ========== PREVENT DOUBLE SUBMIT (for any form) ==========
    function preventDoubleSubmit() {
        let isSubmitting = false;
        const allForms = document.querySelectorAll('form');
        allForms.forEach(function(form) {
            form.addEventListener('submit', function(e) {
                if (isSubmitting) {
                    e.preventDefault();
                    return false;
                }
                isSubmitting = true;
                setTimeout(function() {
                    isSubmitting = false;
                }, 3000);
            });
        });
    }
    
    // ========== CONSOLE WELCOME MESSAGE ==========
    function consoleWelcome() {
        console.log('%c✨ IMS Finance - Premium Credit Management System ✨', 'color: #3B82F6; font-size: 14px; font-weight: bold;');
        console.log('%cAplikasi siap digunakan | Pak Sugus | 14 Agustus 2024', 'color: #10B981; font-size: 12px;');
        console.log('%cFitur: Real-time Calculation | Dark/Light Theme | No Refresh | Responsive', 'color: #9CA3AF; font-size: 11px;');
    }
    
    // ========== INITIALIZE ALL ==========
    function init() {
        initTheme();
        loadSavedValues();
        initEventListeners();
        restoreSavedTab();
        initFab();
        handleResponsive();
        preventDoubleSubmit();
        consoleWelcome();
        
        // Add resize listener
        window.addEventListener('resize', handleResponsive);
    }
    
    // Run initialization
    init();
});
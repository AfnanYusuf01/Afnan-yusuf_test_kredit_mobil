<?php
/**
 * Kredit Model - Menangani perhitungan kredit
 * Seperti model di database yang mengambil data dari tabel
 */

class KreditModel {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Menghitung angsuran per bulan berdasarkan data kontrak
     * Rumus: (Pokok + (Pokok * Bunga% * TenorTahun)) / TenorBulan
     */
    public function hitungAngsuranPerBulan($harga, $dp_persen, $tenor_bulan, $bunga_per_tahun) {
        $dp = $harga * $dp_persen / 100;
        $pokok = $harga - $dp;
        $bunga_total = $pokok * ($bunga_per_tahun / 100) * ($tenor_bulan / 12);
        $total_pinjaman = $pokok + $bunga_total;
        return round($total_pinjaman / $tenor_bulan);
    }
    
    /**
     * Mendapatkan data kontrak lengkap dengan perhitungan
     */
    public function getDataKredit() {
        $kontrak = $this->db->getKontrak();
        
        // Hitung ulang angsuran berdasarkan data kontrak
        $angsuran = $this->hitungAngsuranPerBulan(
            $kontrak['harga_mobil'],
            $kontrak['dp_persen'],
            $kontrak['tenor_bulan'],
            $kontrak['bunga_per_tahun']
        );
        
        // Update nominal angsuran di database simulasi
        for ($i = 1; $i <= $kontrak['tenor_bulan']; $i++) {
            $this->db->updateAngsuranNominal($i, $angsuran);
        }
        
        $dp = $kontrak['harga_mobil'] * $kontrak['dp_persen'] / 100;
        $pokok = $kontrak['harga_mobil'] - $dp;
        
        return [
            'kontrak_no' => $kontrak['kontrak_no'],
            'client_name' => $kontrak['client_name'],
            'harga_mobil' => $kontrak['harga_mobil'],
            'dp_persen' => $kontrak['dp_persen'],
            'dp_nominal' => $dp,
            'pokok_pinjaman' => $pokok,
            'tenor_bulan' => $kontrak['tenor_bulan'],
            'bunga_per_tahun' => $kontrak['bunga_per_tahun'],
            'angsuran_per_bulan' => $angsuran
        ];
    }
    
    /**
     * Update data kontrak (seperti UPDATE di database)
     */
    public function updateDataKredit($harga, $dp_persen, $tenor_bulan, $bunga_per_tahun) {
        $this->db->updateKontrak([
            'harga_mobil' => $harga,
            'dp_persen' => $dp_persen,
            'tenor_bulan' => $tenor_bulan,
            'bunga_per_tahun' => $bunga_per_tahun
        ]);
        
        return $this->getDataKredit();
    }
}
?>
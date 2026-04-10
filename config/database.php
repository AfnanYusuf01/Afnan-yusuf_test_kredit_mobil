<?php
/**
 * Database Configuration (Simulasi)
 * Seolah-olah terhubung ke database MySQL
 */

class Database {
    private static $instance = null;
    private $kontrak;
    private $pembayaran;
    private $angsuran;
    
    private function __construct() {
        // Simulasi data kontrak
        $this->kontrak = [
            'kontrak_no' => 'AGR00001',
            'client_name' => 'SUGUS',
            'harga_mobil' => 240000000,
            'dp_persen' => 20,
            'tenor_bulan' => 18,
            'bunga_per_tahun' => 6,
            'tanggal_mulai' => '2024-01-25'
        ];
        
        // Simulasi data pembayaran
        $this->pembayaran = [
            1 => ['angsuran_ke' => 1, 'status' => 'lunas', 'tgl_bayar' => '2024-01-25'],
            2 => ['angsuran_ke' => 2, 'status' => 'lunas', 'tgl_bayar' => '2024-02-25'],
            3 => ['angsuran_ke' => 3, 'status' => 'lunas', 'tgl_bayar' => '2024-03-25'],
            4 => ['angsuran_ke' => 4, 'status' => 'lunas', 'tgl_bayar' => '2024-04-25'],
            5 => ['angsuran_ke' => 5, 'status' => 'lunas', 'tgl_bayar' => '2024-05-25'],
            6 => ['angsuran_ke' => 6, 'status' => 'belum', 'tgl_bayar' => null],
            7 => ['angsuran_ke' => 7, 'status' => 'belum', 'tgl_bayar' => null],
            8 => ['angsuran_ke' => 8, 'status' => 'belum', 'tgl_bayar' => null],
            9 => ['angsuran_ke' => 9, 'status' => 'belum', 'tgl_bayar' => null],
            10 => ['angsuran_ke' => 10, 'status' => 'belum', 'tgl_bayar' => null],
            11 => ['angsuran_ke' => 11, 'status' => 'belum', 'tgl_bayar' => null],
            12 => ['angsuran_ke' => 12, 'status' => 'belum', 'tgl_bayar' => null],
        ];
        
        // Generate data angsuran berdasarkan tenor
        $this->angsuran = [];
        for ($i = 1; $i <= $this->kontrak['tenor_bulan']; $i++) {
            $tgl_jatuh = date('Y-m-d', strtotime($this->kontrak['tanggal_mulai'] . " + " . ($i - 1) . " months"));
            $this->angsuran[$i] = [
                'angsuran_ke' => $i,
                'jatuh_tempo' => $tgl_jatuh,
                'angsuran_nominal' => 0
            ];
        }
    }
    
    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }
    
    // Get data kontrak
    public function getKontrak() {
        return $this->kontrak;
    }
    
    // Update data kontrak
    public function updateKontrak($data) {
        foreach ($data as $key => $value) {
            if (isset($this->kontrak[$key])) {
                $this->kontrak[$key] = $value;
            }
        }
        
        // Jika tenor berubah, regenerate data angsuran
        if (isset($data['tenor_bulan'])) {
            $this->regenerateAngsuran();
        }
        
        return true;
    }
    
    // Regenerate data angsuran jika tenor berubah
    private function regenerateAngsuran() {
        $this->angsuran = [];
        for ($i = 1; $i <= $this->kontrak['tenor_bulan']; $i++) {
            $tgl_jatuh = date('Y-m-d', strtotime($this->kontrak['tanggal_mulai'] . " + " . ($i - 1) . " months"));
            $this->angsuran[$i] = [
                'angsuran_ke' => $i,
                'jatuh_tempo' => $tgl_jatuh,
                'angsuran_nominal' => 0
            ];
        }
        
        // Update pembayaran untuk angsuran baru
        for ($i = 1; $i <= $this->kontrak['tenor_bulan']; $i++) {
            if (!isset($this->pembayaran[$i])) {
                $this->pembayaran[$i] = [
                    'angsuran_ke' => $i,
                    'status' => 'belum',
                    'tgl_bayar' => null
                ];
            }
        }
    }
    
    // Get pembayaran berdasarkan angsuran ke
    public function getPembayaranByAngsuran($angsuran_ke) {
        if (isset($this->pembayaran[$angsuran_ke])) {
            return $this->pembayaran[$angsuran_ke];
        }
        return null;
    }
    
    // Get semua pembayaran
    public function getAllPembayaran() {
        return $this->pembayaran;
    }
    
    // Update nominal angsuran
    public function updateAngsuranNominal($angsuran_ke, $nominal) {
        if (isset($this->angsuran[$angsuran_ke])) {
            $this->angsuran[$angsuran_ke]['angsuran_nominal'] = $nominal;
        }
        return true;
    }
    
    // Get semua data angsuran
    public function getAngsuran() {
        return $this->angsuran;
    }
    
    // Get angsuran yang belum lunas sebelum tanggal tertentu
    public function getAngsuranBelumLunasSebelumTanggal($tanggal_cutoff) {
        $result = [];
        foreach ($this->angsuran as $key => $a) {
            $pembayaran = $this->getPembayaranByAngsuran($a['angsuran_ke']);
            $status = $pembayaran ? $pembayaran['status'] : 'belum';
            if ($status == 'belum' && $a['jatuh_tempo'] < $tanggal_cutoff) {
                $result[] = $a;
            }
        }
        return $result;
    }
    
    // Get angsuran yang jatuh tempo sebelum tanggal tertentu
    public function getAngsuranJatuhTempoSebelumTanggal($tanggal_cutoff) {
        $result = [];
        foreach ($this->angsuran as $a) {
            if ($a['jatuh_tempo'] <= $tanggal_cutoff) {
                $result[] = $a;
            }
        }
        return $result;
    }
}
?>
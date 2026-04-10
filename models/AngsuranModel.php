<?php
/**
 * Angsuran Model - Menangani data angsuran
 */

class AngsuranModel {
    private $db;
    private $tanggal_cutoff = '2024-08-14';
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Mendapatkan semua data angsuran dengan status pembayaran
     */
    public function getAllAngsuran() {
        $angsuran = $this->db->getAngsuran();
        $result = [];
        
        foreach ($angsuran as $a) {
            $pembayaran = $this->db->getPembayaranByAngsuran($a['angsuran_ke']);
            $status = $pembayaran ? $pembayaran['status'] : 'belum';
            $result[] = [
                'angsuran_ke' => $a['angsuran_ke'],
                'jatuh_tempo' => $a['jatuh_tempo'],
                'angsuran_nominal' => $a['angsuran_nominal'],
                'status_bayar' => $status
            ];
        }
        
        return $result;
    }
    
    /**
     * Mendapatkan total angsuran yang sudah jatuh tempo
     */
    public function getTotalJatuhTempo() {
        $angsuran = $this->db->getAngsuranJatuhTempoSebelumTanggal($this->tanggal_cutoff);
        $total = 0;
        foreach ($angsuran as $a) {
            $total += $a['angsuran_nominal'];
        }
        return $total;
    }
    
    /**
     * Mendapatkan jumlah angsuran yang sudah jatuh tempo
     */
    public function getJumlahJatuhTempo() {
        $angsuran = $this->db->getAngsuranJatuhTempoSebelumTanggal($this->tanggal_cutoff);
        return count($angsuran);
    }
    
    /**
     * Mendapatkan data untuk ditampilkan di tabel jatuh tempo
     */
    public function getDataJatuhTempo() {
        return [
            'total_nominal' => $this->getTotalJatuhTempo(),
            'jumlah_angsuran' => $this->getJumlahJatuhTempo(),
            'tanggal_cutoff' => $this->tanggal_cutoff
        ];
    }
}
?>
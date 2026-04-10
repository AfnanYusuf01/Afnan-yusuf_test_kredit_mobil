<?php
/**
 * Denda Model - Menangani perhitungan denda keterlambatan
 */

class DendaModel {
    private $db;
    private $tanggal_cutoff = '2024-08-14';
    private $denda_per_hari_persen = 0.001; // 0.1%
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Menghitung hari keterlambatan
     */
    private function hitungHariTerlambat($tgl_jatuh_tempo) {
        $jatuh = new DateTime($tgl_jatuh_tempo);
        $cutoff = new DateTime($this->tanggal_cutoff);
        if ($cutoff <= $jatuh) return 0;
        return $cutoff->diff($jatuh)->days;
    }
    
    /**
     * Menghitung denda untuk satu angsuran
     */
    private function hitungDendaPerAngsuran($angsuran_nominal, $hari_terlambat) {
        return $hari_terlambat * ($this->denda_per_hari_persen * $angsuran_nominal);
    }
    
    /**
     * Mendapatkan semua denda keterlambatan
     */
    public function getDendaKeterlambatan() {
        $angsuran_belum = $this->db->getAngsuranBelumLunasSebelumTanggal($this->tanggal_cutoff);
        $result = [];
        
        foreach ($angsuran_belum as $a) {
            $hari_terlambat = $this->hitungHariTerlambat($a['jatuh_tempo']);
            if ($hari_terlambat > 0) {
                $denda = $this->hitungDendaPerAngsuran($a['angsuran_nominal'], $hari_terlambat);
                $result[] = [
                    'angsuran_ke' => $a['angsuran_ke'],
                    'jatuh_tempo' => $a['jatuh_tempo'],
                    'hari_terlambat' => $hari_terlambat,
                    'denda' => $denda
                ];
            }
        }
        
        return $result;
    }
    
    /**
     * Mendapatkan data untuk ditampilkan di view
     */
    public function getDataDenda() {
        return [
            'denda_list' => $this->getDendaKeterlambatan(),
            'tanggal_cutoff' => $this->tanggal_cutoff,
            'denda_per_hari_persen' => ($this->denda_per_hari_persen * 100) . '%'
        ];
    }
}
?>
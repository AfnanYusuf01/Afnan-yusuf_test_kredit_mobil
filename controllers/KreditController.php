<?php
/**
 * Kredit Controller - Menangani logika antara Model dan View
 * Seperti Controller di arsitektur MVC
 */

class KreditController {
    private $kreditModel;
    private $angsuranModel;
    private $dendaModel;
    
    public function __construct() {
        $this->kreditModel = new KreditModel();
        $this->angsuranModel = new AngsuranModel();
        $this->dendaModel = new DendaModel();
    }
    
    /**
     * Tampilan awal (method GET)
     */
    public function index() {
        $dataKredit = $this->kreditModel->getDataKredit();
        $dataJatuhTempo = $this->angsuranModel->getDataJatuhTempo();
        $dataDenda = $this->dendaModel->getDataDenda();
        
        // Kirim data ke view
        $this->loadView($dataKredit, $dataJatuhTempo, $dataDenda);
    }
    
    /**
     * Proses hitung ulang (method POST)
     */
    public function hitungUlang($postData) {
        // Update data kredit di "database"
        $dataKredit = $this->kreditModel->updateDataKredit(
            (int)$postData['harga'],
            (float)$postData['dp_persen'],
            (int)$postData['tenor'],
            (float)$postData['bunga']
        );
        
        // Ambil data terbaru setelah update
        $dataJatuhTempo = $this->angsuranModel->getDataJatuhTempo();
        $dataDenda = $this->dendaModel->getDataDenda();
        
        // Tampilkan view dengan data baru
        $this->loadView($dataKredit, $dataJatuhTempo, $dataDenda);
    }
    
    /**
     * Load view dan kirim data
     */
    private function loadView($dataKredit, $dataJatuhTempo, $dataDenda) {
        require_once 'views/kredit_view.php';
    }
}
?>
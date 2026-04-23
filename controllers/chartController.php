<?php
// controllers/chartController.php

include_once __DIR__ . '/../config/database.php';

class ChartController {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    // Fetch barang masuk data grouped by month or relevant period
    public function getBarangMasukData() {
        $query = "SELECT MONTH(tanggal_masuk) as month, COUNT(*) as total 
                  FROM barang_masuk 
                  GROUP BY MONTH(tanggal_masuk)
                  ORDER BY MONTH(tanggal_masuk)";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    // Fetch barang keluar data grouped by month or relevant period
    public function getBarangKeluarData() {
        $query = "SELECT MONTH(tanggal_keluar) as month, COUNT(*) as total 
                  FROM barang_keluar 
                  GROUP BY MONTH(tanggal_keluar)
                  ORDER BY MONTH(tanggal_keluar)";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }
    // Fetch tugas karyawan analysis data grouped by status for stacked bar chart
    public function getTugasKaryawanAnalysisData() {
        $sql = "SELECT status, COUNT(*) as total FROM tugas_karyawan GROUP BY status";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    // Fetch barang report data: item names and their total quantities
    public function getLaporanBarangData() {
        $sql = "SELECT nama_barang, SUM(jumlah_stok) as total FROM barang GROUP BY nama_barang ORDER BY total DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }
    // Fetch ongoing tasks count grouped by assignment date for task trend chart
    public function getOngoingTasksTrendData() {
        $sql = "SELECT DATE(tanggal_penugasan) as date, COUNT(*) as total 
                FROM tugas_karyawan 
                WHERE status = 'on progres' 
                GROUP BY DATE(tanggal_penugasan)
                ORDER BY DATE(tanggal_penugasan)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }
}
?>

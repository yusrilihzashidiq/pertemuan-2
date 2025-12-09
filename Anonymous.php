<?php
// File: Anonymous.php (Bagian Awal)

// Membuat instance dari anonymous class
$logger = new class {
    public function log(string $message) {
        echo "[LOG] $message" . PHP_EOL;
    }
};

// Menggunakan object
$logger->log("Sistem berjalan");

// Membuat instance dari anonymous class dengan konstruktor
$customLogger = new class ("INFO") {
    // Menggunakan Property Promotion (public string $level)
    public function __construct(public string $level) {} 

    public function log(string $msg) { 
        echo "[$this->level] $msg" . PHP_EOL; 
    } 
};

$customLogger->log("Pengguna berhasil login");
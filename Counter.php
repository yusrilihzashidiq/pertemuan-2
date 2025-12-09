<?php
class Counter {
    public static int $count = 0;
    public const LABEL = "Jumlah objek";

    public function __construct() {
        // Menaikkan static property setiap objek dibuat
        self::$count++; 
    }

    public static function reset() {
        // Method static untuk mereset static property
        self::$count = 0;
        echo "Counter telah di-reset!" . PHP_EOL;
    }
}

// Langkah 2: Buat object untuk menaikkan counter
new Counter();
new Counter();
new Counter();

// Langkah 3: Cetak hasil sebelum reset
echo Counter::LABEL . ": " . Counter::$count . PHP_EOL;

// Langkah 4: Panggil method static reset
Counter::reset(); 

// Cetak hasil setelah reset
echo "Setelah di-reset: " . Counter::LABEL . ": " . Counter::$count . PHP_EOL;
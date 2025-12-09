<?php
// Lanjutan dari class Builder
class Builder {
    private string $text = "";
    // ... (method add dan get sebelumnya) ...

    public function upper(): self {
        // Logika pengubah data
        $this->text = strtoupper($this->text);
        // Kunci dari chaining: mengembalikan instance objek saat ini
        return $this;
    }

<?php
class Builder {
    private string $text = "";

    public function add(string $s): self {
        $this->text .= $s;
        return $this; 
    }

    public function get(): string {
        return $this->text;
    }
    
    // Method baru untuk eksperimen chaining
    public function upper(): self {
        $this->text = strtoupper($this->text);
        return $this;
    }
}

// Uji coba chaining dasar (Langkah 1)
$b = (new Builder())->add("Halo ")->add("Dunia");
echo $b->get() . PHP_EOL;

// Uji coba rantai yang lebih panjang (Langkah 3)
echo (new Builder())->add("halo ")->add("dunia")->upper()->get() . PHP_EOL;
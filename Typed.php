<?php
class Product {
    public string $name;
    public readonly int $id;

    public function __construct(string $name, int $id) {
        $this->name = $name;
        $this->id = $id;
    }
}

// Instansiasi objek
$p = new Product(); 

// Menampilkan output
echo $p->name;
echo $p->id;
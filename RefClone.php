<?php

class User {
    public string $name;
    public int $age;
}

// ===== Object A =====
$a = new User();
$a->name = "Budi";
$a->age  = 20;

// ===== Referensi B =====
$b = $a;
$b->name = "Sinta";
$b->age  = 25;

echo "A (setelah B mengubah): {$a->name}, {$a->age}" . PHP_EOL;
// Output: Sinta, 25

// ===== Clone C =====
$c = clone $a; // C adalah object baru, kembarannya A
$c->name = "Tono";
$c->age  = 30;

echo "A (setelah C mengubah): {$a->name}, {$a->age}" . PHP_EOL;
echo "C (object baru hasil clone): {$c->name}, {$c->age}" . PHP_EOL;


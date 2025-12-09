<?php
class Account {
    public string $owner;
    protected float $balance;
    private string $pin;

    public function __construct(string $owner, float $balance, string $pin) {
        $this->owner = $owner;
        $this->balance = $balance;
        $this->pin = $pin;
    }

    public function getBalance(string $pin): float {
        // Method internal BOLEH mengakses property private ($this->pin) dan protected ($this->balance)
        if ($pin === $this->pin) return $this->balance;
        throw new Exception("PIN salah");
    }
}

$acc = new Account("Rani", 5000, "1234"); 

echo "1. Akses Public (\$owner): " . $acc->owner . PHP_EOL; // ✅ BERHASIL
echo "2. Akses Public Method (getBalance): " . $acc->getBalance("1234") . PHP_EOL; // ✅ BERHASIL


class PremiumAccount extends Account {
    public function debugBalance() {
        
        return "3. Balance (via Subclass): Rp. " . $this->balance . PHP_EOL; 
    }
}

$premiumAcc = new PremiumAccount("Budi", 10000.50, "5678");
echo $premiumAcc->debugBalance(); // ✅ BERHASIL
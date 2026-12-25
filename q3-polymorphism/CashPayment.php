<?php
declare(strict_types=1);

// Name: Zephaniah Kwaku Akuffo
// Student ID: 22460437
// Question 3: Polymorphism (Checkout Payment Methods)

require_once __DIR__ . '/PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0;
    }
}

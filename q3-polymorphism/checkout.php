<?php
declare(strict_types=1);

// Name: Zephaniah Kwaku Akuffo
// Student ID: 22460437
// Question 3: Polymorphism (Checkout Payment Methods)

require_once __DIR__ . '/PaymentMethod.php';

// Works with any PaymentMethod and never asks which class it has been given.
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);

    return sprintf(
        'GHS %.2f by %s, fee GHS %.2f, total GHS %.2f',
        $amount,
        $method->getName(),
        $fee,
        $amount + $fee
    );
}

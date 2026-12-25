<?php
declare(strict_types=1);

// Name: Zephaniah Kwaku Akuffo
// Student ID: 22460437
// Question 3: Polymorphism (Checkout Payment Methods)

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}

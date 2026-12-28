<?php
declare(strict_types=1);

// Name: Ernestina Sarpong
// Student ID: 22451011
// Question: 3

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}

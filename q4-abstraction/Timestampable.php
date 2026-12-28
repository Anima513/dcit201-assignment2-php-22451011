<?php
declare(strict_types=1);

// Name: Ernestina Sarpong
// Student ID: 22451011
// Question: 4

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}

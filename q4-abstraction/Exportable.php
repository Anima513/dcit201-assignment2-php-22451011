<?php
declare(strict_types=1);

// Name: Ernestina Sarpong
// Student ID: 22451011
// Question: 4

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}

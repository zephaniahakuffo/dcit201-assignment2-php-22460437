<?php
declare(strict_types=1);

// Name: Zephaniah Kwaku Akuffo
// Student ID: 22460437
// Question 4: Abstraction (Report Exporters)

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}

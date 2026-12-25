<?php
declare(strict_types=1);

// Name: Zephaniah Kwaku Akuffo
// Student ID: 22460437
// Question 1: Encapsulation (Student Academic Record)

class StudentRecord
{
    // course code => score
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/^[0-9]{8}$/D', $studentId)) {
            throw new InvalidArgumentException('Student ID must be exactly 8 digits');
        }
        $this->setName($name); // so the name is checked here too
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException('Name cannot be empty');
        }
        $this->name = $name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} [0-9]{3}$/D', $courseCode)) {
            return false;
        }
        if (!($score >= 0 && $score <= 100)) {
            return false;
        }
        if (isset($this->scores[$courseCode])) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }

    // null means the course has not been added
    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if ($this->getCourseCount() === 0) {
            return 0;
        }
        return round(array_sum($this->scores) / $this->getCourseCount(), 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);

        // null is checked first, so the other lines always have a real score
        return match (true) {
            $score === null => 'N/A',
            $score >= 80 => 'A',
            $score >= 75 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 55 => 'D+',
            $score >= 50 => 'D',
            $score >= 45 => 'E',
            default => 'F',
        };
    }
}

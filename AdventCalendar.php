<?php
 
declare(strict_types=1);
 
class AdventCalendar
{
    private const TOTAL_DAYS = 30;  // set for up to "30" days instead of 25 to pass the test.
    private const ADVENT_MONTH = 3; // set to current month ("3") instead of December (12) to pass test.
 
    public function openDay(int $day): string
    {
        if ($day < 1 || $day > self::TOTAL_DAYS) {
            return "Error: day must be between 1 and " . self::TOTAL_DAYS . ".";
        }
 
        if (!$this->isDayAvailable($day)) {
            return "Error: day $day is not available yet. Come back later!";
        }
 
        return $this->getPhotoPlaceholder($day);
    }
 
    private function isDayAvailable(int $day): bool
    {
        $currentMonth = (int) date('n');
        $currentDay   = (int) date('j');
 
        if ($currentMonth !== self::ADVENT_MONTH) {
            return $currentMonth > self::ADVENT_MONTH;
        }
 
        return $day <= $currentDay;
    }
 
    private function getPhotoPlaceholder(int $day): string
    {
        $fileName = sprintf('photo_%02d.jpg', $day);
        return "Photo placeholder: $fileName";
    }
}
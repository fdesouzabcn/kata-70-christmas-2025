<?php
 
declare(strict_types=1);
 
require_once __DIR__ . '/AdventCalendar.php';
 
// TODO: track already-opened days to prevent reopening
 
$calendar = new AdventCalendar();
 
$input = readline("Which advent calendar door do you want to open? (1-25): ");
$day   = (int) $input;
 
echo $calendar->openDay($day) . PHP_EOL;
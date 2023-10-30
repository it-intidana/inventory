<?php
if (!function_exists('getNumOfWorkWeeksInMonth')) {
    function getNumOfWorkWeeksInMonth($month, $year)
    {
        $firstDayOfMonth = date("$year-$month-01");
        $lastDayOfMonth = date("$year-$month-t");

        // Calculate the number of days in the month
        $numDays = (int) date('t', strtotime($firstDayOfMonth));

        // Calculate the number of full work weeks in the month
        $numFullWeeks = floor(($numDays - (date('w', strtotime($firstDayOfMonth)) + 1) + 5) / 7);

        // Check if the last week has any work days
        $lastWeekStart = strtotime("$lastDayOfMonth -" . (date('w', strtotime($lastDayOfMonth)) - 1) . " days");
        $lastWeekEnd = strtotime($lastDayOfMonth);

        $numWorkDaysInLastWeek = 0;
        for ($i = $lastWeekStart; $i <= $lastWeekEnd; $i += 86400) { //1 day is 86400
            if (date('N', $i) <= 5) { // Check if it's a weekday (Mon-Fri)
                $numWorkDaysInLastWeek++;
            }
        }
        if ($numWorkDaysInLastWeek == 0) {
            $numWeeks = $numFullWeeks;
        } else if ($numWorkDaysInLastWeek == 1) {
            $numWeeks = $numFullWeeks;
        } else {
            $numWeeks = $numFullWeeks + 1;
        }
        return $numWeeks;
    }
}


if (!function_exists('getMonth')) {
    function getMonth($start_date, $end_date)
    {
        $start =  strtotime($start_date);
        $end = strtotime($end_date);

        $date_diff = $end - $start;
        $duration = round($date_diff / (60 * 60 * 24));

        if ($duration > 30) {
            if ($duration / 30 == 1) {
                $diff = 1;
            } else {
                $diff = round($duration / 30);
            }
        } else {
            $diff = 1;
        }

        return $diff;
    }
}

if (!function_exists('getDatePerWeek')) {
    function getDatePerWeek($month, $year, $numOfWork)
    {
        $firstDayOfMonth = date("$year-$month-01");
        $lastDayOfMonth = date("$year-$month-t");

        // Calculate the number of days in the month
        $numDays = (int) date('t', strtotime($firstDayOfMonth));

        // Calculate the number of full work weeks in the month
        $numFullWeeks = floor(($numDays - (date('w', strtotime($firstDayOfMonth)) + 1) + 5) / 7);

        // Check if the last week has any work days
        $lastWeekStart = strtotime("$lastDayOfMonth -" . (date('w', strtotime($lastDayOfMonth)) - 1) . " days");
        $lastWeekEnd = strtotime($lastDayOfMonth);

        $numWorkDaysInLastWeek = 0;
        for ($i = $lastWeekStart; $i <= $lastWeekEnd; $i += 86400) { //1 day is 86400
            if (date('N', $i) <= 5) { // Check if it's a weekday (Mon-Fri)
                $numWorkDaysInLastWeek++;
            }
        }

        if ($numWorkDaysInLastWeek == 0) {
            $numWeeks = $numFullWeeks;
        } else if ($numWorkDaysInLastWeek == 1) {
            $numWeeks = $numFullWeeks;
        } else {
            $numWeeks = $numFullWeeks + 1;
        }

        // Get the start and end dates for week 1
        $week1Start = strtotime($firstDayOfMonth);
        $week1End = strtotime("+6 days", $week1Start);

        // Get the start and end dates for week 2
        $week2Start = strtotime("+1 week", $week1Start);
        $week2End = strtotime("+6 days", $week2Start);

        // Output the start and end dates for week 1 and week 2
        echo "Week 1: " . date("Y-m-d", $week1Start) . " to " . date("Y-m-d", $week1End) . "<br>";
        echo "Week 2: " . date("Y-m-d", $week2Start) . " to " . date("Y-m-d", $week2End) . "<br>";
    }
}

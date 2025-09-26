<?php
$studentGrades = [85, 92, 78, 64, 90, 75, 88, 79, 96];
$totalGrades = 0;
foreach ($studentGrades as $grade) {
    if ($grade < 92 && $grade > 70) {
        $totalGrades += $grade;
    }
}
echo "Total Grades : $totalGrades";
$averageGrades = $totalGrades / 6;
echo "<br> The average grades without the highest and the lowest: $averageGrades";
?>
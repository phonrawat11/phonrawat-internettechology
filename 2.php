<?php
$birthYear = 2006;
$currentYear = (int) date('Y'); 
echo 'Phonrawat Srisopha<br>6830202264<br>Major:Bachelor of Science in Digital Science and Technology (DiSTech)';
echo "<br>birthday in " . $birthYear . " / พ.ศ. " . ($birthYear + 543) . "";
if ($birthYear !== null) {
    if ($birthYear >= 2007) {
        echo "<br>ชอบกินข้าวมันไก่";
    } elseif ($birthYear >= 2006) {
        echo "<br>ชอบกินข้าวผัด";
    } elseif ($birthYear >= 2005) {
        echo "<br>ชอบกินไก่ย่าง";
    } else {
        echo "<br>ชอบกินก๋วยเตี๋ยวเรือ";
    }
}
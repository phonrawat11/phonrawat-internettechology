  <?php
$birthYear = 2006;
$currentYear = (int) date('Y'); 
$age = $currentYear - $birthYear;

echo 'Phonrawat Srisopha<br>6830202264<br>Major:Bachelor of Science in Digital Science and Technology (DiSTech)';
echo "<br>birthday in (" . $birthYear . " / พ.ศ. " . ($birthYear + 543) . ")";
echo "<br>age  ". $age . " ";
?>
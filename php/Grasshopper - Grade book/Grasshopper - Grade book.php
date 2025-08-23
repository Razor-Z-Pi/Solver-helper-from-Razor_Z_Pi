<?php
function getGrade($a, $b, $c) {
  $middle = ($a + $b + $c) / 3;
  if (90 <= $middle && $middle <= 100) {
    return "A";
  }
  if (80 <= $middle && $middle <= 90) {
    return "B";
  }
  if (70 <= $middle && $middle <= 80) {
    return "C";
  }
  if (60 <= $middle && $middle <= 70) {
    return "D";
  }
  if (0 <= $middle && $middle <= 60) {
    return "F";
  }
}
?>
<?php
function sum(array $a): float {
  if (count($a) != 0) {
    $sum = 0;
    foreach ($a as $item) {
      $sum += $item; 
    }
    return $sum;
  }
  return 0;
}
?>
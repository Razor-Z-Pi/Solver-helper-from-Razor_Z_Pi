<?php
function createPhoneNumber($numbersArray) {
  $str = "(";
  for ($i = 0; $i <= count($numbersArray); $i++) {
    if ($i < 3) {
      $str .= $numbersArray[$i];
    }
    if ($i == 3) {
        $str .= ") ";
    }
    if ($i >= 3 && $i <= 5) {
      $str .=  $numbersArray[$i];
    }
    if ($i == 5) {
        $str .=  "-";
    }
    if ($i > 5 && $i < 10) {
      $str .= $numbersArray[$i];
    }
  }
  return $str;
}
?>
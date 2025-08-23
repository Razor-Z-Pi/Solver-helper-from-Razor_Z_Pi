<?php
function getMiddle($text) {
  $number = strlen($text);
  $result = $number / 2;
  if ($number % 2 == 0) {
    $t1 = substr($text, $result - 1, 1);
    $t2 = substr($text, ($result - 1) + 1, 1);
    return $t1 . $t2;
  } else {
    return substr($text, (int)$result, 1);
  }
}
?>
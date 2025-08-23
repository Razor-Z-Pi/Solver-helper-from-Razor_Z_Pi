<?php
  
function DNA_strand($dna) {
  $arr = str_split($dna);
  $DNA_revers = "";
  foreach ($arr as $value) {
    if ($value == "A") {
      $DNA_revers .= "T";
    }
    if ($value == "T") {
      $DNA_revers .= "A";
    }
    if ($value == "G") {
      $DNA_revers .= "C";
    }
    if ($value == "C") {
      $DNA_revers .= "G";
    }
  }
  return $DNA_revers;
}
?>
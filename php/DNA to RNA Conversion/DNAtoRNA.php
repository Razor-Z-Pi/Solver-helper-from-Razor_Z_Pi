<?php
  
function dnaToRna(string $str): string {
  $arr = str_split($str);
  $strResult = "";
  foreach ($arr as $i) {
    if ($i == "T") {
      $strResult .= "U";
    } else {
      $strResult .= $i;
    }
  }
  return $strResult;
}
?>
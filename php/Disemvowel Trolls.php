<?php
 
/*
 Trolls are attacking your comment section!

A common way to deal with this situation is to remove all of the vowels from the trolls' comments, neutralizing the threat.

Your task is to write a function that takes a string and return a new string with all vowels removed.

For example, the string "This website is for losers LOL!" would become "Ths wbst s fr lsrs LL!".

Note: for this kata y isn't considered a vowel.
*/

function disemvowel(string $s): string  {
  $s = str_replace("O", '', $s);
  $s = str_replace("o", '', $s);
  $s = str_replace("A", '', $s);
  $s = str_replace("a", '', $s);
  $s = str_replace("E", '', $s);
  $s = str_replace("e", '', $s);
  $s = str_replace("I", '', $s);
  $s = str_replace("i", '', $s);
  $s = str_replace("U", '', $s);
  $s = str_replace("u", '', $s);
  return $s;
}

?>
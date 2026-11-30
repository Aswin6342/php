<?php

$name = ["Panca", "Siju", "Chiers", "Kings", "Anamu"];

echo "<h3>Displaying using print_r()</h3>";
echo "<pre>";
print_r($name);
echo "</pre>";

echo "<h3>Sorting using asort()</h3>";
asort($name);
echo "<pre>";
print_r($name);
echo "</pre>";

echo "<h3>Sorting using arsort()</h3>";
arsort($name);
echo "<pre>";
print_r($name);
echo "</pre>";

?>
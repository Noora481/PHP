<?php

$a=array("Binshad"=>54,"Shamas"=>50,"Rishan"=>7,"Sara"=>8);

echo"<h1>ARRAY BEFORE SORTING</h1><br>";
print_r($a);
echo "<br>";

echo"<h1>ARRAY AFTER ASCENDING SORTING</h1><br>";
asort($a);
print_r($a);
echo "<br>";

echo"<h1>ARRAY AFTER DESCENDING SORTING</h1><br>";
ksort($a);
print_r($a);

?>

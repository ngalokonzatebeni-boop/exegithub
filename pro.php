<?php
$x="postgrelSQL";
$y="MYSQL";
echo $z=&$x;
$x="PHP 5";
echo $y=&$x;
echo "</br>";
echo $x,$y,$z;
//exercice2
$mavar=1;

$var5=2;

$_mavar=5;
$_5var=4;
$_élément=10;
//$hotel14*=3; ce nom de variable ne respect pas le principe
//echo $mavar,$var5,$_mavar,$_5var,$_élément,$hotel14*;
//3ème exercices
$x="PostgreSQL";
$y="MYSQL";
$z=&$x;
$x="php 5";
$y=&$x;
$GLOBAL;
echo $GLOBAL["x"],"<br/>";
echo $GLOBAL["y"],"</br>";
echo $GLOBAL["z"],"</br>";
//3ème exercices:
$s=1245;
if($s%3==0 AND $y%5==0)
{
 echo "$x est multiple de 3 et de 5 <br>";
}
else
{
    echo "sx n'est pas multiple de 3 et de 5 <br>";
}
?>
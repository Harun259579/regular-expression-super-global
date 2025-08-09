<?php
// form validation checking 


/*$string = "Abrar Faiyaj Harun";

$exp = preg_match("/Abrar/",$string);
if($exp)
{
	echo "Matched";
}
else
{
	echo "Not Matched";
}
*/
//single word khojar jonno.........................
$string = "Abrar Faiyaj Harun";

$exp = preg_match("/abrar/i",$string); // i means incencetive
if($exp)
{
	echo "Matched";
}
else
{
	echo "Not Matched";
}

echo"<br>";

// akadik word khojar jonno ..........................
$string1 = "Abrar Faiyaj Harun";

$exp1 = preg_match_all("/abrar|harun/i",$string1,$array);
echo "<pre>";
print_r($array);
echo"</pre>";
echo"<br>";


// akadik cherecter khojar jonno ..........................
$string1 = "Abrar Faiyaj Harun";

$exp1 = preg_match_all("/[abr]/i",$string1,$array);
echo "<pre>";
print_r($array);
echo"</pre>";


//  ^abr charecter bad a dekabe ..........................
$string1 = "Abrar Faiyaj Harun";

$exp1 = preg_match_all("/[^abr]/i",$string1,$array);
echo "<pre>";
print_r($array);
echo"</pre>";


// sudu charecte dekabe ..........................
$string1 = "Abrar Faiyaj Harun 342 ";

$exp1 = preg_match_all("/[a-z A-Z]/i",$string1,$array);
echo "<pre>";
print_r($array);
echo"</pre>";


// sudu number  dekabe ..........................
$string1 = "Abrar Faiyaj Harun 342 ";

$exp1 = preg_match_all("/[1-9]/i",$string1,$array);
echo "<pre>";
print_r($array);
echo"</pre>";


//name nirdisto raikka  khoja
$string1 = "a1 a2 a3 a4 a@ a# a% ";

$exp1 = preg_match_all("/a[2@]/i",$string1,$array);
echo "<pre>";
print_r($array);
echo"</pre>";
// file extension match
$string1 = "file.txt file.xlx file.pdf file.pptx";

$exp1 = preg_match_all("/file\w*\.(txt|xlx)/i",$string1,$array);
echo "<pre>";
print_r($array);
echo"</pre>";



// number ba digit match
$string1 = "222-334-5567";

$exp1 = preg_match_all("/(\d{3})-(\d{3})-(\d{4})/",$string1,$array);
echo "<pre>";
print_r($array);
echo"</pre>";


//date match
$string1 = "August 22nd August 22 Aug 22nd Aug 22";

$exp1 = preg_match_all("/Aug(ust)? 22(nd)?/i",$string1,$array);
echo "<pre>";
print_r($array);
echo"</pre>";


//
$string1 = "cat mat bat rat";

$exp1 = preg_match_all("/[^bc]at/i",$string1,$array);
echo "<pre>";
print_r($array);
echo"</pre>";
?>
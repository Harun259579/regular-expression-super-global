<?php
//  super global variables( super global array) ak doroner array jar modde aro array ase
/*

$_GET[] --> to send or retrive data from URL 

$_POST[] --> to submit data through form

$_PUT[] --> for updating records or data through form submission

$_REQUEST[] --> to check the request type as $_GET[] or $_POST[]

$_SESSION[] --> to store session data (authentication Purpose)

$_COOKIE[] --> to save the cookie value in browser

$_FILES[] --> to handle file upload

$_SERVER[] --> to handle various server information

$_GLOBAL[]  --> to access global variable(ar moddei baki sovai thake)


*/

echo $_SERVER['SERVER_NAME']."<br>";
echo $_SERVER['SCRIPT_NAME']."<br>";
echo $_SERVER['REMOTE_ADDR']."<br>";
echo $_SERVER['PHP_SELF']."<br>";
echo $_SERVER['HTTP_HOST']."<br>";
echo $_SERVER['HTTP_USER_AGENT']."<br>";
echo $_SERVER['SERVER_SIGNATURE']."<br>";


echo "<pre>";
print_r($_SERVER);
echo"</pre>";

?>
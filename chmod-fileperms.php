<?php
//echo fileperms('readme.txt'); //permission check

//echo chmod('readme.txt',0600); //permission set
//echo chmod('readme.txt',0755);

//echo chmod('readme.txt',0444); //read only
//echo chmod('readme.txt',0222); //write only

//octal a dekar jonno
echo chmod('readme.txt',0444);
echo substr(decoct(fileperms('readme.txt')),2);

?>
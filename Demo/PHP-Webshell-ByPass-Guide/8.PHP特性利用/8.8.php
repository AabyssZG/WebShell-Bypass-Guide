<?php
// 8.8 ereg() 函数绕过：存在NULL截断漏洞（%00截断），且无法处理数组
// 注意：ereg() 在 PHP 5.3.0 起废弃，PHP 7.0.0 移除
var_dump(ereg("^[a-zA-Z0-9_]+$", $_GET['a']));

?>

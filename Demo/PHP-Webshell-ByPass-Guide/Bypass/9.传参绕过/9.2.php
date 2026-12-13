<?php
// Demo for Guide 9.2 Function-Constructed Parameter Passing | 手册 9.2 函数构造传参
// 利用 register_tick_function() 注册回调执行
// 用法 Usage: GET/POST f=<function>&aabyss=<arg>
$f = $_REQUEST['f'];
declare(ticks=1);
register_tick_function ($f, $_REQUEST['aabyss']);

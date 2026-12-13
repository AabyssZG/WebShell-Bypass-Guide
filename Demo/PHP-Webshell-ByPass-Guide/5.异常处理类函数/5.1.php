<?php
// 5.1 Exception 类：创建一个有异常处理的函数
function checkNum($number)
{
    if($number>1)
    {
        throw new Exception("变量值必须小于等于 1");
    }
        return true;
}
// 在 try 块 触发异常
try
{
    checkNum(2);
    // 如果抛出异常，以下文本不会输出
    echo '如果输出该内容，说明 $number 变量小于1';
}
// 捕获异常
catch(Exception $e)
{
    echo 'Message: ' .$e->getMessage() . "<br>" ; 
    echo "错误信息：" . $e->getMessage() . "<br>";
	echo "错误码：" . $e->getCode() . "<br>";
	echo "错误文件：" . $e->getFile() . "<br>";
	echo "错误行数：" . $e->getLine() . "<br>";
	echo "前一个异常：" . $e->getPrevious() . "<br>";
	echo "异常追踪信息：";
	echo "" . print_r($e->getTrace(), true) . "<br>";
	echo "报错内容输出完毕";
}

?>

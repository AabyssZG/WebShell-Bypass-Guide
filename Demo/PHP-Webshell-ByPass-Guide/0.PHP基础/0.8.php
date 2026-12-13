<?php
//在 PHP 中，预定义的 $_POST 变量用于收集来自 method="post" 的表单中的值
//当你在HTTP数据包Body传参时：num1=1&num2=2
$num1=$_POST['num1'];
$num2=$_POST['num2'];
print_r($_POST);

?>

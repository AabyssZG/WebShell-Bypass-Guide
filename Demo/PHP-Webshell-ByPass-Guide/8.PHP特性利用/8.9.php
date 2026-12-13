<?php
// 8.9 strcmp() 函数绕过：传入数组会返回NULL，NULL取反为TRUE
// Payload: pass[]=Aabyss
$pass = @$_POST['pass'];
$truepass = $flag;      //不知道的密码参数
if (isset($pass)) {
    if (@!strcmp($pass, $truepass)) {
        echo "成功绕过，登录系统成功";
    }else {
        echo "密码错误";
    }
}else{
    echo "请输入密码";
}

?>

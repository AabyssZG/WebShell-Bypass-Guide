<?php
// 8.2 MD5函数绕过：md5()无法处理数组，默认数组为0
// Payload: ?sum1[]=123&sum2[]=456（同样可以绕过 sha1()）
if (isset($_GET['sum1']) and isset($_GET['sum2'])) {
    if ($_GET['sum1'] == $_GET['sum2'])
        echo "sum1 不能等同于 sum2";
    else if (md5($_GET['sum1']) === md5($_GET['sum2'])) {
            die("sum1 的MD5值等于 sum2 的MD5值，恭喜你成功绕过！");
        }else
            print '错误';
}

?>

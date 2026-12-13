<?php
// 8.3 MD5函数强类型绕过：需要构造两个MD5值相同的不同字符串（碰撞对）
// Payload见手册 8.3 节（psycho开头 或 M%C9h开头 的两组URL编码字符串）
if (isset($_GET['sum1']) and isset($_GET['sum2'])) {
    if ((string)$_GET['sum1'] !== (string)$_GET['sum2']) {
        if (md5($_GET['sum1']) === md5($_GET['sum2']))
            die("sum1 的MD5值等于 sum2 的MD5值，恭喜你成功绕过！");
    }else
            print '错误';
}

?>

<?php
// 8.1 HASH比较绕过：两个不同字符串的MD5值都以0e开头，==比较时都被解释为0
// Payload: ?sum1=QNKCDZO&sum2=240610708
if (isset($_GET['sum1']) and isset($_GET['sum2'])) {
    if ($_GET['sum1'] != $_GET['sum2']) {
        if (md5($_GET['sum1']) == md5($_GET['sum2'])) {
            die('恭喜你成功绕过');
        }else
            print '错误';
    }
}

?>

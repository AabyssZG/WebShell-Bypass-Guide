<?php
// 8.10.1 PHP变量名特性：空格、+、.、[ 会自动转换为下划线 _
// [ 被替换为 _ 后，其后面的字符不会再被替换
// Payload: po[p.er=w_ai_tan_ji
if ($_GET['po_p.er'] === "w_ai_tan_ji") {
    echo "恭喜你传参成功";
}
else{
    die('你失败了');
}

?>

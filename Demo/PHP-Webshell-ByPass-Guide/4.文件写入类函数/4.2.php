<?php
//4.2 file_put_contents()：函数把一个字符串写入文件中，如果文件不存在，将创建一个文件
$file = 'sites.txt';
$site = "\nGoogle";
//使用 FILE_APPEND 标记，可以在文件末尾追加内容
file_put_contents($file, $site, FILE_APPEND);

//同时该函数可以配合解密函数写入文件，比如：
//$datatest = "[文件的base64编码]";
//file_put_contents('./要写入的文件名', base64_decode($datatest));

?>

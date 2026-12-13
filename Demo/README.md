# Demo 示例代码

本目录根据《PHP从零学习到Webshell免杀手册》V1.6.0 的内容整理，将手册第三部分"Webshell免杀"及 13# 进阶章节中的示例代码提取为可独立运行的 Demo 文件，便于本地环境测试学习。

**This directory extracts the demo code from the guide "PHP from Zero to Webshell Bypass Guide" V1.6.0 (Part 3 and Section 13#) into standalone runnable files for local testing and learning.**

> ⚠️ **免责声明 / Disclaimer**
> 本目录所有代码仅供学习参考，严禁用于未授权渗透测试！请仅在本地测试环境中运行（如 `php -S 127.0.0.1:8000`），产生的任何后果与作者无关。
> All code in this directory is for learning and reference only. Unauthorized penetration testing is strictly prohibited. Run only in local test environments (e.g. `php -S 127.0.0.1:8000`).

## 目录结构 / Directory Structure

所有 Demo 均位于 `PHP-Webshell-ByPass-Guide/` 目录下，按手册章节号命名。

### 第二部分：PHP函数速查（0# – 8#）

| 目录 | 对应手册章节 | 内容 |
|------|--------------|------|
| `0.PHP基础/` | 0# PHP基础 | 基础格式、赋值、数组、连接符、运算符、常量、PHP特性、标记写法、$_POST |
| `1.回调类型函数/` | 1# 回调类型函数 | 回调Tips、array_map、register_shutdown_function、array_walk、array_filter、foreach、isset |
| `2.字符串处理类函数/` | 2# 字符串处理类函数 | 混淆Tips、substr、intval、parse_str、pack |
| `3.命令执行类函数/` | 3# 命令执行类函数 | eval、system、exec、shell_exec、passthru、popen、反引号 |
| `4.文件写入类函数/` | 4# 文件写入类函数 | fwrite、file_put_contents |
| `5.异常处理类函数/` | 5# 异常处理类函数 | Exception 类异常处理示例 |
| `6.数据库连接函数/` | 6# 数据库连接函数 | Sqlite、MySQL 连接读取 |
| `8.PHP特性利用/` | 8# PHP特性利用 | HASH/MD5/SHA1绕过、preg_match/preg_replace绕过、strcmp绕过、变量名特性等 |

### 第三部分：Webshell免杀（`Bypass/` 目录，1# – 13#）

| 目录 | 对应手册章节 | 内容 |
|------|--------------|------|
| `Bypass/1.编码绕过/` | 1# 编码绕过 | Base64、ASCII（含拓展）、ROT13、Gzip 编码绕过 |
| `Bypass/2.字符串混淆处理绕过/` | 2# 字符串混淆处理绕过 | 自定义函数混淆、文件名混淆（976534.php）、特殊字符串 |
| `Bypass/3.生成新文件绕过/` | 3# 生成新文件绕过 | 运行后在同目录写入 out.php |
| `Bypass/4.回调函数绕过/` | 4# 回调函数绕过 | call_user_func_array、array_map |
| `Bypass/5.可变变量绕过/` | 5# 可变变量绕过 | 简单可变变量、compact+引用混淆 |
| `Bypass/6.数组绕过/` | 6# 数组绕过 | 一维数组、二维数组 |
| `Bypass/7.类绕过/` | 7# 类绕过 | 单类（__destruct）、多类（继承） |
| `Bypass/8.嵌套运算绕过/` | 8# 嵌套运算绕过 | 异或（含XOR生成脚本）、嵌套运算 |
| `Bypass/9.传参绕过/` | 9# 传参绕过 | Base64 传参、register_tick_function 传参 |
| `Bypass/10.自定义函数绕过/` | 10# 自定义函数绕过 | 简单自定义函数、ReflectionClass 读取常量 |
| `Bypass/11.读取字符串绕过/` | 11# 读取字符串绕过 | 读取注释、读取 Sqlite 数据库、读取目录 |
| `Bypass/12.多姿势配合免杀/` | 12# 多姿势配合免杀 | 样例一（含魔改版）、样例二（含Payload脚本）、样例三（含decode.php） |
| `Bypass/13.进阶免杀技术/` | 13# 进阶免杀技术 | 数组差集洗白、反序列化、DOMXPath、环境特性、分支对抗、AI 对抗 |

## 使用方法 / Usage

1. 本地启动 PHP 环境：`php -S 127.0.0.1:8000`
2. 选择对应 Demo 文件，按文件头部注释中的参数说明传参测试
3. 大部分 Demo 使用 `aabyss` 作为参数名，例如：`curl -d "aabyss=whoami" http://127.0.0.1:8000/Demo/PHP-Webshell-ByPass-Guide/Bypass/1.编码绕过/1.3.php`

## 注意事项 / Notes

- `Bypass/2.字符串混淆处理绕过/976534.php` 的文件名是免杀逻辑的一部分，**请勿改名**（手册 2.2 节）
- `Bypass/3.生成新文件绕过/3.php` 运行后会在同目录生成 `out.php`
- `Bypass/11.读取字符串绕过/11.3.php` 需要先在网站目录写入名为 `system.aabyss` 的空文件
- `Bypass/13.进阶免杀技术/13.4.php` 需要开启 `php-xml` 扩展
- `Bypass/13.进阶免杀技术/13.5.php`、`13.8.php` 依赖 Apache 环境的 `getallheaders()`/`apache_request_headers()` 函数
- 使用 `assert` 的 Demo 仅适用于 PHP 5.* 版本；`create_function()` 相关 Demo 不适用于 PHP 8.0+

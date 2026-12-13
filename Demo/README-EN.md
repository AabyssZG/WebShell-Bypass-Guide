# Demo Sample Code

This directory is compiled based on the content of the guide "PHP from Zero to Webshell Bypass Guide" V1.6.0. The sample code from Part 2 "PHP Function Quick Reference", Part 3 "Webshell Bypass", and the advanced Section 13# is extracted into standalone runnable demo files for local testing and learning.

**本目录根据《PHP从零学习到Webshell免杀手册》V1.6.0 的内容整理，将手册中的示例代码提取为可独立运行的 Demo 文件，便于本地环境测试学习。**

> ⚠️ **Disclaimer / 免责声明**
> All code in this directory is for learning and reference only. Unauthorized penetration testing is strictly prohibited. Run only in local test environments (e.g. `php -S 127.0.0.1:8000`). The author assumes no responsibility for any consequences.
> 本目录所有代码仅供学习参考，严禁用于未授权渗透测试！请仅在本地测试环境中运行，产生的任何后果与作者无关。

## Directory Structure / 目录结构

All demos are located under `PHP-Webshell-ByPass-Guide/`, named according to the guide's section numbers.

### Part 2: PHP Function Quick Reference (0# – 8#)

| Directory | Guide Section | Content |
|-----------|---------------|---------|
| `0.PHP基础/` | 0# PHP Basics | Basic format, assignment, arrays, concatenation, operators, constants, PHP characteristics, tag styles, $_POST |
| `1.回调类型函数/` | 1# Callback-Type Functions | Callback tips, array_map, register_shutdown_function, array_walk, array_filter, foreach, isset |
| `2.字符串处理类函数/` | 2# String-Processing Functions | Obfuscation tips, substr, intval, parse_str, pack |
| `3.命令执行类函数/` | 3# Command-Execution Functions | eval, system, exec, shell_exec, passthru, popen, backticks |
| `4.文件写入类函数/` | 4# File-Writing Functions | fwrite, file_put_contents |
| `5.异常处理类函数/` | 5# Exception-Handling Functions | Exception class handling example |
| `6.数据库连接函数/` | 6# Database Connection Functions | SQLite, MySQL connection and reading |
| `8.PHP特性利用/` | 8# Exploiting PHP Characteristics | HASH/MD5/SHA1 bypass, preg_match/preg_replace bypass, strcmp bypass, variable name characteristics, etc. |

### Part 3: Webshell Bypass (`Bypass/` directory, 1# – 13#)

| Directory | Guide Section | Content |
|-----------|---------------|---------|
| `Bypass/1.编码绕过/` | 1# Encoding Bypass | Base64, ASCII (including extended), ROT13, Gzip encoding bypass |
| `Bypass/2.字符串混淆处理绕过/` | 2# String Obfuscation Bypass | Custom function obfuscation, filename obfuscation (976534.php), special strings |
| `Bypass/3.生成新文件绕过/` | 3# Generating New Files to Bypass | Writes out.php in the same directory after running |
| `Bypass/4.回调函数绕过/` | 4# Callback Function Bypass | call_user_func_array, array_map |
| `Bypass/5.可变变量绕过/` | 5# Variable Variable Bypass | Simple variable variables, compact + reference obfuscation |
| `Bypass/6.数组绕过/` | 6# Array Bypass | One-dimensional array, two-dimensional array |
| `Bypass/7.类绕过/` | 7# Class Bypass | Single class (__destruct), multiple classes (inheritance) |
| `Bypass/8.嵌套运算绕过/` | 8# Nested Operation Bypass | XOR (including XOR generator script), nested operations |
| `Bypass/9.传参绕过/` | 9# Parameter-Passing Bypass | Base64 parameter passing, register_tick_function parameter passing |
| `Bypass/10.自定义函数绕过/` | 10# Custom Function Bypass | Simple custom functions, reading constants via ReflectionClass |
| `Bypass/11.读取字符串绕过/` | 11# String Reading Bypass | Reading comments, reading SQLite database, reading directory |
| `Bypass/12.多姿势配合免杀/` | 12# Multi-Technique Combined Bypass | Example 1 (including modified version), Example 2 (including payload script), Example 3 (including decode.php) |
| `Bypass/13.进阶免杀技术/` | 13# Advanced Bypass Techniques | Array diff laundering, deserialization, DOMXPath, environment features, branch confrontation, AI evasion |

## Usage / 使用方法

1. Start a local PHP environment: `php -S 127.0.0.1:8000`
2. Choose the corresponding demo file and pass parameters according to the instructions in the file's header comments
3. Most demos use `aabyss` as the parameter name, for example: `curl -d "aabyss=whoami" http://127.0.0.1:8000/Demo/PHP-Webshell-ByPass-Guide/Bypass/1.编码绕过/1.3.php`

## Notes / 注意事项

- The filename of `Bypass/2.字符串混淆处理绕过/976534.php` is part of the bypass logic — **do not rename it** (Guide Section 2.2)
- `Bypass/3.生成新文件绕过/3.php` generates `out.php` in the same directory after running
- `Bypass/11.读取字符串绕过/11.3.php` requires writing an empty file named `system.aabyss` into the web directory first
- `Bypass/13.进阶免杀技术/13.4.php` requires the `php-xml` extension to be enabled
- `Bypass/13.进阶免杀技术/13.5.php` and `13.8.php` depend on the Apache functions `getallheaders()`/`apache_request_headers()`
- Demos using `assert` only work on PHP 5.*; demos related to `create_function()` do not work on PHP 8.0+

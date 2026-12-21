# data/ 目录

此目录存放用户运行时数据,**不应被 git 跟踪**(已在 .gitignore 中排除)。

## 目录结构

```
data/
├── config.json              # 站点配置(从 config.example.json 复制)
├── ddns_config.json         # DDNS 配置
├── blog/
│   ├── posts.json           # 博客文章
│   └── series.json          # 博客系列(从 series.example.json 复制)
├── knowledge/
│   ├── articles.json        # 知识库文章
│   └── stages.json          # 知识库阶段(从 stages.example.json 复制)
├── portfolio/items.json     # 作品集
├── timeline/items.json      # 时间线
├── links/items.json         # 友情链接
├── pages/                   # 自定义页面
├── uploads/                 # 上传文件
├── cache/                   # 运行时缓存
└── caddy/                   # Caddy 证书和日志
```

## 首次使用

1. 复制所有 `.example.json` 文件为同名 JSON(去掉 `.example`):
   ```bash
   # Windows PowerShell
   Get-ChildItem -Recurse -Filter "*.example.json" | ForEach-Object {
       Copy-Item .FullName (.FullName -replace '\.example\.json$', '.json')
   }
   ```

2. 首次访问 `http://localhost:8888` 会进入安装向导,设置站点名称和管理员密码
   (无需手动改 `config.json`,向导会自动写入;`admin.password` 与 `api.token` 在安装时自动生成)

3. 如需 DDNS,复制 `ddns_config.example.json` 为 `ddns_config.json` 并填入阿里云凭证

4. 访问 `http://localhost:8888` 查看站点

## 备份

定期备份 `data/` 目录即可。所有用户数据都在这里。
# 海能技术官网（响应式重设计 + 内容管理后台）

以 `https://www.hanon.cc/` 现有栏目布局为蓝本重新设计：顶部工具栏 → 导航 → 首屏轮播 → 仪器/应用/定制部件三宫格 → 新闻 → 页脚 → 版权栏，模块位置保持不变；图片全部沿用原站 URL。前端为原生 HTML/CSS/JS，后台为 PHP + MySQL，不依赖任何第三方包。

## 目录结构

```
D:\www.hanon.cc\
├─ config\config.php            # 数据库账号、站点路径、后台初始账号
├─ database\
│  ├─ schema.sql                 # 数据表结构（hn_ 前缀，InnoDB / utf8mb4）
│  └─ seed.sql                   # 初始内容：导航、轮播、三宫格、新闻、页脚、图片资源
├─ app\
│  ├─ bootstrap.php              # 全局初始化（会话、数据库、helpers）
│  ├─ Database.php               # PDO 连接
│  ├─ Auth.php                   # 登录、退出、改密
│  ├─ Repository.php             # 前台读取层
│  ├─ Crud.php                   # 后台通用增删改排序
│  ├─ entities.php               # 可维护实体的字段描述表
│  ├─ helpers.php                # 转义、CSRF、URL 等工具函数
│  └─ views\                     # 预留视图目录
├─ public\                       # Web 根目录（Nginx root / Apache DocumentRoot）
│  ├─ index.php                  # 官网首页
│  ├─ install.php                # 一次性安装入口（安装后务必删除）
│  ├─ assets\
│  │  ├─ css\tokens.css          # 设计令牌（颜色使用 oklch）
│  │  ├─ css\main.css            # 前台样式与响应式断点
│  │  ├─ css\admin.css           # 后台样式
│  │  ├─ js\main.js              # 轮播、导航、浮层、进入动画
│  │  ├─ js\admin.js             # 后台交互
│  │  └─ images\placeholder.svg  # 图片预览占位图
│  ├─ admin\                     # 后台：登录、控制台、设置、通用列表/编辑/删除/排序、改密
│  └─ uploads\                   # 预留本地上传目录
├─ tools\                        # 可选脚本
└─ README.md
```

## 运行环境

- PHP 8.0+（推荐 8.2），需启用 `pdo_mysql`、`mbstring`
- MySQL 5.7+ / 8.x
- Web 服务器指向 `public` 目录

## 安装步骤

1. 在 MySQL 中创建具备建库权限的账号，并修改 `config/config.php` 中的 `db.host/port/name/user/pass`。
2. 将站点根目录指向 `public`，确保 PHP 对该目录有读取权限。
3. 浏览器访问 `http://你的域名/install.php`，点击“开始安装”。脚本会创建 `hanon_site` 库、全部表并写入初始栏目数据。
4. **立即删除 `public/install.php`**。
5. 后台地址：`/admin/login.php`，初始账号 `admin`，初始密码 `Hanon@2026`（可在 `config/config.php` 的 `default_admin` 中修改，登录后请立即改密）。

如无法使用浏览器安装，可手动执行：

```bash
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seed.sql
```

然后手工插入管理员（密码使用 `password_hash()` 生成）即可。

## 后台功能

| 模块 | 说明 |
| --- | --- |
| 基础信息 | 站点名称、SEO、顶部工具栏、搜索地址、多语言链接、Logo/二维码、地址电话备案 |
| 导航栏目 | 两级栏目增删改、排序、启停、打开方式 |
| 首页轮播 | 图片 URL、跳转链接、排序、启停 |
| 三宫格入口 | 标题/副标题/图片/多个入口链接（每行 `名称|地址`） |
| 首页新闻 | 标题、链接、封面、日期、排序、启停 |
| 页脚栏目 / 页脚链接 | 分组与链接维护，快速链接支持 Logo 图片 |
| 图片资源 | 图片 URL 资源库，分类与备注 |
| 账户 | 登录、退出、修改密码 |

所有状态变更均校验登录态与 CSRF Token；所有输出经 `htmlspecialchars()` 转义；SQL 全部使用 PDO 预处理。

## 设计说明

- 断点：900px（导航抽屉 / 单列内容）、600px（双列页脚 / 紧凑间距），触控热区 ≥ 44px。
- 动效仅使用 `transform` / `opacity`，支持 `prefers-reduced-motion`。
- 图片沿用原站远程 URL，格式为 `https://www.hanon.cc/...`；如原站下线，可在后台“图片资源”与对应模块中统一替换为本地 `uploads/` 路径。
- 首页导航中的内链沿用原站路径（如 `/yiqi/yiqitj`）；若只部署首页，可在后台将链接改为完整外部 URL。

## GitHub Pages 静态预览

仓库 `https://github.com/zhukaikobe/Hanon.git` 已配置从 `main` 分支的 `/docs` 目录发布 Pages：

- 预览地址：`https://zhukaikobe.github.io/Hanon/`
- 该地址只展示静态设计预览（对应 `tools/preview.html`），**不能运行 PHP 后台、不能连接 MySQL**。图片仍直接引用原站 URL。
- `docs/assets/` 是 `public/assets/` 的副本；修改前台样式后，需要同步更新 `docs/assets/` 才能反映到 Pages 预览。
- 若 Pages 未自动启用：进入仓库 **Settings → Pages → Build and deployment**，Source 选 **Deploy from a branch**，Branch 选 `main`、目录选 `/docs`，保存即可。

## Git 仓库说明

- `config/config.php` 含数据库账号与后台初始密码，已加入 `.gitignore`，**不会提交到 GitHub**。示例文件为 `config/config.example.php`。
- 在新机器克隆后，先执行 `cp config/config.example.php config/config.php` 并填写真实数据库信息，再按上面“安装步骤”部署。
- 本机仓库已关联远程 `origin`：

```bash
git remote -v
git push -u origin main
```

- 提交身份已设为 `zhukaikobe <zhukaikobe@users.noreply.github.com>`，如需改成你自己的邮箱：

```bash
git config user.name "你的名字"
git config user.email "你的邮箱"
```

## 已知限制

- 仅重做首页与后台；原站产品/应用/行业等二级详情页不在本次范围内，导航链接指向原站对应地址。
- 本机无 PHP/MySQL 运行环境，代码已完成静态结构审查，但未做运行时浏览器验证；部署后请按上线检查清单走一遍冒烟测试。

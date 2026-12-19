# The Empty Place

[访问网站](https://theemptyplace.infinityfreeapp.com/) · [探索公开故事](https://theemptyplace.infinityfreeapp.com/page/explore.php) · [注册](https://theemptyplace.infinityfreeapp.com/page/login.php?signup=1)

基于 D4 的多人记忆档案网站。访客可以按主题浏览、搜索和筛选故事。会员可以撰写私稿、上传照片、提交审核、补记、收藏及撤回。审核员可以处理投稿、反馈和主题。

## 部署到 InfinityFree

网站需要带有 PDO MySQL、mbstring 和会话支持的 PHP 8，以及 MySQL 或 MariaDB。GitHub 公开仓库保存源码和示例数据。线上网站使用独立的 PHP 主机和数据库。

1. 在主机面板中创建空数据库，记下完整库名、数据库主机名和用户名。在该库的 phpMyAdmin 中仅首次导入 [database.sql](database.sql)。脚本创建 7 张表、3 个主题、4 篇公开示例和 1 条补记。两个虚构作者的登录已停用。
2. 将 [public](public/) 内的文件连同 `.htaccess` 上传至站点的 `htdocs`。入口应为 `htdocs/index.php`。仓库根目录、SQL 文件、压缩包和测试脚本都应留在网页目录之外。
3. 参照 [config.example.php](config.example.php) 在服务器创建 `htdocs/config/local.php`，填写主机面板提供的 MySQL 参数。不要提交或分享此文件。没有配置时网站返回 HTTP 503。支持环境变量的主机也可直接设置 `DB_HOST`、`DB_PORT`、`DB_NAME`、`DB_USER`、`DB_PASSWORD`。
4. `.htaccess` 会把正式域名的 HTTP 请求跳转到 HTTPS。更换域名时需先开通 HTTPS，再更新该文件中的域名匹配条件和目标地址。确认首页、展览、搜索和故事详情能打开。确认 `/config/local.php` 不能通过浏览器直接访问。
5. 使用站点注册页面创建站主自己的会员账号。在 phpMyAdmin 中核实 `users` 表里的用户编号和邮箱，仅将站主确认的那一行的 `role` 改为 `reviewer`。刷新后进入 Review 页面。站点没有默认管理员密码。审核员不能批准自己的投稿。
6. 用另一个测试账号验证私稿、提交、审核、收藏和撤回。后续更新前备份数据库及独立配置，仅同步修改过的网站文件，保留主机上的 `config/local.php`。不要再次导入初始化脚本。

## 本地验证

在独立的空白测试库导入初始化脚本，再创建专用审核员。配置测试库连接后，在仓库根目录执行 `php -S 127.0.0.1:18867 -t public`。此命令仅用于本机开发。

将测试审核员的登录信息放入当前测试终端的 `TEST_REVIEWER_EMAIL` 和 `TEST_REVIEWER_PASSWORD` 环境变量。使用 Node.js 22 或更新版本运行下方命令。测试会新建两名用户并操作测试记录，仅用于可丢弃的数据库。

```sh
node tests/check-d4.cjs http://127.0.0.1:18867/
```

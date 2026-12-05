<div align="center">

![DLoad](./resources/logo.svg)

</div>

<p align="center">轻松下载工件</p>

<div align="center">

[![Sponsor](https://img.shields.io/static/v1?style=for-the-badge&label=&message=Sponsor&logo=boosty&logoColor=white&color=%23EA4AAA)](https://boosty.to/roxblnfk)

[![Psalm Level](https://shepherd.dev/github/php-internal/dload/level.svg)](https://shepherd.dev/github/php-internal/dload)
[![Type Coverage](https://shepherd.dev/github/php-internal/dload/coverage.svg)](https://shepherd.dev/github/php-internal/dload)
[![Mutation testing badge](https://img.shields.io/endpoint?style=flat&url=https%3A%2F%2Fbadge-api.stryker-mutator.io%2Fgithub.com%2Fphp-internal%2Fdload%2F1.x)](https://dashboard.stryker-mutator.io/reports/github.com/php-internal/dload/1.x)
[![Codecov](https://codecov.io/gh/php-internal/dload/branch/1.x/graph/badge.svg)](https://app.codecov.io/gh/php-internal/dload/tree/1.x)
[![Vibe Index](https://img.shields.io/static/v1?label=Vibe+Index&message=3.0&color=1fb5a9&style=flat&logo=data%3Aimage%2Fsvg%2Bxml%3Bbase64%2CPHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0iI2ZmZiI%2BPHBhdGggZD0iTTkgNCBROSAxMyAxOCAxMyBROSAxMyA5IDIyIFE5IDEzIDAgMTMgUTkgMTMgOSA0IFoiLz48cGF0aCBkPSJNMTkgMSBRMTkgNiAyNCA2IFExOSA2IDE5IDExIFExOSA2IDE0IDYgUTE5IDYgMTkgMSBaIi8%2BPHBhdGggZD0iTTIwIDE0IFEyMCAxOCAyNCAxOCBRMjAgMTggMjAgMjIgUTIwIDE4IDE2IDE4IFEyMCAxOCAyMCAxNCBaIi8%2BPC9zdmc%2B)](https://github.com/roxblnfk/action-vibe-index)

</div>

<br />

DLoad 让项目中的二进制工件下载和管理变得简单轻松。它特别适合那些需要特定工具的开发环境，比如 RoadRunner、Temporal 或者自定义二进制文件。

[![English readme](https://img.shields.io/badge/README-English%20%F0%9F%87%BA%F0%9F%87%B8-moccasin?style=flat-square)](README.md)
[![Chinese readme](https://img.shields.io/badge/README-%E4%B8%AD%E6%96%87%20%F0%9F%87%A8%F0%9F%87%B3-moccasin?style=flat-square)](README-zh.md)
[![Russian readme](https://img.shields.io/badge/README-Русский%20%F0%9F%87%B7%F0%9F%87%BA-moccasin?style=flat-square)](README-ru.md)
[![Spanish readme](https://img.shields.io/badge/README-Español%20%F0%9F%87%AA%F0%9F%87%B8-moccasin?style=flat-square)](README-es.md)

## 为什么选择 DLoad？

DLoad 解决了 PHP 项目中的一个实际问题：如何在分发 PHP 代码的同时，有效地分发和安装必要的二进制工具和资产。
通过 DLoad，你可以：

- 在项目初始化时自动下载所需工具
- 确保团队所有成员都用相同版本的工具
- 通过自动化环境配置简化新人入职流程
- 无需手动配置就能管理跨平台兼容性
- 让二进制文件和资产与版本控制保持分离

### 目录

- [开始使用](#开始使用)
    - [安装](#安装)
    - [快速上手](#快速上手)
- [命令行使用](#命令行使用)
    - [初始化配置](#初始化配置)
    - [下载软件](#下载软件)
    - [查看软件](#查看软件)
    - [构建自定义软件](#构建自定义软件)
- [配置指南](#配置指南)
    - [交互式配置](#交互式配置)
    - [手动配置](#手动配置)
    - [下载类型](#下载类型)
    - [版本约束](#版本约束)
    - [高级配置选项](#高级配置选项)
    - [版本注册表](#版本注册表)
- [构建自定义 RoadRunner](#构建自定义-roadrunner)
    - [构建动作配置](#构建动作配置)
    - [Velox 动作属性](#velox-动作属性)
    - [构建流程](#构建流程)
    - [配置文件生成](#配置文件生成)
    - [使用下载的 Velox](#使用下载的-velox)
    - [DLoad 配置](#dload-配置)
    - [构建 RoadRunner](#构建-roadrunner)
- [自定义软件注册表](#自定义软件注册表)
    - [定义软件](#定义软件)
    - [软件要素](#软件要素)
    - [自托管服务器](#自托管服务器)
    - [来自 Composer 包的软件](#来自-composer-包的软件)
- [使用场景](#使用场景)
    - [开发环境配置](#开发环境配置)
    - [新项目创建](#新项目创建)
    - [CI/CD 集成](#cicd-集成)
    - [跨平台团队协作](#跨平台团队协作)
    - [PHAR 工具管理](#phar-工具管理)
    - [前端资源分发](#前端资源分发)
- [API 速率限制](#api-速率限制)
- [失败报告](#失败报告)
- [Gitlab CI 配置](#gitlab-ci-配置)
- [Agent 技能](#agent-技能)
    - [手动配置技能](#手动配置技能)
- [参与贡献](#参与贡献)


## 开始使用

### 安装

```bash
composer require internal/dload
```

[![PHP](https://img.shields.io/packagist/php-v/internal/dload.svg?style=flat-square&logo=php)](https://packagist.org/packages/internal/dload)
[![Latest Version on Packagist](https://img.shields.io/packagist/v/internal/dload.svg?style=flat-square&logo=packagist)](https://packagist.org/packages/internal/dload)
[![License](https://img.shields.io/packagist/l/internal/dload.svg?style=flat-square)](LICENSE.md)
[![Total DLoads](https://img.shields.io/packagist/dt/internal/dload.svg?style=flat-square)](https://packagist.org/packages/internal/dload/stats)

如果项目中已安装 Guzzle 7 或 Symfony HttpClient 6.4+，DLoad 会通过它发送 HTTP 请求，否则使用 PHP 流。这种后备方式需要启用 `allow_url_fopen`，访问 HTTPS 还需要 `ext-openssl`，并遵循 `http_proxy`、`https_proxy` 和 `no_proxy` 环境变量。独立二进制文件自带 Guzzle。

### 快速上手

1. **通过 Composer 安装 DLoad**：

    ```bash
    composer require internal/dload
    ```

    你也可以从 [GitHub 发布页面](https://github.com/php-internal/dload/releases) 下载最新版本。

2. **交互式创建配置文件**：

    ```bash
    ./vendor/bin/dload init
    ```

    这个命令会引导你选择软件包，并创建一个 `dload.xml` 配置文件。当然，你也可以手动创建：

    ```xml
    <?xml version="1.0"?>
    <dload xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
           xsi:noNamespaceSchemaLocation="https://raw.githubusercontent.com/php-internal/dload/refs/heads/1.x/dload.xsd"
   >
       <actions>
           <download software="rr" version="^2025.1.0"/>
           <download software="temporal" version="^1.3"/>
       </actions>
    </dload>
    ```

3. **下载配置好的软件**：

    ```bash
    ./vendor/bin/dload get
    ```

4. **与 Composer 集成**（可选）：

    ```json
    {
        "scripts": {
            "post-update-cmd": "dload get --no-interaction -v || \"echo can't dload binaries\""
        }
    }
    ```

## 命令行使用

### 初始化配置

```bash
# 交互式创建配置文件
./vendor/bin/dload init

# 在指定位置创建配置
./vendor/bin/dload init --config=./custom-dload.xml

# 无提示创建最简配置
./vendor/bin/dload init --no-interaction

# 不经确认就覆盖现有配置
./vendor/bin/dload init --overwrite
```

### 下载软件

```bash
# 根据配置文件下载
./vendor/bin/dload get

# 下载指定软件包
./vendor/bin/dload get rr temporal

# 下载指定版本的软件包
./vendor/bin/dload get rr:2025.1.0 dolt:1.44.1 temporal:1.*@alpha

# 带选项下载
./vendor/bin/dload get rr --stability=beta --force
```

#### 下载选项

| 选项 | 说明 | 默认值 |
|--------|-------------|---------|
| `--path` | 二进制文件存储目录 | 当前目录 |
| `--arch` | 目标架构 (amd64, arm64) | 系统架构 |
| `--os` | 目标操作系统 (linux, alpine, darwin, windows, android) | 当前操作系统 |
| `--stability` | 发布稳定性 (stable, beta) | stable |
| `--config` | 配置文件路径 | ./dload.xml |
| `--force`, `-f` | 即使二进制文件已存在也强制下载 | false |
| `--refresh`, `-r` | 即使版本注册表仍然有效，也检查仓库是否有新发布 | false |
| `--quiet`, `-q` | 不输出信息；没有可下载的软件时以状态码 0 退出，而不是报错 | false |

### 查看软件

```bash
# 列出可用软件包
./vendor/bin/dload software

# 显示已下载的软件
./vendor/bin/dload show

# 显示特定软件详情
./vendor/bin/dload show rr

# 显示所有软件（已下载和可用的）
./vendor/bin/dload show --all
```

### 构建自定义软件

```bash
# 使用配置文件构建自定义软件
./vendor/bin/dload build

# 使用特定配置文件构建
./vendor/bin/dload build --config=./custom-dload.xml
```

#### 构建选项

| 选项 | 说明 | 默认值 |
|--------|-------------|---------|
| `--config` | 配置文件路径 | ./dload.xml |

`build` 命令会执行配置文件中定义的构建动作，比如创建带有特定插件的自定义 RoadRunner 二进制文件。
想了解构建自定义 RoadRunner 的详细信息，请查看 [构建自定义 RoadRunner](#构建自定义-roadrunner) 部分。

## 配置指南

### 交互式配置

创建配置文件最简单的方式就是使用交互式 `init` 命令：

```bash
./vendor/bin/dload init
```

这个命令会：

- 引导你选择软件包
- 显示可用软件及其说明和仓库信息
- 生成格式正确并带有模式验证的 `dload.xml` 文件
- 优雅地处理现有配置文件

### 手动配置

在项目根目录创建 `dload.xml`：

```xml
<?xml version="1.0"?>
<dload xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
       xsi:noNamespaceSchemaLocation="https://raw.githubusercontent.com/php-internal/dload/refs/heads/1.x/dload.xsd"
       temp-dir="./runtime">
    <actions>
        <download software="rr" version="^2025.1" />
        <download software="temporal" />
        <download software="frontend" extract-path="frontend" />
    </actions>
</dload>
```

### 下载类型

DLoad 支持三种下载类型，它们决定了资源的处理方式：

#### 类型属性

```xml
<!-- 明确指定类型 -->
<download software="psalm" type="phar" />        <!-- 下载 .phar 而不解包 -->
<download software="frontend" type="archive" />  <!-- 强制压缩包解压 -->
<download software="rr" type="binary" />         <!-- 二进制文件专用处理 -->

<!-- 自动类型处理（推荐） -->
<download software="rr" />           <!-- 使用所有可用的处理器 -->
<download software="frontend" />     <!-- 基于软件配置的智能处理 -->
```

#### 默认行为（未指定类型）

当没有指定 `type` 时，DLoad 会自动使用所有可用的处理器：

- **二进制处理**：如果软件有 `<binary>` 部分，会进行二进制存在性和版本检查
- **文件处理**：如果软件有 `<file>` 部分且资源已下载，会在解包时处理文件
- **简单下载**：如果没有任何部分，则下载资源但不解包

```xml
<!-- 注册表列表 -->
<software name="complex-tool">
    <binary name="tool" pattern="/^tool-.*/" />
    <file pattern="/^config\..*/" extract-path="config" />
</software>

<!-- 动作列表 -->
<!-- 同时使用二进制和文件处理 -->
<download software="complex-tool" />
```

#### 明确类型的行为

| 类型      | 行为                                                     | 适用场景                       |
|-----------|--------------------------------------------------------------|--------------------------------|
| `binary`  | 提取匹配的可执行文件/文件，并平铺到目标目录中  | CLI 工具、可执行文件         |
| `phar`    | 下载 `.phar` 文件作为可执行文件**但不解包** | PHP 工具如 Psalm、PHPStan  |
| `archive` | **解包整个资源，保留其目录结构**                    | 多文件工具、前端产物、文档 |

> [!NOTE]
> 对于应该保持为 `.phar` 文件的 PHP 工具，使用 `type="phar"`。
> 使用 `type="archive"` 会解包甚至 `.phar` 压缩包。

> [!NOTE]
> 配置了 `<binary>` 时（无论是 `type="binary"` 还是未指定 `type`），永远不会选择操作系统安装包（`.deb`、`.rpm`、`.apk`、`.snap`、`.flatpak`、`.msi`、`.msix`、`.msixbundle`、`.appx`、`.appxbundle`、`.nupkg`、`.dmg`、`.pkg`）：DLoad 无法解包它们。DLoad 无法解包的格式的压缩包同样不会被选择——即 `.zip`、`.tar.gz`、`.tgz`、`.tar`、`.gz` 和 `.phar` 以外的已知压缩格式，例如 `.tar.xz`、`.tar.bz2`、`.zst`、`.7z` 或 `.rar`；没有已知压缩包扩展名的文件（例如普通二进制文件或 `.AppImage`）仍会被选择。如果某个发布版本只为当前主机提供这类资源，则会跳过它，改用更早的版本，范围限于满足版本约束的最新 10 个发布版本；要回溯更早的版本，请固定 `version`。

#### 解包压缩包（保留结构）

`type="archive"` 会将**整个**资源解包到 `extract-path`，保留压缩包内部的目录结构，而不是把匹配的文件平铺到单个目录中：

- 包裹整个压缩包的单个顶层目录会被剥离，类似 `tar --strip-components=1`（因此 `pkg-1.2.3/bin/app` 会落到 `bin/app`）。
- `<file>` 元素若存在，则作为**包含过滤器**（按文件名匹配）；省略它们即可提取全部内容。
- `<binary>` 若已配置，仅用于**定位**解包后目录树中的可执行文件（用于版本检查）并设置其可执行位——它不会被移出所在的子目录。

当文件之间通过相对路径相互引用时，这一点是必需的——例如某个二进制文件通过 `$ORIGIN/../lib` 的 rpath 解析共享库。平铺会破坏该引用；保留结构的解包会让 `bin/` 与 `lib/` 保持彼此相对的位置。

```xml
<!-- 自包含工具：一个二进制文件及其共享库，在 ./runtime 下保持嵌套 -->
<software name="Rapira" alias="rapira" description="用 PHP 编写的应用服务器" homepage="https://rapira.rs/">
    <repository type="github" uri="rapira-rs/rapira" asset-pattern="/^rapira-v.*-linux-.*/" />
    <binary name="rapira" />
</software>

<download software="rapira" type="archive" extract-path="./runtime" />
```

### 版本约束

使用类似 Composer 的版本约束：

```xml
<actions>
    <!-- 精确版本 -->
    <download software="rr" version="2.12.3" />
    
    <!-- 范围约束 -->
    <download software="temporal" version="^1.20.0" />
    <download software="dolt" version="~0.50.0" />
    <!-- 空格或逗号表示“与”，|| 表示“或”，连字符范围、通配符、排除 -->
    <download software="buf" version="^1.28 || ^2.0" />
    <download software="protoc" version="25.0 - 26.1" />
    <download software="mago" version="1.0.*, !=1.0.1" />
    
    <!-- 稳定性约束 -->
    <download software="tool" version="^1.0.0@beta" />

    <!-- 指定预发布版本：只匹配该版本，稳定性由其推断 -->
    <download software="rr" version="2025.1.0-rc.2" />
    <!-- 从某个预发布版本起：rc.1、rc.2、正式版 2025.1.0 及之后稳定性不低于 RC 的 2025.x -->
    <download software="rr" version="^2025.1.0-rc.1" />
    
    <!-- 功能版本（自动设置预览稳定性） -->
    <download software="experimental" version="^1.0.0-experimental" />
</actions>
```

约束中的预发布版本会为任何运算符设定最低稳定性，即使是 `<3.5.0-beta.2`；可用 `@alpha` 或 `@dev` 降低。不带编号的关键字也是边界，与 Composer 一致：`>2.0-beta` 会选中 `2.0.0-RC1` 和 `2.0.0`。带预发布或其他后缀的精确版本只匹配该标签：`2.0-beta` 不会选中 `2.0.0-beta.3` 或 `2.0.0`，`2.12.0-hotfix` 也不会选中 `2.12.0-hotfix.2`。大小写无关：`1.0.0-arm64` 匹配标签 `1.0.0-ARM64`，`^1.0-Linux` 会选中 `1.0.0-linux`。预发布版本可以像标签那样紧跟在版本号后面：`^2.0.0rc1`。

### 高级配置选项

```xml
<dload temp-dir="./runtime">
    <actions>
        <!-- 不同的解压路径 -->
        <download software="frontend" extract-path="public/assets" />
        <download software="config" extract-path="config" />
        
        <!-- 针对不同环境 -->
        <download software="prod-tool" version="^2.0.0@stable" />
        <download software="dev-tool" version="^2.0.0@beta" />
    </actions>
</dload>
```

### 版本注册表

解析版本意味着向 GitHub 或 GitLab 请求仓库的发布列表。DLoad 会把获取到的信息保存在本地的
**版本注册表**中：这是一个小型数据库，记录每个已知仓库的发布版本和资产，每个仓库一个 JSON 文件。
其中的版本永不过期，过期的只是仓库的*最近一次检查*：只要检查时间比 `cache-ttl` 更新，`dload get`
就直接从注册表返回结果，不会发出任何 API 请求。检查过期后，DLoad 只向 API 请求此后发布的版本，
通常只需一次请求。

发布页面仍然按需加载。首次运行只获取找到满足所需版本的发布所需的页面，更早的发布会在之后真正需要时再加载。

注册表默认启用，位于用户缓存目录（`$XDG_CACHE_HOME/dload`，Windows 下为 `%LOCALAPPDATA%\dload\cache`，
其他情况为 `~/.cache/dload`）：

```xml
<dload temp-dir="./runtime" cache-dir="./runtime/dload-cache" cache-ttl="3600">
    <actions>
        <download software="rr" />
    </actions>
</dload>
```

| 属性        | 环境变量           | 默认值       | 含义                                         |
|-------------|--------------------|--------------|----------------------------------------------|
| `cache-dir` | `DLOAD_CACHE_DIR`  | 用户缓存目录 | 版本注册表所在目录。                         |
| `cache-ttl` | `DLOAD_CACHE_TTL`  | `600`        | 最近一次检查保持有效的秒数。`0` 表示禁用注册表。 |

环境变量优先于 `dload.xml` 中的属性，命令行选项优先于两者。

```bash
# 即使最近一次检查仍然有效，也强制检查仓库是否有新发布
./vendor/bin/dload get rr --refresh

# 忘记某个软件所使用的仓库，或清空整个注册表
./vendor/bin/dload cache:clear rr
./vendor/bin/dload cache:clear --force
```

> [!NOTE]
> 注册表只保存发布的元数据：标签、名称和资产下载链接。下载不会经过注册表，也不会保存任何凭据，
> 因此该目录可以自由共享或放入 CI 缓存。若因网络错误或 API 速率限制导致检查失败，会使用已保存的发布；
> 从未见过的仓库仍会明确报错。若某个已保存发布的资产在上游已被删除，下载失败后它会立即从注册表中移除，
> 并在本次运行放弃之前重新获取发布列表。
> GitHub 的草稿发布永远不会被提供；注册表只以隐藏占位符的形式保存其标签，用于占据列表中的位置。若提供方将某个发布插入到列表开头以下的位置，例如 GitLab 中 `released_at` 被回填的发布，检查不会发现它；请对该软件运行 `cache:clear` 以获取它。

在 GitHub Actions 中可以在多次工作流运行之间保留该目录，这样每次运行只为上次运行之后发布的版本消耗速率限制：

```yaml
- name: Restore DLoad version registry
  uses: actions/cache@v4
  with:
    path: ./runtime/dload-cache
    key: dload-registry-${{ github.run_id }}
    restore-keys: dload-registry-

- run: ./vendor/bin/dload get
  env:
    DLOAD_CACHE_DIR: ./runtime/dload-cache
```

键中的 `github.run_id` 使每次运行都保存自己的注册表，而 `restore-keys` 让下一次运行从最新的注册表开始。
同一工作流中并行运行的作业彼此看不到缓存，因为 `actions/cache` 在作业结束时才保存缓存。

## 构建自定义 RoadRunner

DLoad 支持使用 Velox 构建工具来构建自定义 RoadRunner 二进制文件。当你需要包含特定插件组合的 RoadRunner，而这些组合在预构建版本中不可用时，这功能就很有用了。

### 构建动作配置

```xml
<actions>
    <!-- 使用本地 velox.toml 的基础配置 -->
    <velox config-file="./velox.toml" />
    
    <!-- 带有特定版本 -->
    <velox config-file="./velox.toml" 
          velox-version="2025.1.1"
          golang-version="^1.22"
          roadrunner-ref="2024.1.5"
          binary-path="./bin/rr"
          debug="true" />
</actions>
```

### Velox 动作属性

| 属性 | 说明 |
|-----------|-------------|
| `velox-version` | 使用的 Velox 构建工具的版本约束 |
| `golang-version` | 构建 RoadRunner 所需的 Go 版本约束 |
| `roadrunner-ref` | 用作构建基础的 RoadRunner Git 引用（标签、提交或分支） |
| `config-file` | 基础配置文件路径，可能与远程 API 响应或其他源合并 |
| `binary-path` | 构建的 RoadRunner 二进制文件输出路径。文件扩展名根据操作系统自动添加（Windows 下为 `.exe`）。默认为当前工作目录 |
| `debug` | 使用调试符号构建 RoadRunner，以便使用 pprof 进行性能分析（布尔值，默认为 `false`） |

### 构建流程

DLoad 会自动处理构建过程：

1. **Golang 检查**：验证 Go 是否全局安装（必需依赖）
2. **Velox 准备**：使用全局安装的 Velox、本地下载版本，或者在需要时自动下载
3. **配置**：将你的本地 velox.toml 复制到构建目录
4. **构建**：使用指定配置执行 `vx build` 命令
5. **安装**：将构建好的二进制文件移动到目标位置并设置可执行权限
6. **清理**：删除临时构建文件

> [!NOTE]
> DLoad 需要在你的系统上全局安装 Go (Golang)。它不会下载或管理 Go 的安装。

### 配置文件生成

你可以使用 https://build.roadrunner.dev/ 上的在线构建器来生成 `velox.toml` 配置文件。

关于 Velox 配置选项和示例的详细文档，请访问 https://docs.roadrunner.dev/docs/customization/build

这个网页界面帮助你选择插件，并为你的自定义 RoadRunner 构建生成合适的配置。

### 使用下载的 Velox

你可以将 Velox 作为构建过程的一部分下载，而不是依赖全局安装的版本：

```xml
<actions>
    <download software="velox" extract-path="bin" version="2025.1.1" />
    <velox config-file="velox.toml"
          golang-version="^1.22"
          roadrunner-ref="2024.1.5" />
</actions>
```

这样可以确保在不同环境和团队成员之间使用一致的 Velox 版本。

### DLoad 配置

```xml
<?xml version="1.0"?>
<dload xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
       xsi:noNamespaceSchemaLocation="https://raw.githubusercontent.com/php-internal/dload/refs/heads/1.x/dload.xsd">
    <actions>
        <velox config-file="./velox.toml" 
              velox-version="^1.4.0"
              golang-version="^1.22"
              roadrunner-ref="2024.1.5"
              binary-path="./bin/rr" />
    </actions>
</dload>
```

### 构建 RoadRunner

```bash
# 使用 velox.toml 配置构建 RoadRunner
./vendor/bin/dload build

# 使用特定配置文件构建
./vendor/bin/dload build --config=custom-rr.xml
```

构建好的 RoadRunner 二进制文件只会包含你在 `velox.toml` 文件中指定的插件，这样能减少二进制文件大小并提升特定用例的性能。

## 自定义软件注册表

### 定义软件

```xml
<dload>
    <registry overwrite="false">
        <!-- 二进制可执行文件 -->
        <software name="RoadRunner" alias="rr" 
                  homepage="https://roadrunner.dev"
                  description="高性能应用服务器">
            <repository type="github" uri="roadrunner-server/roadrunner" asset-pattern="/^roadrunner-.*/" />
            <binary name="rr" pattern="/^roadrunner-.*/" />
        </software>

        <!-- 包含文件的压缩包 -->
        <software name="frontend" description="前端资源">
            <repository type="github" uri="my-org/frontend" asset-pattern="/^artifacts.*/" />
            <file pattern="/^.*\.js$/" />
            <file pattern="/^.*\.css$/" />
        </software>

        <!-- 混合：二进制文件 + 普通文件 -->
        <software name="development-suite" description="完整开发工具集">
            <repository type="github" uri="my-org/dev-tools" />
            <binary name="cli-tool" pattern="/^cli-tool.*/" />
            <file pattern="/^config\.yml$/" extract-path="config" />
            <file pattern="/^templates\/.*/" extract-path="templates" />
        </software>

        <!-- PHAR 工具 -->
        <software name="psalm" description="静态分析工具">
            <repository type="github" uri="vimeo/psalm" />
            <binary name="psalm.phar" pattern="/^psalm\.phar$/" />
        </software>

        <!-- GitLab 仓库 -->
        <software name="My cool project" alias="cool-project"
              homepage="https://gitlab.com/path/to/my/repository"
              description="">
            <repository type="gitlab" uri="path/to/my/repository" asset-pattern="/^cool-.*/" />
            <binary name="cool" pattern="/^cool-.*/" />
        </software>

        <!-- 使用 release-please 标签（如 `cli-v1.2.0`）的 monorepo -->
        <software name="my-cli" description="monorepo 中的 CLI 组件">
            <repository type="github" uri="my-org/monorepo" tag-prefix="cli-" asset-pattern="/^cli-.*/" />
            <binary name="cli" pattern="/^cli-.*/" />
        </software>
    </registry>
</dload>
```

### 软件要素

#### 仓库配置

- **type**："github" 或 "gitlab"
- **uri**：仓库路径（例如 "username/repo"），或仓库在自托管服务器上的 URL，参见 [自托管服务器](#自托管服务器)
- **asset-pattern**：匹配发布资源的正则表达式模式
- **tag-prefix**：发布标签中版本号之前的文本，例如 `bun-v1.4.2` 中的 `bun-`。标签不以它开头的发布会被忽略，因此对于按组件打标签的 monorepo（release-please），只会使用选定的组件

#### 二进制要素

- **name**：用于引用的二进制文件名；必须是文件名，而不是路径
- **pattern**：匹配资源中二进制文件的正则表达式模式
- **version-command**：让二进制文件输出版本的参数，例如 `--version`；未设置时不检查版本。
  参数会原样传给二进制文件，不经过 shell：引号和管道不会被解释。
  在 Composer 包的条目中只能是单个选项（如 `--version`）或 `version`
- 自动处理操作系统/架构过滤

#### 文件要素

- **pattern**：匹配文件的正则表达式模式
- **rename**：可选，匹配文件的新名称；必须是文件名，而不是路径。除非新名称已以该扩展名结尾，否则会追加匹配文件的扩展名
- **extract-path**：可选的解压目录
- 在任何系统上都能工作（无操作系统/架构过滤）

### 自托管服务器

位于 GitHub Enterprise Server、自托管 GitLab 或任何其他本地部署实例上的仓库，在 `uri` 中用它的 URL 指定，
而不是 `github.com` / `gitlab.com` 上的路径：

```xml
<registry>
    <software name="Tool" alias="tool">
        <repository type="github" uri="https://ghe.example.com/my-org/tool" />
    </software>
    <software name="Other" alias="other">
        <repository type="gitlab" uri="https://gitlab.example.com:8443/group/subgroup/other" />
    </software>
</registry>
```

- URL 的协议、主机和端口即服务器，路径即仓库：GitHub 为 `owner/repo`，GitLab 为包含子组的完整项目路径。
  末尾的 `/` 和 `.git` 后缀会被忽略，因此克隆 URL 也可以使用。指向仓库内部页面的 URL（`/releases`、`/-/tags`）会报错。
- 协议是必需的：`ghe.example.com/my-org/tool` 不是 URL，dload 永远不会从中取得服务器。
- 公共主机的 URL（`https://github.com/owner/repo`、`https://gitlab.com/group/project`）表示公共主机，与普通路径相同。
- GitHub Enterprise Server 的 API 位于 `{server}/api/v3`，GitLab 的 API 位于 `{server}/api/v4`。
  不支持安装在相对 URL 根路径下的 GitLab（`https://example.com/gitlab/...`）。

每个服务器的令牌通过以其命名的环境变量声明：`DLOAD_TOKEN_` 后接大写的主机，其中点替换为 `_`，
连字符替换为 `__`；非默认端口跟在 `___` 之后。IPv6 地址以 `_` 开头并列出全部八个分组。每个服务器都有
自己的变量名，因此 `ghe.example.com` 和 `ghe-example.com` 永远不会共用令牌。协议不属于变量名的一部分。

| 服务器                    | 令牌变量                                        |
|---------------------------|-------------------------------------------------|
| `github.com`              | `DLOAD_TOKEN_GITHUB_COM`，其次是 `GITHUB_TOKEN` |
| `gitlab.com`              | `DLOAD_TOKEN_GITLAB_COM`，其次是 `GITLAB_TOKEN` |
| `ghe.example.com`         | `DLOAD_TOKEN_GHE_EXAMPLE_COM`                   |
| `git-lab.example.com`     | `DLOAD_TOKEN_GIT__LAB_EXAMPLE_COM`              |
| `gitlab.example.com:8443` | `DLOAD_TOKEN_GITLAB_EXAMPLE_COM___8443`         |
| `http://[::1]:8080`       | `DLOAD_TOKEN__0_0_0_0_0_0_0_1___8080`           |

```bash
DLOAD_TOKEN_GHE_EXAMPLE_COM=your_token_here ./vendor/bin/dload get
```

配置无法选择读取哪个变量，因此第三方的 `dload.xml` 无法把你的令牌发送到任何地方。`GITHUB_TOKEN` 和 `GITLAB_TOKEN`
永远不会发送到自托管服务器，而某个服务器的令牌只会发送到与之完全一致的协议、主机和端口，服务器重定向到其他地址时令牌会被丢弃。

允许使用普通的 `http`，例如用于测试中的本地模拟 API（`uri="http://127.0.0.1:8080/owner/repo"`），但令牌
只会通过它发送到 `localhost`、`127.0.0.0/8` 和 `[::1]`。

### 来自 Composer 包的软件

框架或 CMS 可以随包附带它所需二进制文件的定义，这样使用它的项目就不必把这些定义复制到自己的 `dload.xml` 中。
包在其 `composer.json` 中指向包内的一个 XML 文件：

```json
{
    "extra": {
        "dload": {
            "registry": "resources/dload.xml"
        }
    }
}
```

该文件采用 `dload.xml` 格式，因此 IDE 可以为其提供补全和校验；只会读取其中的 `<registry>` 部分。
它可以是专用文件，也可以是包自身的 `dload.xml`。请将其保留在包的 dist 中：不要对它使用 `export-ignore`。

```xml
<dload xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
       xsi:noNamespaceSchemaLocation="https://raw.githubusercontent.com/php-internal/dload/refs/heads/1.x/dload.xsd">
    <registry>
        <software name="GitHub CLI" alias="gh">
            <repository type="github" uri="cli/cli" asset-pattern="/^gh_.*/" />
            <binary name="gh" pattern="/^gh(\.exe)?$/" />
        </software>
    </registry>
</dload>
```

DLoad 在已加载的 `dload.xml` 旁边查找 `composer.json`（没有 `dload.xml` 时在工作目录中查找），并从
`vendor/composer/installed.json` 读取已安装的包（会遵循 `COMPOSER_VENDOR_DIR` 和 `config.vendor-dir`，仅支持 Composer 2）。
无论是 Composer 包、PHAR 还是二进制文件，其行为都相同。

- **谁可以声明**：根包及其直接依赖（`require`、`require-dev`）。传递依赖不能添加软件。
- **文件可以放在哪里**：只能在包内部。通过 `..`、绝对路径或符号链接指向包外的路径会被拒绝。不支持远程文件。
- **优先级**：`dload.xml` > 官方注册表 > 包。包永远不会替换另外两者中的条目；
  当官方注册表遮蔽了正在下载的某个包条目且指向不同的仓库时，DLoad 会发出警告。
- **显式选择**：`<package>#<id>` 选择某个包的条目，无论它被什么遮蔽（没有 `name` 的根包使用 `__root__#<id>`）：
  `dload get acme/framework#gh:^2.0` 或 `<download software="acme/framework#gh" />`。
- **多个包使用同一个 id**：指向相同仓库的包彼此一致，无需报告。
  否则根包优先，然后按 `require` 和 `require-dev` 中的顺序选择包，
  并且下载该 id 时会列出所有可供选择的 `<package>#<id>`。
- **有问题的声明**会以警告形式报告并被跳过；它们永远不会使 DLoad 停止运行。包括：文件不存在、XML 无效、
  必填属性为空、需要文件名的地方写了路径、无效的正则表达式、既不是单个选项（如 `--version`）也不是 `version` 的 `version-command`，以及包含 `#`、`:` 或首尾有空格的 id。
- **关闭**：`<registry from-packages="false">` 丢弃来自包的软件并保留官方注册表；
  `<registry overwrite="true">` 两者都丢弃。

`dload software` 会显示每个条目的来源：`official`、`dload.xml` 或包名。遮盖了其他条目的条目会在 `Shadows:` 中列出它们，包中的条目以 `<package>#<id>` 形式显示；`dload show <id>` 会在 `Source:` 中显示来源。

## 使用场景

### 开发环境配置

```bash
# 新开发者的一次性配置
composer install
./vendor/bin/dload init  # 仅第一次需要
./vendor/bin/dload get
```

### 新项目创建

```bash
# 使用 DLoad 开始新项目
composer init
composer require internal/dload
./vendor/bin/dload init
./vendor/bin/dload get
```

### CI/CD 集成

```yaml
# GitHub Actions
- name: Download tools
  run: GITHUB_TOKEN=${{ secrets.GITHUB_TOKEN }} ./vendor/bin/dload get
```

### 跨平台团队协作

每个开发者都能获得适合其系统的正确二进制文件：

```xml
<actions>
    <download software="rr" />        <!-- Linux 系统获得 Linux 二进制文件，Windows 系统获得 Windows .exe -->
    <download software="temporal" />   <!-- macOS 系统获得 macOS 二进制文件等 -->
</actions>
```

### PHAR 工具管理

```xml
<actions>
    <!-- 下载为可执行的 .phar 文件 -->
    <download software="psalm" type="phar" />
    <download software="phpstan" type="phar" />
    
    <!-- 改为解压内容 -->
    <download software="psalm" type="archive" />  <!-- 解包 psalm.phar -->
</actions>
```

### 前端资源分发

```xml
<software name="ui-kit">
    <repository type="github" uri="company/ui-components" />
    <file pattern="/^dist\/.*/" extract-path="public/components" />
</software>

<actions>
    <download software="ui-kit" type="archive" />
</actions>
```

## API 速率限制

使用个人访问令牌来避免速率限制：

```bash
GITHUB_TOKEN=your_token_here ./vendor/bin/dload get
GITLAB_TOKEN=your_token_here ./vendor/bin/dload get
```

在 CI/CD 环境变量中添加此配置，以便自动下载。

`DLOAD_TOKEN_GITHUB_COM` 和 `DLOAD_TOKEN_GITLAB_COM` 优先于 `GITHUB_TOKEN` 和 `GITLAB_TOKEN`，
当这些名称已被其他工具占用时很有用。自托管服务器有各自的变量，参见 [自托管服务器](#自托管服务器)。

## 失败报告

只要有一个请求的包未能安装，`dload get` 就以非零代码退出，并打印每次失败下载的原因：API 错误（无效令牌、
速率限制耗尽、仓库不存在）、匹配的发布数量、每个已检查发布包含的资产，以及拒绝它们的过滤条件。

如果软件配置了多个 `<repository>`，失败的仓库（API 错误、没有合适的发布或资产、无效的 `uri` 或未知的 `type`）
会记入报告，DLoad 随后尝试下一个仓库。

```
 Failed to download `rr` 
Requested: version `any`, OS `linux`, architecture `amd64`, minimum stability `stable`, asset type `any`.
Tried 1 repository(ies):
  1) github `roadrunner-server/roadrunner`
    GitHub API rejected the credentials (HTTP 401: Bad credentials).
    The API token from the GITHUB_TOKEN environment variable is invalid, expired or revoked. Provide a valid
    token or unset the variable to use anonymous access.

1 of 1 download(s) failed.
```

使用 `-vvv` 运行可同时获得堆栈跟踪和完整的请求日志。

## Gitlab CI 配置

在 Gitlab 中创建发布时，请确保通过包管理器将构建产物上传到发布页面。
这可以通过 Gitlab CLI 和 `glab release upload --use-package-registry` 命令轻松完成。

```yaml
# .gitlab-ci.yml

Build artifacts:
  stage: push
  script:
    - mkdir bin
    - echo "Mock binary for darwin arm" > bin/cool-darwin-arm64
    - echo "Mock binary for darwin amd" > bin/cool-darwin-amd64
    - echo "Mock binary for linux arm" > bin/cool-linux-arm64
    - echo "Mock binary for linux amd" > bin/cool-linux-amd64
  artifacts:
    expire_in: 2 hours
    paths:
      - $CI_PROJECT_DIR/bin/cool-*
  rules:
    - if: $CI_COMMIT_TAG

Release artifacts:
    stage: deploy
    image: gitlab/glab:latest
    needs: [ "Build artifacts" ]
    script:
        - glab auth login --job-token $CI_JOB_TOKEN --hostname $CI_SERVER_HOST
        - glab release upload --use-package-registry "$CI_COMMIT_TAG" ./bin/*
    rules:
        - if: $CI_COMMIT_TAG
```

## Agent 技能

DLoad 自带 `dload-fetch-tool` [Agent Skill](https://agentskills.io)，供 Claude Code、Codex 等编程智能体使用：借助它，智能体可以把 GitHub 或 GitLab 发布中的工具下载到项目中、将其添加到 `dload.xml`、修复选错资源文件的下载，并在 CI 中配置版本注册表。

安装 Composer 插件 [llm/skills](https://github.com/roxblnfk/skills)：

```bash
composer require --dev llm/skills
```

每次执行 `composer install` 和 `update` 时，插件都会把项目各个包的技能复制到 `.agents/skills/`，因此它们与已安装的 DLoad 版本保持一致。
首次运行时，它会提议把技能链接到项目已有的智能体目录中，例如 Claude Code 的 `.claude/skills/`。

### 手动配置技能

如果你跳过了首次运行时的提示，或使用 `--no-interaction` 安装，请在 `composer.json` 旁边创建 `skills.json` 并运行 `composer skills:update`。
如果 `.claude/skills/` 中已有文件，需要先将其移走。

```json
{"aliases": [".claude/skills"]}
```

`composer skills:show` 会列出找到的技能及其来源。

## 参与贡献

欢迎贡献！你可以提交拉取请求来：

- 向预定义注册表添加新软件
- 改进 DLoad 功能  
- 增强文档并将其翻译为[其他语言](https://github.com/php-internal/guidelines/blob/main/how-to-translate-readme-docs.md)

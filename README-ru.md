<div align="center">

![DLoad](./resources/logo.svg)

</div>

<p align="center">Скачивай артефакты на раз</p>

<div align="center">

[![Sponsor](https://img.shields.io/static/v1?style=for-the-badge&label=&message=Sponsor&logo=boosty&logoColor=white&color=%23EA4AAA)](https://boosty.to/roxblnfk)

[![Psalm Level](https://shepherd.dev/github/php-internal/dload/level.svg)](https://shepherd.dev/github/php-internal/dload)
[![Type Coverage](https://shepherd.dev/github/php-internal/dload/coverage.svg)](https://shepherd.dev/github/php-internal/dload)
[![Mutation testing badge](https://img.shields.io/endpoint?style=flat&url=https%3A%2F%2Fbadge-api.stryker-mutator.io%2Fgithub.com%2Fphp-internal%2Fdload%2F1.x)](https://dashboard.stryker-mutator.io/reports/github.com/php-internal/dload/1.x)
[![Codecov](https://codecov.io/gh/php-internal/dload/branch/1.x/graph/badge.svg)](https://app.codecov.io/gh/php-internal/dload/tree/1.x)
[![Vibe Index](https://img.shields.io/static/v1?label=Vibe+Index&message=3.0&color=1fb5a9&style=flat&logo=data%3Aimage%2Fsvg%2Bxml%3Bbase64%2CPHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0iI2ZmZiI%2BPHBhdGggZD0iTTkgNCBROSAxMyAxOCAxMyBROSAxMyA5IDIyIFE5IDEzIDAgMTMgUTkgMTMgOSA0IFoiLz48cGF0aCBkPSJNMTkgMSBRMTkgNiAyNCA2IFExOSA2IDE5IDExIFExOSA2IDE0IDYgUTE5IDYgMTkgMSBaIi8%2BPHBhdGggZD0iTTIwIDE0IFEyMCAxOCAyNCAxOCBRMjAgMTggMjAgMjIgUTIwIDE4IDE2IDE4IFEyMCAxOCAyMCAxNCBaIi8%2BPC9zdmc%2B)](https://github.com/roxblnfk/action-vibe-index)

</div>

<br />

DLoad упрощает загрузку и управление бинарными артефактами в ваших проектах. Отлично подходит для dev-окружений, которым нужны специфические инструменты вроде RoadRunner, Temporal или собственные бинарники.

[![English readme](https://img.shields.io/badge/README-English%20%F0%9F%87%BA%F0%9F%87%B8-moccasin?style=flat-square)](README.md)
[![Chinese readme](https://img.shields.io/badge/README-%E4%B8%AD%E6%96%87%20%F0%9F%87%A8%F0%9F%87%B3-moccasin?style=flat-square)](README-zh.md)
[![Russian readme](https://img.shields.io/badge/README-Русский%20%F0%9F%87%B7%F0%9F%87%BA-moccasin?style=flat-square)](README-ru.md)
[![Spanish readme](https://img.shields.io/badge/README-Español%20%F0%9F%87%AA%F0%9F%87%B8-moccasin?style=flat-square)](README-es.md)

## Зачем нужен DLoad?

DLoad решает распространённую проблему в PHP-проектах: как распространять и устанавливать нужные бинарные инструменты и ресурсы вместе с PHP-кодом.

С DLoad вы можете:

- Автоматически скачивать необходимые инструменты при инициализации проекта
- Обеспечить использование одинаковых версий инструментов всей командой
- Упростить онбординг через автоматизацию настройки окружения
- Управлять кроссплатформенной совместимостью без ручной настройки
- Хранить бинарники и ресурсы отдельно от системы контроля версий

### Содержание

- [Начало работы](#начало-работы)
    - [Установка](#установка)
    - [Быстрый старт](#быстрый-старт)
- [Использование в командной строке](#использование-в-командной-строке)
    - [Инициализация конфигурации](#инициализация-конфигурации)
    - [Загрузка ПО](#загрузка-по)
    - [Просмотр ПО](#просмотр-по)
    - [Сборка кастомного ПО](#сборка-кастомного-по)
- [Руководство по конфигурации](#руководство-по-конфигурации)
    - [Интерактивная конфигурация](#интерактивная-конфигурация)
    - [Ручная конфигурация](#ручная-конфигурация)
    - [Типы загрузки](#типы-загрузки)
    - [Ограничения версий](#ограничения-версий)
    - [Расширенные настройки](#расширенные-настройки)
    - [Реестр версий](#реестр-версий)
- [Сборка кастомного RoadRunner](#сборка-кастомного-roadrunner)
    - [Настройка действия сборки](#настройка-действия-сборки)
    - [Атрибуты Velox-действия](#атрибуты-velox-действия)
    - [Процесс сборки](#процесс-сборки)
    - [Генерация конфигурационного файла](#генерация-конфигурационного-файла)
    - [Использование скачанного Velox](#использование-скачанного-velox)
    - [Конфигурация DLoad](#конфигурация-dload)
    - [Сборка RoadRunner](#сборка-roadrunner)
- [Пользовательский реестр ПО](#пользовательский-реестр-по)
    - [Определение ПО](#определение-по)
    - [Элементы ПО](#элементы-по)
    - [Собственные серверы](#собственные-серверы)
    - [ПО из Composer-пакетов](#по-из-composer-пакетов)
- [Сценарии использования](#сценарии-использования)
    - [Настройка среды разработки](#настройка-среды-разработки)
    - [Настройка нового проекта](#настройка-нового-проекта)
    - [Интеграция с CI/CD](#интеграция-с-cicd)
    - [Кроссплатформенные команды](#кроссплатформенные-команды)
    - [Управление PHAR-инструментами](#управление-phar-инструментами)
    - [Распространение фронтенд-ресурсов](#распространение-фронтенд-ресурсов)
- [Ограничения API](#ограничения-api)
- [Отчёт об ошибках](#отчёт-об-ошибках)
- [Конфигурация Gitlab CI](#конфигурация-gitlab-ci)
- [Скиллы для агентов](#скиллы-для-агентов)
    - [Ручная настройка](#ручная-настройка)
- [Участие в разработке](#участие-в-разработке)


## Начало работы

### Установка

```bash
composer require internal/dload
```

[![PHP](https://img.shields.io/packagist/php-v/internal/dload.svg?style=flat-square&logo=php)](https://packagist.org/packages/internal/dload)
[![Latest Version on Packagist](https://img.shields.io/packagist/v/internal/dload.svg?style=flat-square&logo=packagist)](https://packagist.org/packages/internal/dload)
[![License](https://img.shields.io/packagist/l/internal/dload.svg?style=flat-square)](LICENSE.md)
[![Total DLoads](https://img.shields.io/packagist/dt/internal/dload.svg?style=flat-square)](https://packagist.org/packages/internal/dload/stats)

DLoad отправляет HTTP-запросы через Guzzle 7 или Symfony HttpClient 6.4+, если один из них установлен в проекте, а иначе — через потоки PHP. Этому запасному варианту нужен включённый `allow_url_fopen`, а для HTTPS — ещё и расширение `ext-openssl`; он учитывает переменные окружения `http_proxy`, `https_proxy` и `no_proxy`. Автономный бинарь поставляется с Guzzle.

### Быстрый старт

1. **Установите DLoad через Composer**:

    ```bash
    composer require internal/dload
    ```

Альтернативно можно скачать последний релиз с [GitHub releases](https://github.com/php-internal/dload/releases).

2. **Создайте конфигурационный файл интерактивно**:

    ```bash
    ./vendor/bin/dload init
    ```

    Эта команда проведёт вас через выбор пакетов ПО и создаст файл конфигурации `dload.xml`. Можно также создать его вручную:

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

3. **Скачайте настроенное ПО**:

    ```bash
    ./vendor/bin/dload get
    ```

4. **Интегрируйте с Composer** (опционально):

    ```json
    {
        "scripts": {
            "post-update-cmd": "dload get --no-interaction -v || \"echo can't dload binaries\""
        }
    }
    ```

## Использование в командной строке

### Инициализация конфигурации

```bash
# Создать конфигурационный файл интерактивно
./vendor/bin/dload init

# Создать конфигурацию в определённом месте
./vendor/bin/dload init --config=./custom-dload.xml

# Создать минимальную конфигурацию без запросов
./vendor/bin/dload init --no-interaction

# Перезаписать существующую конфигурацию без подтверждения
./vendor/bin/dload init --overwrite
```

### Загрузка ПО

```bash
# Загрузить из конфигурационного файла
./vendor/bin/dload get

# Загрузить конкретные пакеты
./vendor/bin/dload get rr temporal

# Загрузить с указанием конкретных версий
./vendor/bin/dload get rr:2025.1.0 dolt:1.44.1 temporal:1.*@alpha

# Загрузить с дополнительными опциями
./vendor/bin/dload get rr --stability=beta --force
```

#### Опции загрузки

| Опция | Описание | По умолчанию |
|-------|----------|--------------|
| `--path` | Папка для хранения бинарников | Текущая папка |
| `--arch` | Целевая архитектура (amd64, arm64) | Архитектура системы |
| `--os` | Целевая ОС (linux, alpine, darwin, windows, android) | Текущая ОС |
| `--stability` | Стабильность релиза (stable, beta) | stable |
| `--config` | Путь к конфигурационному файлу | ./dload.xml |
| `--force`, `-f` | Принудительная загрузка даже если бинарник уже есть | false |
| `--refresh`, `-r` | Проверить репозитории на новые релизы, даже если реестр версий ещё свежий | false |
| `--quiet`, `-q` | Подавить вывод; если загружать нечего, завершиться с кодом 0 вместо ошибки | false |

### Просмотр ПО

```bash
# Показать доступные пакеты ПО
./vendor/bin/dload software

# Показать загруженное ПО
./vendor/bin/dload show

# Показать детали конкретного ПО
./vendor/bin/dload show rr

# Показать всё ПО (загруженное и доступное)
./vendor/bin/dload show --all
```

### Сборка кастомного ПО

```bash
# Собрать кастомное ПО используя конфигурационный файл
./vendor/bin/dload build

# Собрать с определённым конфигурационным файлом
./vendor/bin/dload build --config=./custom-dload.xml
```

#### Опции сборки

| Опция | Описание | По умолчанию |
|-------|----------|--------------|
| `--config` | Путь к конфигурационному файлу | ./dload.xml |

Команда `build` выполняет действия сборки, определённые в вашем конфигурационном файле, например создание кастомных бинарников RoadRunner с определёнными плагинами.
Подробную информацию о сборке кастомного RoadRunner смотрите в разделе [Сборка кастомного RoadRunner](#сборка-кастомного-roadrunner).

## Руководство по конфигурации

### Интерактивная конфигурация

Простейший способ создать конфигурационный файл — использовать интерактивную команду `init`:

```bash
./vendor/bin/dload init
```

Она:

- Проведёт вас через выбор пакетов ПО
- Покажет доступное ПО с описаниями и репозиториями
- Сгенерирует правильно отформатированный файл `dload.xml` с валидацией схемы
- Аккуратно обработает существующие конфигурационные файлы

### Ручная конфигурация

Создайте `dload.xml` в корне проекта:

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

### Типы загрузки

DLoad поддерживает три типа загрузки, которые определяют способ обработки ресурсов:

#### Атрибут типа

```xml
<!-- Явное указание типа -->
<download software="psalm" type="phar" />        <!-- Скачать .phar без распаковки -->
<download software="frontend" type="archive" />  <!-- Принудительно извлечь архив -->
<download software="rr" type="binary" />         <!-- Обработка бинарников -->

<!-- Автоматическая обработка типа (рекомендуется) -->
<download software="rr" />           <!-- Использует все доступные обработчики -->
<download software="frontend" />     <!-- Умная обработка на основе конфига ПО -->
```

#### Поведение по умолчанию (тип не указан)

Когда `type` не указан, DLoad автоматически применяет все доступные обработчики:

- **Обработка бинарников**: Если у ПО есть секция `<binary>`, выполняет проверку наличия и версии бинарника
- **Обработка файлов**: Если у ПО есть секция `<file>` и ресурс загружен, обрабатывает файлы во время распаковки
- **Простая загрузка**: Если секций нет, загружает ресурс без распаковки

```xml
<!-- в реестре -->
<software name="complex-tool">
    <binary name="tool" pattern="/^tool-.*/" />
    <file pattern="/^config\..*/" extract-path="config" />
</software>

<!-- в действиях -->
<!-- Использует обработку и бинарников, и файлов -->
<download software="complex-tool" />
```

#### Поведение при явном указании типа

| Тип       | Поведение                                                      | Случаи использования           |
|-----------|----------------------------------------------------------------|--------------------------------|
| `binary`  | Извлекает совпавший исполняемый файл/файлы, раскладывая их плоско в папку назначения | CLI-инструменты, исполняемые файлы |
| `phar`    | Загружает `.phar` файлы как исполняемые **без распаковки**    | PHP-инструменты вроде Psalm, PHPStan |
| `archive` | **Распаковывает весь ассет целиком, сохраняя структуру каталогов** | Многофайловые инструменты, фронтенд-сборки, документация |

> [!NOTE]
> Используйте `type="phar"` для PHP-инструментов, которые должны остаться как `.phar` файлы.
> Использование `type="archive"` распакует даже `.phar` архивы.

> [!NOTE]
> Если задан `<binary>` — с `type="binary"` или без `type`, — пакеты ОС (`.deb`, `.rpm`, `.apk`, `.snap`, `.flatpak`, `.msi`, `.msix`, `.msixbundle`, `.appx`, `.appxbundle`, `.nupkg`, `.dmg`, `.pkg`) никогда не выбираются: DLoad не умеет их распаковывать. Не выбираются и архивы форматов, которые DLoad не распаковывает, — известные форматы архивов, кроме `.zip`, `.tar.gz`, `.tgz`, `.tar`, `.gz` и `.phar`, например `.tar.xz`, `.tar.bz2`, `.zst`, `.7z` или `.rar`; файл без известного расширения архива, такой как обычный бинарник или `.AppImage`, по-прежнему выбирается. Релиз, в котором для хоста есть только такие ассеты, пропускается ради более старого — среди 10 новейших релизов, удовлетворяющих ограничению версии; чтобы уйти дальше в прошлое, закрепите `version`.

#### Распаковка архива с сохранением структуры

`type="archive"` распаковывает **весь** ассет в `extract-path`, сохраняя внутреннюю структуру каталогов архива, а не сплющивая совпавшие файлы в одну папку:

- Единственный верхний каталог, оборачивающий весь архив, срезается — как `tar --strip-components=1` (поэтому `pkg-1.2.3/bin/app` попадёт в `bin/app`).
- Элементы `<file>`, если заданы, работают как **include-фильтр** (сопоставление по имени файла); опустите их, чтобы извлечь всё.
- `<binary>`, если задан, используется **только чтобы найти** исполняемый файл в распакованном дереве (для проверки версии) и выставить ему бит выполнения — он не выносится из своего подкаталога.

Это необходимо, когда файлы ссылаются друг на друга по относительному пути — например, бинарник, который находит разделяемую библиотеку через rpath `$ORIGIN/../lib`. Сплющивание сломало бы эту связь; распаковка с сохранением структуры оставляет `bin/` и `lib/` на своих местах друг относительно друга.

```xml
<!-- Самодостаточный инструмент: бинарник и его разделяемая библиотека, вложенность сохраняется под ./runtime -->
<software name="Rapira" alias="rapira" description="Сервер приложений на PHP" homepage="https://rapira.rs/">
    <repository type="github" uri="rapira-rs/rapira" asset-pattern="/^rapira-v.*-linux-.*/" />
    <binary name="rapira" />
</software>

<download software="rapira" type="archive" extract-path="./runtime" />
```

### Ограничения версий

Используйте ограничения версий в стиле Composer:

```xml
<actions>
    <!-- Точная версия -->
    <download software="rr" version="2.12.3" />
    
    <!-- Диапазонные ограничения -->
    <download software="temporal" version="^1.20.0" />
    <download software="dolt" version="~0.50.0" />
    <!-- И через пробел или запятую, ИЛИ через ||, диапазоны через дефис, маски, исключения -->
    <download software="buf" version="^1.28 || ^2.0" />
    <download software="protoc" version="25.0 - 26.1" />
    <download software="mago" version="1.0.*, !=1.0.1" />
    
    <!-- Ограничения стабильности -->
    <download software="tool" version="^1.0.0@beta" />

    <!-- Конкретный pre-release: только он, стабильность берётся из него -->
    <download software="rr" version="2025.1.0-rc.2" />
    <!-- Начиная с pre-release: rc.1, rc.2, финальный 2025.1.0 и более поздние 2025.x со стабильностью не ниже RC -->
    <download software="rr" version="^2025.1.0-rc.1" />
    
    <!-- Feature-релизы (автоматически устанавливает preview-стабильность) -->
    <download software="experimental" version="^1.0.0-experimental" />
</actions>
```

Pre-release в ограничении задаёт минимальную стабильность при любом операторе, даже в `<3.5.0-beta.2`; понизить её можно через `@alpha` или `@dev`. Ключевое слово без номера тоже служит границей, как в Composer: `>2.0-beta` берёт `2.0.0-RC1` и `2.0.0`. Точная версия с pre-release или другим суффиксом совпадает только с этим тегом: `2.0-beta` не берёт ни `2.0.0-beta.3`, ни `2.0.0`, а `2.12.0-hotfix` не берёт `2.12.0-hotfix.2`. Регистр не важен: `1.0.0-arm64` совпадает с тегом `1.0.0-ARM64`, а `^1.0-Linux` берёт `1.0.0-linux`. Pre-release может идти сразу за номером, как в тегах: `^2.0.0rc1`.

### Расширенные настройки

```xml
<dload temp-dir="./runtime">
    <actions>
        <!-- Разные пути извлечения -->
        <download software="frontend" extract-path="public/assets" />
        <download software="config" extract-path="config" />
        
        <!-- Таргетинг на разные окружения -->
        <download software="prod-tool" version="^2.0.0@stable" />
        <download software="dev-tool" version="^2.0.0@beta" />
    </actions>
</dload>
```

### Реестр версий

Чтобы определить версию, DLoad запрашивает у GitHub или GitLab список релизов репозитория. Всё,
что он узнаёт, сохраняется в локальном **реестре версий**: небольшой базе релизов и ассетов каждого
известного репозитория, по одному JSON-файлу на репозиторий. Версии из реестра не устаревают.
Устаревает только *последняя проверка* репозитория: пока она моложе `cache-ttl`, `dload get`
отвечает из реестра без единого запроса к API. Когда проверка устарела, DLoad запрашивает у API
только релизы, вышедшие после неё, и обычно это один запрос.

Страницы релизов по-прежнему загружаются лениво. Первый запуск получает столько страниц, сколько
нужно, чтобы найти релиз под запрошенную версию, а более старые релизы догружаются позже, по мере
надобности.

Реестр включён по умолчанию и живёт в пользовательском каталоге кэша (`$XDG_CACHE_HOME/dload`,
`%LOCALAPPDATA%\dload\cache` в Windows, иначе `~/.cache/dload`):

```xml
<dload temp-dir="./runtime" cache-dir="./runtime/dload-cache" cache-ttl="3600">
    <actions>
        <download software="rr" />
    </actions>
</dload>
```

| Атрибут     | Переменная окружения | По умолчанию              | Значение                                                                        |
|-------------|----------------------|---------------------------|---------------------------------------------------------------------------------|
| `cache-dir` | `DLOAD_CACHE_DIR`    | каталог кэша пользователя | Каталог реестра версий.                                                         |
| `cache-ttl` | `DLOAD_CACHE_TTL`    | `600`                     | Сколько секунд действует последняя проверка репозитория. `0` отключает реестр. |

Переменная окружения имеет приоритет над атрибутом в `dload.xml`, а опция командной строки над обоими.

```bash
# Проверить репозитории на новые релизы, даже если последняя проверка ещё свежая
./vendor/bin/dload get rr --refresh

# Забыть репозитории, из которых берётся программа, или весь реестр целиком
./vendor/bin/dload cache:clear rr
./vendor/bin/dload cache:clear --force
```

> [!NOTE]
> В реестре хранятся только метаданные релизов: теги, имена и ссылки на ассеты. Загрузки через него
> не проходят, учётные данные в нём не сохраняются, поэтому каталог можно свободно передавать между
> машинами и складывать в кэш CI. Если проверка не удалась из-за сетевой ошибки или лимита API,
> используются сохранённые релизы, а репозиторий, который раньше не встречался, по-прежнему
> завершится ошибкой. Сохранённый релиз, ассеты которого исчезли из источника, удаляется из
> реестра сразу после неудачной загрузки, а список релизов запрашивается заново, прежде чем
> запуск завершится ошибкой.
> Черновики релизов GitHub никогда не выдаются; реестр хранит только их теги как скрытые заглушки, занимающие позицию в списке. Релиз, который провайдер вставляет не в начало списка, например релиз GitLab с задним числом в `released_at`, проверка не замечает; чтобы его подхватить, выполните `cache:clear` для этой программы.

В GitHub Actions каталог можно переносить между запусками workflow, тогда запуск тратит лимит API
только на релизы, вышедшие после предыдущего:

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

`github.run_id` в ключе заставляет каждый запуск сохранять свой реестр, а `restore-keys` позволяет
следующему запуску начать с самого свежего. Параллельные джобы одного workflow кэш друг друга не
видят: `actions/cache` сохраняет его по завершении джобы.

## Сборка кастомного RoadRunner

DLoad поддерживает сборку кастомных бинарников RoadRunner с помощью инструмента сборки Velox. Это полезно когда нужен RoadRunner с определёнными комбинациями плагинов, которые недоступны в готовых релизах.

### Настройка действия сборки

```xml
<actions>
    <!-- Базовая конфигурация с локальным velox.toml -->
    <velox config-file="./velox.toml" />
    
    <!-- С конкретными версиями -->
    <velox config-file="./velox.toml" 
          velox-version="2025.1.1" 
          golang-version="^1.22" 
          roadrunner-ref="2024.1.5" 
          binary-path="./bin/rr"
          debug="true" />
</actions>
```

### Атрибуты Velox-действия

| Атрибут | Описание |
|---------|----------|
| `velox-version` | Ограничение версии для используемого инструмента сборки Velox |
| `golang-version` | Ограничение версии Go, необходимой для сборки RoadRunner |
| `roadrunner-ref` | Git-ссылка RoadRunner (тег, коммит или ветка), используемая как основа для сборки |
| `config-file` | Путь к базовому конфигурационному файлу, который может объединяться с ответами удаленного API или другими источниками |
| `binary-path` | Путь вывода для собранного бинарника RoadRunner. Расширение файла автоматически добавляется в зависимости от ОС (`.exe` для Windows). По умолчанию используется текущий рабочий каталог |
| `debug` | Собрать RoadRunner с отладочными символами для профилирования с помощью pprof (логическое значение, по умолчанию `false`) |

### Процесс сборки

DLoad автоматически управляет процессом сборки:

1. **Проверка Golang**: Проверяет что Go установлен глобально (обязательная зависимость)
2. **Подготовка Velox**: Использует Velox из глобальной установки, локальной загрузки или автоматически скачивает при необходимости
3. **Конфигурация**: Копирует ваш локальный velox.toml в папку сборки
4. **Сборка**: Выполняет команду `vx build` с указанной конфигурацией
5. **Установка**: Перемещает собранный бинарник в целевое расположение и устанавливает права на выполнение
6. **Очистка**: Удаляет временные файлы сборки

> [!NOTE]
> DLoad требует чтобы Go (Golang) был установлен глобально в вашей системе. Он не скачивает и не управляет установками Go.

### Генерация конфигурационного файла

Можно сгенерировать файл конфигурации `velox.toml` с помощью онлайн-билдера на https://build.roadrunner.dev/

Подробную документацию по опциям конфигурации Velox и примерам смотрите на https://docs.roadrunner.dev/docs/customization/build

Этот веб-интерфейс помогает выбрать плагины и генерирует подходящую конфигурацию для вашей кастомной сборки RoadRunner.

### Использование скачанного Velox

Можно скачать Velox как часть процесса сборки вместо использования глобально установленной версии:

```xml
<actions>
    <download software="velox" extract-path="bin" version="2025.1.1" />
    <velox config-file="velox.toml"
          golang-version="^1.22"
          roadrunner-ref="2024.1.5" />
</actions>
```

Это обеспечивает консистентные версии Velox в разных окружениях и между участниками команды.

### Конфигурация DLoad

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

### Сборка RoadRunner

```bash
# Собрать RoadRunner используя конфигурацию velox.toml
./vendor/bin/dload build

# Собрать с определённым конфигурационным файлом
./vendor/bin/dload build --config=custom-rr.xml
```

Собранный бинарник RoadRunner будет включать только плагины, указанные в вашем файле `velox.toml`, что уменьшает размер бинарника и улучшает производительность для вашего конкретного случая использования.

## Пользовательский реестр ПО

### Определение ПО

```xml
<dload>
    <registry overwrite="false">
        <!-- Исполняемый бинарник -->
        <software name="RoadRunner" alias="rr" 
                  homepage="https://roadrunner.dev"
                  description="Высокопроизводительный сервер приложений">
            <repository type="github" uri="roadrunner-server/roadrunner" asset-pattern="/^roadrunner-.*/" />
            <binary name="rr" pattern="/^roadrunner-.*/" />
        </software>

        <!-- Архив с файлами -->
        <software name="frontend" description="Фронтенд-ресурсы">
            <repository type="github" uri="my-org/frontend" asset-pattern="/^artifacts.*/" />
            <file pattern="/^.*\.js$/" />
            <file pattern="/^.*\.css$/" />
        </software>

        <!-- Смешанный тип: бинарники + файлы -->
        <software name="development-suite" description="Полный набор инструментов разработки">
            <repository type="github" uri="my-org/dev-tools" />
            <binary name="cli-tool" pattern="/^cli-tool.*/" />
            <file pattern="/^config\.yml$/" extract-path="config" />
            <file pattern="/^templates\/.*/" extract-path="templates" />
        </software>

        <!-- PHAR-инструменты -->
        <software name="psalm" description="Инструмент статического анализа">
            <repository type="github" uri="vimeo/psalm" />
            <binary name="psalm.phar" pattern="/^psalm\.phar$/" />
        </software>

        <!-- GitLab репозиторий -->
        <software name="My cool project" alias="cool-project"
              homepage="https://gitlab.com/path/to/my/repository"
              description="">
            <repository type="gitlab" uri="path/to/my/repository" asset-pattern="/^cool-.*/" />
            <binary name="cool" pattern="/^cool-.*/" />
        </software>

        <!-- Монорепозиторий с тегами release-please вида `cli-v1.2.0` -->
        <software name="my-cli" description="CLI-компонент монорепозитория">
            <repository type="github" uri="my-org/monorepo" tag-prefix="cli-" asset-pattern="/^cli-.*/" />
            <binary name="cli" pattern="/^cli-.*/" />
        </software>
    </registry>
</dload>
```

### Элементы ПО

#### Конфигурация репозитория

- **type**: "github" или "gitlab"
- **uri**: Путь репозитория (например, "username/repo") или его URL на собственном сервере, см. [Собственные серверы](#собственные-серверы)
- **asset-pattern**: Regex-паттерн для соответствия ресурсам релиза
- **tag-prefix**: Текст перед версией в тегах релизов, например `bun-` для `bun-v1.4.2`. Релизы с другими тегами игнорируются, поэтому из монорепозитория с тегами по компонентам (release-please) берётся только нужный компонент

#### Элементы Binary

- **name**: Имя бинарника для ссылки; имя файла, а не путь
- **pattern**: Regex-паттерн для соответствия бинарнику в ресурсах
- **version-command**: Аргументы, с которыми бинарник выводит свою версию, например `--version`; без него версия не проверяется.
  Они передаются бинарнику как есть, без shell: кавычки и пайпы не интерпретируются.
  В записях Composer-пакетов это одна опция вроде `--version` или слово `version`
- Автоматически обрабатывает фильтрацию по ОС/архитектуре

#### Элементы File

- **pattern**: Regex-паттерн для соответствия файлам
- **rename**: Необязательное новое имя найденного файла — имя файла, а не путь. Расширение найденного файла дописывается, если новое имя на него ещё не оканчивается
- **extract-path**: Опциональная папка извлечения
- Работает на любой системе (без фильтрации по ОС/архитектуре)

### Собственные серверы

Репозиторий на GitHub Enterprise Server, собственном GitLab или любом другом локально развёрнутом экземпляре
задаётся в `uri` своим URL вместо пути на `github.com` / `gitlab.com`:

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

- Схема, хост и порт URL — это сервер, путь — репозиторий: `owner/repo` для GitHub, полный путь проекта
  с подгруппами для GitLab. Завершающий `/` и суффикс `.git` игнорируются, поэтому подойдёт и URL для клонирования.
  URL страницы внутри репозитория (`/releases`, `/-/tags`) — ошибка.
- Схема обязательна: `ghe.example.com/my-org/tool` — не URL, и сервер из такого значения dload никогда не берёт.
- URL публичного хоста (`https://github.com/owner/repo`, `https://gitlab.com/group/project`) означает публичный
  хост, как и просто путь.
- API находится по адресу `{server}/api/v3` для GitHub Enterprise Server и `{server}/api/v4` для GitLab.
  GitLab, установленный с относительным корнем URL (`https://example.com/gitlab/...`), не поддерживается.

Токен задаётся для каждого сервера в отдельной переменной окружения, названной по нему: `DLOAD_TOKEN_`, а за ним
хост в верхнем регистре, где точка заменяется на `_`, а дефис — на `__`; порт, отличный от стандартного, идёт
после `___`. IPv6-адрес начинается с `_` и перечисляет все восемь групп. У каждого сервера своё имя,
поэтому `ghe.example.com` и `ghe-example.com` никогда не получат один и тот же токен. Схема в имя не входит.

| Сервер                    | Переменная с токеном                            |
|---------------------------|-------------------------------------------------|
| `github.com`              | `DLOAD_TOKEN_GITHUB_COM`, затем `GITHUB_TOKEN`  |
| `gitlab.com`              | `DLOAD_TOKEN_GITLAB_COM`, затем `GITLAB_TOKEN`  |
| `ghe.example.com`         | `DLOAD_TOKEN_GHE_EXAMPLE_COM`                   |
| `git-lab.example.com`     | `DLOAD_TOKEN_GIT__LAB_EXAMPLE_COM`              |
| `gitlab.example.com:8443` | `DLOAD_TOKEN_GITLAB_EXAMPLE_COM___8443`         |
| `http://[::1]:8080`       | `DLOAD_TOKEN__0_0_0_0_0_0_0_1___8080`           |

```bash
DLOAD_TOKEN_GHE_EXAMPLE_COM=your_token_here ./vendor/bin/dload get
```

Конфигурация не может выбрать, какая переменная будет прочитана, поэтому сторонний `dload.xml` не сможет отправить
ваши токены куда-либо ещё. `GITHUB_TOKEN` и `GITLAB_TOKEN` никогда не отправляются на собственный сервер, а
токен сервера уходит только на точно совпадающие схему, хост и порт и отбрасывается, если сервер перенаправляет на другой адрес.

Обычный `http` допускается, например, для локального фейкового API в тестах (`uri="http://127.0.0.1:8080/owner/repo"`), но токен
передаётся по нему только на `localhost`, `127.0.0.0/8` и `[::1]`.

### ПО из Composer-пакетов

Фреймворк или CMS может поставлять описания нужных ему бинарников, чтобы использующим его проектам не приходилось
копировать их в свой `dload.xml`. Пакет указывает на XML-файл внутри себя в своём `composer.json`:

```json
{
    "extra": {
        "dload": {
            "registry": "resources/dload.xml"
        }
    }
}
```

Файл имеет формат `dload.xml`, поэтому IDE его дополняет и проверяет; читается только секция `<registry>`.
Это может быть отдельный файл или собственный `dload.xml` пакета. Файл должен попасть в дистрибутив пакета: не исключайте его через `export-ignore`.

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

DLoad ищет `composer.json` рядом с загруженным `dload.xml` (а если его нет — в рабочем каталоге) и читает
установленные пакеты из `vendor/composer/installed.json` (`COMPOSER_VENDOR_DIR` и `config.vendor-dir` учитываются, поддерживается только Composer 2).
Это работает одинаково для Composer-пакета, PHAR и бинарника.

- **Кто может объявлять ПО**: корневой пакет и его прямые зависимости (`require`, `require-dev`).
  Транзитивная зависимость добавить ПО не может.
- **Где может лежать файл**: только внутри пакета. Путь, ведущий за его пределы через `..`,
  абсолютный путь или символическую ссылку, отклоняется. Удалённые файлы не поддерживаются.
- **Приоритет**: `dload.xml` > официальный реестр > пакеты. Пакет никогда не заменяет запись из двух других источников;
  если официальный реестр перекрывает загружаемую запись пакета и указывает на другие репозитории, DLoad предупреждает об этом.
- **Явный выбор**: `<package>#<id>` выбирает запись пакета, что бы её ни перекрывало (`__root__#<id>` — для корневого пакета без `name`):
  `dload get acme/framework#gh:^2.0` или `<download software="acme/framework#gh" />`.
- **Несколько пакетов, один id**: если пакеты указывают на одни и те же репозитории, они согласованы и сообщать не о чем.
  Иначе побеждает корневой пакет, затем пакеты в порядке `require` и `require-dev`,
  а при загрузке по этому id выводятся все варианты `<package>#<id>`, из которых можно выбрать.
- **Ошибочные объявления** выводятся как предупреждения и пропускаются; они никогда не останавливают DLoad. Это отсутствующий файл,
  невалидный XML, пустой обязательный атрибут, путь там, где ожидается имя файла, невалидное регулярное выражение,
  `version-command`, который не является одной опцией вроде `--version` или словом `version`, и id с `#`, `:` или пробелами по краям.
- **Отключение**: `<registry from-packages="false">` отбрасывает ПО из пакетов и сохраняет официальный реестр;
  `<registry overwrite="true">` отбрасывает и то и другое.

`dload software` показывает, откуда взята каждая запись: `official`, `dload.xml` или имя пакета. Если запись перекрывает другие, они перечислены в строке `Shadows:`, записи пакетов — в виде `<package>#<id>`; `dload show <id>` выводит источник в строке `Source:`.

## Сценарии использования

### Настройка среды разработки

```bash
# Одноразовая настройка для новых разработчиков
composer install
./vendor/bin/dload init  # Только в первый раз
./vendor/bin/dload get
```

### Настройка нового проекта

```bash
# Начать новый проект с DLoad
composer init
composer require internal/dload
./vendor/bin/dload init
./vendor/bin/dload get
```

### Интеграция с CI/CD

```yaml
# GitHub Actions
- name: Download tools
  run: GITHUB_TOKEN=${{ secrets.GITHUB_TOKEN }} ./vendor/bin/dload get
```

### Кроссплатформенные команды

Каждый разработчик получает правильные бинарники для своей системы:

```xml
<actions>
    <download software="rr" />        <!-- Linux-бинарник для Linux, Windows .exe для Windows -->
    <download software="temporal" />   <!-- macOS-бинарник для macOS и т.д. -->
</actions>
```

### Управление PHAR-инструментами

```xml
<actions>
    <!-- Скачать как исполняемые .phar файлы -->
    <download software="psalm" type="phar" />
    <download software="phpstan" type="phar" />
    
    <!-- Извлечь содержимое -->
    <download software="psalm" type="archive" />  <!-- Распаковывает psalm.phar -->
</actions>
```

### Распространение фронтенд-ресурсов

```xml
<software name="ui-kit">
    <repository type="github" uri="company/ui-components" />
    <file pattern="/^dist\/.*/" extract-path="public/components" />
</software>

<actions>
    <download software="ui-kit" type="archive" />
</actions>
```

## Ограничения API

Используйте персональный токен доступа, чтобы избежать ограничений:

```bash
GITHUB_TOKEN=your_token_here ./vendor/bin/dload get
GITLAB_TOKEN=your_token_here ./vendor/bin/dload get
```

Добавьте в переменные окружения CI/CD для автоматических загрузок.

`DLOAD_TOKEN_GITHUB_COM` и `DLOAD_TOKEN_GITLAB_COM` имеют приоритет над `GITHUB_TOKEN` и `GITLAB_TOKEN`,
что пригодится, если эти имена уже заняты другим инструментом. У собственных серверов свои переменные,
см. [Собственные серверы](#собственные-серверы).

## Отчёт об ошибках

`dload get` завершается с ненулевым кодом, если хотя бы один запрошенный пакет не установлен, и выводит
причину каждой неудачной загрузки: ошибку API (неверный токен, исчерпанный лимит запросов, отсутствующий
репозиторий), число подошедших релизов, ассеты каждого проверенного релиза и фильтры, которые их отклонили.

Если у ПО несколько `<repository>`, неудачный репозиторий (ошибка API, нет подходящего релиза или ассета,
неверный `uri` или неизвестный `type`) попадает в отчёт, и DLoad переходит к следующему.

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

Запустите с `-vvv`, чтобы также получить трассировки стека и полный журнал запросов.

## Конфигурация Gitlab CI

При создании релиза в Gitlab обязательно загрузите артефакты на страницу релиза через
менеджер пакетов. Это легко сделать с помощью Gitlab CLI и команды `glab release upload --use-package-registry`.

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

## Скиллы для агентов

DLoad поставляется со скиллом `dload-fetch-tool` в формате [Agent Skills](https://agentskills.io) для ИИ-агентов вроде Claude Code и Codex: с ним агент скачивает инструмент из релиза GitHub или GitLab в проект, добавляет его в `dload.xml`, чинит загрузку, выбравшую не тот ассет, и настраивает реестр версий в CI.

Установите Composer-плагин [llm/skills](https://github.com/roxblnfk/skills):

```bash
composer require --dev llm/skills
```

При каждом `composer install` и `update` плагин копирует скиллы пакетов проекта в `.agents/skills/`, поэтому они соответствуют установленной версии DLoad.
При первом запуске он предлагает подключить их в директории агентов, которые есть в проекте, например `.claude/skills/` для Claude Code.

### Ручная настройка

Если вы пропустили предложение при первом запуске или устанавливали с `--no-interaction`, создайте `skills.json` рядом с `composer.json` и выполните `composer skills:update`.
Директорию `.claude/skills/`, в которой уже есть файлы, сначала нужно убрать с дороги.

```json
{"aliases": [".claude/skills"]}
```

`composer skills:show` показывает найденные скиллы и откуда они взялись.

## Участие в разработке

Участие приветствуется! Отправляйте Pull Request'ы для:

- Добавления нового ПО в предопределённый реестр
- Улучшения функциональности DLoad  
- Улучшения документации и перевода на [другие языки](https://github.com/php-internal/guidelines/blob/main/how-to-translate-readme-docs.md)

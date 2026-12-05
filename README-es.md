<div align="center">

![DLoad](./resources/logo.svg)

</div>

<p align="center">Descarga artefactos fácilmente</p>

<div align="center">

[![Sponsor](https://img.shields.io/static/v1?style=for-the-badge&label=&message=Sponsor&logo=boosty&logoColor=white&color=%23EA4AAA)](https://boosty.to/roxblnfk)

[![Psalm Level](https://shepherd.dev/github/php-internal/dload/level.svg)](https://shepherd.dev/github/php-internal/dload)
[![Type Coverage](https://shepherd.dev/github/php-internal/dload/coverage.svg)](https://shepherd.dev/github/php-internal/dload)
[![Mutation testing badge](https://img.shields.io/endpoint?style=flat&url=https%3A%2F%2Fbadge-api.stryker-mutator.io%2Fgithub.com%2Fphp-internal%2Fdload%2F1.x)](https://dashboard.stryker-mutator.io/reports/github.com/php-internal/dload/1.x)
[![Codecov](https://codecov.io/gh/php-internal/dload/branch/1.x/graph/badge.svg)](https://app.codecov.io/gh/php-internal/dload/tree/1.x)
[![Vibe Index](https://img.shields.io/static/v1?label=Vibe+Index&message=2.9&color=1eb6a6&style=flat&logo=data%3Aimage%2Fsvg%2Bxml%3Bbase64%2CPHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0iI2ZmZiI%2BPHBhdGggZD0iTTkgNCBROSAxMyAxOCAxMyBROSAxMyA5IDIyIFE5IDEzIDAgMTMgUTkgMTMgOSA0IFoiLz48cGF0aCBkPSJNMTkgMSBRMTkgNiAyNCA2IFExOSA2IDE5IDExIFExOSA2IDE0IDYgUTE5IDYgMTkgMSBaIi8%2BPHBhdGggZD0iTTIwIDE0IFEyMCAxOCAyNCAxOCBRMjAgMTggMjAgMjIgUTIwIDE4IDE2IDE4IFEyMCAxOCAyMCAxNCBaIi8%2BPC9zdmc%2B)](https://github.com/roxblnfk/action-vibe-index)

</div>

<br />

DLoad simplifica la descarga y gestión de artefactos binarios para tus proyectos. Es perfecto para entornos de desarrollo que necesitan herramientas específicas como RoadRunner, Temporal o binarios personalizados.

[![English readme](https://img.shields.io/badge/README-English%20%F0%9F%87%BA%F0%9F%87%B8-moccasin?style=flat-square)](README.md)
[![Chinese readme](https://img.shields.io/badge/README-%E4%B8%AD%E6%96%87%20%F0%9F%87%A8%F0%9F%87%B3-moccasin?style=flat-square)](README-zh.md)
[![Russian readme](https://img.shields.io/badge/README-Русский%20%F0%9F%87%B7%F0%9F%87%BA-moccasin?style=flat-square)](README-ru.md)
[![Spanish readme](https://img.shields.io/badge/README-Español%20%F0%9F%87%AA%F0%9F%87%B8-moccasin?style=flat-square)](README-es.md)

## ¿Por qué DLoad?

DLoad resuelve un problema común en proyectos PHP: cómo distribuir e instalar herramientas binarias y recursos necesarios junto con tu código PHP.
Con DLoad puedes:

- Descargar automáticamente las herramientas que necesitas durante la configuración inicial del proyecto
- Asegurar que todo el equipo use exactamente las mismas versiones de las herramientas
- Simplificar la incorporación de nuevos desarrolladores automatizando la configuración del entorno
- Manejar compatibilidad multiplataforma sin configuración manual
- Mantener binarios y recursos fuera de tu control de versiones

### Tabla de Contenidos

- [Primeros Pasos](#primeros-pasos)
    - [Instalación](#instalación)
    - [Inicio Rápido](#inicio-rápido)
- [Uso desde Línea de Comandos](#uso-desde-línea-de-comandos)
    - [Inicializar Configuración](#inicializar-configuración)
    - [Descargar Software](#descargar-software)
    - [Ver Software](#ver-software)
    - [Construir Software Personalizado](#construir-software-personalizado)
- [Guía de Configuración](#guía-de-configuración)
    - [Configuración Interactiva](#configuración-interactiva)
    - [Configuración Manual](#configuración-manual)
    - [Tipos de Descarga](#tipos-de-descarga)
    - [Restricciones de Versión](#restricciones-de-versión)
    - [Opciones de Configuración Avanzadas](#opciones-de-configuración-avanzadas)
    - [Registro de Versiones](#registro-de-versiones)
- [Construir RoadRunner Personalizado](#construir-roadrunner-personalizado)
    - [Configuración de Acción de Construcción](#configuración-de-acción-de-construcción)
    - [Atributos de Acción Velox](#atributos-de-acción-velox)
    - [Proceso de Construcción](#proceso-de-construcción)
    - [Generación de Archivo de Configuración](#generación-de-archivo-de-configuración)
    - [Usar Velox Descargado](#usar-velox-descargado)
    - [Configuración DLoad](#configuración-dload)
    - [Construir RoadRunner](#construir-roadrunner)
- [Registro de Software Personalizado](#registro-de-software-personalizado)
    - [Definir Software](#definir-software)
    - [Elementos de Software](#elementos-de-software)
    - [Servidores Autoalojados](#servidores-autoalojados)
    - [Software desde Paquetes Composer](#software-desde-paquetes-composer)
- [Casos de Uso](#casos-de-uso)
    - [Configurar Entorno de Desarrollo](#configurar-entorno-de-desarrollo)
    - [Configurar Nuevo Proyecto](#configurar-nuevo-proyecto)
    - [Integración CI/CD](#integración-cicd)
    - [Equipos Multiplataforma](#equipos-multiplataforma)
    - [Gestión de Herramientas PHAR](#gestión-de-herramientas-phar)
    - [Distribución de Assets Frontend](#distribución-de-assets-frontend)
- [Límites de Rate de la API](#límites-de-rate-de-la-api)
- [Informe de Fallos](#informe-de-fallos)
- [Configuración de Gitlab CI](#configuración-de-gitlab-ci)
- [Skills para Agentes](#skills-para-agentes)
    - [Configuración Manual de Skills](#configuración-manual-de-skills)
- [Contribuir](#contribuir)


## Primeros Pasos

### Instalación

```bash
composer require internal/dload
```

[![PHP](https://img.shields.io/packagist/php-v/internal/dload.svg?style=flat-square&logo=php)](https://packagist.org/packages/internal/dload)
[![Latest Version on Packagist](https://img.shields.io/packagist/v/internal/dload.svg?style=flat-square&logo=packagist)](https://packagist.org/packages/internal/dload)
[![License](https://img.shields.io/packagist/l/internal/dload.svg?style=flat-square)](LICENSE.md)
[![Total DLoads](https://img.shields.io/packagist/dt/internal/dload.svg?style=flat-square)](https://packagist.org/packages/internal/dload/stats)

DLoad envía las peticiones HTTP a través de Guzzle 7 o Symfony HttpClient 6.4+ cuando el proyecto tiene uno de ellos instalado, y a través de los streams de PHP en caso contrario. Esta alternativa necesita `allow_url_fopen`, además de `ext-openssl` para HTTPS, y respeta las variables de entorno `http_proxy`, `https_proxy` y `no_proxy`. El binario independiente incluye Guzzle.

### Inicio Rápido

1. **Instala DLoad usando Composer**:

    ```bash
    composer require internal/dload
    ```

También puedes descargar la versión más reciente desde [GitHub releases](https://github.com/php-internal/dload/releases).

2. **Crea tu archivo de configuración de forma interactiva**:

    ```bash
    ./vendor/bin/dload init
    ```

    Este comando te ayudará a seleccionar paquetes de software y creará un archivo de configuración `dload.xml`. También puedes crearlo manualmente:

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

3. **Descarga el software configurado**:

    ```bash
    ./vendor/bin/dload get
    ```

4. **Integra con Composer** (opcional):

    ```json
    {
        "scripts": {
            "post-update-cmd": "dload get --no-interaction -v || \"echo can't dload binaries\""
        }
    }
    ```

## Uso desde Línea de Comandos

### Inicializar Configuración

```bash
# Crear archivo de configuración de forma interactiva
./vendor/bin/dload init

# Crear configuración en una ubicación específica
./vendor/bin/dload init --config=./custom-dload.xml

# Crear configuración mínima sin preguntas
./vendor/bin/dload init --no-interaction

# Sobrescribir configuración existente sin confirmación
./vendor/bin/dload init --overwrite
```

### Descargar Software

```bash
# Descargar usando el archivo de configuración
./vendor/bin/dload get

# Descargar paquetes específicos
./vendor/bin/dload get rr temporal

# Descargar con versiones específicas
./vendor/bin/dload get rr:2025.1.0 dolt:1.44.1 temporal:1.*@alpha

# Descargar con opciones adicionales
./vendor/bin/dload get rr --stability=beta --force
```

#### Opciones de Descarga

| Opción | Descripción | Valor por defecto |
|--------|-------------|-------------------|
| `--path` | Directorio donde guardar los binarios | Directorio actual |
| `--arch` | Arquitectura de destino (amd64, arm64) | Arquitectura del sistema |
| `--os` | Sistema operativo de destino (linux, alpine, darwin, windows, android) | SO actual |
| `--stability` | Estabilidad del release (stable, beta) | stable |
| `--config` | Ruta al archivo de configuración | ./dload.xml |
| `--force`, `-f` | Forzar descarga aunque el binario ya exista | false |
| `--refresh`, `-r` | Comprobar si hay nuevos releases aunque el registro de versiones siga vigente | false |
| `--quiet`, `-q` | Suprimir la salida; si no hay nada que descargar, terminar con código 0 en lugar de un error | false |

### Ver Software

```bash
# Listar paquetes de software disponibles
./vendor/bin/dload software

# Mostrar software descargado
./vendor/bin/dload show

# Mostrar detalles de software específico
./vendor/bin/dload show rr

# Mostrar todo el software (descargado y disponible)
./vendor/bin/dload show --all
```

### Construir Software Personalizado

```bash
# Construir software personalizado usando el archivo de configuración
./vendor/bin/dload build

# Construir con un archivo de configuración específico
./vendor/bin/dload build --config=./custom-dload.xml
```

#### Opciones de Construcción

| Opción | Descripción | Valor por defecto |
|--------|-------------|-------------------|
| `--config` | Ruta al archivo de configuración | ./dload.xml |

El comando `build` ejecuta las acciones de construcción definidas en tu archivo de configuración, como crear binarios personalizados de RoadRunner con plugins específicos.
Para información detallada sobre cómo construir RoadRunner personalizado, consulta la sección [Construir RoadRunner Personalizado](#construir-roadrunner-personalizado).

## Guía de Configuración

### Configuración Interactiva

La forma más sencilla de crear un archivo de configuración es usando el comando interactivo `init`:

```bash
./vendor/bin/dload init
```

Esto hará lo siguiente:

- Te guiará en la selección de paquetes de software
- Mostrará software disponible con descripciones y repositorios
- Generará un archivo `dload.xml` bien formateado con validación de esquema
- Manejará archivos de configuración existentes de manera elegante

### Configuración Manual

Crea `dload.xml` en la raíz de tu proyecto:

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

### Tipos de Descarga

DLoad soporta tres tipos de descarga que determinan cómo se procesan los assets:

#### Atributo Type

```xml
<!-- Especificación explícita de tipo -->
<download software="psalm" type="phar" />        <!-- Descargar .phar sin extraer -->
<download software="frontend" type="archive" />  <!-- Forzar extracción de archivo -->
<download software="rr" type="binary" />         <!-- Procesamiento específico para binarios -->

<!-- Manejo automático de tipo (recomendado) -->
<download software="rr" />           <!-- Usa todos los manejadores disponibles -->
<download software="frontend" />     <!-- Procesamiento inteligente basado en la config del software -->
```

#### Comportamiento por Defecto (Sin Especificar Type)

Cuando no se especifica `type`, DLoad automáticamente usa todos los manejadores disponibles:

- **Procesamiento de binarios**: Si el software tiene una sección `<binary>`, verifica la presencia y versión del binario
- **Procesamiento de archivos**: Si el software tiene una sección `<file>` y el asset se descarga, procesa los archivos durante la extracción
- **Descarga simple**: Si no hay secciones, descarga el asset sin extraer

```xml
<!-- lista del registro -->
<software name="complex-tool">
    <binary name="tool" pattern="/^tool-.*/" />
    <file pattern="/^config\..*/" extract-path="config" />
</software>

<!-- lista de acciones -->
<!-- Usa tanto procesamiento de binarios como de archivos -->
<download software="complex-tool" />
```

#### Comportamientos de Tipos Explícitos

| Tipo      | Comportamiento                                                     | Caso de Uso                       |
|-----------|-------------------------------------------------------------------|----------------------------------|
| `binary`  | Extrae el ejecutable/archivos coincidentes, aplanándolos en el directorio de destino  | Herramientas CLI, ejecutables         |
| `phar`    | Descarga archivos `.phar` como ejecutables **sin extraer** | Herramientas PHP como Psalm, PHPStan  |
| `archive` | **Descomprime el asset completo, preservando su estructura de directorios** | Herramientas multiarchivo, paquetes de frontend, documentación |

> [!NOTE]
> Usa `type="phar"` para herramientas PHP que deben mantenerse como archivos `.phar`.
> Usar `type="archive"` extraerá incluso archivos `.phar`.

> [!NOTE]
> Cuando hay un `<binary>` configurado, con `type="binary"` o sin `type`, los paquetes del sistema operativo (`.deb`, `.rpm`, `.apk`, `.snap`, `.flatpak`, `.msi`, `.msix`, `.msixbundle`, `.appx`, `.appxbundle`, `.nupkg`, `.dmg`, `.pkg`) nunca se seleccionan: DLoad no puede desempaquetarlos. Tampoco los archivos comprimidos en un formato que DLoad no puede desempaquetar: los formatos de archivo comprimido conocidos distintos de `.zip`, `.tar.gz`, `.tgz`, `.tar`, `.gz` y `.phar`, como `.tar.xz`, `.tar.bz2`, `.zst`, `.7z` o `.rar`; un archivo sin una extensión de archivo comprimido conocida, como un binario simple o un `.AppImage`, sí se selecciona. Un release que solo ofrece estos assets para el host se omite en favor de uno más antiguo, entre los 10 releases más recientes que cumplen la restricción de versión; fija `version` para ir más atrás.

#### Extracción de Archivos (Preservando la Estructura)

`type="archive"` descomprime el asset **completo** en `extract-path`, manteniendo la estructura interna de directorios del archivo en lugar de aplanar los archivos coincidentes en una sola carpeta:

- Un único directorio de nivel superior que envuelve todo el archivo se elimina, como `tar --strip-components=1` (así `pkg-1.2.3/bin/app` queda como `bin/app`).
- Los elementos `<file>`, cuando están presentes, actúan como un **filtro de inclusión** (coincidencia por nombre de archivo); omítelos para extraer todo.
- Un `<binary>`, si está configurado, se usa **solo para localizar** el ejecutable dentro del árbol extraído (para la comprobación de versión) y marcar su bit de ejecución — no se saca de su subdirectorio.

Esto es necesario cuando los archivos se referencian entre sí por ruta relativa — por ejemplo, un binario que resuelve una biblioteca compartida a través de un rpath `$ORIGIN/../lib`. El aplanamiento rompería ese enlace; la extracción que preserva la estructura mantiene `bin/` y `lib/` en su lugar relativo.

```xml
<!-- Una herramienta autónoma: un binario más su biblioteca compartida, anidados bajo ./runtime -->
<software name="Rapira" alias="rapira" description="Servidor de aplicaciones PHP" homepage="https://rapira.rs/">
    <repository type="github" uri="rapira-rs/rapira" asset-pattern="/^rapira-v.*-linux-.*/" />
    <binary name="rapira" />
</software>

<download software="rapira" type="archive" extract-path="./runtime" />
```

### Restricciones de Versión

Usa restricciones de versión estilo Composer:

```xml
<actions>
    <!-- Versión exacta -->
    <download software="rr" version="2.12.3" />
    
    <!-- Restricciones de rango -->
    <download software="temporal" version="^1.20.0" />
    <download software="dolt" version="~0.50.0" />
    <!-- Y con un espacio o una coma, O con ||, rangos con guion, comodines, exclusiones -->
    <download software="buf" version="^1.28 || ^2.0" />
    <download software="protoc" version="25.0 - 26.1" />
    <download software="mago" version="1.0.*, !=1.0.1" />
    
    <!-- Restricciones de estabilidad -->
    <download software="tool" version="^1.0.0@beta" />

    <!-- Pre-release exacto: solo ese, su estabilidad se deduce de él -->
    <download software="rr" version="2025.1.0-rc.2" />
    <!-- A partir de un pre-release: rc.1, rc.2, el 2025.1.0 final y los 2025.x posteriores con estabilidad RC o superior -->
    <download software="rr" version="^2025.1.0-rc.1" />
    
    <!-- Releases experimentales (automáticamente establece estabilidad preview) -->
    <download software="experimental" version="^1.0.0-experimental" />
</actions>
```

Un pre-release en una restricción fija la estabilidad mínima con cualquier operador, incluso en `<3.5.0-beta.2`; redúcela con `@alpha` o `@dev`. Una palabra clave sin número también es un límite, como en Composer: `>2.0-beta` acepta `2.0.0-RC1` y `2.0.0`. Una versión exacta con pre-release u otro sufijo solo coincide con esa etiqueta: `2.0-beta` no acepta `2.0.0-beta.3` ni `2.0.0`, y `2.12.0-hotfix` no acepta `2.12.0-hotfix.2`. Las mayúsculas no importan: `1.0.0-arm64` coincide con la etiqueta `1.0.0-ARM64`, y `^1.0-Linux` acepta `1.0.0-linux`. Un pre-release puede ir pegado al número, como en las etiquetas: `^2.0.0rc1`.

### Opciones de Configuración Avanzadas

```xml
<dload temp-dir="./runtime">
    <actions>
        <!-- Diferentes rutas de extracción -->
        <download software="frontend" extract-path="public/assets" />
        <download software="config" extract-path="config" />
        
        <!-- Apuntar a diferentes entornos -->
        <download software="prod-tool" version="^2.0.0@stable" />
        <download software="dev-tool" version="^2.0.0@beta" />
    </actions>
</dload>
```

### Registro de Versiones

Resolver una versión significa pedir a GitHub o GitLab la lista de releases del repositorio. DLoad
guarda lo que aprende en un **registro de versiones** local: una pequeña base de datos con los releases
y assets de cada repositorio conocido, un archivo JSON por repositorio. Las versiones nunca expiran.
Lo que expira es la *última comprobación* del repositorio: mientras sea más reciente que `cache-ttl`,
`dload get` se responde desde el registro sin una sola petición a la API. Cuando es más antigua, DLoad
pide a la API solo los releases publicados desde entonces, normalmente una única petición.

Las páginas de releases se siguen cargando de forma perezosa. La primera ejecución obtiene solo las
páginas necesarias para encontrar un release que cumpla la versión pedida; los releases más antiguos se
cargan después, bajo demanda.

El registro está activado por defecto y vive en el directorio de caché del usuario
(`$XDG_CACHE_HOME/dload`, `%LOCALAPPDATA%\dload\cache` en Windows, `~/.cache/dload` en otros casos):

```xml
<dload temp-dir="./runtime" cache-dir="./runtime/dload-cache" cache-ttl="3600">
    <actions>
        <download software="rr" />
    </actions>
</dload>
```

| Atributo    | Variable de entorno | Por defecto                    | Significado                                                                          |
|-------------|---------------------|--------------------------------|--------------------------------------------------------------------------------------|
| `cache-dir` | `DLOAD_CACHE_DIR`   | directorio de caché del usuario | Directorio del registro de versiones.                                                |
| `cache-ttl` | `DLOAD_CACHE_TTL`   | `600`                          | Segundos que sigue siendo válida la última comprobación. `0` desactiva el registro. |

La variable de entorno tiene prioridad sobre el atributo de `dload.xml`, y la opción de línea de comandos sobre ambos.

```bash
# Comprobar si hay nuevos releases aunque la última comprobación siga vigente
./vendor/bin/dload get rr --refresh

# Olvidar los repositorios de un software, o todo el registro
./vendor/bin/dload cache:clear rr
./vendor/bin/dload cache:clear --force
```

> [!NOTE]
> El registro solo contiene metadatos de releases: tags, nombres y enlaces de descarga. Las descargas
> no pasan por él y nunca guarda credenciales, así que el directorio puede compartirse o guardarse en
> la caché de CI sin problemas. Si una comprobación falla por un error de red o un límite de la API, se
> usan los releases almacenados; un repositorio nunca visto sigue fallando de forma visible. Un
> release almacenado cuyos assets desaparecieron del origen se elimina del registro en cuanto falla
> su descarga, y la lista de releases se vuelve a obtener antes de que la ejecución se dé por vencida.
> Los borradores de releases de GitHub nunca se entregan; el registro guarda solo sus etiquetas como marcadores ocultos que conservan la posición en la lista. Un release que el proveedor inserta por debajo del inicio de su lista, como un release de GitLab con un `released_at` retroactivo, no lo detecta la comprobación; ejecute `cache:clear` para ese software para incorporarlo.

En GitHub Actions el directorio puede conservarse entre ejecuciones del workflow, de modo que cada
ejecución gasta el límite de la API solo en los releases publicados desde la anterior:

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

El `github.run_id` en la clave hace que cada ejecución guarde su registro, y `restore-keys` permite
que la siguiente parta del más reciente. Los jobs paralelos de un mismo workflow no ven la caché de los
demás, ya que `actions/cache` la guarda al terminar cada job.

## Construir RoadRunner Personalizado

DLoad soporta la construcción de binarios personalizados de RoadRunner usando la herramienta Velox. Esto es útil cuando necesitas RoadRunner con combinaciones específicas de plugins que no están disponibles en las versiones pre-construidas.

### Configuración de Acción de Construcción

```xml
<actions>
    <!-- Configuración básica usando velox.toml local -->
    <velox config-file="./velox.toml" />
    
    <!-- Con versiones específicas -->
    <velox config-file="./velox.toml"
          velox-version="2025.1.1"
          golang-version="^1.22"
          roadrunner-ref="2024.1.5"
          binary-path="./bin/rr"
          debug="true" />
</actions>
```

### Atributos de Acción Velox

| Atributo | Descripción |
|-----------|-------------|
| `velox-version` | Restricción de versión para la herramienta de construcción Velox a utilizar |
| `golang-version` | Restricción de versión de Go requerida para construir RoadRunner |
| `roadrunner-ref` | Referencia Git de RoadRunner (tag, commit o rama) a usar como base para la construcción |
| `config-file` | Ruta al archivo de configuración base que puede fusionarse con respuestas de API remotas u otras fuentes |
| `binary-path` | Ruta de salida para el binario RoadRunner construido. La extensión del archivo se agrega automáticamente según el SO (`.exe` para Windows). Por defecto usa el directorio de trabajo actual |
| `debug` | Construir RoadRunner con símbolos de depuración para perfilarlo con pprof (booleano, por defecto `false`) |

### Proceso de Construcción

DLoad maneja automáticamente todo el proceso de construcción:

1. **Verificación de Golang**: Verifica que Go esté instalado globalmente (dependencia requerida)
2. **Preparación de Velox**: Usa Velox desde instalación global, descarga local, o lo descarga automáticamente si es necesario
3. **Configuración**: Copia tu archivo velox.toml local al directorio de construcción
4. **Construcción**: Ejecuta el comando `vx build` con la configuración especificada
5. **Instalación**: Mueve el binario construido a la ubicación de destino y establece permisos de ejecución
6. **Limpieza**: Elimina archivos temporales de construcción

> [!NOTE]
> DLoad requiere que Go (Golang) esté instalado globalmente en tu sistema. No descarga ni gestiona instalaciones de Go.

### Generación de Archivo de Configuración

Puedes generar un archivo de configuración `velox.toml` usando el constructor online en https://build.roadrunner.dev/

Para documentación detallada sobre opciones de configuración de Velox y ejemplos, visita https://docs.roadrunner.dev/docs/customization/build

Esta interfaz web te ayuda a seleccionar plugins y genera la configuración apropiada para tu build personalizado de RoadRunner.

### Usar Velox Descargado

Puedes descargar Velox como parte de tu proceso de construcción en lugar de depender de una versión instalada globalmente:

```xml
<actions>
    <download software="velox" extract-path="bin" version="2025.1.1" />
    <velox config-file="velox.toml"
          golang-version="^1.22"
          roadrunner-ref="2024.1.5" />
</actions>
```

Esto asegura versiones consistentes de Velox entre diferentes entornos y miembros del equipo.

### Configuración DLoad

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

### Construir RoadRunner

```bash
# Construir RoadRunner usando la configuración velox.toml
./vendor/bin/dload build

# Construir con un archivo de configuración específico
./vendor/bin/dload build --config=custom-rr.xml
```

El binario de RoadRunner construido incluirá solo los plugins especificados en tu archivo `velox.toml`, reduciendo el tamaño del binario y mejorando el rendimiento para tu caso de uso específico.

## Registro de Software Personalizado

### Definir Software

```xml
<dload>
    <registry overwrite="false">
        <!-- Ejecutable binario -->
        <software name="RoadRunner" alias="rr" 
                  homepage="https://roadrunner.dev"
                  description="Servidor de aplicaciones de alto rendimiento">
            <repository type="github" uri="roadrunner-server/roadrunner" asset-pattern="/^roadrunner-.*/" />
            <binary name="rr" pattern="/^roadrunner-.*/" />
        </software>

        <!-- Archive con archivos -->
        <software name="frontend" description="Assets de frontend">
            <repository type="github" uri="my-org/frontend" asset-pattern="/^artifacts.*/" />
            <file pattern="/^.*\.js$/" />
            <file pattern="/^.*\.css$/" />
        </software>

        <!-- Mixto: binarios + archivos -->
        <software name="development-suite" description="Suite completa de herramientas de desarrollo">
            <repository type="github" uri="my-org/dev-tools" />
            <binary name="cli-tool" pattern="/^cli-tool.*/" />
            <file pattern="/^config\.yml$/" extract-path="config" />
            <file pattern="/^templates\/.*/" extract-path="templates" />
        </software>

        <!-- Herramientas PHAR -->
        <software name="psalm" description="Herramienta de análisis estático">
            <repository type="github" uri="vimeo/psalm" />
            <binary name="psalm.phar" pattern="/^psalm\.phar$/" />
        </software>

        <!-- Repositorio GitLab -->
        <software name="My cool project" alias="cool-project"
              homepage="https://gitlab.com/path/to/my/repository"
              description="">
            <repository type="gitlab" uri="path/to/my/repository" asset-pattern="/^cool-.*/" />
            <binary name="cool" pattern="/^cool-.*/" />
        </software>

        <!-- Monorepo con tags de release-please como `cli-v1.2.0` -->
        <software name="my-cli" description="Componente CLI de un monorepo">
            <repository type="github" uri="my-org/monorepo" tag-prefix="cli-" asset-pattern="/^cli-.*/" />
            <binary name="cli" pattern="/^cli-.*/" />
        </software>
    </registry>
</dload>
```

### Elementos de Software

#### Configuración de Repository

- **type**: "github" o "gitlab"
- **uri**: Ruta del repositorio (ej., "username/repo") o su URL en un servidor autoalojado, consulta [Servidores Autoalojados](#servidores-autoalojados)
- **asset-pattern**: Patrón regex para hacer match con assets de release
- **tag-prefix**: Texto antes de la versión en los tags de release, p. ej. `bun-` para `bun-v1.4.2`. Los releases con otros tags se ignoran, así que de un monorepo con tags por componente (release-please) solo se usa el componente seleccionado

#### Elementos Binary

- **name**: Nombre del binario para referencia; un nombre de archivo, no una ruta
- **pattern**: Patrón regex para hacer match con el binario en los assets
- **version-command**: Argumentos con los que el binario imprime su versión, como `--version`; sin él la versión no se comprueba.
  Se pasan al binario tal cual, sin shell: las comillas y las tuberías no se interpretan.
  En las entradas de paquetes Composer es una sola opción como `--version`, o `version`
- Maneja automáticamente el filtrado por SO/arquitectura

#### Elementos File

- **pattern**: Patrón regex para hacer match con archivos
- **rename**: Nuevo nombre opcional del archivo encontrado; un nombre de archivo, no una ruta. Se añade la extensión del archivo encontrado salvo que el nuevo nombre ya termine con ella
- **extract-path**: Directorio de extracción opcional
- Funciona en cualquier sistema (sin filtrado por SO/arquitectura)

### Servidores Autoalojados

Un repositorio en GitHub Enterprise Server, en un GitLab autoalojado o en cualquier otra instancia on-premise
se indica con su URL en `uri`, en lugar de una ruta en `github.com` / `gitlab.com`:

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

- El esquema, el host y el puerto de la URL son el servidor; la ruta es el repositorio: `owner/repo` para GitHub,
  la ruta completa del proyecto con subgrupos para GitLab. Una `/` final y el sufijo `.git` se ignoran,
  así que también sirve una URL de clonado. La URL de una página dentro del repositorio (`/releases`, `/-/tags`) es un error.
- El esquema es obligatorio: `ghe.example.com/my-org/tool` no es una URL, y dload nunca toma un servidor de ella.
- Una URL del host público (`https://github.com/owner/repo`, `https://gitlab.com/group/project`) significa el host
  público, igual que una ruta simple.
- La API se encuentra en `{server}/api/v3` para GitHub Enterprise Server y en `{server}/api/v4` para GitLab.
  Un GitLab instalado bajo una raíz de URL relativa (`https://example.com/gitlab/...`) no está soportado.

El token se declara por servidor en una variable de entorno con su nombre: `DLOAD_TOKEN_` seguido del
host en mayúsculas, donde un punto se convierte en `_` y un guion en `__`; un puerto distinto del predeterminado
va después de `___`. Una dirección IPv6 empieza por `_` y enumera sus ocho grupos. Cada servidor tiene su propio
nombre, así que `ghe.example.com` y `ghe-example.com` nunca comparten un token. El esquema no forma parte del nombre.

| Servidor                  | Variable del token                              |
|---------------------------|-------------------------------------------------|
| `github.com`              | `DLOAD_TOKEN_GITHUB_COM`, luego `GITHUB_TOKEN`  |
| `gitlab.com`              | `DLOAD_TOKEN_GITLAB_COM`, luego `GITLAB_TOKEN`  |
| `ghe.example.com`         | `DLOAD_TOKEN_GHE_EXAMPLE_COM`                   |
| `git-lab.example.com`     | `DLOAD_TOKEN_GIT__LAB_EXAMPLE_COM`              |
| `gitlab.example.com:8443` | `DLOAD_TOKEN_GITLAB_EXAMPLE_COM___8443`         |
| `http://[::1]:8080`       | `DLOAD_TOKEN__0_0_0_0_0_0_0_1___8080`           |

```bash
DLOAD_TOKEN_GHE_EXAMPLE_COM=your_token_here ./vendor/bin/dload get
```

La configuración no puede elegir qué variable se lee, así que un `dload.xml` de terceros no puede enviar
tus tokens a ningún sitio. `GITHUB_TOKEN` y `GITLAB_TOKEN` nunca se envían a un servidor autoalojado, y
el token de un servidor solo va a ese esquema, host y puerto exactos, y se descarta cuando el servidor redirige a otro sitio.

Se permite `http` sin cifrar, p. ej. para una API falsa local en tests (`uri="http://127.0.0.1:8080/owner/repo"`), pero el token
solo se envía por él a `localhost`, `127.0.0.0/8` y `[::1]`.

### Software desde Paquetes Composer

Un framework o un CMS puede incluir las definiciones de los binarios que necesita, para que los proyectos que lo usan
no tengan que copiarlas en su `dload.xml`. El paquete apunta a un archivo XML propio desde su `composer.json`:

```json
{
    "extra": {
        "dload": {
            "registry": "resources/dload.xml"
        }
    }
}
```

El archivo tiene el formato de `dload.xml`, así que el IDE lo autocompleta y lo valida; solo se lee su sección `<registry>`.
Puede ser un archivo dedicado o el propio `dload.xml` del paquete. Mantenlo en el dist del paquete: no le apliques `export-ignore`.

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

DLoad busca `composer.json` junto al `dload.xml` cargado (en el directorio de trabajo si no hay uno) y lee
los paquetes instalados de `vendor/composer/installed.json` (se respetan `COMPOSER_VENDOR_DIR` y `config.vendor-dir`, solo Composer 2).
Funciona igual con el paquete de Composer, el PHAR y el binario.

- **Quién puede declarar**: el paquete raíz y sus dependencias directas (`require`, `require-dev`).
  Una dependencia transitiva no puede añadir software.
- **Dónde puede estar el archivo**: solo dentro del paquete. Una ruta que sale de él, mediante `..`,
  una ruta absoluta o un enlace simbólico, se rechaza. Los archivos remotos no están soportados.
- **Prioridad**: `dload.xml` > el registro oficial > los paquetes. Un paquete nunca reemplaza una entrada de los otros dos;
  cuando el registro oficial oculta una entrada de un paquete que se está descargando y apunta a otros repositorios, DLoad avisa de ello.
- **Elección explícita**: `<package>#<id>` selecciona la entrada de un paquete, aunque otra la oculte (`__root__#<id>` para un paquete raíz sin `name`):
  `dload get acme/framework#gh:^2.0` o `<download software="acme/framework#gh" />`.
- **Varios paquetes, un mismo id**: si los paquetes apuntan a los mismos repositorios, coinciden y no hay nada que avisar.
  Si no, gana el paquete raíz, luego los paquetes en el orden de `require` y `require-dev`,
  y al descargar ese id se muestran todos los `<package>#<id>` entre los que elegir.
- **Las declaraciones erróneas** se notifican como advertencias y se omiten; nunca detienen DLoad. Esto incluye un archivo inexistente,
  un XML inválido, un atributo obligatorio vacío, una ruta donde se espera un nombre de archivo, una regex inválida,
  un `version-command` que no sea una sola opción como `--version`, o `version`, y un id con `#`, `:` o espacios alrededor.
- **Desactivación**: `<registry from-packages="false">` descarta el software de los paquetes y mantiene el registro oficial;
  `<registry overwrite="true">` descarta ambos.

`dload software` muestra de dónde viene cada entrada: `official`, `dload.xml` o el nombre del paquete. Una entrada que oculta otras las lista en `Shadows:`, las de paquetes como `<package>#<id>`; `dload show <id>` muestra el origen como `Source:`.

## Casos de Uso

### Configurar Entorno de Desarrollo

```bash
# Configuración única para nuevos desarrolladores
composer install
./vendor/bin/dload init  # Solo la primera vez
./vendor/bin/dload get
```

### Configurar Nuevo Proyecto

```bash
# Empezar un nuevo proyecto con DLoad
composer init
composer require internal/dload
./vendor/bin/dload init
./vendor/bin/dload get
```

### Integración CI/CD

```yaml
# GitHub Actions
- name: Download tools
  run: GITHUB_TOKEN=${{ secrets.GITHUB_TOKEN }} ./vendor/bin/dload get
```

### Equipos Multiplataforma

Cada desarrollador obtiene los binarios correctos para su sistema:

```xml
<actions>
    <download software="rr" />        <!-- Binario Linux para Linux, .exe de Windows para Windows -->
    <download software="temporal" />   <!-- Binario macOS para macOS, etc. -->
</actions>
```

### Gestión de Herramientas PHAR

```xml
<actions>
    <!-- Descargar como archivos .phar ejecutables -->
    <download software="psalm" type="phar" />
    <download software="phpstan" type="phar" />
    
    <!-- Extraer contenido en su lugar -->
    <download software="psalm" type="archive" />  <!-- Extrae psalm.phar -->
</actions>
```

### Distribución de Assets Frontend

```xml
<software name="ui-kit">
    <repository type="github" uri="company/ui-components" />
    <file pattern="/^dist\/.*/" extract-path="public/components" />
</software>

<actions>
    <download software="ui-kit" type="archive" />
</actions>
```

## Límites de Rate de la API

Usa un token de acceso personal para evitar límites de rate:

```bash
GITHUB_TOKEN=your_token_here ./vendor/bin/dload get
GITLAB_TOKEN=your_token_here ./vendor/bin/dload get
```

Agrégalo a las variables de entorno CI/CD para descargas automatizadas.

`DLOAD_TOKEN_GITHUB_COM` y `DLOAD_TOKEN_GITLAB_COM` tienen prioridad sobre `GITHUB_TOKEN` y `GITLAB_TOKEN`,
lo que ayuda cuando esos nombres ya los usa otra herramienta. Los servidores autoalojados tienen sus propias variables,
consulta [Servidores Autoalojados](#servidores-autoalojados).

## Informe de Fallos

`dload get` termina con un código distinto de cero cuando al menos un paquete solicitado no se instaló, e imprime
el motivo de cada descarga fallida: el error de la API (token inválido, límite de rate agotado, repositorio
inexistente), el número de releases coincidentes, los assets de cada release revisado y los filtros que los rechazaron.

Si un software tiene varios `<repository>`, un repositorio que falla (error de la API, ningún release o asset
adecuado, `uri` inválido o `type` desconocido) se incluye en el informe y DLoad pasa al siguiente.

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

Ejecuta con `-vvv` para obtener también las trazas de pila y el registro completo de peticiones.

## Configuración de Gitlab CI

Al crear un release en Gitlab, asegúrate de subir tus assets a la página del release a través del
gestor de paquetes. Esto se puede hacer fácilmente mediante Gitlab CLI y el comando `glab release upload --use-package-registry`.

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

## Skills para Agentes

DLoad incluye la [Agent Skill](https://agentskills.io) `dload-fetch-tool` para agentes de programación como Claude Code y Codex, de modo que un agente puede descargar una herramienta de un release de GitHub o GitLab al proyecto, añadirla a `dload.xml`, corregir una descarga que elige el asset equivocado y configurar el registro de versiones en CI.

Instala el plugin de Composer [llm/skills](https://github.com/roxblnfk/skills):

```bash
composer require --dev llm/skills
```

En cada `composer install` y `update` el plugin copia las skills de los paquetes del proyecto a `.agents/skills/`, así que coinciden con la versión instalada de DLoad.
La primera vez ofrece enlazarlas en los directorios de agentes que tiene el proyecto, como `.claude/skills/` para Claude Code.

### Configuración Manual de Skills

Si omitiste la oferta inicial o instalaste con `--no-interaction`, crea `skills.json` junto a `composer.json` y ejecuta `composer skills:update`.
Un `.claude/skills/` que ya contiene archivos debe moverse antes a otro lugar.

```json
{"aliases": [".claude/skills"]}
```

`composer skills:show` lista las skills encontradas y de dónde vienen.

## Contribuir

¡Las contribuciones son bienvenidas! Envía Pull Requests para:

- Agregar nuevo software al registro predefinido
- Mejorar la funcionalidad de DLoad  
- Mejorar la documentación y traducirla a [otros idiomas](https://github.com/php-internal/guidelines/blob/main/how-to-translate-readme-docs.md)

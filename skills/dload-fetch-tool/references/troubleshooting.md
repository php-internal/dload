# Troubleshooting a download

Every failure belongs to one of four selection stages. Walk them in order — fixing an earlier stage often clears the later symptoms. The failure report of `dload get` usually names the stage: an API error points to stage 1, "no assets matched" to stages 2–3, a missing executable after extraction to stage 4.

## Stage 1 — release selection

Confirm the expected tag is visible and satisfies the constraint:

```bash
curl -s "https://api.github.com/repos/<owner>/<repo>/releases?per_page=20" \
  | grep -E '"(tag_name|prerelease|draft)"'
```

- `prerelease: true` while `version` demands stable → lower the stability (`@beta`/`@RC`/`@alpha`).
- Tag has a word after the number (`1.2.0-linux`, `1.2.0-arm64`) → a feature build of preview stability, skipped while `version` demands stable. Only a whole stability word marks a pre-release (`-beta2`, `rc1`, `-a1`): `-arm64` or `-build.5` is not alpha or beta.
- `version` is an exact version with a suffix (`2.12.0-hotfix`, `2025.1.0-rc.2`) → it matches only that tag, not `2.12.0-hotfix.2` or `2025.1.0-rc.2-linux`; use `^` or `>=` to take later builds.
- `draft: true` → invisible to dload until published.
- Tags carry text before the version (`bun-v1.4.2`, `cli-v2.0.0`) → set `tag-prefix` on the `<repository>`; without it the tags do not parse and every release is skipped. See [`registry-entry.md`](registry-entry.md#tag-prefix).
- Tag is on GitHub but dload picks an older one → the version registry still holds a fresh check; rerun with `dload get --refresh`. A release inserted below the top of the listing (e.g. a GitLab release with a backdated date) needs `dload cache:clear <alias>`. See [`version-registry.md`](version-registry.md).
- API errors (HTTP 401, 403, rate limit) → set a valid token in the variable the error names: `GITHUB_TOKEN` / `GITLAB_TOKEN` (or `DLOAD_TOKEN_GITHUB_COM` / `DLOAD_TOKEN_GITLAB_COM`, which win) for the public hosts, `DLOAD_TOKEN_<HOST>` for a repository on a [self-hosted server](registry-entry.md#self-hosted-uri). When a check fails but the registry already holds releases of the repository, dload serves the stored ones (a rate limit is reported as "newer ones may be missing"); a never-seen repository fails outright.
- Several `<repository>` elements → a failed one (API error, nothing suitable, invalid `uri`, unknown `type`) is reported and the next is tried; the report lists every attempt in order, so read each entry, not only the last.

## Stage 2 — asset filtering

Fetch the assets for the target tag and apply the `asset-pattern` by eye:

```bash
curl -s "https://api.github.com/repos/<owner>/<repo>/releases/tags/<tag>" \
  | grep -oE '"name": "[^"]+"' | sort -u
```

- Pattern has slash delimiters (`/^.../`); a bare `^...` silently matches nothing.
- Backslashes in XML attributes are literal — `\.exe`.
- Pattern also catches sibling tools, checksums or signatures → tighten it.

## Stage 3 — platform matching

After filtering, dload picks the host's variant with:

- OS: `/(?:\b|_)(windows|linux|darwin|macos|osx|alpine|bsd|freebsd|win|win32|win64)(?:\b|_)/i`; an `android` token makes it Android, a bare `musl` makes it Linux
- Arch: `/(?:\b|_)(amd64|arm64|aarch[_-]?64|x86[_-]64|x64|win64)(?:\b|_)/i`

A candidate that matches neither is discarded. Common offenders:

- Non-standard tokens: `linux64`, `macosx`. A universal macOS build (`darwin-universal`, `osx-universal_binary`, `macOS_all`) has no arch token but is kept on macOS: `universal`, `universal2`, `universal_binary` or `all` next to `darwin`/`macos`/`osx` runs on the host arch, ranked right after the host-arch build.
- No arch separator: `tool-linux64.tar.gz` — the OS matches, no arch token is extractable.

Compare with the host: `php -r "echo PHP_OS_FAMILY, ' / ', php_uname('m'), PHP_EOL;"`.

With a `binary`, OS packages (`.deb`, `.msi`… — the list is in [`registry-entry.md`](registry-entry.md#asset-pattern)) and archives of a format dload cannot unpack (known archive formats other than `.zip`, `.tar.gz`, `.tgz`, `.tar`, `.gz`, `.phar`, such as `.tar.xz`, `.7z`, `.zst`) are discarded too, and a release offering only such assets is skipped for an older one among the 10 newest releases that satisfy `version`, with a warning naming both versions. When their names carry the host OS and arch, the report says "only OS packages match" or "only archives of an unsupported format match" and lists them under "OS packages are skipped because a binary is expected" or "Archives of an unsupported format are skipped because a binary is expected"; one without an OS token (`tool.dmg`) is discarded by the OS check above instead. When no older release fits, pin a `version` that ships a supported archive or a raw binary for the host — pinning also reaches past the 10 newest.

Several candidates left: dload tries them best first — the lowest x86-64 microarchitecture level (`amd64_v3` after `amd64` or `amd64_v1`), then host libc, then the fewest extra name tokens, then archives, then the release order. Run with `-vvv` to see the rank of every asset (`Asset ... ranked: os=0 arch=0 level=0 libc=0 extras=1 archive=0`); a wrong pick usually means the wanted build carries an extra token the others lack.

## Stage 4 — binary extraction

The chosen asset is unpacked into `temp-dir`, then `binary.pattern` selects the executable.

- No pattern → exact match on `binary.name`; a nested or suffixed binary needs a pattern.
- Pattern over-matches (README, LICENSE) → tighten.
- Pattern under-matches → list the archive and fit the pattern to what is inside:
  ```bash
  tar -tzf path/to/asset.tar.gz       # or: unzip -l path/to/asset.zip
  ```
  `/^<name>(-.*)?(\.exe)?$/` covers mixed raw-and-archive distributions.

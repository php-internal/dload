<?php

declare(strict_types=1);

namespace Internal\DLoad\Module\HttpClient\Internal;

/**
 * Locates the CA bundle for clients that verify TLS through PHP's OpenSSL streams.
 *
 * @internal
 */
final class CaBundle
{
    /** CA bundles of common distributions, for a PHP whose OpenSSL looks elsewhere. */
    private const FILES = [
        '/etc/ssl/certs/ca-certificates.crt',
        '/etc/pki/tls/certs/ca-bundle.crt',
        '/etc/ssl/ca-bundle.pem',
        '/etc/ssl/cert.pem',
        '/usr/local/etc/openssl/cert.pem',
        '/opt/homebrew/etc/openssl@3/cert.pem',
        '/usr/local/share/certs/ca-root-nss.crt',
    ];

    /**
     * Finds a CA bundle when OpenSSL's compiled-in bundle file is missing, as in a statically built PHP.
     *
     * The compiled-in directory is no proof: on RHEL `/etc/ssl/certs` exists but holds no hashed
     * certificates, so only the bundle file and the environment overrides count.
     */
    public static function find(): ?string
    {
        // On Windows PHP checks certificates against the system store.
        if (\PHP_OS_FAMILY === 'Windows'
            || !\function_exists('openssl_get_cert_locations')
            || (string) \ini_get('openssl.cafile') !== ''
            || (string) \ini_get('openssl.capath') !== ''
        ) {
            return null;
        }

        /** @var array{default_cert_file: string, default_cert_file_env: string, default_cert_dir_env: string} $locations */
        $locations = \openssl_get_cert_locations();
        if (\getenv($locations['default_cert_file_env']) !== false
            || \getenv($locations['default_cert_dir_env']) !== false
            || \is_file($locations['default_cert_file'])
        ) {
            return null;
        }

        foreach (self::FILES as $bundle) {
            if (\is_readable($bundle)) {
                return $bundle;
            }
        }

        return null;
    }
}

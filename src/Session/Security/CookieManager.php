<?php

namespace Toolkit\Session\Security;

use Toolkit\Session\Config\SessionConfig;

/**
 * Class CookieManager
 *
 * Manages secure HTTP cookies for session handling.
 * Implements security best practices including HttpOnly, Secure, and SameSite attributes.
 *
 * @package Toolkit\Session\Security
 */
class CookieManager
{
    private string $name;
    private string $path;
    private string $domain;
    private bool $secure;
    private bool $httpOnly;
    private string $sameSite;
    private int $expire;

    /**
     * Constructor.
     *
     * @param string|null $name Cookie name (defaults to SESSION_ID from config or 'SESSION_ID')
     * @param string $path Cookie path
     * @param string $domain Cookie domain
     * @param bool $secure Whether cookie should only be sent over HTTPS
     * @param bool $httpOnly Whether cookie should be accessible only via HTTP
     * @param string $sameSite SameSite attribute ('Strict', 'Lax', 'None')
     * @param int $expire Cookie expiration time in seconds from now
     */
    public function __construct(
        ?string $name = null,
        string $path = '/',
        string $domain = '',
        bool $secure = false,
        bool $httpOnly = true,
        string $sameSite = 'Lax',
        int $expire = 0
    ) {
        $this->name = $name ?? 'SESSION_ID';
        $this->path = $path;
        $this->domain = $domain;
        $this->secure = $secure;
        $this->httpOnly = $httpOnly;
        $this->sameSite = $this->normalizeSameSite($sameSite);
        $this->expire = $expire;
    }

    /**
     * Normalize SameSite value.
     *
     * @param string $sameSite
     * @return string
     */
    private function normalizeSameSite(string $sameSite): string
    {
        $normalized = ucfirst(strtolower($sameSite));
        return in_array($normalized, ['Strict', 'Lax', 'None'], true) ? $normalized : 'Lax';
    }

    /**
     * Set a cookie with the given value.
     *
     * @param string $value Cookie value
     * @param int|null $ttl Time to live in seconds (overrides default expire)
     * @return bool
     */
    public function set(string $value, ?int $ttl = null): bool
    {
        $expire = $ttl !== null ? time() + $ttl : $this->expire;

        if (PHP_VERSION_ID >= 70300) {
            return setcookie(
                $this->name,
                $value,
                [
                    'expires' => $expire,
                    'path' => $this->path,
                    'domain' => $this->domain,
                    'secure' => $this->secure,
                    'httponly' => $this->httpOnly,
                    'samesite' => $this->sameSite,
                ]
            );
        } else {
            // Fallback for PHP < 7.3
            $optionsString = sprintf(
                '%s; %s; %s; SameSite=%s',
                $this->path ? '; path=' . $this->path : '',
                $this->domain ? '; domain=' . $this->domain : '',
                $this->secure ? '; secure' : '',
                $this->sameSite
            );

            if ($this->httpOnly) {
                $optionsString .= '; httponly';
            }

            return header_set_cookie($this->name, $value, $expire, $optionsString);
        }
    }

    /**
     * Get the cookie value.
     *
     * @return string|null
     */
    public function get(): ?string
    {
        return $_COOKIE[$this->name] ?? null;
    }

    /**
     * Delete the cookie.
     *
     * @return bool
     */
    public function delete(): bool
    {
        return $this->set('', -3600);
    }

    /**
     * Check if the cookie exists.
     *
     * @return bool
     */
    public function exists(): bool
    {
        return isset($_COOKIE[$this->name]);
    }

    /**
     * Get the cookie name.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Create CookieManager from SessionConfig.
     *
     * @return self
     */
    public static function fromConfig(): self
    {
        return new self(
            'SESSION_ID',
            '/',
            '',
            false, // Set to true in production with HTTPS
            true,
            'Lax',
            SessionConfig::getDefaultTtl()
        );
    }
}

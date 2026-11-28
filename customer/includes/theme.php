<?php
/**
 * Nasugbu Aquatica - Theme Management (PHP)
 * Provides backend functions for detecting, getting, and persisting theme preference.
 */

if (!function_exists('currentTheme')) {
    /**
     * Get the current active theme ('light' or 'dark').
     * Hierarchy:
     * 1. Cookie 'nasugbu_theme'
     * 2. Session 'nasugbu_theme' or 'theme'
     * 3. Default fallback: 'light'
     *
     * @return string 'light' | 'dark'
     */
    function currentTheme(): string {
        $cookieTheme = $_COOKIE['nasugbu_theme'] ?? null;
        if ($cookieTheme && in_array(strtolower($cookieTheme), ['dark', 'light'], true)) {
            return strtolower($cookieTheme);
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            $sessionTheme = $_SESSION['nasugbu_theme'] ?? $_SESSION['theme'] ?? null;
            if ($sessionTheme && in_array(strtolower($sessionTheme), ['dark', 'light'], true)) {
                return strtolower($sessionTheme);
            }
        }

        return 'light';
    }
}

if (!function_exists('setTheme')) {
    /**
     * Set the active theme in session and cookie.
     *
     * @param string $theme 'dark' or 'light'
     * @return string Normalized theme ('dark' or 'light')
     */
    function setTheme(string $theme): string {
        $normalized = (strtolower(trim($theme)) === 'dark') ? 'dark' : 'light';

        // Persist in session if active
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION['nasugbu_theme'] = $normalized;
            $_SESSION['theme'] = $normalized;
        }

        // Persist in cookie (valid for 30 days across all paths)
        if (!headers_sent()) {
            setcookie('nasugbu_theme', $normalized, [
                'expires'  => time() + (86400 * 30),
                'path'     => '/',
                'httponly' => false, // Accessible by JavaScript
                'samesite' => 'Lax',
                'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            ]);
        }

        // Keep $_COOKIE array in sync for current request
        $_COOKIE['nasugbu_theme'] = $normalized;

        return $normalized;
    }
}

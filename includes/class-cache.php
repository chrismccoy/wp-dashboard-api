<?php

/**
 * Cache helper
 */

declare(strict_types=1);

namespace WP_Dashboard;

// Prevent direct file access outside of WordPress.
defined('ABSPATH') || exit;

/**
 * Stores and retrieves cached dashboard fragments.
 */
class Cache
{
    /**
     * Prefix applied to every transient key owned by this plugin.
     */
    private const PREFIX = 'wpdash_';

    /**
     * Cache key for the total database size in bytes.
     */
    public const KEY_DB_SIZE = 'db_size';

    /**
     * Cache key for the raw disk usage figures.
     */
    public const KEY_DISK = 'disk';

    /**
     * Cache key for the assembled plugins payload.
     */
    public const KEY_PLUGINS = 'plugins';

    /**
     * Cache key for the assembled themes payload.
     */
    public const KEY_THEMES = 'themes';

    /**
     * Every key this plugin owns, used when flushing.
     */
    private const KEYS = [
        self::KEY_DB_SIZE,
        self::KEY_DISK,
        self::KEY_PLUGINS,
        self::KEY_THEMES,
    ];

    /**
     * Returns the cached value for a key, computing and storing it on a miss.
     */
    public static function remember(string $key, int $ttl, callable $callback): mixed
    {
        $cached = get_transient(self::PREFIX . $key);

        if (is_array($cached) && array_key_exists('value', $cached)) {
            return $cached['value'];
        }

        $value = $callback();

        set_transient(self::PREFIX . $key, ['value' => $value], $ttl);

        return $value;
    }

    /**
     * Deletes a single cached fragment.
     */
    public static function forget(string $key): void
    {
        delete_transient(self::PREFIX . $key);
    }

    /**
     * Deletes every cached fragment owned by this plugin.
     */
    public static function flush(): void
    {
        foreach (self::KEYS as $key) {
            self::forget($key);
        }
    }

    /**
     * Registers the hooks that invalidate cached fragments when the site
     * changes in a way the dashboard would otherwise report stale.
     */
    public static function register_invalidation_hooks(): void
    {
        $flush_all = static function (): void {
            self::flush();
        };

        $flush_plugins = static function (): void {
            self::forget(self::KEY_PLUGINS);
        };

        $flush_themes = static function (): void {
            self::forget(self::KEY_THEMES);
        };

        add_action('activated_plugin', $flush_plugins);
        add_action('deactivated_plugin', $flush_plugins);
        add_action('deleted_plugin', $flush_plugins);
        add_action('switch_theme', $flush_themes);
        add_action('deleted_theme', $flush_themes);
        add_action('upgrader_process_complete', $flush_all);
    }
}

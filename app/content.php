<?php
declare(strict_types=1);

/**
 * Reads and writes content. English is the source; Russian and Turkish rows
 * hold translations. A translation row is "locked" when an editor changed it by
 * hand: automatic translation never overwrites it. src_hash is the md5 of the
 * English text the translation was made from, so a changed English text marks
 * locked translations as "needs checking".
 */
final class Content
{
    private static array $cache = [];
    public static string $lang = 'en';

    private static function load(string $owner): array
    {
        if (!isset(self::$cache[$owner])) {
            $rows = DB::all('SELECT fkey, lang, value, locked, src_hash FROM content WHERE owner = ?', [$owner]);
            $map = [];
            foreach ($rows as $r) {
                $map[$r['fkey']][$r['lang']] = $r;
            }
            self::$cache[$owner] = $map;
        }
        return self::$cache[$owner];
    }

    public static function forget(?string $owner = null): void
    {
        if ($owner === null) {
            self::$cache = [];
        } else {
            unset(self::$cache[$owner]);
        }
    }

    /** Value in the current language, falling back to English. */
    public static function get(string $owner, string $key, ?string $lang = null): string
    {
        $lang ??= self::$lang;
        $m = self::load($owner);
        $v = $m[$key][$lang]['value'] ?? '';
        if ($v === '' && $lang !== 'en') {
            $v = $m[$key]['en']['value'] ?? '';
        }
        return (string)$v;
    }

    public static function row(string $owner, string $key, string $lang): ?array
    {
        return self::load($owner)[$key][$lang] ?? null;
    }

    public static function set(string $owner, string $key, string $lang, string $value, int $locked = 0, string $srcHash = ''): void
    {
        $exists = DB::one('SELECT 1 FROM content WHERE owner = ? AND fkey = ? AND lang = ?', [$owner, $key, $lang]);
        if ($exists) {
            DB::run('UPDATE content SET value = ?, locked = ?, src_hash = ?, updated_at = ? WHERE owner = ? AND fkey = ? AND lang = ?',
                [$value, $locked, $srcHash, time(), $owner, $key, $lang]);
        } else {
            DB::run('INSERT INTO content (owner, fkey, lang, value, locked, src_hash, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?)',
                [$owner, $key, $lang, $value, $locked, $srcHash, time()]);
        }
        unset(self::$cache[$owner]);
    }

    public static function deleteOwner(string $owner): void
    {
        DB::run('DELETE FROM content WHERE owner = ?', [$owner]);
        unset(self::$cache[$owner]);
    }

    /** Translation status of one field in one language: ok | auto | edited | stale | missing */
    public static function status(string $owner, string $key, string $lang): string
    {
        $en = self::row($owner, $key, 'en');
        $tr = self::row($owner, $key, $lang);
        $enVal = (string)($en['value'] ?? '');
        if ($enVal === '') {
            return ($tr && $tr['locked'] && (string)$tr['value'] !== '') ? 'stale' : 'ok';
        }
        if (!$tr || (string)$tr['value'] === '') {
            return 'missing';
        }
        if ($tr['src_hash'] !== md5($enVal)) {
            return $tr['locked'] ? 'stale' : 'outdated';
        }
        return $tr['locked'] ? 'edited' : 'auto';
    }

    // ---------- items (lists) ----------

    public static function items(string $collection, bool $activeOnly = true): array
    {
        $sql = 'SELECT id, sort, active FROM items WHERE collection = ?' . ($activeOnly ? ' AND active = 1' : '') . ' ORDER BY sort, id';
        return array_map(fn($r) => new Item((int)$r['id'], $collection, (bool)$r['active']), DB::all($sql, [$collection]));
    }

    public static function itemBySlug(string $collection, string $slug): ?Item
    {
        foreach (self::items($collection) as $it) {
            if ($it->raw('slug') === $slug) {
                return $it;
            }
        }
        return null;
    }

    public static function addItem(string $collection, array $values): int
    {
        $max = DB::one('SELECT MAX(sort) AS m FROM items WHERE collection = ?', [$collection]);
        DB::run('INSERT INTO items (collection, sort, active, created_at) VALUES (?, ?, 1, ?)',
            [$collection, ((int)($max['m'] ?? 0)) + 10, time()]);
        $id = (int)DB::pdo()->lastInsertId();
        foreach ($values as $k => $v) {
            self::set('item:' . $id, $k, 'en', (string)$v);
        }
        return $id;
    }
}

final class Item
{
    public function __construct(public int $id, public string $collection, public bool $active = true)
    {
    }

    public function owner(): string
    {
        return 'item:' . $this->id;
    }

    /** Translated value (current language, English fallback). */
    public function get(string $key): string
    {
        return Content::get($this->owner(), $key);
    }

    /** English / language-independent value. */
    public function raw(string $key): string
    {
        return Content::get($this->owner(), $key, 'en');
    }

    public function lines(string $key): array
    {
        return text_lines($this->get($key));
    }
}

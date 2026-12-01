<?php
declare(strict_types=1);

/**
 * English -> Russian + Turkish with Claude.
 * Rules: hand-edited (locked) translations are never overwritten; everything
 * else follows the English text automatically whenever it changes.
 */
final class Translator
{
    public static array $errors = [];

    private const SYSTEM = <<<TXT
You translate website content for Selfie Smile Dental Clinic, a dental tourism clinic in Kuşadası, Türkiye. Most readers are international patients, many of them older, reading on a phone.
Translate each English text into Russian (ru) and Turkish (tr).
- Keep the meaning, tone and length close to the English. Use simple, warm, natural wording that a native speaker would write; do not translate word for word.
- Keep people's names, brand names (Selfie Smile, Hollywood Smile, E-max, All-on-4, WhatsApp, Google), prices, currency symbols and numbers exactly as they are.
- Keep placeholders in curly braces such as {name}, {count}, {rating}, {n} unchanged.
- If a text has several lines, return the same number of lines in the same order. Keep blank lines between paragraphs.
- Return only the translations, with no notes.
TXT;

    /** @param array<string,string> $texts id => English. Returns id => ['ru'=>..., 'tr'=>...] */
    public static function translate(array $texts): array
    {
        $out = [];
        $chunk = [];
        $size = 0;
        foreach ($texts as $id => $txt) {
            $chunk[$id] = $txt;
            $size += strlen($txt);
            if (count($chunk) >= 40 || $size > 12000) {
                $out += self::translateChunk($chunk);
                $chunk = [];
                $size = 0;
            }
        }
        if ($chunk) {
            $out += self::translateChunk($chunk);
        }
        return $out;
    }

    private static function translateChunk(array $chunk): array
    {
        $keys = [];
        $input = [];
        $props = [];
        $i = 0;
        foreach ($chunk as $id => $txt) {
            $k = 't' . $i++;
            $keys[$k] = $id;
            $input[$k] = $txt;
            $props[$k] = [
                'type' => 'object',
                'properties' => ['ru' => ['type' => 'string'], 'tr' => ['type' => 'string']],
                'required' => ['ru', 'tr'],
                'additionalProperties' => false,
            ];
        }
        $schema = ['type' => 'object', 'properties' => $props, 'required' => array_keys($props), 'additionalProperties' => false];
        $prompt = "Translate every value of this JSON object. Answer with the same keys.\n\n"
            . json_encode($input, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        $data = AI::json(self::SYSTEM, $prompt, $schema);
        $out = [];
        foreach ($keys as $k => $id) {
            if (isset($data[$k]['ru'], $data[$k]['tr'])) {
                $out[$id] = ['ru' => (string)$data[$k]['ru'], 'tr' => (string)$data[$k]['tr']];
            }
        }
        return $out;
    }

    /**
     * Brings the translations of the given owners up to date.
     * $force: [owner => [key => true]] fields to re-translate even if locked (the "re-translate" button).
     * Returns number of fields translated, or -1 if no API key is set.
     */
    /** When an English value is emptied, drop its automatic translations so the field disappears in every language. Hand-edited ones stay (shown as stale). */
    private static function clearEmptied(array $owners): void
    {
        foreach ($owners as $owner) {
            foreach (schema_fields_for($owner) as $fd) {
                if (!field_translatable($fd) || Content::get($owner, $fd['key'], 'en') !== '') {
                    continue;
                }
                foreach (['ru', 'tr'] as $lang) {
                    $row = Content::row($owner, $fd['key'], $lang);
                    if ($row && !$row['locked'] && (string)$row['value'] !== '') {
                        Content::set($owner, $fd['key'], $lang, '', 0, '');
                    }
                }
            }
        }
    }

    public static function sync(array $owners, array $force = []): int
    {
        self::clearEmptied($owners);
        if (!AI::available()) {
            return -1;
        }
        $todo = [];
        foreach ($owners as $owner) {
            foreach (schema_fields_for($owner) as $fd) {
                if (!field_translatable($fd)) {
                    continue;
                }
                $key = $fd['key'];
                $en = Content::get($owner, $key, 'en');
                if ($en === '') {
                    continue;
                }
                $need = !empty($force[$owner][$key]);
                foreach (['ru', 'tr'] as $lang) {
                    $row = Content::row($owner, $key, $lang);
                    if (!$row || (string)$row['value'] === '' || (!$row['locked'] && $row['src_hash'] !== md5($en))) {
                        $need = true;
                    }
                }
                if ($need) {
                    $todo[$owner . '|' . $key] = $en;
                }
            }
        }
        if (!$todo) {
            return 0;
        }
        try {
            $res = self::translate($todo);
        } catch (Throwable $e) {
            self::$errors[] = $e->getMessage();
            return 0;
        }
        $n = 0;
        foreach ($res as $id => $pair) {
            [$owner, $key] = explode('|', $id, 2);
            $en = $todo[$id];
            foreach (['ru', 'tr'] as $lang) {
                $row = Content::row($owner, $key, $lang);
                $forced = !empty($force[$owner][$key]);
                $emptyRow = !$row || (string)$row['value'] === '';
                if ($forced || $emptyRow || !$row['locked']) {
                    Content::set($owner, $key, $lang, $pair[$lang], 0, md5($en));
                }
            }
            $n++;
        }
        return $n;
    }

    /** Every owner that has translatable content. */
    public static function allOwners(): array
    {
        $owners = array_keys(schema_groups());
        foreach (DB::all('SELECT id FROM items') as $r) {
            $owners[] = 'item:' . $r['id'];
        }
        return $owners;
    }

    /** Count fields whose RU or TR text is missing or behind the English. */
    public static function pendingCount(): array
    {
        $missing = 0;
        $stale = 0;
        foreach (self::allOwners() as $owner) {
            foreach (schema_fields_for($owner) as $fd) {
                if (!field_translatable($fd)) {
                    continue;
                }
                $st = [Content::status($owner, $fd['key'], 'ru'), Content::status($owner, $fd['key'], 'tr')];
                if (in_array('missing', $st, true) || in_array('outdated', $st, true)) {
                    $missing++;
                } elseif (in_array('stale', $st, true)) {
                    $stale++;
                }
            }
        }
        return ['missing' => $missing, 'stale' => $stale];
    }
}

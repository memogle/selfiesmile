<?php
declare(strict_types=1);

use Anthropic\Client;

/**
 * Small wrapper around the Claude API. Translation uses it today; any later
 * AI feature (writing helpers, review summaries...) can call AI::json() or AI::text().
 */
final class AI
{
    public const DEFAULT_MODEL = 'claude-opus-5-5';

    public static function apiKey(): string
    {
        global $CONFIG;
        return trim(s('claude_api_key') ?: (string)($CONFIG['claude_api_key'] ?? ''));
    }

    public static function available(): bool
    {
        return self::apiKey() !== '';
    }

    public static function model(): string
    {
        return trim(s('claude_model')) ?: self::DEFAULT_MODEL;
    }

    private static function client(): Client
    {
        return new Client(apiKey: self::apiKey());
    }

    /** Plain text answer. */
    public static function text(string $system, string $prompt, int $maxTokens = 16000): string
    {
        $msg = self::client()->messages->create(
            model: self::model(),
            maxTokens: $maxTokens,
            system: $system,
            messages: [['role' => 'user', 'content' => $prompt]],
        );
        self::guard($msg);
        $out = '';
        foreach ($msg->content as $block) {
            if ($block->type === 'text') {
                $out .= $block->text;
            }
        }
        return $out;
    }

    /** Answer forced into a JSON schema (structured outputs); returns the decoded array. */
    public static function json(string $system, string $prompt, array $schema, int $maxTokens = 16000): array
    {
        $msg = self::client()->messages->create(
            model: self::model(),
            maxTokens: $maxTokens,
            system: $system,
            messages: [['role' => 'user', 'content' => $prompt]],
            outputConfig: ['format' => ['type' => 'json_schema', 'schema' => $schema]],
        );
        self::guard($msg);
        foreach ($msg->content as $block) {
            if ($block->type === 'text') {
                $data = json_decode($block->text, true);
                if (is_array($data)) {
                    return $data;
                }
            }
        }
        throw new RuntimeException('Claude did not return valid JSON.');
    }

    private static function guard(object $msg): void
    {
        if ($msg->stopReason === 'refusal') {
            throw new RuntimeException('Claude declined this request.');
        }
        if ($msg->stopReason === 'max_tokens') {
            throw new RuntimeException('Claude\'s answer was cut off (too long).');
        }
    }
}

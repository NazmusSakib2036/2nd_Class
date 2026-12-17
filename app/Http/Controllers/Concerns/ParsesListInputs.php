<?php

namespace App\Http\Controllers\Concerns;

trait ParsesListInputs
{
    /**
     * Split a textarea string by newlines (or commas when requested) into clean trimmed items.
     *
     * @return list<string>
     */
    protected function parseList(?string $input, bool $splitCommas = false): array
    {
        if (! $input) {
            return [];
        }

        $pattern = $splitCommas ? '/[\r\n,]+/' : '/[\r\n]+/';
        $parts = preg_split($pattern, $input) ?: [];

        return array_values(array_filter(array_map('trim', $parts), fn (string $v) => $v !== ''));
    }
}

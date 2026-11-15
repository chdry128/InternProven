<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class NoLongWords implements Rule
{
    public function __construct(private int $maxLength = 80) {}

    public function passes($attribute, $value): bool
    {
        if (!$value) {
            return true;
        }

        $words = preg_split('/\s+/', (string) $value);
        foreach ($words as $word) {
            if (mb_strlen($word) > $this->maxLength) {
                return false;
            }
        }
        return true;
    }

    public function message(): string
    {
        return "The :attribute contains a word longer than {$this->maxLength} characters, which may break PDF layout.";
    }
}


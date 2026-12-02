<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Snippet extends Model
{
    public const LANGUAGES = [
        'php' => 'PHP',
        'javascript' => 'JavaScript',
        'bash' => 'Bash',
        'sql' => 'SQL',
        'docker' => 'Docker',
    ];

    protected $fillable = ['title', 'description', 'language', 'code'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function languageLabel(): string
    {
        return self::LANGUAGES[$this->language] ?? $this->language;
    }

    public function languageData(): array
    {
        return match ($this->language) {
            'php' => ['abbr' => 'PHP', 'color' => '#777BB4'],
            'javascript' => ['abbr' => 'JS', 'color' => '#F7DF1E'],
            'bash' => ['abbr' => 'SH', 'color' => '#4EAA25'],
            'sql' => ['abbr' => 'SQL', 'color' => '#4479A1'],
            'docker' => ['abbr' => 'DKR', 'color' => '#2496ED'],
            default => ['abbr' => strtoupper($this->language), 'color' => '#808080'],
        };
    }
}

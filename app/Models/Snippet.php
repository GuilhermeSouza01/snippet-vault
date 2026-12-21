<?php

namespace App\Models;

use Database\Factories\SnippetFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Snippet extends Model
{
    /** @use HasFactory<SnippetFactory> */
    use HasFactory, SoftDeletes;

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

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class)->withTimestamps();
    }

    public function favoriteUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    /**
     * Whether the snippet was created in the last 7 days.
     */
    protected function isNew(): Attribute
    {
        return Attribute::get(
            fn (): bool => $this->created_at !== null && $this->created_at->gte(now()->subDays(7)),
        );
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

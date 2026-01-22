<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SystemConfig extends Model
{
    use HasFactory;

    protected $table = 'system_configs';

    protected $fillable = [
        'key',
        'category',
        'value',
        'type',
        'description',
        'is_public',
        'updated_by',
    ];

    protected $casts = [
        'is_public' => 'boolean',
    ];

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function getValue(string $key, $default = null)
    {
        $config = self::where('key', $key)->first();
        
        if (!$config) {
            return $default;
        }

        return match($config->type) {
            'integer' => (int) $config->value,
            'decimal' => (float) $config->value,
            'boolean' => filter_var($config->value, FILTER_VALIDATE_BOOLEAN),
            'json' => json_decode($config->value, true),
            default => $config->value,
        };
    }

    public static function setValue(string $key, $value, ?string $category = 'general', ?User $user = null): void
    {
        $config = self::updateOrCreate(
            ['key' => $key],
            [
                'value' => is_array($value) ? json_encode($value) : (string) $value,
                'category' => $category,
                'type' => self::detectType($value),
                'updated_by' => $user?->id,
            ]
        );
    }

    private static function detectType($value): string
    {
        if (is_int($value)) return 'integer';
        if (is_float($value)) return 'decimal';
        if (is_bool($value)) return 'boolean';
        if (is_array($value)) return 'json';
        return 'string';
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfilSetting extends Model
{
    protected $fillable = [
        'key',
        'label',
        'type',
        'value',
        'updated_by',
    ];

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function decodedValue(): mixed
    {
        if (in_array($this->type, ['list', 'struktur', 'kontak'], true)) {
            $decoded = json_decode((string) $this->value, true);

            return is_array($decoded) ? $decoded : [];
        }

        return (string) $this->value;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Document extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'document_group', 'version_number', 'is_current', 'documentable_type', 'documentable_id',
        'uploaded_by', 'original_name', 'stored_name', 'file_path', 'disk', 'mime_type',
        'file_size', 'file_hash', 'category', 'description', 'metadata',
    ];

    protected function casts(): array
    {
        return ['is_current' => 'boolean', 'metadata' => 'array', 'file_size' => 'integer'];
    }

    public function documentable(): MorphTo { return $this->morphTo(); }
    public function uploader(): BelongsTo { return $this->belongsTo(User::class, 'uploaded_by'); }
    public function versions(): HasMany { return $this->hasMany(self::class, 'document_group', 'document_group')->orderByDesc('version_number'); }
    public function activities(): HasMany { return $this->hasMany(DocumentActivity::class)->latest(); }
    public function scopeCurrent(Builder $query): Builder { return $query->where('is_current', true); }
}

<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class NotificationSetting extends Model
{
    protected $fillable = ['event_settings', 'director_emails', 'cc_emails'];
    protected function casts(): array { return ['event_settings'=>'array', 'director_emails'=>'array', 'cc_emails'=>'array']; }
    public static function current(): self { return static::query()->firstOrCreate([], ['event_settings'=>[], 'director_emails'=>[], 'cc_emails'=>[]]); }
    public static function enabled(string $event): bool { $settings=static::query()->first(); return $settings?->event_settings[$event] ?? true; }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tribute extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'mobile',
        'location',
        'email',
        'message',
        'certificate_url',
        'ip_address',
    ];

    /**
     * Get formatted created at time for display
     */
    public function getTimeAgoAttribute(): string
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Scope to get recent tributes
     */
    public function scopeRecent($query, int $limit = 10)
    {
        return $query->orderBy('created_at', 'desc')->limit($limit);
    }

    /**
     * Scope to get total count
     */
    public static function getTotalCount(): int
    {
        return self::count();
    }
}

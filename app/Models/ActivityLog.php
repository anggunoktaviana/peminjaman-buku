<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'user_name',
        'action',
        'model',
        'model_id',
        'description',
        'properties',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'properties' => 'array',
        'created_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function record(string $action, string $description, array $options = []): self
    {
        return self::create([
            'user_id'     => Auth::id(),
            'user_name'   => Auth::user()->name ?? 'System',
            'action'      => $action,
            'model'       => $options['model'] ?? null,
            'model_id'    => $options['model_id'] ?? null,
            'description' => $description,
            'properties'  => $options['properties'] ?? null,
            'ip_address'  => Request::ip(),
            'user_agent'  => Request::userAgent(),
        ]);
    }

    public function scopeAction($query, $action)
    {
        return $action ? $query->where('action', $action) : $query;
    }

    public function scopeModel($query, $model)
    {
        return $model ? $query->where('model', $model) : $query;
    }

    public function scopeSearch($query, $keyword)
    {
        return $keyword
            ? $query->where(function ($q) use ($keyword) {
                $q->where('description', 'like', "%{$keyword}%")
                  ->orWhere('user_name', 'like', "%{$keyword}%");
            })
            : $query;
    }

    public function getBadgeColorAttribute(): string
    {
        return match ($this->action) {
            'created' => 'success',
            'updated' => 'info',
            'deleted' => 'danger',
            'login'   => 'primary',
            'logout'  => 'warning',
            default   => 'secondary',
        };
    }

    public function getIconAttribute(): string
    {
        return match ($this->action) {
            'created' => 'fa-plus-circle',
            'updated' => 'fa-edit',
            'deleted' => 'fa-trash',
            'login'   => 'fa-sign-in-alt',
            'logout'  => 'fa-sign-out-alt',
            default   => 'fa-circle',
        };
    }
}
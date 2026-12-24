<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = ['user_id', 'table_name', 'record_id', 'action', 'old_values', 'new_values', 'created_at'];

    public static function record(Model $model, string $action, ?array $old = null): void
    {
        static::create([
            'user_id' => Auth::id(),
            'table_name' => $model->getTable(),
            'record_id' => $model->getKey(),
            'action' => $action,
            'old_values' => $old ? json_encode($old) : null,
            'new_values' => $action === 'delete' ? null : json_encode($model->toArray()),
            'created_at' => now(),
        ]);
    }
}

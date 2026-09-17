<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ActivityLogService
{
    public static function log(string $action, Model $model, ?User $user = null, ?array $changes = null, ?string $description = null): ActivityLog
    {
        $user = $user ?? auth()->user();

        return ActivityLog::create([
            'action' => $action,
            'model_type' => class_basename($model),
            'model_id' => $model->id,
            'user_id' => $user?->id,
            'changes' => $changes ? json_encode($changes) : null,
            'description' => $description,
        ]);
    }

    public static function logCreated(Model $model, ?User $user = null): ActivityLog
    {
        return self::log('created', $model, $user, null, class_basename($model) . ' created');
    }

    public static function logUpdated(Model $model, array $changes, ?User $user = null): ActivityLog
    {
        return self::log('updated', $model, $user, $changes, class_basename($model) . ' updated');
    }

    public static function logDeleted(Model $model, ?User $user = null): ActivityLog
    {
        return self::log('deleted', $model, $user, null, class_basename($model) . ' deleted');
    }
}

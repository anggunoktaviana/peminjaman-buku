<?php

namespace App\Observers;

use App\Models\ActivityLog;

class ActivityObserver
{
    public function created($model)
    {
        ActivityLog::record('created', 'Menambahkan data ' . class_basename($model), [
            'model' => class_basename($model),
            'model_id' => $model->id,
        ]);
    }

    public function updated($model)
    {
        ActivityLog::record('updated', 'Mengubah data ' . class_basename($model), [
            'model' => class_basename($model),
            'model_id' => $model->id,
        ]);
    }

    public function deleted($model)
    {
        ActivityLog::record('deleted', 'Menghapus data ' . class_basename($model), [
            'model' => class_basename($model),
            'model_id' => $model->id,
        ]);
    }
}
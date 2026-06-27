<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Builder;

trait BelongsToUser
{
    /**
     * Boot the trait — automatically scope queries and set user_id on create.
     */
    protected static function bootBelongsToUser(): void
    {
        // Auto-filter all queries to the logged-in user
        static::addGlobalScope('user', function (Builder $builder) {
            if (auth()->check()) {
                $builder->where($builder->getModel()->getTable() . '.user_id', auth()->id());
            }
        });

        // Auto-set user_id when creating
        static::creating(function ($model) {
            if (auth()->check() && empty($model->user_id)) {
                $model->user_id = auth()->id();
            }
        });
    }

    /**
     * Relationship back to the owning user.
     */
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}

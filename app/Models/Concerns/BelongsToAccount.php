<?php

namespace App\Models\Concerns;

use App\Scopes\AccountScope;

trait BelongsToAccount
{
    protected static function bootBelongsToAccount(): void
    {
        static::addGlobalScope(new AccountScope());

        static::creating(function ($model): void {
            if (empty($model->account_id) && auth()->check()) {
                $model->account_id = auth()->user()->account_id;
            }
        });
    }
}

<?php

namespace App\Support;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

final class UserError
{
    public static function message(Throwable $exception, string $action = 'complete that action'): string
    {
        $reference = strtoupper(Str::random(8));

        Log::error('Handled PayFlow operation failed', [
            'reference' => $reference,
            'exception' => $exception::class,
            'message' => $exception->getMessage(),
            'user_id' => auth()->id(),
            'account_id' => auth()->user()?->account_id,
            'route' => request()->route()?->getName(),
        ]);

        return "We could not {$action}. Please try again. If it continues, contact support and mention {$reference}.";
    }
}

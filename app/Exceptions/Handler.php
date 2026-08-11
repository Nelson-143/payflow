<?php

namespace app\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    public function render($request, Throwable $e)
    {
        if (!app()->isProduction()) {
            return parent::render($request, $e);
        }

        if ($e instanceof \Illuminate\Validation\ValidationException ||
            $e instanceof \Illuminate\Auth\AuthenticationException) {
            return parent::render($request, $e);
        }

        $status = $e instanceof HttpExceptionInterface ? $e->getStatusCode() : 500;
        $messages = [
            401 => 'Please sign in to continue.',
            403 => 'You do not have permission to do that. Ask your account owner if you need access.',
            404 => 'We could not find that record. It may have been removed or belong to another account.',
            419 => 'Your session expired for security. Refresh the page and try again.',
            422 => 'Some information needs your attention. Check the highlighted fields and try again.',
            429 => 'Too many attempts were made. Wait a moment and try again.',
            503 => 'PayFlow is temporarily unavailable while maintenance is completed. Please try again shortly.',
        ];

        if ($status < 500 && isset($messages[$status])) {
            return $this->friendlyResponse($request, $messages[$status], $status);
        }

        $reference = strtoupper(Str::random(8));
        Log::error('PayFlow request failed', [
            'reference' => $reference,
            'exception' => $e::class,
            'message' => $e->getMessage(),
            'user_id' => $request->user()?->id,
            'account_id' => $request->user()?->account_id,
            'route' => $request->route()?->getName(),
        ]);

        $message = $e instanceof QueryException
            ? ($request->isMethodSafe()
                ? 'We could not load this information right now.'
                : 'We could not save your changes. Nothing was completed, so please try again.')
            : 'Something unexpected happened. Please try again.';

        return $this->friendlyResponse($request, $message, 500, $reference);
    }

    private function friendlyResponse(Request $request, string $message, int $status, ?string $reference = null)
    {
        if ($request->expectsJson()) {
            return response()->json(array_filter([
                'message' => $message,
                'reference' => $reference,
            ]), $status);
        }

        return response()->view('errors.friendly', compact('message', 'status', 'reference'), $status);
    }
}

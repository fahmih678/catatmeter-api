<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;

class Handler extends ExceptionHandler
{
    public function render($request, Throwable $exception)
    {
        // Semua response API dalam format JSON
        if ($request->expectsJson()) {
            // Unauthorized (belum login / token tidak valid)
            if ($exception instanceof AuthenticationException) {
                return response()->json([
                    'message' => 'Unauthenticated'
                ], 401);
            }

            // Validasi error (misal input tidak sesuai rule)
            if ($exception instanceof ValidationException) {
                return response()->json([
                    'message' => 'Validation error',
                    'errors' => $exception->errors(),
                ], 422);
            }

            // Jika model tidak ditemukan
            if ($exception instanceof ModelNotFoundException) {
                return response()->json([
                    'message' => 'Resource not found'
                ], 404);
            }

            // Error HTTP umum (misal 403 forbidden, 404 not found manual)
            if ($exception instanceof HttpException) {
                return response()->json([
                    'message' => $exception->getMessage() ?: 'HTTP error'
                ], $exception->getStatusCode());
            }

            // Jika error lain tidak terduga
            return response()->json([
                'message' => 'Server error',
                'error' => $exception->getMessage(),
            ], 500);
        }

        // Untuk request non-API (misalnya web)
        return parent::render($request, $exception);
    }
}

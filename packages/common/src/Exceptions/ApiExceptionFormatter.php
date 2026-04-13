<?php

namespace Amanah\Common\Exceptions;

use Illuminate\Validation\ValidationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class ApiExceptionFormatter
{

    public static function format(Throwable $e): array
    {
        if ($e instanceof AuthenticationException) {
            return self::unauthenticated($e);
        }

        if ($e instanceof AuthorizationException) {
            return self::forbidden($e);
        }

        if ($e instanceof ValidationException) {
            return self::validationFailed($e);
        }

        if ($e instanceof NotFoundHttpException) {
            return self::notFound($e);
        }

        if ($e instanceof MethodNotAllowedHttpException) {
            return self::methodNotAllowed($e);
        }

        if ($e instanceof HttpException) {
            return self::httpException($e);
        }

        return self::serverError($e);
    }

    private static function unauthenticated(AuthenticationException $e): array
    {
        $payload = ['message' => $e->getMessage() ?: 'Unauthenticated.', 'status' => 401];

        return [$payload, 401];
    }

    private static function forbidden(AuthorizationException $e): array
    {
        $payload = ['message' => $e->getMessage() ?: 'Forbidden.', 'status' => 403];

        return [$payload, 403];
    }

    private static function validationFailed(ValidationException $e): array
    {
        $payload = [
            'message' => $e->getMessage() ?: 'Validation failed.',
            'status' => 422,
            'errors' => $e->errors(),
        ];

        return [$payload, 422];
    }

    private static function notFound(NotFoundHttpException $e): array
    {
        $payload = ['message' => $e->getMessage() ?: 'Not Found.', 'status' => 404];

        return [$payload, 404];
    }

    private static function methodNotAllowed(MethodNotAllowedHttpException $e): array
    {
        $payload = ['message' => $e->getMessage() ?: 'Method Not Allowed.', 'status' => 405];

        return [$payload, 405];
    }

    private static function httpException(HttpException $e): array
    {
        $payload = ['message' => $e->getMessage() ?: 'Error.', 'status' => $e->getStatusCode()];

        return [$payload, $e->getStatusCode()];
    }

    private static function serverError(Throwable $e): array
    {
        $payload = ['message' => 'Server Error', 'status' => 500];

        if (app()->environment('local')) {
            $payload['exception'] = get_class($e);
            $payload['trace'] = $e->getTrace();
            $payload['message'] = $e->getMessage();
        }

        return [$payload, 500];
    }
}

<?php

namespace Amanah\Common\Exceptions;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class ApiExceptionFormatter
{

    public static function format(Throwable $e, Request $request): array
    {
        if ($e instanceof AuthenticationException) {
            return self::unauthenticated($e, $request);
        }

        if ($e instanceof AuthorizationException) {
            return self::forbidden($e, $request);
        }

        if ($e instanceof ValidationException) {
            return self::validationFailed($e, $request);
        }

        if ($e instanceof NotFoundHttpException) {
            return self::notFound($e, $request);
        }

        if ($e instanceof MethodNotAllowedHttpException) {
            return self::methodNotAllowed($e, $request);
        }

        if ($e instanceof HttpException) {
            return self::httpException($e, $request);
        }

        return self::serverError($e, $request);
    }

    private static function unauthenticated(AuthenticationException $e, Request $request): array
    {
        return ([['message' => $e->getMessage() ?: 'Unauthenticated.', 'status' => 401], 401]);
    }

    private static function forbidden(AuthorizationException $e, Request $request): array
    {
        return ([['message' => $e->getMessage() ?: 'Forbidden.', 'status' => 403], 403]);
    }

    private static function validationFailed(ValidationException $e, Request $request): array
    {
        $payload = [
            'message' => $e->getMessage() ?: 'Validation failed.',
            'status' => 422,
            'errors' => $e->errors(),
        ];

        return ([$payload, 422]);
    }

    private static function notFound(NotFoundHttpException $e, Request $request): array
    {
        return ([['message' => $e->getMessage() ?: 'Not Found.', 'status' => 404], 404]);
    }

    private static function methodNotAllowed(MethodNotAllowedHttpException $e, Request $request): array
    {
        return ([['message' => $e->getMessage() ?: 'Method Not Allowed.', 'status' => 405], 405]);
    }

    private static function httpException(HttpException $e, Request $request): array
    {
        return ([['message' => $e->getMessage() ?: 'Error.', 'status' => $e->getStatusCode()], $e->getStatusCode()]);
    }

    private static function serverError(Throwable $e, Request $request): array
    {
        $payload = ['message' => 'Server Error', 'status' => 500];

        if (app()->environment('local')) {
            $payload['exception'] = get_class($e);
            $payload['trace'] = $e->getTrace();
            $payload['message'] = $e->getMessage();
        }

        return ([$payload, 500]);
    }
}

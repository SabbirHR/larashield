<?php

namespace Larashield\Support\ResponseBuilder\Http\Helpers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response as HttpResponse;
use Symfony\Component\HttpKernel\Exception\HttpException;
use MarcinOrlowski\ResponseBuilder\ExceptionHandlers\DefaultExceptionHandler;
use Throwable;
use Illuminate\Support\Arr;

class ExceptionHandlerHelper
{
    public static function render(Request $request, Throwable $ex): JsonResponse
    {
        // Handle ValidationException specifically
        if ($ex instanceof \Illuminate\Validation\ValidationException) {
            $errors = $ex->errors();
            $first = Arr::first($errors)[0] ?? 'Validation error';
            $count = max(count($errors) - 1, 0);
            $summary = $count ? "$first (and $count more error" . ($count > 1 ? 's' : '') . ")" : $first;

            return response()->json([
                'success' => false,
                'code'    => 422,
                'locale'  => config('responsebuilder.locale', 'en'),
                'message' => $summary,
                'data'    => ['messages' => $errors],
            ], 422);
        }

        $handlers = config('responsebuilder.exception_handler', []);

        // Ensure default handler exists
        $handlers['default'] ??= [
            'handler' => DefaultExceptionHandler::class,
            'pri'     => -127,
            'config'  => [
                'api_code' => 113,
                'http_code' => 500,
            ],
        ];

        // dd($handlers);
        $class = get_class($ex);

        // Flatten HttpException config to keep as single entry
        if (isset($handlers[HttpException::class]['config'])) {
            $handlers[HttpException::class]['config'] = $handlers[HttpException::class]['config'];
        }

        // Select appropriate handler
        $handlerConfig = $handlers[$class] ?? (
            $ex instanceof HttpException ? $handlers[HttpException::class] : $handlers['default']
        );

        // Determine HTTP status code
        $statusCode = $ex instanceof HttpException
            ? $ex->getStatusCode()
            : ($handlerConfig['config']['http_code'] ?? 500);

        // Get per-status config if exists
        $httpStatusConfig = $handlerConfig['config'][$statusCode] ?? [];

        $apiCode    = $httpStatusConfig['api_code'] ?? ($handlerConfig['config']['api_code'] ?? $statusCode);
        $msgEnforce = $httpStatusConfig['msg_enforce'] ?? ($handlerConfig['config']['msg_enforce'] ?? false);
        $msgKey     = $httpStatusConfig['msg_key'] ?? ($handlerConfig['config']['msg_key'] ?? null);

        // Resolve message
        $message = match (true) {
            $msgEnforce && !empty($msgKey) => $msgKey,
            !empty($msgKey)                 => $msgKey,
            !empty($handlerConfig['message']) => $handlerConfig['message'],
            default                         => $ex->getMessage() ?: (HttpResponse::$statusTexts[$statusCode] ?? 'Error'),
        };

        // Optional debug info
        $debug = config('app.debug') ? [
            'trace' => [
                'class' => $class,
                'file'  => $ex->getFile(),
                'line'  => $ex->getLine(),
            ],
        ] : null;

        return response()->json([
            'success' => false,
            'code'    => $apiCode,
            'locale'  => config('responsebuilder.locale', 'en'),
            'message' => $message,
            'data'    => null,
            'debug'   => $debug,
        ], $statusCode);
    }
}

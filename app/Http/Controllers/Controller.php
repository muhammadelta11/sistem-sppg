<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

abstract class Controller
{
    /**
     * Return standardized success response
     */
    protected function successResponse($data = null, string $message = 'Success', int $statusCode = 200): JsonResponse
    {
        $response = [
            'success' => true,
            'message' => $message,
        ];

        if ($data !== null) {
            if (is_array($data) && isset($data['data'])) {
                // Already paginated or structured
                $response = array_merge($response, $data);
            } else {
                $response['data'] = $data;
            }
        }

        return response()->json($response, $statusCode);
    }

    /**
     * Return standardized error response
     */
    protected function errorResponse(string $message = 'An error occurred', int $statusCode = 500, array $errors = []): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if (!empty($errors)) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $statusCode);
    }

    /**
     * Handle exceptions with proper logging and response
     */
    protected function handleException(\Exception $e, string $context = 'Operation'): JsonResponse
    {
        Log::error("{$context} failed: " . $e->getMessage(), [
            'exception' => get_class($e),
            'trace' => $e->getTraceAsString(),
        ]);

        $statusCode = 500;
        $message = 'An unexpected error occurred';

        if ($e instanceof ValidationException) {
            $statusCode = 422;
            $message = 'Validation failed';
            return $this->errorResponse($message, $statusCode, $e->errors());
        }

        // Don't expose internal errors in production
        if (config('app.debug')) {
            $message = $e->getMessage();
        }

        return $this->errorResponse($message, $statusCode);
    }
}

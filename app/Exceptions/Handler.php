<?php

namespace App\Exceptions;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;
use Illuminate\Support\Str;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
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
     *
     * @return void
     */
    public function register() {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    public function render($request, Throwable $e) {
        if ($e instanceof ValidationException) {
            $key_error = "";
            $formated_error = "";
            collect($e->errors())->each(function($error, $key) use(&$key_error, &$formated_error){
                $key_error = $key;
                $formated_error = Str::replace('.', ' ', $error[0]);
             });

            //custom response
            $response = [
                'success' => false,
                'message' => 'Validation Error',
                'error' => [ $key_error => [$formated_error] ]
            ];

            return response()->json($response, 422);
        }

        if ($e instanceof ModelNotFoundException) {
            $model_name = class_basename($e->getModel());
            //custom response
            $response = [
                'success' => false,
                'message' => "$model_name not found",
                'data' => [],
            ];

            return response()->json($response, 404);
        }

        return parent::render($request, $e);
    }
}

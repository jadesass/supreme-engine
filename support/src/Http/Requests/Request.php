<?php

namespace Kernery\Support\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Factory as ValidationFactory;

abstract class Request extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Create the default validator instance.
     */
}
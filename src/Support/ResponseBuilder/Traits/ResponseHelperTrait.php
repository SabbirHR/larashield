<?php

namespace Larashield\Support\ResponseBuilder\Traits;

use MarcinOrlowski\ResponseBuilder\ResponseBuilder;
use Larashield\Support\ResponseBuilder\Constants\ApiCodes;

trait ResponseHelperTrait
{
    public function successResponse(
        $data = null,
        ?int $api_code = null,
        ?string $message = null,
        ?int $http_code = null,
        ?array $placeholders = null,
        ?array $headers = null,
        ?int $json_opts = null
    ) {
        $builder = ResponseBuilder::asSuccess($api_code ?? ApiCodes::OK)
            ->withData($data)
            ->withMessage($message)
            ->withHttpCode($http_code)
            ->withPlaceholders($placeholders)
            ->withHttpHeaders($headers)
            ->withJsonOptions($json_opts ?? ResponseBuilder::DEFAULT_ENCODING_OPTIONS);

        return $builder->build();
    }

    public function errorResponse(
        $data = null,
        ?int $api_code = null,
        ?string $message = null,
        ?int $http_code = null,
        ?array $placeholders = null,
        ?array $headers = null,
        ?int $json_opts = null
    ) {
        if ($api_code === ApiCodes::OK) {
            throw new \InvalidArgumentException("For error responses, HTTP status code must not be ApiCodes::OK");
        }

        $builder = ResponseBuilder::asError($api_code ?? ApiCodes::BAD_REQUEST)
            ->withData($data)
            ->withMessage($message)
            ->withHttpCode($http_code)
            ->withPlaceholders($placeholders)
            ->withHttpHeaders($headers)
            ->withJsonOptions($json_opts ?? ResponseBuilder::DEFAULT_ENCODING_OPTIONS);

        return $builder->build();
    }
}


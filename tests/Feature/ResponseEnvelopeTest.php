<?php

namespace Larashield\Tests\Feature;

use Larashield\Support\ResponseBuilder\Constants\ApiCodes;
use Larashield\Support\ResponseBuilder\Traits\ResponseHelperTrait;
use Larashield\Tests\TestCase;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

class ResponseEnvelopeTest extends TestCase
{
    private function responder(): object
    {
        return new class {
            use ResponseHelperTrait;
        };
    }

    public function test_success_envelope_carries_data_message_and_code(): void
    {
        $response = $this->responder()->successResponse(
            ['id' => 7],
            ApiCodes::OK,
            'All good',
            HttpResponse::HTTP_OK
        );

        $this->assertSame(HttpResponse::HTTP_OK, $response->getStatusCode());

        $json = $response->getData(true);
        $this->assertSame(ApiCodes::OK, $json['code']);
        $this->assertSame('All good', $json['message']);
        $this->assertSame(['id' => 7], $json['data']);
    }

    public function test_error_envelope_defaults_to_bad_request(): void
    {
        $response = $this->responder()->errorResponse(
            null,
            null,
            'Nope',
            HttpResponse::HTTP_BAD_REQUEST
        );

        $this->assertSame(HttpResponse::HTTP_BAD_REQUEST, $response->getStatusCode());

        $json = $response->getData(true);
        $this->assertSame(ApiCodes::BAD_REQUEST, $json['code']);
        $this->assertSame('Nope', $json['message']);
    }

    public function test_error_envelope_rejects_the_ok_code(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $this->responder()->errorResponse(null, ApiCodes::OK);
    }

    public function test_unauthorized_envelope_uses_the_401_code(): void
    {
        $response = $this->responder()->errorResponse(
            null,
            ApiCodes::UNAUTHORIZED,
            'Invalid credentials',
            HttpResponse::HTTP_UNAUTHORIZED
        );

        $this->assertSame(HttpResponse::HTTP_UNAUTHORIZED, $response->getStatusCode());

        $json = $response->getData(true);
        $this->assertSame(ApiCodes::UNAUTHORIZED, $json['code']);
    }
}

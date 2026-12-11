<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Tests\Connectors;

use RobMellett\BigcommerceHttp\Connectors\PaymentsApiConnector;
use RobMellett\BigcommerceHttp\Tests\TestCase;

class PaymentsApiConnectorTest extends TestCase
{
    public function test_it_resolves_the_payments_base_url_using_the_store_hash(): void
    {
        $connector = new PaymentsApiConnector(storeHash: 'abc123', paymentAccessToken: 'pat');

        $this->assertSame('https://payments.bigcommerce.com/stores/abc123', $connector->resolveBaseUrl());
    }

    public function test_it_authenticates_with_the_payment_access_token(): void
    {
        $connector = new PaymentsApiConnector(storeHash: 'abc123', paymentAccessToken: 'pat');

        $headers = $connector->headers()->all();

        $this->assertSame('PAT pat', $headers['Authorization']);
        $this->assertSame('application/vnd.bc.v1+json', $headers['Accept']);
        $this->assertSame('application/json', $headers['Content-Type']);
    }
}

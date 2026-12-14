<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Tests\Data\Management;

use PHPUnit\Framework\Attributes\DataProvider;
use RobMellett\BigcommerceHttp\Connectors\ManagementApiConnector;
use RobMellett\BigcommerceHttp\Connectors\PaymentsApiConnector;
use RobMellett\BigcommerceHttp\Data\Management\Payments\AcceptedPaymentMethod;
use RobMellett\BigcommerceHttp\Data\Management\Payments\CreatePaymentAccessTokenPayload;
use RobMellett\BigcommerceHttp\Data\Management\Payments\Instruments\CardInstrument;
use RobMellett\BigcommerceHttp\Data\Management\Payments\Instruments\GiftCertificateInstrument;
use RobMellett\BigcommerceHttp\Data\Management\Payments\Instruments\PaymentInstrument;
use RobMellett\BigcommerceHttp\Data\Management\Payments\Instruments\StoreCreditInstrument;
use RobMellett\BigcommerceHttp\Data\Management\Payments\Instruments\StoredCardInstrument;
use RobMellett\BigcommerceHttp\Data\Management\Payments\Instruments\StoredPayPalAccountInstrument;
use RobMellett\BigcommerceHttp\Data\Management\Payments\Instruments\TokenizedCardInstrument;
use RobMellett\BigcommerceHttp\Data\Management\Payments\Payment;
use RobMellett\BigcommerceHttp\Data\Management\Payments\PaymentAccessToken;
use RobMellett\BigcommerceHttp\Data\Management\Payments\ProcessPaymentPayload;
use RobMellett\BigcommerceHttp\Requests\Management\Payments\CreatePaymentAccessTokenRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Payments\GetAcceptedPaymentMethodsRequest;
use RobMellett\BigcommerceHttp\Requests\Payments\ProcessPaymentRequest;
use RobMellett\BigcommerceHttp\Tests\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

class PaymentDataTest extends TestCase
{
    public function test_it_creates_a_payment_access_token(): void
    {
        $mockClient = new MockClient(['*' => MockResponse::make(['data' => ['id' => 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9'], 'meta' => []], 201)]);
        $connector = new ManagementApiConnector(storeHash: 'abc123', accessToken: 'token');
        $connector->withMockClient($mockClient);

        $token = $connector->send(new CreatePaymentAccessTokenRequest(new CreatePaymentAccessTokenPayload(orderId: 100)))->dto();

        $this->assertSame(['order' => ['id' => 100]], $mockClient->getLastPendingRequest()?->body()?->all());
        $this->assertInstanceOf(PaymentAccessToken::class, $token);
        $this->assertSame('eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9', $token->id);
        $this->assertSame(
            ['order' => ['id' => 100, 'is_recurring' => true]],
            (new CreatePaymentAccessTokenPayload(orderId: 100, isRecurring: true))->toArray(),
        );
    }

    public function test_an_accepted_payment_methods_response_becomes_a_list_of_methods(): void
    {
        $connector = new ManagementApiConnector(storeHash: 'abc123', accessToken: 'token');
        $connector->withMockClient(new MockClient(['*' => MockResponse::make($this->fixture('Management/payment-methods.json'))]));

        $methods = $connector->send(new GetAcceptedPaymentMethodsRequest(['order_id' => 100]))->dto();

        $this->assertIsArray($methods);
        $method = $methods[0];
        $this->assertInstanceOf(AcceptedPaymentMethod::class, $method);
        $this->assertSame('braintree.card', $method->id);
        $this->assertTrue($method->testMode);
        $this->assertSame('VISA', $method->supportedInstruments[0]->instrumentType);
        $this->assertTrue($method->supportedInstruments[0]->verificationValueRequired);

        $stored = $method->storedInstruments[0];
        $this->assertSame('stored_card', $stored->type);
        $this->assertTrue($stored->isDefault);
        $this->assertSame('1111', $stored->last4);
        $this->assertSame(2030, $stored->expiryYear);
    }

    public function test_it_processes_a_payment(): void
    {
        $mockClient = new MockClient(['*' => MockResponse::make(['data' => [
            'id' => '227d9e1e-94f8-408c-95a5-f97b30592eb7',
            'transaction_type' => 'purchase',
            'status' => 'success',
        ]], 202)]);
        $connector = new PaymentsApiConnector(storeHash: 'abc123', paymentAccessToken: 'pat');
        $connector->withMockClient($mockClient);

        $payment = $connector->send(new ProcessPaymentRequest(new ProcessPaymentPayload(
            instrument: new StoredCardInstrument(token: 'abc', verificationValue: '123'),
            paymentMethodId: 'braintree.card',
        )))->dto();

        $this->assertSame([
            'payment' => [
                'instrument' => ['type' => 'stored_card', 'token' => 'abc', 'verification_value' => '123'],
                'payment_method_id' => 'braintree.card',
            ],
        ], $mockClient->getLastPendingRequest()?->body()?->all());
        $this->assertInstanceOf(Payment::class, $payment);
        $this->assertSame('227d9e1e-94f8-408c-95a5-f97b30592eb7', $payment->id);
        $this->assertSame('purchase', $payment->transactionType);
        $this->assertTrue($payment->isSuccessful());
    }

    /**
     * @param  array<string, mixed>  $expected
     */
    #[DataProvider('instruments')]
    public function test_each_instrument_serializes_with_its_type(PaymentInstrument $instrument, array $expected): void
    {
        $this->assertSame($expected, $instrument->toArray());
    }

    /**
     * @return array<string, array{0: PaymentInstrument, 1: array<string, mixed>}>
     */
    public static function instruments(): array
    {
        return [
            'card' => [
                new CardInstrument(cardholderName: 'Jane Doe', number: '4111111111111111', expiryMonth: 3, expiryYear: 2030, verificationValue: '123'),
                ['type' => 'card', 'cardholder_name' => 'Jane Doe', 'number' => '4111111111111111', 'expiry_month' => 3, 'expiry_year' => 2030, 'verification_value' => '123'],
            ],
            'stored card' => [new StoredCardInstrument(token: 'abc'), ['type' => 'stored_card', 'token' => 'abc']],
            'stored paypal account' => [new StoredPayPalAccountInstrument(token: 'def'), ['type' => 'stored_paypal_account', 'token' => 'def']],
            'gift certificate' => [new GiftCertificateInstrument(giftCertificateCode: 'GC-123'), ['type' => 'gift_certificate', 'gift_certificate_code' => 'GC-123']],
            'store credit' => [new StoreCreditInstrument, ['type' => 'store_credit']],
            'tokenized card' => [
                new TokenizedCardInstrument(token: 'tok', iin: '411111', lastFourDigits: '1111', expirationMonth: '03', expirationYear: '2030'),
                ['type' => 'tokenized_card', 'token' => 'tok', 'iin' => '411111', 'last_four_digits' => '1111', 'expiration_month' => '03', 'expiration_year' => '2030'],
            ],
        ];
    }
}

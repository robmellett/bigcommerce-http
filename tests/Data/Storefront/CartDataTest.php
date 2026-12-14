<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Tests\Data\Storefront;

use RobMellett\BigcommerceHttp\Connectors\StorefrontApiConnector;
use RobMellett\BigcommerceHttp\Data\Storefront\Carts\AddCartLineItemsPayload;
use RobMellett\BigcommerceHttp\Data\Storefront\Carts\Cart;
use RobMellett\BigcommerceHttp\Data\Storefront\Carts\CartGiftCertificatePayload;
use RobMellett\BigcommerceHttp\Data\Storefront\Carts\CartLineItemPayload;
use RobMellett\BigcommerceHttp\Data\Storefront\Carts\CartOptionSelection;
use RobMellett\BigcommerceHttp\Data\Storefront\Carts\CreateCartPayload;
use RobMellett\BigcommerceHttp\Data\Storefront\Carts\GiftCertificateContact;
use RobMellett\BigcommerceHttp\Data\Storefront\Carts\UpdateCartLineItemPayload;
use RobMellett\BigcommerceHttp\Requests\Storefront\Carts\AddCartLineItemRequest;
use RobMellett\BigcommerceHttp\Requests\Storefront\Carts\CreateCartRequest;
use RobMellett\BigcommerceHttp\Requests\Storefront\Carts\DeleteCartLineItemRequest;
use RobMellett\BigcommerceHttp\Requests\Storefront\Carts\GetCartRequest;
use RobMellett\BigcommerceHttp\Requests\Storefront\Carts\UpdateCartCurrencyRequest;
use RobMellett\BigcommerceHttp\Requests\Storefront\Carts\UpdateCartLineItemRequest;
use RobMellett\BigcommerceHttp\Tests\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

class CartDataTest extends TestCase
{
    public function test_the_sessions_cart_becomes_a_cart(): void
    {
        $connector = $this->connectorReturning(MockResponse::make($this->fixture('Storefront/carts.json')));

        $cart = $connector->send(new GetCartRequest)->dto();

        $this->assertInstanceOf(Cart::class, $cart);
        $this->assertSame('bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', $cart->id);
        $this->assertSame(0, $cart->customerId);
        $this->assertSame('AUD', $cart->currencyCode);
        $this->assertTrue($cart->isTaxIncluded);
        $this->assertSame(120.0, $cart->baseAmount);
        $this->assertSame(110.0, $cart->cartAmount);
        $this->assertSame('SAVE10', $cart->coupons[0]->code);
        $this->assertSame('2', $cart->coupons[0]->couponType);
        $this->assertSame(10.0, $cart->discounts[0]->discountedAmount);
        $this->assertSame('en', $cart->locale);
        $this->assertSame('2026-12-01T03:20:11+00:00', $cart->updatedTime?->format(DATE_ATOM));

        $shirt = $cart->lineItems->physicalItems[0];
        $this->assertSame(123, $shirt->productId);
        $this->assertSame(456, $shirt->variantId);
        $this->assertNull($shirt->parentId);
        $this->assertSame('Acme', $shirt->brand);
        $this->assertSame(2, $shirt->quantity);
        $this->assertTrue($shirt->isShippingRequired);
        $this->assertSame(110.0, $shirt->extendedSalePrice);
        $this->assertSame('M', $shirt->options[0]->value);
        $this->assertSame(125, $shirt->options[0]->nameId);

        $this->assertNull($cart->lineItems->digitalItems[0]->isShippingRequired);
        $this->assertSame('jane@example.com', $cart->lineItems->giftCertificates[0]->sender->email);
        $this->assertSame(15.0, $cart->lineItems->customItems[0]->listPrice);
        $this->assertCount(2, $cart->lineItems->productItems());
    }

    public function test_a_session_without_a_cart_returns_no_cart(): void
    {
        $connector = $this->connectorReturning(MockResponse::make([]));

        $this->assertNull($connector->send(new GetCartRequest)->dto());
    }

    public function test_it_sends_a_create_cart_payload_as_the_request_body(): void
    {
        $mockClient = new MockClient(['*' => MockResponse::make($this->fixture('Storefront/cart.json'))]);
        $connector = new StorefrontApiConnector(storeDomain: 'store.example.com');
        $connector->withMockClient($mockClient);

        $response = $connector->send(new CreateCartRequest(new CreateCartPayload(
            lineItems: [
                new CartLineItemPayload(quantity: 2, productId: 123, variantId: 456),
                new CartLineItemPayload(quantity: 1, productId: 230, optionSelections: [
                    new CartOptionSelection(optionId: 10, optionValue: 'Some Text Value'),
                ]),
            ],
            giftCertificates: [
                new CartGiftCertificatePayload(
                    name: 'Birthday Gift',
                    theme: 'birthday.html',
                    amount: 50.0,
                    quantity: 1,
                    sender: new GiftCertificateContact('Jane Doe', 'jane@example.com'),
                    recipient: new GiftCertificateContact('John Doe', 'john@example.com'),
                    message: 'Happy birthday!',
                ),
            ],
            locale: 'en',
        )));

        $this->assertSame([
            'lineItems' => [
                ['quantity' => 2, 'productId' => 123, 'variantId' => 456],
                ['quantity' => 1, 'productId' => 230, 'optionSelections' => [
                    ['optionId' => 10, 'optionValue' => 'Some Text Value'],
                ]],
            ],
            'giftCertificates' => [
                [
                    'name' => 'Birthday Gift',
                    'theme' => 'birthday.html',
                    'amount' => 50.0,
                    'quantity' => 1,
                    'sender' => ['name' => 'Jane Doe', 'email' => 'jane@example.com'],
                    'recipient' => ['name' => 'John Doe', 'email' => 'john@example.com'],
                    'message' => 'Happy birthday!',
                ],
            ],
            'locale' => 'en',
        ], $mockClient->getLastPendingRequest()?->body()?->all());
        $this->assertInstanceOf(Cart::class, $response->dto());
    }

    public function test_line_item_payloads_are_sent_as_the_request_body(): void
    {
        $mockClient = new MockClient(['*' => MockResponse::make($this->fixture('Storefront/cart.json'))]);
        $connector = new StorefrontApiConnector(storeDomain: 'store.example.com');
        $connector->withMockClient($mockClient);

        $added = $connector->send(new AddCartLineItemRequest(
            cartId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
            payload: new AddCartLineItemsPayload(lineItems: [new CartLineItemPayload(quantity: 1, productId: 124)]),
        ));

        $this->assertSame(
            ['lineItems' => [['quantity' => 1, 'productId' => 124]]],
            $mockClient->getLastPendingRequest()?->body()?->all(),
        );
        $this->assertInstanceOf(Cart::class, $added->dto());

        $connector->send(new UpdateCartLineItemRequest(
            cartId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
            itemId: '6e193ce6-f327-4dcc-b75e-72cf6738525e',
            payload: new UpdateCartLineItemPayload(new CartLineItemPayload(quantity: 3, productId: 123, variantId: 456)),
        ));

        $this->assertSame(
            ['lineItem' => ['quantity' => 3, 'productId' => 123, 'variantId' => 456]],
            $mockClient->getLastPendingRequest()?->body()?->all(),
        );
    }

    public function test_changing_the_currency_returns_the_cart(): void
    {
        $connector = $this->connectorReturning(MockResponse::make($this->fixture('Storefront/cart.json')));

        $cart = $connector->send(new UpdateCartCurrencyRequest('bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', 'AUD'))->dto();

        $this->assertInstanceOf(Cart::class, $cart);
    }

    public function test_deleting_the_last_line_item_returns_no_cart(): void
    {
        $connector = $this->connectorReturning(MockResponse::make('', 204));

        $cart = $connector->send(new DeleteCartLineItemRequest(
            cartId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
            itemId: '6e193ce6-f327-4dcc-b75e-72cf6738525e',
        ))->dto();

        $this->assertNull($cart);
    }

    private function connectorReturning(MockResponse $response): StorefrontApiConnector
    {
        $connector = new StorefrontApiConnector(storeDomain: 'store.example.com');
        $connector->withMockClient(new MockClient(['*' => $response]));

        return $connector;
    }
}

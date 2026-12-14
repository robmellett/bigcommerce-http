<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Tests\Data\Management;

use RobMellett\BigcommerceHttp\Connectors\ManagementApiConnector;
use RobMellett\BigcommerceHttp\Data\Management\Carts\AddCartLineItemsPayload;
use RobMellett\BigcommerceHttp\Data\Management\Carts\Cart;
use RobMellett\BigcommerceHttp\Data\Management\Carts\CartCustomItemPayload;
use RobMellett\BigcommerceHttp\Data\Management\Carts\CartGiftCertificatePayload;
use RobMellett\BigcommerceHttp\Data\Management\Carts\CartLineItemPayload;
use RobMellett\BigcommerceHttp\Data\Management\Carts\CartOptionSelection;
use RobMellett\BigcommerceHttp\Data\Management\Carts\CreateCartPayload;
use RobMellett\BigcommerceHttp\Data\Management\Carts\GiftCertificateContact;
use RobMellett\BigcommerceHttp\Data\Management\Carts\UpdateCartLineItemPayload;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\AddManagementCartLineItemsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\CreateManagementCartRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\DeleteManagementCartLineItemRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\GetManagementCartRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\UpdateManagementCartLineItemRequest;
use RobMellett\BigcommerceHttp\Tests\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

class CartDataTest extends TestCase
{
    public function test_a_cart_response_becomes_a_cart(): void
    {
        $connector = $this->connectorReturning(MockResponse::make($this->fixture('Management/cart.json')));

        $cart = $connector->send(new GetManagementCartRequest('bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b'))->dto();

        $this->assertInstanceOf(Cart::class, $cart);
        $this->assertSame('bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', $cart->id);
        $this->assertSame(11, $cart->customerId);
        $this->assertSame(1, $cart->channelId);
        $this->assertSame('AUD', $cart->currencyCode);
        $this->assertTrue($cart->taxIncluded);
        $this->assertSame(120.0, $cart->baseAmount);
        $this->assertSame(110.0, $cart->cartAmount);
        $this->assertSame('SAVE10', $cart->coupons[0]->code);
        $this->assertSame(10.0, $cart->discounts[0]->discountedAmount);
        $this->assertSame('2026-12-01T03:15:42+00:00', $cart->createdTime?->format(DATE_ATOM));
        $this->assertSame('https://store.example.com/cart.php?action=loadInCheckout&id=bb1b6bdb', $cart->redirectUrls?->checkoutUrl);

        $shirt = $cart->lineItems->physicalItems[0];
        $this->assertSame('6e193ce6-f327-4dcc-b75e-72cf6738525e', $shirt->id);
        $this->assertSame(123, $shirt->productId);
        $this->assertSame(456, $shirt->variantId);
        $this->assertSame(2, $shirt->quantity);
        $this->assertSame(110.0, $shirt->extendedSalePrice);
        $this->assertSame('Size', $shirt->options[0]->name);
        $this->assertSame(127, $shirt->options[0]->valueId);

        $this->assertSame('Ebook', $cart->lineItems->digitalItems[0]->name);
        $this->assertSame('john@example.com', $cart->lineItems->giftCertificates[0]->recipient->email);
        $this->assertSame('ENGRAVING', $cart->lineItems->customItems[0]->sku);
        $this->assertCount(2, $cart->lineItems->productItems());
    }

    public function test_a_cart_without_optional_sections_still_hydrates(): void
    {
        $cart = Cart::fromArray([
            'id' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
            'customer_id' => 0,
            'currency' => ['code' => 'USD'],
            'base_amount' => 10,
            'cart_amount' => 10,
            'line_items' => ['physical_items' => [], 'digital_items' => []],
        ]);

        $this->assertSame(0, $cart->customerId);
        $this->assertNull($cart->redirectUrls);
        $this->assertNull($cart->createdTime);
        $this->assertSame([], $cart->lineItems->giftCertificates);
        $this->assertSame([], $cart->coupons);
    }

    public function test_it_sends_a_create_cart_payload_as_the_request_body(): void
    {
        $mockClient = new MockClient(['*' => MockResponse::make($this->fixture('Management/cart.json'), 201)]);
        $connector = new ManagementApiConnector(storeHash: 'abc123', accessToken: 'token');
        $connector->withMockClient($mockClient);

        $response = $connector->send(new CreateManagementCartRequest(new CreateCartPayload(
            lineItems: [
                new CartLineItemPayload(quantity: 2, productId: 123, variantId: 456),
                new CartLineItemPayload(quantity: 1, productId: 125, optionSelections: [
                    new CartOptionSelection(optionId: 10, optionValue: 117),
                    new CartOptionSelection(optionId: 11, optionValue: 'Happy birthday'),
                ]),
            ],
            customItems: [
                new CartCustomItemPayload(sku: 'ENGRAVING', name: 'Engraving', quantity: 1, listPrice: 15.0),
            ],
            giftCertificates: [
                new CartGiftCertificatePayload(
                    name: 'Birthday Gift',
                    theme: 'birthday.html',
                    amount: 50.0,
                    quantity: 1,
                    sender: new GiftCertificateContact('Jane Doe', 'jane@example.com'),
                    recipient: new GiftCertificateContact('John Doe', 'john@example.com'),
                ),
            ],
            customerId: 11,
            channelId: 1,
            currencyCode: 'AUD',
            locale: 'en',
        )));

        $this->assertSame([
            'customer_id' => 11,
            'line_items' => [
                ['quantity' => 2, 'product_id' => 123, 'variant_id' => 456],
                ['quantity' => 1, 'product_id' => 125, 'option_selections' => [
                    ['option_id' => 10, 'option_value' => 117],
                    ['option_id' => 11, 'option_value' => 'Happy birthday'],
                ]],
            ],
            'custom_items' => [
                ['sku' => 'ENGRAVING', 'name' => 'Engraving', 'quantity' => 1, 'list_price' => 15.0],
            ],
            'gift_certificates' => [
                [
                    'name' => 'Birthday Gift',
                    'theme' => 'birthday.html',
                    'amount' => 50.0,
                    'quantity' => 1,
                    'sender' => ['name' => 'Jane Doe', 'email' => 'jane@example.com'],
                    'recipient' => ['name' => 'John Doe', 'email' => 'john@example.com'],
                ],
            ],
            'channel_id' => 1,
            'currency' => ['code' => 'AUD'],
            'locale' => 'en',
        ], $mockClient->getLastPendingRequest()?->body()?->all());
        $this->assertInstanceOf(Cart::class, $response->dto());
    }

    public function test_line_item_payloads_are_sent_as_the_request_body(): void
    {
        $mockClient = new MockClient(['*' => MockResponse::make($this->fixture('Management/cart.json'))]);
        $connector = new ManagementApiConnector(storeHash: 'abc123', accessToken: 'token');
        $connector->withMockClient($mockClient);

        $connector->send(new AddManagementCartLineItemsRequest(
            cartId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
            payload: new AddCartLineItemsPayload(lineItems: [new CartLineItemPayload(quantity: 1, productId: 124)]),
        ));

        $this->assertSame(
            ['line_items' => [['quantity' => 1, 'product_id' => 124]]],
            $mockClient->getLastPendingRequest()?->body()?->all(),
        );

        $connector->send(new UpdateManagementCartLineItemRequest(
            cartId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
            itemId: '6e193ce6-f327-4dcc-b75e-72cf6738525e',
            payload: new UpdateCartLineItemPayload(new CartLineItemPayload(quantity: 3, productId: 123, variantId: 456)),
        ));

        $this->assertSame(
            ['line_item' => ['quantity' => 3, 'product_id' => 123, 'variant_id' => 456]],
            $mockClient->getLastPendingRequest()?->body()?->all(),
        );
    }

    public function test_deleting_the_last_line_item_returns_no_cart(): void
    {
        $connector = $this->connectorReturning(MockResponse::make('', 204));

        $cart = $connector->send(new DeleteManagementCartLineItemRequest(
            cartId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
            itemId: '6e193ce6-f327-4dcc-b75e-72cf6738525e',
        ))->dto();

        $this->assertNull($cart);
    }

    private function connectorReturning(MockResponse $response): ManagementApiConnector
    {
        $connector = new ManagementApiConnector(storeHash: 'abc123', accessToken: 'token');
        $connector->withMockClient(new MockClient(['*' => $response]));

        return $connector;
    }
}

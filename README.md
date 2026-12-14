# A Saloon-based HTTP client for the BigCommerce API

[![Latest Version on Packagist](https://img.shields.io/packagist/v/robmellett/bigcommerce-http.svg?style=flat-square)](https://packagist.org/packages/robmellett/bigcommerce-http)
[![GitHub Tests Action Status](https://github.com/robmellett/bigcommerce-http/actions/workflows/run-tests.yml/badge.svg)](https://github.com/robmellett/bigcommerce-http/actions?query=workflow%3Arun-tests+branch%3Amain)
[![GitHub Code Style Action Status](https://github.com/robmellett/bigcommerce-http/actions/workflows/fix-php-code-style-issues.yml/badge.svg)](https://github.com/robmellett/bigcommerce-http/actions?query=workflow%3A"Fix+PHP+code+style+issues"+branch%3Amain)
[![Total Downloads](https://img.shields.io/packagist/dt/robmellett/bigcommerce-http.svg?style=flat-square)](https://packagist.org/packages/robmellett/bigcommerce-http)

A [Saloon](https://docs.saloon.dev)-based HTTP client for the BigCommerce API, packaged for Laravel. It ships one Request class per API operation, so every endpoint is a typed, testable, mockable object.

**Current coverage** is the core resources most storefronts and admin integrations need:

- **Storefront REST API** (`api/storefront`, same-origin/cookie authenticated): Carts, Checkouts, Customers
- **Management API v3** (`api.bigcommerce.com`, token authenticated): Catalog (products, variants, options and modifiers, categories and category trees, brands), Customers (segments, shopper profiles, subscribers, wishlists), Orders (payments/refunds/metafields/settings), Channels, Inventory, Price Lists, Promotions, Carts and Checkouts, Abandoned Carts, Storefront content (sites, routes, redirects, pages, scripts, widgets, themes), Webhooks, Shipping, Tax, Settings
- **Management API v2** (token authenticated): Orders (products, shipping addresses, shipments, statuses), Customer Groups, Coupons, Store Information, Currencies, Shipping Zones
- **Payments API** (`payments.bigcommerce.com`, payment access token authenticated): Processing payments
- **Typed data objects** for carts, checkouts, customers, payments and orders: payload classes for request bodies and readonly response objects via `->dto()` (see [Data objects](#data-objects))

Endpoints not listed here aren't covered yet — contributions welcome.

## Installation

You can install the package via composer:

```bash
composer require robmellett/bigcommerce-http
```

You can publish the config file with:

```bash
php artisan vendor:publish --tag="bigcommerce-http-config"
```

This is the contents of the published config file:

```php
return [
    'store_hash' => env('BIGCOMMERCE_STORE_HASH'),
    'access_token' => env('BIGCOMMERCE_ACCESS_TOKEN'),
    'client_id' => env('BIGCOMMERCE_CLIENT_ID'),
    'store_domain' => env('BIGCOMMERCE_STORE_DOMAIN'),
];
```

## Configuration

Add the following to your `.env`:

```dotenv
BIGCOMMERCE_STORE_HASH=abc123
BIGCOMMERCE_ACCESS_TOKEN=xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
BIGCOMMERCE_CLIENT_ID=xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
BIGCOMMERCE_STORE_DOMAIN=yourstore.example.com
```

- `BIGCOMMERCE_STORE_HASH` and `BIGCOMMERCE_ACCESS_TOKEN` come from an API account under **Settings > API accounts** in the store's control panel. See [Authentication and example requests](https://developer.bigcommerce.com/docs/start/authentication) for how to generate one. `BIGCOMMERCE_CLIENT_ID` is optional and only needed if your API account requires it.
- `BIGCOMMERCE_STORE_DOMAIN` is the storefront's URL authority (e.g. `yourstore.example.com`, or a custom domain), used for Storefront API requests.

## Usage

This package exposes four Saloon connectors, matching BigCommerce's REST APIs:

| Connector | Base URL | Auth | Used for |
|---|---|---|---|
| `RobMellett\BigcommerceHttp\Connectors\ManagementApiConnector` | `https://api.bigcommerce.com/stores/{store_hash}/v3` | `X-Auth-Token` header (API account access token) | Products, Customers, Orders, Channels, and most store admin data |
| `RobMellett\BigcommerceHttp\Connectors\PaymentsApiConnector` | `https://payments.bigcommerce.com/stores/{store_hash}` | `Authorization: PAT {token}` (a per-order payment access token) | Processing payments |
| `RobMellett\BigcommerceHttp\Connectors\ManagementApiV2Connector` | `https://api.bigcommerce.com/stores/{store_hash}/v2` | Same as v3 | Legacy v2-only resources: orders, coupons, customer groups, store information, currencies, shipping zones |
| `RobMellett\BigcommerceHttp\Connectors\StorefrontApiConnector` | `https://{store_domain}/api/storefront` | Same-origin CORS / the shopper's storefront session cookie — no BigCommerce token needed | Carts, Checkouts, storefront Customer creation |

The `BigcommerceHttp` facade builds each connector from your config for you: `management()` (v3), `managementV2()` (v2), `storefront()`, and `payments($paymentAccessToken)`.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductsRequest;

$response = BigcommerceHttp::management()->send(new GetProductsRequest(
    queryParams: ['include' => 'images,variants', 'limit' => 50],
));

$products = $response->json('data');
```

The Storefront API is authenticated by the shopper's own storefront session cookie rather than a store-wide token, so when calling it from a Laravel backend (rather than the browser directly) forward the visitor's session cookie:

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Storefront\Carts\GetCartRequest;

$response = BigcommerceHttp::storefront(cookie: request()->headers->get('Cookie'))
    ->send(new GetCartRequest());

$cart = $response->json();
```

You can also construct any connector directly, which is useful in multi-tenant apps where the store hash/token/domain aren't fixed in config:

```php
use RobMellett\BigcommerceHttp\Connectors\ManagementApiConnector;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductRequest;

$connector = new ManagementApiConnector(storeHash: 'abc123', accessToken: 'xxxxxxxx');

$response = $connector->send(new GetProductRequest(productId: 118));
```

### Error handling

All connectors throw on non-2xx responses (via Saloon's `AlwaysThrowOnErrors`), so you can wrap calls in a try/catch instead of checking `$response->failed()` manually:

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductRequest;
use Saloon\Exceptions\Request\Statuses\NotFoundException;
use Saloon\Exceptions\Request\RequestException;

try {
    $response = BigcommerceHttp::management()->send(new GetProductRequest(productId: 118));
} catch (NotFoundException $exception) {
    // 404 from BigCommerce
} catch (RequestException $exception) {
    // any other 4xx/5xx from BigCommerce
}
```

### Pagination and filtering

Management API `GET` list endpoints (e.g. `GetProductsRequest`, `GetCustomersRequest`, `GetChannelsRequest`) accept a `queryParams` array that's sent through as-is, so you can pass any of BigCommerce's filter, sort, `include`, `page`, and `limit` parameters documented for that endpoint:

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductsRequest;

$response = BigcommerceHttp::management()->send(new GetProductsRequest(
    queryParams: ['page' => 2, 'limit' => 50, 'name:like' => 'Shirt'],
));

$pagination = $response->json('meta.pagination');
```

### Management API v2

Resources that BigCommerce only offers on the legacy v2 API live under `RobMellett\BigcommerceHttp\Requests\ManagementV2` and are sent through `BigcommerceHttp::managementV2()`. It uses the same credentials as v3. v2 responses are not wrapped in a `data` envelope, and v2 list endpoints paginate with `page` and `limit` but return no `meta.pagination` block:

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;

$response = BigcommerceHttp::managementV2()->send($request);

$resource = $response->json(); // the resource or list itself, not ['data' => ...]
```

### Data objects

The requests on the path to an order (carts, checkouts, customers, payments and v2 orders) also work with typed data objects under `RobMellett\BigcommerceHttp\Data`. The namespaces match the request namespaces (`Data\Storefront\...`, `Data\Management\...`, `Data\ManagementV2\...`), because each API has its own field names and casing.

- **Payloads** (`...Payload`) are request bodies. Any request that takes `$payload` also accepts its payload class in place of the array. Optional fields left `null` are not sent.
- **Response objects** are readonly classes built from the response body. Call `->dto()` on the response to get one, or a `list` of them for list endpoints.

Passing an array and calling `->json()` still work. The data objects cover the main fields; for anything else, use `->json()`.

```php
use RobMellett\BigcommerceHttp\Data\Management\Carts\Cart;
use RobMellett\BigcommerceHttp\Data\Management\Carts\CartLineItemPayload;
use RobMellett\BigcommerceHttp\Data\Management\Carts\CreateCartPayload;
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\CreateManagementCartRequest;

/** @var Cart $cart */
$cart = BigcommerceHttp::management()->send(new CreateManagementCartRequest(new CreateCartPayload(
    lineItems: [new CartLineItemPayload(quantity: 2, productId: 123, variantId: 456)],
    customerId: 11,
    channelId: 1,
)))->dto();

$cart->id;                                   // 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b'
$cart->cartAmount;                           // 110.0
$cart->lineItems->physicalItems[0]->sku;     // 'SHIRT-BLU-M'
```

#### Creating and paying for an order

From a cart to a paid order through the Management API (the checkout id is the cart id):

```php
use RobMellett\BigcommerceHttp\Data\Management\Checkouts\CheckoutAddressPayload;
use RobMellett\BigcommerceHttp\Data\Management\Checkouts\ConsignmentLineItemPayload;
use RobMellett\BigcommerceHttp\Data\Management\Checkouts\CreateConsignmentPayload;
use RobMellett\BigcommerceHttp\Data\Management\Checkouts\UpdateConsignmentPayload;
use RobMellett\BigcommerceHttp\Data\Management\Payments\CreatePaymentAccessTokenPayload;
use RobMellett\BigcommerceHttp\Data\Management\Payments\Instruments\StoredCardInstrument;
use RobMellett\BigcommerceHttp\Data\Management\Payments\ProcessPaymentPayload;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\AddManagementCheckoutBillingAddressRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\CreateManagementCheckoutConsignmentsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\CreateOrderFromCheckoutRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\UpdateManagementCheckoutConsignmentRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Payments\CreatePaymentAccessTokenRequest;
use RobMellett\BigcommerceHttp\Requests\Payments\ProcessPaymentRequest;

$management = BigcommerceHttp::management();

$address = new CheckoutAddressPayload(
    email: 'jane@example.com',
    countryCode: 'AU',
    firstName: 'Jane',
    lastName: 'Doe',
    address1: '1 George St',
    city: 'Sydney',
    stateOrProvince: 'New South Wales',
    postalCode: '2000',
);

$management->send(new AddManagementCheckoutBillingAddressRequest($cart->id, $address));

$checkout = $management->send(new CreateManagementCheckoutConsignmentsRequest(
    checkoutId: $cart->id,
    data: [new CreateConsignmentPayload(
        address: $address,
        lineItems: array_map(
            fn ($item) => new ConsignmentLineItemPayload(itemId: $item->id, quantity: $item->quantity),
            $cart->lineItems->physicalItems,
        ),
    )],
    queryParams: ['include' => 'consignments.available_shipping_options'],
))->dto();

$consignment = $checkout->consignments[0];

$management->send(new UpdateManagementCheckoutConsignmentRequest(
    checkoutId: $cart->id,
    consignmentId: $consignment->id,
    payload: UpdateConsignmentPayload::selectShippingOption($consignment->availableShippingOptions[0]->id),
));

$order = $management->send(new CreateOrderFromCheckoutRequest($cart->id))->dto();

$token = $management->send(new CreatePaymentAccessTokenRequest(
    new CreatePaymentAccessTokenPayload(orderId: $order->id),
))->dto();

$payment = BigcommerceHttp::payments($token->id)->send(new ProcessPaymentRequest(new ProcessPaymentPayload(
    instrument: new StoredCardInstrument(token: $storedCardToken),
    paymentMethodId: 'stripe.card',
)))->dto();

$payment->isSuccessful();
```

To create an order directly, without a cart or checkout, send `Data\ManagementV2\Orders\CreateOrderPayload` through `CreateOrderRequest` on `BigcommerceHttp::managementV2()`. Use `OrderProductPayload::catalog(...)` for catalog products and `OrderProductPayload::custom(...)` for products that aren't in the catalog. v2 returns money as decimal strings such as `"10.0000"`, and the v2 data objects keep them as strings so no precision is lost.

---

## Storefront API

### Carts

Manage cart operations and data on BigCommerce-hosted storefronts (`/api/storefront/carts`).

**Get a Cart**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Storefront\Carts\GetCartRequest;

$response = BigcommerceHttp::storefront(cookie: $cookie)->send(
    new GetCartRequest(include: ['lineItems.physicalItems.options']),
);

$cart = $response->json();
```

**Create a Cart**

```php
use RobMellett\BigcommerceHttp\Requests\Storefront\Carts\CreateCartRequest;

$response = BigcommerceHttp::storefront(cookie: $cookie)->send(new CreateCartRequest(payload: [
    'lineItems' => [
        ['quantity' => 2, 'productId' => 230],
    ],
    'locale' => 'en',
]));

$cart = $response->json();
```

**Delete a Cart**

```php
use RobMellett\BigcommerceHttp\Requests\Storefront\Carts\DeleteCartRequest;

BigcommerceHttp::storefront(cookie: $cookie)->send(new DeleteCartRequest(cartId: $cart['id']));
```

**Add Cart Line Items**

```php
use RobMellett\BigcommerceHttp\Requests\Storefront\Carts\AddCartLineItemRequest;

$response = BigcommerceHttp::storefront(cookie: $cookie)->send(new AddCartLineItemRequest(
    cartId: $cart['id'],
    payload: [
        'lineItems' => [
            ['quantity' => 2, 'productId' => 230, 'variantId' => 124],
        ],
        'version' => 1,
    ],
));
```

**Update Cart Line Item**

```php
use RobMellett\BigcommerceHttp\Requests\Storefront\Carts\UpdateCartLineItemRequest;

$response = BigcommerceHttp::storefront(cookie: $cookie)->send(new UpdateCartLineItemRequest(
    cartId: $cart['id'],
    itemId: $itemId,
    payload: ['lineItem' => ['productId' => 229, 'variantId' => 191, 'quantity' => 10], 'version' => 1],
));
```

**Delete Cart Line Item**

```php
use RobMellett\BigcommerceHttp\Requests\Storefront\Carts\DeleteCartLineItemRequest;

BigcommerceHttp::storefront(cookie: $cookie)->send(new DeleteCartLineItemRequest(
    cartId: $cart['id'],
    itemId: $itemId,
    payload: ['version' => 1],
));
```

**Update Cart Currency**

```php
use RobMellett\BigcommerceHttp\Requests\Storefront\Carts\UpdateCartCurrencyRequest;

$response = BigcommerceHttp::storefront(cookie: $cookie)->send(new UpdateCartCurrencyRequest(
    cartId: $cart['id'],
    currencyCode: 'CAD',
));
```

### Checkouts

Manage checkout operations and data (`/api/storefront/checkouts`). The checkout ID is the same as the cart ID.

**Get a Checkout**

```php
use RobMellett\BigcommerceHttp\Requests\Storefront\Checkouts\GetCheckoutRequest;

$response = BigcommerceHttp::storefront(cookie: $cookie)->send(new GetCheckoutRequest(
    checkoutId: $checkoutId,
    include: ['consignments.availableShippingOptions'],
));

$checkout = $response->json();
```

**Update Customer Messages**

```php
use RobMellett\BigcommerceHttp\Requests\Storefront\Checkouts\UpdateCheckoutRequest;

BigcommerceHttp::storefront(cookie: $cookie)->send(new UpdateCheckoutRequest(
    checkoutId: $checkoutId,
    customerMessage: 'Please leave the package with the doorman.',
));
```

**Update / Delete a Checkout Line Item**

```php
use RobMellett\BigcommerceHttp\Requests\Storefront\Checkouts\UpdateCheckoutLineItemRequest;
use RobMellett\BigcommerceHttp\Requests\Storefront\Checkouts\DeleteCheckoutLineItemRequest;

BigcommerceHttp::storefront(cookie: $cookie)->send(new UpdateCheckoutLineItemRequest(
    checkoutId: $checkoutId,
    cartId: $checkoutId,
    itemId: $itemId,
    payload: ['lineItem' => ['productId' => 229, 'variantId' => 191, 'quantity' => 3]],
));

BigcommerceHttp::storefront(cookie: $cookie)->send(new DeleteCheckoutLineItemRequest(
    checkoutId: $checkoutId,
    cartId: $checkoutId,
    itemId: $itemId,
));
```

**Add / Update Billing Address**

```php
use RobMellett\BigcommerceHttp\Requests\Storefront\Checkouts\AddCheckoutBillingAddressRequest;
use RobMellett\BigcommerceHttp\Requests\Storefront\Checkouts\UpdateCheckoutBillingAddressRequest;

$address = [
    'firstName' => 'Jane',
    'lastName' => 'Doe',
    'email' => 'jane@example.com',
    'address1' => '123 Main Street',
    'city' => 'Austin',
    'stateOrProvince' => 'Texas',
    'postalCode' => '78751',
    'countryCode' => 'US',
];

BigcommerceHttp::storefront(cookie: $cookie)->send(new AddCheckoutBillingAddressRequest(
    checkoutId: $checkoutId,
    payload: $address,
));

BigcommerceHttp::storefront(cookie: $cookie)->send(new UpdateCheckoutBillingAddressRequest(
    checkoutId: $checkoutId,
    addressId: $addressId,
    payload: $address,
));
```

**Create / Update / Delete a Consignment**

```php
use RobMellett\BigcommerceHttp\Requests\Storefront\Checkouts\CreateCheckoutConsignmentRequest;
use RobMellett\BigcommerceHttp\Requests\Storefront\Checkouts\UpdateCheckoutConsignmentRequest;
use RobMellett\BigcommerceHttp\Requests\Storefront\Checkouts\DeleteCheckoutConsignmentRequest;

$response = BigcommerceHttp::storefront(cookie: $cookie)->send(new CreateCheckoutConsignmentRequest(
    checkoutId: $checkoutId,
    consignments: [[
        'address' => $address,
        'lineItems' => [['itemId' => $itemId, 'quantity' => 2]],
    ]],
    include: ['consignments.availableShippingOptions'],
));

$consignmentId = $response->json('consignments.0.id');

BigcommerceHttp::storefront(cookie: $cookie)->send(new UpdateCheckoutConsignmentRequest(
    checkoutId: $checkoutId,
    consignmentId: $consignmentId,
    payload: ['shippingOptionId' => $shippingOptionId, 'lineItems' => [['itemId' => $itemId, 'quantity' => 2]]],
));

BigcommerceHttp::storefront(cookie: $cookie)->send(new DeleteCheckoutConsignmentRequest(
    checkoutId: $checkoutId,
    consignmentId: $consignmentId,
));
```

**Gift Certificates, Coupons & Store Credit**

```php
use RobMellett\BigcommerceHttp\Requests\Storefront\Checkouts\AddCheckoutGiftCertificateRequest;
use RobMellett\BigcommerceHttp\Requests\Storefront\Checkouts\DeleteCheckoutGiftCertificateRequest;
use RobMellett\BigcommerceHttp\Requests\Storefront\Checkouts\AddCheckoutCouponRequest;
use RobMellett\BigcommerceHttp\Requests\Storefront\Checkouts\DeleteCheckoutCouponRequest;
use RobMellett\BigcommerceHttp\Requests\Storefront\Checkouts\AddCheckoutStoreCreditRequest;
use RobMellett\BigcommerceHttp\Requests\Storefront\Checkouts\RemoveCheckoutStoreCreditRequest;

BigcommerceHttp::storefront(cookie: $cookie)->send(new AddCheckoutGiftCertificateRequest(
    checkoutId: $checkoutId,
    giftCertificateCode: 'GIFT-1234',
));

BigcommerceHttp::storefront(cookie: $cookie)->send(new DeleteCheckoutGiftCertificateRequest(
    checkoutId: $checkoutId,
    giftCertificateCode: 'GIFT-1234',
));

BigcommerceHttp::storefront(cookie: $cookie)->send(new AddCheckoutCouponRequest(
    checkoutId: $checkoutId,
    couponCode: 'S2549JM0Y',
));

BigcommerceHttp::storefront(cookie: $cookie)->send(new DeleteCheckoutCouponRequest(
    checkoutId: $checkoutId,
    couponCode: 'S2549JM0Y',
));

BigcommerceHttp::storefront(cookie: $cookie)->send(new AddCheckoutStoreCreditRequest(checkoutId: $checkoutId));

BigcommerceHttp::storefront(cookie: $cookie)->send(new RemoveCheckoutStoreCreditRequest(checkoutId: $checkoutId));
```

**Spam Protection**

```php
use RobMellett\BigcommerceHttp\Requests\Storefront\Checkouts\CheckoutSpamProtectionRequest;

BigcommerceHttp::storefront(cookie: $cookie)->send(new CheckoutSpamProtectionRequest(
    checkoutId: $checkoutId,
    token: $recaptchaToken,
));
```

### Customers (Storefront)

**Create a Customer** (e.g. during guest checkout)

```php
use RobMellett\BigcommerceHttp\Requests\Storefront\Customers\CreateCustomerRequest;

BigcommerceHttp::storefront(cookie: $cookie)->send(new CreateCustomerRequest(payload: [
    'firstName' => 'Jane',
    'lastName' => 'Doe',
    'email' => 'jane@example.com',
    'password' => 'SecurePassword123!',
    'acceptsMarketingEmails' => true,
]));
```

---

## Management API

### Products

The Catalog API's Products resource group covers everything under `/catalog/products` and `/catalog/summary` on the BigCommerce Management API: products themselves, images, videos, complex rules, custom fields, bulk pricing rules, metafields, reviews, and MSF channel/category assignments. All requests below run through the Management connector.

#### Products

Core CRUD and batch operations on products.

**Get All Products**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductsRequest;

$response = BigcommerceHttp::management()->send(new GetProductsRequest(
    queryParams: ['limit' => 10, 'is_visible' => true],
));

$products = $response->json('data');
```

**Update Products (Batch)**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\UpdateProductsRequest;

$response = BigcommerceHttp::management()->send(new UpdateProductsRequest(
    data: [
        ['id' => 123, 'name' => 'Smith Journal 13', 'price' => 19.95],
        ['id' => 124, 'is_visible' => false],
    ],
));

$products = $response->json('data');
```

**Create a Product**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\CreateProductRequest;

$response = BigcommerceHttp::management()->send(new CreateProductRequest(
    payload: [
        'name' => 'Smith Journal 13',
        'type' => 'physical',
        'sku' => 'SM-13',
        'weight' => 0.5,
        'price' => 19.95,
        'categories' => [24],
    ],
));

$product = $response->json('data');
```

**Delete Products**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\DeleteProductsRequest;

BigcommerceHttp::management()->send(new DeleteProductsRequest(
    queryParams: ['id:in' => '123,124,125'],
));
```

**Get a Product**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductRequest;

$response = BigcommerceHttp::management()->send(new GetProductRequest(
    productId: 123,
    queryParams: ['include' => 'images,variants,custom_fields'],
));

$product = $response->json('data');
```

**Update a Product**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\UpdateProductRequest;

$response = BigcommerceHttp::management()->send(new UpdateProductRequest(
    productId: 123,
    payload: ['name' => 'Smith Journal 13', 'price' => 24.95],
));

$product = $response->json('data');
```

**Delete a Product**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\DeleteProductRequest;

BigcommerceHttp::management()->send(new DeleteProductRequest(productId: 123));
```

#### Product Images

Manage the images attached to a product.

**Get All Product Images**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductImagesRequest;

$response = BigcommerceHttp::management()->send(new GetProductImagesRequest(productId: 123));

$images = $response->json('data');
```

**Create a Product Image**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\CreateProductImageRequest;

$response = BigcommerceHttp::management()->send(new CreateProductImageRequest(
    productId: 123,
    payload: ['image_url' => 'https://example.com/image.jpg', 'is_thumbnail' => true],
));

$image = $response->json('data');
```

**Get a Product Image**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductImageRequest;

$response = BigcommerceHttp::management()->send(new GetProductImageRequest(
    productId: 123,
    imageId: 485,
));

$image = $response->json('data');
```

**Update a Product Image**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\UpdateProductImageRequest;

$response = BigcommerceHttp::management()->send(new UpdateProductImageRequest(
    productId: 123,
    imageId: 485,
    payload: ['is_thumbnail' => true, 'sort_order' => 1],
));

$image = $response->json('data');
```

**Delete a Product Image**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\DeleteProductImageRequest;

BigcommerceHttp::management()->send(new DeleteProductImageRequest(
    productId: 123,
    imageId: 485,
));
```

#### Product Videos

Manage third-party (YouTube) videos attached to a product.

**Get All Product Videos**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductVideosRequest;

$response = BigcommerceHttp::management()->send(new GetProductVideosRequest(productId: 123));

$videos = $response->json('data');
```

**Create a Product Video**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\CreateProductVideoRequest;

$response = BigcommerceHttp::management()->send(new CreateProductVideoRequest(
    productId: 123,
    payload: ['title' => 'Unboxing', 'video_id' => 'dQw4w9WgXcQ', 'type' => 'youtube'],
));

$video = $response->json('data');
```

**Get a Product Video**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductVideoRequest;

$response = BigcommerceHttp::management()->send(new GetProductVideoRequest(
    productId: 123,
    videoId: 6,
));

$video = $response->json('data');
```

**Update a Product Video**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\UpdateProductVideoRequest;

$response = BigcommerceHttp::management()->send(new UpdateProductVideoRequest(
    productId: 123,
    videoId: 6,
    payload: ['title' => 'Unboxing (updated)'],
));

$video = $response->json('data');
```

**Delete a Product Video**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\DeleteProductVideoRequest;

BigcommerceHttp::management()->send(new DeleteProductVideoRequest(
    productId: 123,
    videoId: 6,
));
```

#### Product Complex Rules

Rules that adjust a product's price, weight, image, or availability based on selected modifier/option values.

**Get Complex Rules**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductComplexRulesRequest;

$response = BigcommerceHttp::management()->send(new GetProductComplexRulesRequest(productId: 123));

$rules = $response->json('data');
```

**Create a Product Complex Rule**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\CreateProductComplexRuleRequest;

$response = BigcommerceHttp::management()->send(new CreateProductComplexRuleRequest(
    productId: 123,
    payload: [
        'enabled' => true,
        'conditions' => [
            ['modifier_id' => 55, 'modifier_value_id' => 256, 'variant_id' => 1],
        ],
        'price_adjuster' => ['adjuster' => 'relative', 'adjuster_value' => 10],
    ],
));

$rule = $response->json('data');
```

**Get a Product Complex Rule**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductComplexRuleRequest;

$response = BigcommerceHttp::management()->send(new GetProductComplexRuleRequest(
    productId: 123,
    complexRuleId: 5,
));

$rule = $response->json('data');
```

**Update a Product Complex Rule**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\UpdateProductComplexRuleRequest;

$response = BigcommerceHttp::management()->send(new UpdateProductComplexRuleRequest(
    productId: 123,
    complexRuleId: 5,
    payload: ['enabled' => false],
));

$rule = $response->json('data');
```

**Delete a Product Complex Rule**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\DeleteProductComplexRuleRequest;

BigcommerceHttp::management()->send(new DeleteProductComplexRuleRequest(
    productId: 123,
    complexRuleId: 5,
));
```

#### Product Custom Fields

Freeform name/value pairs shown on the product page, orders, etc. (e.g. a book's ISBN).

**Get All Custom Fields**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductCustomFieldsRequest;

$response = BigcommerceHttp::management()->send(new GetProductCustomFieldsRequest(productId: 123));

$customFields = $response->json('data');
```

**Create a Product Custom Field**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\CreateProductCustomFieldRequest;

$response = BigcommerceHttp::management()->send(new CreateProductCustomFieldRequest(
    productId: 123,
    name: 'ISBN',
    value: '1234567890123',
));

$customField = $response->json('data');
```

**Get a Product Custom Field**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductCustomFieldRequest;

$response = BigcommerceHttp::management()->send(new GetProductCustomFieldRequest(
    productId: 123,
    customFieldId: 6,
));

$customField = $response->json('data');
```

**Update a Product Custom Field**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\UpdateProductCustomFieldRequest;

$response = BigcommerceHttp::management()->send(new UpdateProductCustomFieldRequest(
    productId: 123,
    customFieldId: 6,
    name: 'ISBN',
    value: '9876543210987',
));

$customField = $response->json('data');
```

**Delete a Product Custom Field**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\DeleteProductCustomFieldRequest;

BigcommerceHttp::management()->send(new DeleteProductCustomFieldRequest(
    productId: 123,
    customFieldId: 6,
));
```

#### Product Bulk Pricing Rules

Quantity-discount tiers for a product (e.g. buy 10+ and save).

**Create a Bulk Pricing Rule**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\CreateBulkPricingRuleRequest;

$response = BigcommerceHttp::management()->send(new CreateBulkPricingRuleRequest(
    productId: 123,
    payload: ['quantity_min' => 10, 'quantity_max' => 50, 'type' => 'price', 'amount' => 10],
));

$rule = $response->json('data');
```

**Get all Bulk Pricing Rules**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetAllBulkPricingRulesRequest;

$response = BigcommerceHttp::management()->send(new GetAllBulkPricingRulesRequest(productId: 123));

$rules = $response->json('data');
```

**Get a Bulk Pricing Rule**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetBulkPricingRuleRequest;

$response = BigcommerceHttp::management()->send(new GetBulkPricingRuleRequest(
    productId: 123,
    bulkPricingRuleId: 83,
));

$rule = $response->json('data');
```

**Update a Bulk Pricing Rule**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\UpdateBulkPricingRuleRequest;

$response = BigcommerceHttp::management()->send(new UpdateBulkPricingRuleRequest(
    productId: 123,
    bulkPricingRuleId: 83,
    payload: ['quantity_max' => 100, 'amount' => 15],
));

$rule = $response->json('data');
```

**Delete a Bulk Pricing Rule**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\DeleteBulkPricingRuleRequest;

BigcommerceHttp::management()->send(new DeleteBulkPricingRuleRequest(
    productId: 123,
    bulkPricingRuleId: 83,
));
```

#### Product Metafields

Namespaced key/value metadata attached to a single product.

**Get Product Metafields**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new GetProductMetafieldsRequest(
    productId: 123,
    queryParams: ['namespace' => 'Warehouse Locations'],
));

$metafields = $response->json('data');
```

**Create a Product Metafield**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\CreateProductMetafieldRequest;

$response = BigcommerceHttp::management()->send(new CreateProductMetafieldRequest(
    productId: 123,
    key: 'location_id',
    value: 'Shelf 3, Bin 5',
    namespace: 'Warehouse Locations',
    permissionSet: 'read',
));

$metafield = $response->json('data');
```

**Get a Product Metafield**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductMetafieldRequest;

$response = BigcommerceHttp::management()->send(new GetProductMetafieldRequest(
    productId: 123,
    metafieldId: 8,
));

$metafield = $response->json('data');
```

**Update a Product Metafield**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\UpdateProductMetafieldRequest;

$response = BigcommerceHttp::management()->send(new UpdateProductMetafieldRequest(
    productId: 123,
    metafieldId: 8,
    value: 'Shelf 4, Bin 2',
));

$metafield = $response->json('data');
```

**Delete a Product Metafield**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\DeleteProductMetafieldRequest;

BigcommerceHttp::management()->send(new DeleteProductMetafieldRequest(
    productId: 123,
    metafieldId: 8,
));
```

#### Product Reviews

Customer reviews left on a product.

**Get Product Reviews**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductReviewsRequest;

$response = BigcommerceHttp::management()->send(new GetProductReviewsRequest(
    productId: 123,
    queryParams: ['status' => 1, 'limit' => 50],
));

$reviews = $response->json('data');
```

**Create a Product Review**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\CreateProductReviewRequest;

$response = BigcommerceHttp::management()->send(new CreateProductReviewRequest(
    productId: 123,
    payload: [
        'title' => 'Great product',
        'text' => 'Works as expected.',
        'status' => 'approved',
        'rating' => 5,
        'email' => 'jane@example.com',
        'name' => 'Jane Doe',
        'date_reviewed' => now()->toIso8601String(),
    ],
));

$review = $response->json('data');
```

**Get a Product Review**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductReviewRequest;

$response = BigcommerceHttp::management()->send(new GetProductReviewRequest(
    productId: 123,
    reviewId: 82495037,
));

$review = $response->json('data');
```

**Update a Product Review**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\UpdateProductReviewRequest;

$response = BigcommerceHttp::management()->send(new UpdateProductReviewRequest(
    productId: 123,
    reviewId: 82495037,
    payload: ['status' => 'approved'],
));

$review = $response->json('data');
```

**Delete a Product Review**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\DeleteProductReviewRequest;

BigcommerceHttp::management()->send(new DeleteProductReviewRequest(
    productId: 123,
    reviewId: 82495037,
));
```

#### Product Channel Assignments

Assign products to channels on multi-storefront (MSF) enabled stores.

**Get Products Channel Assignments**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductsChannelAssignmentsRequest;

$response = BigcommerceHttp::management()->send(new GetProductsChannelAssignmentsRequest(
    queryParams: ['product_id:in' => '123,124', 'channel_id' => 1],
));

$assignments = $response->json('data');
```

**Create Products Channel Assignments**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\CreateProductsChannelAssignmentsRequest;

BigcommerceHttp::management()->send(new CreateProductsChannelAssignmentsRequest(
    data: [
        ['product_id' => 123, 'channel_id' => 1],
        ['product_id' => 124, 'channel_id' => 1],
    ],
));
```

**Delete Products Channel Assignments**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\DeleteProductsChannelAssignmentsRequest;

BigcommerceHttp::management()->send(new DeleteProductsChannelAssignmentsRequest(
    queryParams: ['product_id:in' => '123,124', 'channel_id' => 1],
));
```

#### Product Category Assignments

Assign products to categories on multi-storefront (MSF) enabled stores.

**Get Products Category Assignments**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductsCategoryAssignmentsRequest;

$response = BigcommerceHttp::management()->send(new GetProductsCategoryAssignmentsRequest(
    queryParams: ['product_id:in' => '123,124', 'category_id' => 24],
));

$assignments = $response->json('data');
```

**Create Products Category Assignments**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\CreateProductsCategoryAssignmentsRequest;

BigcommerceHttp::management()->send(new CreateProductsCategoryAssignmentsRequest(
    data: [
        ['product_id' => 123, 'category_id' => 24],
        ['product_id' => 124, 'category_id' => 24],
    ],
));
```

**Delete Products Category Assignments**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\DeleteProductsCategoryAssignmentsRequest;

BigcommerceHttp::management()->send(new DeleteProductsCategoryAssignmentsRequest(
    queryParams: ['product_id:in' => '123,124', 'category_id' => 24],
));
```

#### Catalog Summary

A lightweight, store-wide inventory summary.

**Get a Catalog Summary**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetCatalogSummaryRequest;

$response = BigcommerceHttp::management()->send(new GetCatalogSummaryRequest());

$summary = $response->json('data');
```

#### Batch Product Metafields

Read, create, update, and delete metafields across the whole product catalog in one call, rather than one product at a time.

**Get All Product Metafields**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductsMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new GetProductsMetafieldsRequest(
    queryParams: ['namespace' => 'Warehouse Locations', 'limit' => 50],
));

$metafields = $response->json('data');
```

**Create multiple Metafields**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\CreateProductsMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new CreateProductsMetafieldsRequest(
    data: [
        [
            'resource_id' => 123,
            'key' => 'location_id',
            'value' => '4HG',
            'namespace' => 'Warehouse Locations',
            'permission_set' => 'read',
        ],
    ],
));

$metafields = $response->json('data');
```

**Update multiple Metafields**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\UpdateProductsMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new UpdateProductsMetafieldsRequest(
    data: [
        ['id' => 8, 'value' => 'Shelf 4, Bin 2'],
    ],
));

$metafields = $response->json('data');
```

**Delete Multiple Metafields**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\DeleteProductsMetafieldsRequest;

BigcommerceHttp::management()->send(new DeleteProductsMetafieldsRequest(
    ids: [8, 9, 10],
));
```

---

### Customers

Manage customers, their addresses, custom attributes, consent, and metafields via the BigCommerce Management API v3 `/customers` resource group.

#### Customers

**Get All Customers**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\GetCustomersRequest;

$response = BigcommerceHttp::management()->send(new GetCustomersRequest(
    queryParams: ['email:in' => 'jane@example.com', 'limit' => 50],
));

$customers = $response->json('data');
```

**Create Customers**

```php
use RobMellett\BigcommerceHttp\Requests\Management\Customers\CreateCustomersRequest;

$response = BigcommerceHttp::management()->send(new CreateCustomersRequest(data: [
    ['email' => 'jane@example.com', 'first_name' => 'Jane', 'last_name' => 'Doe'],
]));

$customers = $response->json('data');
```

**Update Customers**

```php
use RobMellett\BigcommerceHttp\Requests\Management\Customers\UpdateCustomersRequest;

BigcommerceHttp::management()->send(new UpdateCustomersRequest(data: [
    ['id' => 11, 'first_name' => 'Janet'],
]));
```

**Delete Customers**

```php
use RobMellett\BigcommerceHttp\Requests\Management\Customers\DeleteCustomersRequest;

BigcommerceHttp::management()->send(new DeleteCustomersRequest(ids: [11, 12]));
```

#### Customer Addresses

**Get All Customer Addresses**

```php
use RobMellett\BigcommerceHttp\Requests\Management\Customers\GetCustomersAddressesRequest;

$response = BigcommerceHttp::management()->send(new GetCustomersAddressesRequest(
    queryParams: ['customer_id:in' => '11,12'],
));

$addresses = $response->json('data');
```

**Create Customer Addresses**

```php
use RobMellett\BigcommerceHttp\Requests\Management\Customers\CreateCustomersAddressesRequest;

$response = BigcommerceHttp::management()->send(new CreateCustomersAddressesRequest(data: [
    [
        'customer_id' => 11,
        'first_name' => 'Jane',
        'last_name' => 'Doe',
        'address1' => '123 Main St',
        'city' => 'Austin',
        'country_code' => 'US',
        'postal_code' => '78751',
    ],
]));
```

**Update Customer Addresses**

```php
use RobMellett\BigcommerceHttp\Requests\Management\Customers\UpdateCustomersAddressesRequest;

BigcommerceHttp::management()->send(new UpdateCustomersAddressesRequest(data: [
    ['id' => 5, 'city' => 'Round Rock'],
]));
```

**Delete Customer Addresses**

```php
use RobMellett\BigcommerceHttp\Requests\Management\Customers\DeleteCustomersAddressesRequest;

BigcommerceHttp::management()->send(new DeleteCustomersAddressesRequest(
    queryParams: ['id:in' => '5,6'],
));
```

#### Customer Credentials

**Validate Customer Credentials**

```php
use RobMellett\BigcommerceHttp\Requests\Management\Customers\ValidateCustomerCredentialsRequest;

$response = BigcommerceHttp::management()->send(new ValidateCustomerCredentialsRequest(
    email: 'jane@example.com',
    password: 'SecurePassword123!',
));

$isValid = $response->json('data.is_valid');
```

#### Customer Settings

**Get / Update Global Customer Settings**

```php
use RobMellett\BigcommerceHttp\Requests\Management\Customers\GetCustomersSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\UpdateCustomersSettingsRequest;

$response = BigcommerceHttp::management()->send(new GetCustomersSettingsRequest());

BigcommerceHttp::management()->send(new UpdateCustomersSettingsRequest(
    payload: ['registration_enabled' => true, 'guest_checkout_enabled' => true],
));
```

**Get / Update Customer Settings for a Channel**

```php
use RobMellett\BigcommerceHttp\Requests\Management\Customers\GetCustomersSettingsChannelRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\UpdateCustomersSettingsChannelRequest;

$response = BigcommerceHttp::management()->send(new GetCustomersSettingsChannelRequest(channelId: 1));

BigcommerceHttp::management()->send(new UpdateCustomersSettingsChannelRequest(
    channelId: 1,
    payload: ['registration_enabled' => true],
));
```

#### Customer Attributes

**Get / Create / Update / Delete Customer Attributes** (custom field definitions)

```php
use RobMellett\BigcommerceHttp\Requests\Management\Customers\GetCustomersAttributesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\CreateCustomersAttributesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\UpdateCustomersAttributesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\DeleteCustomersAttributesRequest;

$response = BigcommerceHttp::management()->send(new GetCustomersAttributesRequest());

$response = BigcommerceHttp::management()->send(new CreateCustomersAttributesRequest(data: [
    ['name' => 'Birthday', 'type' => 'date'],
]));

BigcommerceHttp::management()->send(new UpdateCustomersAttributesRequest(data: [
    ['id' => 3, 'name' => 'Anniversary'],
]));

BigcommerceHttp::management()->send(new DeleteCustomersAttributesRequest(ids: [3, 4]));
```

#### Customer Attribute Values

**Get / Upsert / Delete Customer Attribute Values**

```php
use RobMellett\BigcommerceHttp\Requests\Management\Customers\GetCustomersAttributeValuesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\UpsertCustomersAttributeValuesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\DeleteCustomersAttributeValuesRequest;

$response = BigcommerceHttp::management()->send(new GetCustomersAttributeValuesRequest(
    queryParams: ['customer_id:in' => '11,12'],
));

BigcommerceHttp::management()->send(new UpsertCustomersAttributeValuesRequest(data: [
    ['attribute_id' => 3, 'customer_id' => 11, 'attribute_value' => '1990-05-04'],
]));

BigcommerceHttp::management()->send(new DeleteCustomersAttributeValuesRequest(
    queryParams: ['customer_id:in' => '11'],
));
```

#### Customer Form Field Values

**Get / Update Customer Form Field Values**

```php
use RobMellett\BigcommerceHttp\Requests\Management\Customers\GetCustomersFormFieldValuesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\UpdateCustomerFormFieldValuesRequest;

$response = BigcommerceHttp::management()->send(new GetCustomersFormFieldValuesRequest(
    queryParams: ['customer_id:in' => '11'],
));

BigcommerceHttp::management()->send(new UpdateCustomerFormFieldValuesRequest(data: [
    ['customer_id' => 11, 'name' => 'How did you hear about us?', 'value' => 'Google'],
]));
```

#### Customer Consent

**Get / Update Customer Consent**

```php
use RobMellett\BigcommerceHttp\Requests\Management\Customers\GetCustomerConsentRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\UpdateCustomerConsentRequest;

$response = BigcommerceHttp::management()->send(new GetCustomerConsentRequest(customerId: 11));

BigcommerceHttp::management()->send(new UpdateCustomerConsentRequest(
    customerId: 11,
    payload: ['channel_id' => 1, 'consent' => ['tracking' => true, 'performance_cookie' => true]],
));
```

#### Stored Payment Instruments

**Get Customer Stored Instruments**

```php
use RobMellett\BigcommerceHttp\Requests\Management\Customers\GetCustomerStoredInstrumentsRequest;

$response = BigcommerceHttp::management()->send(new GetCustomerStoredInstrumentsRequest(customerId: 11));

$instruments = $response->json('data');
```

#### Customer Metafields

**Get / Create / Get One / Update / Delete a Customer's Metafields**

```php
use RobMellett\BigcommerceHttp\Requests\Management\Customers\GetCustomersMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\CreateCustomerMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\GetMetafieldsCustomerIdRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\UpdateCustomerMetafieldRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\DeleteCustomerMetafieldsIdRequest;

$response = BigcommerceHttp::management()->send(new GetCustomersMetafieldsRequest(customerId: 11));

$response = BigcommerceHttp::management()->send(new CreateCustomerMetafieldsRequest(
    customerId: 11,
    key: 'vip',
    value: 'true',
    namespace: 'Sales Department',
    permissionSet: 'read',
));

$metafieldId = $response->json('data.id');

BigcommerceHttp::management()->send(new GetMetafieldsCustomerIdRequest(customerId: 11, metafieldId: $metafieldId));

BigcommerceHttp::management()->send(new UpdateCustomerMetafieldRequest(
    customerId: 11,
    metafieldId: $metafieldId,
    value: 'false',
));

BigcommerceHttp::management()->send(new DeleteCustomerMetafieldsIdRequest(customerId: 11, metafieldId: $metafieldId));
```

**Batch Metafields Across All Customers**

```php
use RobMellett\BigcommerceHttp\Requests\Management\Customers\GetAllCustomersMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\CreateCustomersMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\UpdateCustomersMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\DeleteCustomersMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new GetAllCustomersMetafieldsRequest(
    queryParams: ['namespace' => 'Sales Department'],
));

BigcommerceHttp::management()->send(new CreateCustomersMetafieldsRequest(data: [
    ['resource_id' => 11, 'key' => 'vip', 'value' => 'true', 'namespace' => 'Sales Department', 'permission_set' => 'read'],
]));

BigcommerceHttp::management()->send(new UpdateCustomersMetafieldsRequest(data: [
    ['id' => 42, 'value' => 'false'],
]));

// Deletes every metafield owned by the authenticating app across all customers.
BigcommerceHttp::management()->send(new DeleteCustomersMetafieldsRequest());
```

---

### Orders

The Orders v3 resource group covers order payments, refunds, transactions, metafields, and settings via the BigCommerce Management API. Core order CRUD (creating/listing/reading orders themselves) lives on the legacy v2 API, which is outside this package's current coverage.

#### Order Payments

**Capture / Void a Payment**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Orders\CaptureOrderPaymentRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Orders\VoidOrderPaymentRequest;

BigcommerceHttp::management()->send(new CaptureOrderPaymentRequest(
    orderId: 100,
    payload: ['amount' => '19.95'],
));

BigcommerceHttp::management()->send(new VoidOrderPaymentRequest(orderId: 100));
```

**Get Order Transactions**

```php
use RobMellett\BigcommerceHttp\Requests\Management\Orders\GetOrderTransactionsRequest;

$response = BigcommerceHttp::management()->send(new GetOrderTransactionsRequest(orderId: 100));

$transactions = $response->json('data');
```

**Refund Quotes & Refunds**

```php
use RobMellett\BigcommerceHttp\Requests\Management\Orders\CreateOrderRefundQuotesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Orders\CreateOrderRefundRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Orders\GetOrderRefundsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Orders\GetOrderRefundRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Orders\GetOrdersRefundsRequest;

$quote = BigcommerceHttp::management()->send(new CreateOrderRefundQuotesRequest(
    orderId: 100,
    payload: ['lineItems' => [['id' => 1, 'quantity' => 1]]],
));

$refund = BigcommerceHttp::management()->send(new CreateOrderRefundRequest(
    orderId: 100,
    payload: ['lineItems' => [['id' => 1, 'quantity' => 1]], 'reason' => 'Customer request'],
));

BigcommerceHttp::management()->send(new GetOrderRefundsRequest(orderId: 100));

BigcommerceHttp::management()->send(new GetOrderRefundRequest(refundId: $refund->json('data.id')));

// Refunds across every order in the store
BigcommerceHttp::management()->send(new GetOrdersRefundsRequest(queryParams: ['order_id:in' => '100,101']));
```

#### Order Metafields

```php
use RobMellett\BigcommerceHttp\Requests\Management\Orders\GetOrderMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Orders\CreateOrderMetafieldRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Orders\GetOrderMetafieldRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Orders\UpdateOrderMetafieldRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Orders\DeleteOrderMetafieldRequest;

$response = BigcommerceHttp::management()->send(new GetOrderMetafieldsRequest(orderId: 100));

$response = BigcommerceHttp::management()->send(new CreateOrderMetafieldRequest(
    orderId: 100,
    key: 'gift_message',
    value: 'Happy Birthday!',
    namespace: 'Sales Department',
));

$metafieldId = $response->json('data.id');

BigcommerceHttp::management()->send(new GetOrderMetafieldRequest(orderId: 100, metafieldId: $metafieldId));

BigcommerceHttp::management()->send(new UpdateOrderMetafieldRequest(
    orderId: 100,
    metafieldId: $metafieldId,
    value: 'Happy Anniversary!',
));

BigcommerceHttp::management()->send(new DeleteOrderMetafieldRequest(orderId: 100, metafieldId: $metafieldId));
```

**Batch Metafields Across All Orders**

```php
use RobMellett\BigcommerceHttp\Requests\Management\Orders\GetOrdersMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Orders\CreateOrdersMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Orders\UpdateOrdersMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Orders\DeleteOrdersMetafieldsRequest;

BigcommerceHttp::management()->send(new GetOrdersMetafieldsRequest(queryParams: ['namespace' => 'Sales Department']));

BigcommerceHttp::management()->send(new CreateOrdersMetafieldsRequest(data: [
    ['resource_id' => 100, 'key' => 'gift_message', 'value' => 'Happy Birthday', 'namespace' => 'Sales Department', 'permission_set' => 'read'],
]));

BigcommerceHttp::management()->send(new UpdateOrdersMetafieldsRequest(data: [
    ['id' => 7, 'value' => 'Happy Anniversary'],
]));

BigcommerceHttp::management()->send(new DeleteOrdersMetafieldsRequest(ids: [7, 8]));
```

#### Order Settings

**Get / Update Global Order Settings**

```php
use RobMellett\BigcommerceHttp\Requests\Management\Orders\GetGlobalOrderSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Orders\UpdateGlobalOrderSettingsRequest;

$response = BigcommerceHttp::management()->send(new GetGlobalOrderSettingsRequest());

BigcommerceHttp::management()->send(new UpdateGlobalOrderSettingsRequest(
    payload: ['is_multiple_notifications_enabled' => true],
));
```

**Get / Update Order Settings for a Channel**

```php
use RobMellett\BigcommerceHttp\Requests\Management\Orders\GetChannelOrderSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Orders\UpdateChannelOrderSettingsRequest;

$response = BigcommerceHttp::management()->send(new GetChannelOrderSettingsRequest(channelId: 1));

BigcommerceHttp::management()->send(new UpdateChannelOrderSettingsRequest(
    channelId: 1,
    payload: ['is_multiple_notifications_enabled' => true],
));
```

---

### Channels

Create and manage sales channels, their sites, and their product listings via the BigCommerce Management API v3 `/channels` resource group.

#### Channels

Create, list, retrieve, and update the channels a store sells through (storefronts, marketplaces, POS systems, and marketing platforms).

**Get All Channels**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\GetChannelsRequest;

$response = BigcommerceHttp::management()->send(new GetChannelsRequest(queryParams: ['available' => true]));

$channels = $response->json('data');
```

**Create a Channel**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\CreateChannelRequest;

$response = BigcommerceHttp::management()->send(new CreateChannelRequest(
    payload: [
        'name' => 'eBay',
        'platform' => 'ebay',
        'type' => 'marketplace',
        'status' => 'connected',
    ],
));

$channel = $response->json('data');
```

**Get a Channel**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\GetChannelRequest;

$response = BigcommerceHttp::management()->send(new GetChannelRequest(channelId: 664179, include: 'currencies'));

$channel = $response->json('data');
```

**Update a Channel**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\UpdateChannelRequest;

$response = BigcommerceHttp::management()->send(new UpdateChannelRequest(
    channelId: 667159,
    payload: ['name' => 'Facebook by Meta', 'status' => 'connected'],
));

$channel = $response->json('data');
```

#### Active Theme

Look up the theme currently active on a channel's storefront.

**Get a Channel Active Theme**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\GetChannelActiveThemeRequest;

$response = BigcommerceHttp::management()->send(new GetChannelActiveThemeRequest(channelId: 1));

$activeTheme = $response->json('data');
```

#### Currency Assignments

Manage which currencies are enabled, and which is the default, for one or all channels. Currencies must already exist in the store's currency settings before they can be assigned.

**Get All Channels Currency Assignments**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\GetAllCurrencyAssignmentsRequest;

$response = BigcommerceHttp::management()->send(new GetAllCurrencyAssignmentsRequest());

$assignments = $response->json('data');
```

**Create Multiple Channels Currency Assignments**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\CreateMultipleChannelsCurrencyAssignmentsRequest;

$response = BigcommerceHttp::management()->send(new CreateMultipleChannelsCurrencyAssignmentsRequest(
    data: [
        ['channel_id' => 1, 'enabled_currencies' => ['USD'], 'default_currency' => 'USD'],
        ['channel_id' => 664177, 'enabled_currencies' => ['USD', 'GBP'], 'default_currency' => 'USD'],
    ],
));

$assignments = $response->json('data');
```

**Update Multiple Channels Currency Assignments**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\UpdateMultipleChannelsCurrencyAssignmentsRequest;

$response = BigcommerceHttp::management()->send(new UpdateMultipleChannelsCurrencyAssignmentsRequest(
    data: [
        ['channel_id' => 1, 'enabled_currencies' => ['USD', 'AUD'], 'default_currency' => 'USD'],
    ],
));

$assignments = $response->json('data');
```

**Get Channel Currency Assignments**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\GetSingleChannelCurrencyAssignmentsRequest;

$response = BigcommerceHttp::management()->send(new GetSingleChannelCurrencyAssignmentsRequest(channelId: 664177));

$assignment = $response->json('data');
```

**Create Channel Currency Assignments**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\CreateSingleChannelCurrencyAssignmentsRequest;

$response = BigcommerceHttp::management()->send(new CreateSingleChannelCurrencyAssignmentsRequest(
    channelId: 664177,
    enabledCurrencies: ['USD', 'GBP', 'AUD'],
    defaultCurrency: 'USD',
));

$assignment = $response->json('data');
```

**Update Channel Currency Assignments**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\UpdateSingleChannelCurrencyAssignmentsRequest;

$response = BigcommerceHttp::management()->send(new UpdateSingleChannelCurrencyAssignmentsRequest(
    channelId: 664177,
    enabledCurrencies: ['USD', 'GBP'],
    defaultCurrency: 'GBP',
));

$assignment = $response->json('data');
```

**Delete Channel Currency Assignments**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\DeleteSingleChannelCurrencyAssignmentsRequest;

$response = BigcommerceHttp::management()->send(new DeleteSingleChannelCurrencyAssignmentsRequest(channelId: 664177));
```

#### Channel Listings

Manage per-channel differences in a catalog — recommended for non-storefront channels like marketplaces, marketing channels, and POS.

**Get Channel Listings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\GetChannelListingsRequest;

$response = BigcommerceHttp::management()->send(new GetChannelListingsRequest(
    channelId: 664179,
    queryParams: ['limit' => 50, 'product_id:in' => '80,100'],
));

$listings = $response->json('data');
```

**Create Channel Listings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\CreateChannelListingsRequest;

$response = BigcommerceHttp::management()->send(new CreateChannelListingsRequest(
    channelId: 664179,
    data: [
        [
            'product_id' => 80,
            'state' => 'active',
            'name' => 'Orbit Terrarium - Large',
            'variants' => [
                ['product_id' => 80, 'variant_id' => 64, 'state' => 'active'],
            ],
        ],
    ],
));

$listings = $response->json('data');
```

**Update Channel Listings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\UpdateChannelListingsRequest;

$response = BigcommerceHttp::management()->send(new UpdateChannelListingsRequest(
    channelId: 664179,
    data: [
        [
            'listing_id' => 882998595,
            'product_id' => 80,
            'state' => 'active',
            'variants' => [
                ['product_id' => 80, 'variant_id' => 64, 'state' => 'active'],
            ],
        ],
    ],
));

$listings = $response->json('data');
```

**Get a Channel Listing**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\GetChannelListingRequest;

$response = BigcommerceHttp::management()->send(new GetChannelListingRequest(channelId: 664179, listingId: 882998595));

$listing = $response->json('data');
```

#### Channel Checkout URL

Manage the checkout URL used by a channel's site.

**Upsert a Site's Checkout URL**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\UpdateCheckoutUrlRequest;

$response = BigcommerceHttp::management()->send(new UpdateCheckoutUrlRequest(
    channelId: 1,
    url: 'https://checkout.kittens.mybigcommerce.com',
));

$site = $response->json('data');
```

**Delete a Site's Checkout URL**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\DeleteCheckoutUrlRequest;

$response = BigcommerceHttp::management()->send(new DeleteCheckoutUrlRequest(channelId: 1));
```

#### Channel Site

Manage the domain (site) associated with a channel.

**Get a Channel Site**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\GetChannelSiteRequest;

$response = BigcommerceHttp::management()->send(new GetChannelSiteRequest(channelId: 123));

$site = $response->json('data');
```

**Update a Channel Site**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\UpdateChannelSiteRequest;

$response = BigcommerceHttp::management()->send(new UpdateChannelSiteRequest(
    channelId: 123,
    payload: ['url' => 'https://example.com/'],
));

$site = $response->json('data');
```

**Create a Channel Site**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\CreateChannelSiteRequest;

$response = BigcommerceHttp::management()->send(new CreateChannelSiteRequest(
    channelId: 123,
    payload: ['url' => 'https://kittens.mybigcommerce.com/', 'channel_id' => 123],
));

$site = $response->json('data');
```

**Delete a Channel Site**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\DeleteChannelSiteRequest;

$response = BigcommerceHttp::management()->send(new DeleteChannelSiteRequest(channelId: 123));
```

#### Channel Menus

Manage which control panel side navigation menus appear for a channel.

**Get Channel Menus**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\GetChannelMenusRequest;

$response = BigcommerceHttp::management()->send(new GetChannelMenusRequest(channelId: 667159));

$menus = $response->json('data');
```

**Create Channel Menus**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\CreateChannelMenusRequest;

$response = BigcommerceHttp::management()->send(new CreateChannelMenusRequest(
    channelId: 667159,
    payload: [
        'bigcommerce_protected_app_sections' => ['social', 'carousel', 'domains'],
        'custom_app_sections' => [
            ['title' => 'Overview', 'query_path' => 'overview'],
            ['title' => 'Products', 'query_path' => 'products'],
        ],
    ],
));

$menus = $response->json('data');
```

**Delete Channel Menus**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\DeleteChannelMenusRequest;

$response = BigcommerceHttp::management()->send(new DeleteChannelMenusRequest(channelId: 667159));
```

#### Channel Metafields

Store custom, structured data against a single channel, or manage metafields across all channels in batch.

**Get Channel Metafields**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\GetChannelMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new GetChannelMetafieldsRequest(
    channelId: 1,
    queryParams: ['namespace' => 'Sales Department', 'limit' => 50],
));

$metafields = $response->json('data');
```

**Create a Channel Metafield**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\CreateChannelMetafieldRequest;

$response = BigcommerceHttp::management()->send(new CreateChannelMetafieldRequest(
    channelId: 1,
    namespace: 'Warehouse Locations',
    key: 'Location',
    value: '4HG',
    permissionSet: 'write',
    description: 'Location in the warehouse',
));

$metafield = $response->json('data');
```

**Get a Channel Metafield**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\GetChannelMetafieldRequest;

$response = BigcommerceHttp::management()->send(new GetChannelMetafieldRequest(channelId: 1, metafieldId: 42));

$metafield = $response->json('data');
```

**Update a Channel Metafield**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\UpdateChannelMetafieldRequest;

$response = BigcommerceHttp::management()->send(new UpdateChannelMetafieldRequest(
    channelId: 1,
    metafieldId: 42,
    value: '4HG-updated',
));

$metafield = $response->json('data');
```

**Delete a Channel Metafield**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\DeleteChannelMetafieldRequest;

$response = BigcommerceHttp::management()->send(new DeleteChannelMetafieldRequest(channelId: 1, metafieldId: 42));
```

**Get All Channel Metafields**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\GetChannelsMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new GetChannelsMetafieldsRequest(queryParams: ['namespace' => 'Sales Department']));

$metafields = $response->json('data');
```

**Create multiple Metafields**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\CreateChannelsMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new CreateChannelsMetafieldsRequest(
    data: [
        [
            'namespace' => 'Sales Department',
            'key' => 'Staff Name',
            'value' => 'Ronaldo',
            'permission_set' => 'write',
            'resource_type' => 'channel',
            'resource_id' => 1,
        ],
    ],
));

$metafields = $response->json('data');
```

**Update multiple Metafields**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\UpdateChannelsMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new UpdateChannelsMetafieldsRequest(
    data: [
        ['id' => 42, 'value' => 'Ronaldinho'],
    ],
));

$metafields = $response->json('data');
```

**Delete Multiple Metafields**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Channels\DeleteChannelsMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new DeleteChannelsMetafieldsRequest(ids: [42, 43, 44]));
```

### Inventory

The Inventory API reports and changes stock **per location**. Product and variant `inventory_level` fields in the Catalog are totals across all locations; use these requests when you need the breakdown, or to change stock levels.

Inventory endpoints need the `store_inventory` (or `store_inventory_read_only`) scope; location endpoints need `store_locations` (or `store_locations_read_only`).

#### Inventory Items

**List Inventory at Locations**

Each item comes back with its `identity` (SKU, product, variant) and a `locations` array holding `available_to_sell`, `total_inventory_onhand` and settings for each location.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Inventory\GetInventoryItemsRequest;

$response = BigcommerceHttp::management()->send(new GetInventoryItemsRequest(
    queryParams: ['sku' => 'RE-130,RE-131', 'limit' => 250],
));

$items = $response->json('data');
$availableAtFirstLocation = $response->json('data.0.locations.0.available_to_sell');
```

**List Inventory at a Location**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Inventory\GetLocationInventoryItemsRequest;

$response = BigcommerceHttp::management()->send(new GetLocationInventoryItemsRequest(
    locationId: 1,
    queryParams: ['sku:in' => 'RE-130,RE-131'],
));

$items = $response->json('data');
```

**Update Inventory Settings at a Location**

Changes settings such as safety stock, warning level and bin picking number. It does not change stock levels: use an adjustment for that.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Inventory\UpdateLocationInventoryItemsRequest;

$response = BigcommerceHttp::management()->send(new UpdateLocationInventoryItemsRequest(
    locationId: 1,
    settings: [
        ['identity' => ['sku' => 'RE-130'], 'safety_stock' => 1, 'warning_level' => 5, 'bin_picking_number' => 'A1'],
    ],
));

$transactionId = $response->json('transaction_id');
```

#### Inventory Adjustments

Identify each item by one of `sku`, `product_id` or `variant_id`, plus the `location_id` to adjust.

**Absolute Adjustment**

Sets stock to an exact quantity, overriding the current count. Use this for stocktakes and syncs from an external system.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Inventory\CreateAbsoluteInventoryAdjustmentRequest;

$response = BigcommerceHttp::management()->send(new CreateAbsoluteInventoryAdjustmentRequest(
    items: [
        ['location_id' => 1, 'sku' => 'RE-130', 'quantity' => 10],
        ['location_id' => 2, 'variant_id' => 79, 'quantity' => 4],
    ],
    reason: 'Stocktake',
));

$transactionId = $response->json('transaction_id');
```

**Relative Adjustment**

Changes stock by an amount: a positive `quantity` adds stock and a negative one removes it.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Inventory\CreateRelativeInventoryAdjustmentRequest;

$response = BigcommerceHttp::management()->send(new CreateRelativeInventoryAdjustmentRequest(
    items: [
        ['location_id' => 1, 'sku' => 'RE-130', 'quantity' => -2],
    ],
    reason: 'Damaged in warehouse',
));
```

#### Locations

**List Locations**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Inventory\GetLocationsRequest;

$response = BigcommerceHttp::management()->send(new GetLocationsRequest(
    queryParams: ['is_active' => true],
));

$locations = $response->json('data');
```

**Create Locations**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Inventory\CreateLocationsRequest;

$response = BigcommerceHttp::management()->send(new CreateLocationsRequest(data: [
    [
        'code' => 'BIGC-2',
        'label' => 'Central store',
        'type_id' => 'PHYSICAL',
        'enabled' => true,
        'address' => [
            'address1' => '5th Ave',
            'city' => 'New York City',
            'state' => 'NY',
            'zip' => '12345',
            'email' => 'store@example.com',
            'country_code' => 'US',
            'geo_coordinates' => ['latitude' => 40.7, 'longitude' => -73.9],
        ],
    ],
]));
```

**Update Locations**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Inventory\UpdateLocationsRequest;

$response = BigcommerceHttp::management()->send(new UpdateLocationsRequest(data: [
    ['id' => 2, 'label' => 'Central store', 'enabled' => false],
]));
```

**Delete Locations**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Inventory\DeleteLocationsRequest;

$response = BigcommerceHttp::management()->send(new DeleteLocationsRequest(locationIds: [2, 3]));
```

#### Location Metafields

**Get Location Metafields**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Inventory\GetLocationMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new GetLocationMetafieldsRequest(locationId: 2));

$metafields = $response->json('data');
```

**Create a Location Metafield**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Inventory\CreateLocationMetafieldRequest;

$response = BigcommerceHttp::management()->send(new CreateLocationMetafieldRequest(
    locationId: 2,
    namespace: 'Warehouse',
    key: 'Dock',
    value: 'B2',
    permissionSet: 'write',
));
```

**Get a Location Metafield**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Inventory\GetLocationMetafieldRequest;

$response = BigcommerceHttp::management()->send(new GetLocationMetafieldRequest(locationId: 2, metafieldId: 42));
```

**Update a Location Metafield**

Only the fields you pass are sent.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Inventory\UpdateLocationMetafieldRequest;

$response = BigcommerceHttp::management()->send(new UpdateLocationMetafieldRequest(
    locationId: 2,
    metafieldId: 42,
    value: 'B3',
));
```

**Delete a Location Metafield**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Inventory\DeleteLocationMetafieldRequest;

$response = BigcommerceHttp::management()->send(new DeleteLocationMetafieldRequest(locationId: 2, metafieldId: 42));
```

#### Batch Location Metafields

Read, create, update and delete metafields across all locations in one call.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Inventory\CreateLocationsMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Inventory\DeleteLocationsMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Inventory\GetLocationsMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Inventory\UpdateLocationsMetafieldsRequest;

$all = BigcommerceHttp::management()->send(new GetLocationsMetafieldsRequest(
    queryParams: ['namespace' => 'Warehouse'],
))->json('data');

BigcommerceHttp::management()->send(new CreateLocationsMetafieldsRequest(data: [
    ['namespace' => 'Warehouse', 'key' => 'Dock', 'value' => 'B2', 'permission_set' => 'write', 'resource_id' => 1],
]));

BigcommerceHttp::management()->send(new UpdateLocationsMetafieldsRequest(data: [
    ['id' => 42, 'value' => 'B3'],
]));

BigcommerceHttp::management()->send(new DeleteLocationsMetafieldsRequest(ids: [42, 43]));
```

### Product Variants

Variants are the purchasable combinations of a product's options (for example size and colour). Each variant has its own SKU, price, weight and `inventory_level`.

#### Variants

**Get all Variants for a Product**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductVariantsRequest;

$response = BigcommerceHttp::management()->send(new GetProductVariantsRequest(
    productId: 123,
    queryParams: ['include_fields' => 'sku,price,inventory_level', 'limit' => 250],
));

$result = $response->json('data');
```

**Create a Variant for a Product**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\CreateProductVariantRequest;

$response = BigcommerceHttp::management()->send(new CreateProductVariantRequest(
    productId: 123,
    payload: ['sku' => 'SM-13-RED', 'price' => 19.95, 'option_values' => [['option_id' => 151, 'id' => 190]]],
));
```

**Get a single Variant**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductVariantRequest;

$response = BigcommerceHttp::management()->send(new GetProductVariantRequest(
    productId: 123,
    variantId: 456,
    queryParams: ['include_fields' => 'sku,inventory_level'],
));

$result = $response->json('data');
```

**Update a Variant**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\UpdateProductVariantRequest;

$response = BigcommerceHttp::management()->send(new UpdateProductVariantRequest(
    productId: 123,
    variantId: 456,
    payload: ['price' => 24.95, 'inventory_level' => 10],
));
```

**Delete a Variant**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\DeleteProductVariantRequest;

$response = BigcommerceHttp::management()->send(new DeleteProductVariantRequest(
    productId: 123,
    variantId: 456,
));
```

**Create a Variant image from a URL**

The image is fetched from the given `image_url`.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\CreateProductVariantImageRequest;

$response = BigcommerceHttp::management()->send(new CreateProductVariantImageRequest(
    productId: 123,
    variantId: 456,
    payload: ['image_url' => 'https://example.com/images/sm-13-red.jpg'],
));
```

#### Batch Variants

**Get all Variants across the catalog**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetVariantsRequest;

$response = BigcommerceHttp::management()->send(new GetVariantsRequest(
    queryParams: ['sku:in' => 'SM-13-RED,SM-13-BLUE', 'limit' => 250],
));

$result = $response->json('data');
```

**Update Variants in batch**

Each item must include its `id`.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\UpdateVariantsRequest;

$response = BigcommerceHttp::management()->send(new UpdateVariantsRequest(
    data: [['id' => 456, 'price' => 24.95], ['id' => 457, 'inventory_level' => 0]],
));
```

### Product Options and Modifiers

**Variant options** (for example size or colour) combine to form a product's variants. **Modifiers** are extra choices that don't create variants, such as a gift message or engraving text, and can adjust price or weight.

#### Variant Options

**Get all Variant Options for a Product**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductOptionsRequest;

$response = BigcommerceHttp::management()->send(new GetProductOptionsRequest(
    productId: 123,
    queryParams: ['limit' => 50],
));

$result = $response->json('data');
```

**Create a Variant Option**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\CreateProductOptionRequest;

$response = BigcommerceHttp::management()->send(new CreateProductOptionRequest(
    productId: 123,
    payload: ['display_name' => 'Size', 'type' => 'rectangles', 'option_values' => [['label' => 'Small', 'sort_order' => 0], ['label' => 'Large', 'sort_order' => 1]]],
));
```

**Get a single Variant Option**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductOptionRequest;

$response = BigcommerceHttp::management()->send(new GetProductOptionRequest(
    productId: 123,
    optionId: 151,
));

$result = $response->json('data');
```

**Update a Variant Option**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\UpdateProductOptionRequest;

$response = BigcommerceHttp::management()->send(new UpdateProductOptionRequest(
    productId: 123,
    optionId: 151,
    payload: ['display_name' => 'Pack size'],
));
```

**Delete a Variant Option**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\DeleteProductOptionRequest;

$response = BigcommerceHttp::management()->send(new DeleteProductOptionRequest(
    productId: 123,
    optionId: 151,
));
```

#### Variant Option Values

**Get all values of a Variant Option**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductOptionValuesRequest;

$response = BigcommerceHttp::management()->send(new GetProductOptionValuesRequest(
    productId: 123,
    optionId: 151,
    queryParams: ['limit' => 50],
));

$result = $response->json('data');
```

**Create a Variant Option value**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\CreateProductOptionValueRequest;

$response = BigcommerceHttp::management()->send(new CreateProductOptionValueRequest(
    productId: 123,
    optionId: 151,
    payload: ['label' => 'Medium', 'sort_order' => 1],
));
```

**Get a single Variant Option value**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductOptionValueRequest;

$response = BigcommerceHttp::management()->send(new GetProductOptionValueRequest(
    productId: 123,
    optionId: 151,
    valueId: 190,
));

$result = $response->json('data');
```

**Update a Variant Option value**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\UpdateProductOptionValueRequest;

$response = BigcommerceHttp::management()->send(new UpdateProductOptionValueRequest(
    productId: 123,
    optionId: 151,
    valueId: 190,
    payload: ['label' => 'Medium (M)'],
));
```

**Delete a Variant Option value**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\DeleteProductOptionValueRequest;

$response = BigcommerceHttp::management()->send(new DeleteProductOptionValueRequest(
    productId: 123,
    optionId: 151,
    valueId: 190,
));
```

#### Modifiers

**Get all Modifiers for a Product**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductModifiersRequest;

$response = BigcommerceHttp::management()->send(new GetProductModifiersRequest(
    productId: 123,
    queryParams: ['limit' => 50],
));

$result = $response->json('data');
```

**Create a Modifier**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\CreateProductModifierRequest;

$response = BigcommerceHttp::management()->send(new CreateProductModifierRequest(
    productId: 123,
    payload: ['display_name' => 'Gift message', 'type' => 'text', 'required' => false],
));
```

**Get a single Modifier**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductModifierRequest;

$response = BigcommerceHttp::management()->send(new GetProductModifierRequest(
    productId: 123,
    modifierId: 206,
));

$result = $response->json('data');
```

**Update a Modifier**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\UpdateProductModifierRequest;

$response = BigcommerceHttp::management()->send(new UpdateProductModifierRequest(
    productId: 123,
    modifierId: 206,
    payload: ['required' => true],
));
```

**Delete a Modifier**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\DeleteProductModifierRequest;

$response = BigcommerceHttp::management()->send(new DeleteProductModifierRequest(
    productId: 123,
    modifierId: 206,
));
```

#### Modifier Values

**Get all values of a Modifier**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductModifierValuesRequest;

$response = BigcommerceHttp::management()->send(new GetProductModifierValuesRequest(
    productId: 123,
    modifierId: 206,
    queryParams: ['limit' => 50],
));

$result = $response->json('data');
```

**Create a Modifier value**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\CreateProductModifierValueRequest;

$response = BigcommerceHttp::management()->send(new CreateProductModifierValueRequest(
    productId: 123,
    modifierId: 206,
    payload: ['label' => 'Gift wrap', 'sort_order' => 0, 'adjusters' => ['price' => ['adjuster' => 'relative', 'adjuster_value' => 5]]],
));
```

**Get a single Modifier value**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductModifierValueRequest;

$response = BigcommerceHttp::management()->send(new GetProductModifierValueRequest(
    productId: 123,
    modifierId: 206,
    valueId: 190,
));

$result = $response->json('data');
```

**Update a Modifier value**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\UpdateProductModifierValueRequest;

$response = BigcommerceHttp::management()->send(new UpdateProductModifierValueRequest(
    productId: 123,
    modifierId: 206,
    valueId: 190,
    payload: ['label' => 'Premium gift wrap'],
));
```

**Delete a Modifier value**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\DeleteProductModifierValueRequest;

$response = BigcommerceHttp::management()->send(new DeleteProductModifierValueRequest(
    productId: 123,
    modifierId: 206,
    valueId: 190,
));
```

### Product Variant Metafields

Metafields store custom key-value data against individual variants, for example a warehouse bin or a supplier code.

#### Variant Metafields

**Get Variant Metafields**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductVariantMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new GetProductVariantMetafieldsRequest(
    productId: 123,
    variantId: 456,
    queryParams: ['namespace' => 'Warehouse'],
));

$result = $response->json('data');
```

**Create a Variant Metafield**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\CreateProductVariantMetafieldRequest;

$response = BigcommerceHttp::management()->send(new CreateProductVariantMetafieldRequest(
    productId: 123,
    variantId: 456,
    namespace: 'Warehouse',
    key: 'Location',
    value: 'A1',
    permissionSet: 'write',
));
```

**Get a Variant Metafield**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductVariantMetafieldRequest;

$response = BigcommerceHttp::management()->send(new GetProductVariantMetafieldRequest(
    productId: 123,
    variantId: 456,
    metafieldId: 42,
));

$result = $response->json('data');
```

**Update a Variant Metafield**

Only the fields you pass are sent.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\UpdateProductVariantMetafieldRequest;

$response = BigcommerceHttp::management()->send(new UpdateProductVariantMetafieldRequest(
    productId: 123,
    variantId: 456,
    metafieldId: 42,
    value: 'B2',
));
```

**Delete a Variant Metafield**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\DeleteProductVariantMetafieldRequest;

$response = BigcommerceHttp::management()->send(new DeleteProductVariantMetafieldRequest(
    productId: 123,
    variantId: 456,
    metafieldId: 42,
));
```

#### Batch Variant Metafields

**Get metafields across all Variants**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetVariantsMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new GetVariantsMetafieldsRequest(
    queryParams: ['namespace' => 'Warehouse'],
));

$result = $response->json('data');
```

**Create multiple Variant Metafields**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\CreateVariantsMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new CreateVariantsMetafieldsRequest(
    data: [['resource_id' => 456, 'namespace' => 'Warehouse', 'key' => 'Location', 'value' => 'A1', 'permission_set' => 'write']],
));
```

**Update multiple Variant Metafields**

Each item must include its `id`.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\UpdateVariantsMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new UpdateVariantsMetafieldsRequest(
    data: [['id' => 42, 'value' => 'B2']],
));
```

**Delete multiple Variant Metafields**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\DeleteVariantsMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new DeleteVariantsMetafieldsRequest(
    ids: [42, 43],
));
```

### Categories

Categories organise products for navigation. On multi-storefront stores, each channel has a category tree; the `/catalog/trees` endpoints manage categories per tree, while the older `/catalog/categories` endpoints operate on the default tree.

#### Category Trees

**Get all Category Trees**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\GetCategoryTreesRequest;

$response = BigcommerceHttp::management()->send(new GetCategoryTreesRequest(
    queryParams: ['channel_id:in' => '1,2'],
));

$result = $response->json('data');
```

**Create or update Category Trees**

Items with an `id` are updated; items without one are created.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\UpsertCategoryTreesRequest;

$response = BigcommerceHttp::management()->send(new UpsertCategoryTreesRequest(
    data: [['name' => 'Main tree', 'channels' => [1]]],
));
```

**Delete Category Trees**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\DeleteCategoryTreesRequest;

$response = BigcommerceHttp::management()->send(new DeleteCategoryTreesRequest(
    queryParams: ['id:in' => '2,3'],
));
```

**Get the categories of a Category Tree, as a nested tree**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\GetCategoryTreeCategoriesRequest;

$response = BigcommerceHttp::management()->send(new GetCategoryTreeCategoriesRequest(
    treeId: 1,
    queryParams: ['depth' => 2],
));

$result = $response->json('data');
```

**Get all categories across Category Trees**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\GetTreeCategoriesRequest;

$response = BigcommerceHttp::management()->send(new GetTreeCategoriesRequest(
    queryParams: ['tree_id:in' => '1', 'limit' => 250],
));

$result = $response->json('data');
```

**Create categories in Category Trees**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\CreateTreeCategoriesRequest;

$response = BigcommerceHttp::management()->send(new CreateTreeCategoriesRequest(
    data: [['name' => 'Bath', 'tree_id' => 1, 'parent_id' => 0]],
));
```

**Update categories in Category Trees**

Each item must include its `category_id`.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\UpdateTreeCategoriesRequest;

$response = BigcommerceHttp::management()->send(new UpdateTreeCategoriesRequest(
    data: [['category_id' => 18, 'name' => 'Bath & Body']],
));
```

**Delete categories in Category Trees**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\DeleteTreeCategoriesRequest;

$response = BigcommerceHttp::management()->send(new DeleteTreeCategoriesRequest(
    queryParams: ['category_id:in' => '18,19'],
));
```

#### Categories

**Get all Categories**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\GetCategoriesRequest;

$response = BigcommerceHttp::management()->send(new GetCategoriesRequest(
    queryParams: ['parent_id' => 0, 'is_visible' => true, 'limit' => 250],
));

$result = $response->json('data');
```

**Create a Category**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\CreateCategoryRequest;

$response = BigcommerceHttp::management()->send(new CreateCategoryRequest(
    payload: ['name' => 'Bath', 'parent_id' => 0, 'is_visible' => true],
));
```

**Delete Categories matching the given filters**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\DeleteCategoriesRequest;

$response = BigcommerceHttp::management()->send(new DeleteCategoriesRequest(
    queryParams: ['id:in' => '18,19'],
));
```

**Get a single Category**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\GetCategoryRequest;

$response = BigcommerceHttp::management()->send(new GetCategoryRequest(
    categoryId: 18,
    queryParams: ['include_fields' => 'name,parent_id'],
));

$result = $response->json('data');
```

**Update a Category**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\UpdateCategoryRequest;

$response = BigcommerceHttp::management()->send(new UpdateCategoryRequest(
    categoryId: 18,
    payload: ['name' => 'Bath & Body', 'sort_order' => 2],
));
```

**Delete a Category**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\DeleteCategoryRequest;

$response = BigcommerceHttp::management()->send(new DeleteCategoryRequest(
    categoryId: 18,
));
```

**Delete a Category's image**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\DeleteCategoryImageRequest;

$response = BigcommerceHttp::management()->send(new DeleteCategoryImageRequest(
    categoryId: 18,
));
```

**Get the product sort order for a Category**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\GetCategoryProductSortOrderRequest;

$response = BigcommerceHttp::management()->send(new GetCategoryProductSortOrderRequest(
    categoryId: 18,
));

$result = $response->json('data');
```

**Update the product sort order for a Category**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\UpdateCategoryProductSortOrderRequest;

$response = BigcommerceHttp::management()->send(new UpdateCategoryProductSortOrderRequest(
    categoryId: 18,
    data: [['product_id' => 123, 'sort_order' => 1], ['product_id' => 124, 'sort_order' => 2]],
));
```

#### Category Metafields

**Get Category Metafields**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\GetCategoryMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new GetCategoryMetafieldsRequest(
    categoryId: 18,
    queryParams: ['namespace' => 'Warehouse'],
));

$result = $response->json('data');
```

**Create a Category Metafield**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\CreateCategoryMetafieldRequest;

$response = BigcommerceHttp::management()->send(new CreateCategoryMetafieldRequest(
    categoryId: 18,
    namespace: 'Warehouse',
    key: 'Location',
    value: 'A1',
    permissionSet: 'write',
));
```

**Get a Category Metafield**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\GetCategoryMetafieldRequest;

$response = BigcommerceHttp::management()->send(new GetCategoryMetafieldRequest(
    categoryId: 18,
    metafieldId: 42,
));

$result = $response->json('data');
```

**Update a Category Metafield**

Only the fields you pass are sent.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\UpdateCategoryMetafieldRequest;

$response = BigcommerceHttp::management()->send(new UpdateCategoryMetafieldRequest(
    categoryId: 18,
    metafieldId: 42,
    value: 'B2',
));
```

**Delete a Category Metafield**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\DeleteCategoryMetafieldRequest;

$response = BigcommerceHttp::management()->send(new DeleteCategoryMetafieldRequest(
    categoryId: 18,
    metafieldId: 42,
));
```

#### Batch Category Metafields

**Get metafields across all Categories**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\GetCategoriesMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new GetCategoriesMetafieldsRequest(
    queryParams: ['namespace' => 'Warehouse'],
));

$result = $response->json('data');
```

**Create multiple Category Metafields**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\CreateCategoriesMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new CreateCategoriesMetafieldsRequest(
    data: [['resource_id' => 18, 'namespace' => 'Warehouse', 'key' => 'Location', 'value' => 'A1', 'permission_set' => 'write']],
));
```

**Update multiple Category Metafields**

Each item must include its `id`.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\UpdateCategoriesMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new UpdateCategoriesMetafieldsRequest(
    data: [['id' => 42, 'value' => 'B2']],
));
```

**Delete multiple Category Metafields**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\DeleteCategoriesMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new DeleteCategoriesMetafieldsRequest(
    ids: [42, 43],
));
```

### Brands

Brands group products by manufacturer and can be used for storefront navigation and filtering.

#### Brands

**Get all Brands**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\GetBrandsRequest;

$response = BigcommerceHttp::management()->send(new GetBrandsRequest(
    queryParams: ['name:like' => 'Sm', 'limit' => 250],
));

$result = $response->json('data');
```

**Create a Brand**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\CreateBrandRequest;

$response = BigcommerceHttp::management()->send(new CreateBrandRequest(
    payload: ['name' => 'Smith Journal', 'page_title' => 'Smith Journal'],
));
```

**Delete Brands matching the given filters**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\DeleteBrandsRequest;

$response = BigcommerceHttp::management()->send(new DeleteBrandsRequest(
    queryParams: ['id:in' => '35,36'],
));
```

**Get a single Brand**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\GetBrandRequest;

$response = BigcommerceHttp::management()->send(new GetBrandRequest(
    brandId: 35,
    queryParams: ['include_fields' => 'name,image_url'],
));

$result = $response->json('data');
```

**Update a Brand**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\UpdateBrandRequest;

$response = BigcommerceHttp::management()->send(new UpdateBrandRequest(
    brandId: 35,
    payload: ['name' => 'Smith Journal Co.'],
));
```

**Delete a Brand**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\DeleteBrandRequest;

$response = BigcommerceHttp::management()->send(new DeleteBrandRequest(
    brandId: 35,
));
```

**Delete a Brand's image**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\DeleteBrandImageRequest;

$response = BigcommerceHttp::management()->send(new DeleteBrandImageRequest(
    brandId: 35,
));
```

#### Brand Metafields

**Get Brand Metafields**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\GetBrandMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new GetBrandMetafieldsRequest(
    brandId: 35,
    queryParams: ['namespace' => 'Warehouse'],
));

$result = $response->json('data');
```

**Create a Brand Metafield**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\CreateBrandMetafieldRequest;

$response = BigcommerceHttp::management()->send(new CreateBrandMetafieldRequest(
    brandId: 35,
    namespace: 'Warehouse',
    key: 'Location',
    value: 'A1',
    permissionSet: 'write',
));
```

**Get a Brand Metafield**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\GetBrandMetafieldRequest;

$response = BigcommerceHttp::management()->send(new GetBrandMetafieldRequest(
    brandId: 35,
    metafieldId: 42,
));

$result = $response->json('data');
```

**Update a Brand Metafield**

Only the fields you pass are sent.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\UpdateBrandMetafieldRequest;

$response = BigcommerceHttp::management()->send(new UpdateBrandMetafieldRequest(
    brandId: 35,
    metafieldId: 42,
    value: 'B2',
));
```

**Delete a Brand Metafield**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\DeleteBrandMetafieldRequest;

$response = BigcommerceHttp::management()->send(new DeleteBrandMetafieldRequest(
    brandId: 35,
    metafieldId: 42,
));
```

#### Batch Brand Metafields

**Get metafields across all Brands**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\GetBrandsMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new GetBrandsMetafieldsRequest(
    queryParams: ['namespace' => 'Warehouse'],
));

$result = $response->json('data');
```

**Create multiple Brand Metafields**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\CreateBrandsMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new CreateBrandsMetafieldsRequest(
    data: [['resource_id' => 35, 'namespace' => 'Warehouse', 'key' => 'Location', 'value' => 'A1', 'permission_set' => 'write']],
));
```

**Update multiple Brand Metafields**

Each item must include its `id`.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\UpdateBrandsMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new UpdateBrandsMetafieldsRequest(
    data: [['id' => 42, 'value' => 'B2']],
));
```

**Delete multiple Brand Metafields**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\DeleteBrandsMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new DeleteBrandsMetafieldsRequest(
    ids: [42, 43],
));
```

### Price Lists

Price lists override variant prices per currency, and are assigned to customer groups and/or channels (for example wholesale pricing).

#### Price Lists

**Get all Price Lists**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\GetPriceListsRequest;

$response = BigcommerceHttp::management()->send(new GetPriceListsRequest(
    queryParams: ['name:like' => 'Wholesale'],
));

$result = $response->json('data');
```

**Create a Price List**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\CreatePriceListRequest;

$response = BigcommerceHttp::management()->send(new CreatePriceListRequest(
    payload: ['name' => 'Wholesale', 'active' => true],
));
```

**Delete Price Lists matching the given filters**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\DeletePriceListsRequest;

$response = BigcommerceHttp::management()->send(new DeletePriceListsRequest(
    queryParams: ['id:in' => '3,4'],
));
```

**Get a single Price List**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\GetPriceListRequest;

$response = BigcommerceHttp::management()->send(new GetPriceListRequest(
    priceListId: 3,
));

$result = $response->json('data');
```

**Update a Price List**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\UpdatePriceListRequest;

$response = BigcommerceHttp::management()->send(new UpdatePriceListRequest(
    priceListId: 3,
    payload: ['name' => 'Wholesale (AU)', 'active' => false],
));
```

**Delete a Price List**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\DeletePriceListRequest;

$response = BigcommerceHttp::management()->send(new DeletePriceListRequest(
    priceListId: 3,
));
```

#### Price List Records

**Get all records in a Price List**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\GetPriceListRecordsRequest;

$response = BigcommerceHttp::management()->send(new GetPriceListRecordsRequest(
    priceListId: 3,
    queryParams: ['currency' => 'aud', 'sku:in' => 'SM-13-RED'],
));

$result = $response->json('data');
```

**Create records in a Price List**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\CreatePriceListRecordsRequest;

$response = BigcommerceHttp::management()->send(new CreatePriceListRecordsRequest(
    priceListId: 3,
    data: [['variant_id' => 456, 'currency' => 'aud', 'price' => 18.5]],
));
```

**Create or update records in a Price List**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\UpsertPriceListRecordsRequest;

$response = BigcommerceHttp::management()->send(new UpsertPriceListRecordsRequest(
    priceListId: 3,
    data: [['variant_id' => 456, 'currency' => 'aud', 'price' => 17.5, 'sale_price' => 15]],
));
```

**Delete records from a Price List matching the given filters**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\DeletePriceListRecordsRequest;

$response = BigcommerceHttp::management()->send(new DeletePriceListRecordsRequest(
    priceListId: 3,
    queryParams: ['variant_id:in' => '456,457'],
));
```

**Get a Variant's records in a Price List, across currencies**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\GetPriceListRecordsByVariantRequest;

$response = BigcommerceHttp::management()->send(new GetPriceListRecordsByVariantRequest(
    priceListId: 3,
    variantId: 456,
    queryParams: ['limit' => 50],
));

$result = $response->json('data');
```

**Get a Variant's record in a Price List for one currency**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\GetPriceListRecordRequest;

$response = BigcommerceHttp::management()->send(new GetPriceListRecordRequest(
    priceListId: 3,
    variantId: 456,
    currencyCode: 'USD',
));

$result = $response->json('data');
```

**Set a Variant's price in a Price List for one currency**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\SetPriceListRecordRequest;

$response = BigcommerceHttp::management()->send(new SetPriceListRecordRequest(
    priceListId: 3,
    variantId: 456,
    currencyCode: 'USD',
    payload: ['price' => 17.5, 'sale_price' => 15],
));
```

**Delete a Variant's record in a Price List for one currency**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\DeletePriceListRecordRequest;

$response = BigcommerceHttp::management()->send(new DeletePriceListRecordRequest(
    priceListId: 3,
    variantId: 456,
    currencyCode: 'USD',
));
```

#### Batch Price List Records

**Create records across multiple Price Lists**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\CreatePriceListsRecordsRequest;

$response = BigcommerceHttp::management()->send(new CreatePriceListsRecordsRequest(
    data: [['price_list_id' => 3, 'variant_id' => 456, 'currency' => 'aud', 'price' => 18.5]],
));
```

**Create or update records across multiple Price Lists**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\UpsertPriceListsRecordsRequest;

$response = BigcommerceHttp::management()->send(new UpsertPriceListsRecordsRequest(
    data: [['price_list_id' => 3, 'variant_id' => 456, 'currency' => 'aud', 'price' => 17.5]],
));
```

#### Price List Assignments

**Get Price List assignments**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\GetPriceListAssignmentsRequest;

$response = BigcommerceHttp::management()->send(new GetPriceListAssignmentsRequest(
    queryParams: ['price_list_id' => 3],
));

$result = $response->json('data');
```

**Create Price List assignments**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\CreatePriceListAssignmentsRequest;

$response = BigcommerceHttp::management()->send(new CreatePriceListAssignmentsRequest(
    data: [['price_list_id' => 3, 'customer_group_id' => 2, 'channel_id' => 1]],
));
```

**Delete Price List assignments matching the given filters**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\DeletePriceListAssignmentsRequest;

$response = BigcommerceHttp::management()->send(new DeletePriceListAssignmentsRequest(
    queryParams: ['price_list_id' => 3, 'customer_group_id' => 2],
));
```

**Create or replace a Price List assignment**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\UpsertPriceListAssignmentRequest;

$response = BigcommerceHttp::management()->send(new UpsertPriceListAssignmentRequest(
    priceListId: 3,
    payload: ['customer_group_id' => 2, 'channel_id' => 1],
));
```

### Orders (v2)

BigCommerce's core order endpoints (orders, order products, shipments, shipping addresses, order statuses) are only on the v2 API, so these requests are sent through `BigcommerceHttp::managementV2()`. The v3 order endpoints (payments, refunds, metafields, settings) are covered in the [Orders](#orders) section.

#### Orders

**Get all Orders**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrdersRequest;

$response = BigcommerceHttp::managementV2()->send(new GetOrdersRequest(
    queryParams: ['status_id' => 11, 'min_date_created' => '2026-01-01', 'sort' => 'date_created:desc', 'limit' => 50],
));

$result = $response->json();
```

**Create an Order**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\CreateOrderRequest;

$response = BigcommerceHttp::managementV2()->send(new CreateOrderRequest(
    payload: ['customer_id' => 0, 'billing_address' => ['first_name' => 'Jane', 'last_name' => 'Doe', 'email' => 'jane@example.com', 'country_iso2' => 'AU'], 'products' => [['product_id' => 123, 'quantity' => 1]]],
));
```

**Get a count of Orders, broken down by status**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrdersCountRequest;

$response = BigcommerceHttp::managementV2()->send(new GetOrdersCountRequest(
    queryParams: ['min_date_created' => '2026-01-01'],
));

$result = $response->json();
```

**Get a single Order**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderRequest;

$response = BigcommerceHttp::managementV2()->send(new GetOrderRequest(
    orderId: 100,
    queryParams: ['include' => 'consignments'],
));

$result = $response->json();
```

**Update an Order**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\UpdateOrderRequest;

$response = BigcommerceHttp::managementV2()->send(new UpdateOrderRequest(
    orderId: 100,
    payload: ['status_id' => 2, 'staff_notes' => 'Shipped via express'],
));
```

**Archive an Order**

BigCommerce archives rather than permanently deletes the order.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\ArchiveOrderRequest;

$response = BigcommerceHttp::managementV2()->send(new ArchiveOrderRequest(
    orderId: 100,
));
```

**Get the products on an Order**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderProductsRequest;

$response = BigcommerceHttp::managementV2()->send(new GetOrderProductsRequest(
    orderId: 100,
    queryParams: ['limit' => 50],
));

$result = $response->json();
```

**Get a single product on an Order**

`productId` is the order product ID, not the catalog product ID.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderProductRequest;

$response = BigcommerceHttp::managementV2()->send(new GetOrderProductRequest(
    orderId: 100,
    productId: 123,
));

$result = $response->json();
```

**Get the coupons applied to an Order**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderCouponsRequest;

$response = BigcommerceHttp::managementV2()->send(new GetOrderCouponsRequest(
    orderId: 100,
    queryParams: ['limit' => 50],
));

$result = $response->json();
```

**Get the taxes applied to an Order**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderTaxesRequest;

$response = BigcommerceHttp::managementV2()->send(new GetOrderTaxesRequest(
    orderId: 100,
    queryParams: ['limit' => 50],
));

$result = $response->json();
```

**Get the messages on an Order**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderMessagesRequest;

$response = BigcommerceHttp::managementV2()->send(new GetOrderMessagesRequest(
    orderId: 100,
    queryParams: ['limit' => 50],
));

$result = $response->json();
```

**Get the fees on an Order**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderFeesRequest;

$response = BigcommerceHttp::managementV2()->send(new GetOrderFeesRequest(
    orderId: 100,
));

$result = $response->json();
```

#### Order Shipping Addresses and Consignments

**Get an Order's shipping addresses**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderShippingAddressesRequest;

$response = BigcommerceHttp::managementV2()->send(new GetOrderShippingAddressesRequest(
    orderId: 100,
    queryParams: ['limit' => 50],
));

$result = $response->json();
```

**Get a single shipping address on an Order**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderShippingAddressRequest;

$response = BigcommerceHttp::managementV2()->send(new GetOrderShippingAddressRequest(
    orderId: 100,
    shippingAddressId: 9,
));

$result = $response->json();
```

**Update a shipping address on an Order**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\UpdateOrderShippingAddressRequest;

$response = BigcommerceHttp::managementV2()->send(new UpdateOrderShippingAddressRequest(
    orderId: 100,
    shippingAddressId: 9,
    payload: ['street_1' => '1 Example St', 'city' => 'Melbourne', 'zip' => '3000'],
));
```

**Get the shipping quotes for a shipping address on an Order**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderShippingQuotesRequest;

$response = BigcommerceHttp::managementV2()->send(new GetOrderShippingQuotesRequest(
    orderId: 100,
    shippingAddressId: 9,
));

$result = $response->json();
```

**Get an Order's consignments**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderConsignmentsRequest;

$response = BigcommerceHttp::managementV2()->send(new GetOrderConsignmentsRequest(
    orderId: 100,
    queryParams: ['include' => 'line_items'],
));

$result = $response->json();
```

**Get the shipping quotes for a shipping consignment on an Order**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderConsignmentShippingQuotesRequest;

$response = BigcommerceHttp::managementV2()->send(new GetOrderConsignmentShippingQuotesRequest(
    orderId: 100,
    consignmentId: 8,
));

$result = $response->json();
```

#### Order Shipments

**Get an Order's shipments**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderShipmentsRequest;

$response = BigcommerceHttp::managementV2()->send(new GetOrderShipmentsRequest(
    orderId: 100,
    queryParams: ['limit' => 50],
));

$result = $response->json();
```

**Create a shipment for an Order**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\CreateOrderShipmentRequest;

$response = BigcommerceHttp::managementV2()->send(new CreateOrderShipmentRequest(
    orderId: 100,
    payload: ['order_address_id' => 9, 'tracking_number' => 'TRACK123', 'shipping_provider' => 'auspost', 'items' => [['order_product_id' => 194, 'quantity' => 1]]],
));
```

**Delete all shipments on an Order**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\DeleteOrderShipmentsRequest;

$response = BigcommerceHttp::managementV2()->send(new DeleteOrderShipmentsRequest(
    orderId: 100,
));
```

**Get a count of an Order's shipments**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderShipmentsCountRequest;

$response = BigcommerceHttp::managementV2()->send(new GetOrderShipmentsCountRequest(
    orderId: 100,
));

$result = $response->json();
```

**Get a single shipment on an Order**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderShipmentRequest;

$response = BigcommerceHttp::managementV2()->send(new GetOrderShipmentRequest(
    orderId: 100,
    shipmentId: 5,
));

$result = $response->json();
```

**Update a shipment on an Order**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\UpdateOrderShipmentRequest;

$response = BigcommerceHttp::managementV2()->send(new UpdateOrderShipmentRequest(
    orderId: 100,
    shipmentId: 5,
    payload: ['tracking_number' => 'TRACK456'],
));
```

**Delete a shipment on an Order**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\DeleteOrderShipmentRequest;

$response = BigcommerceHttp::managementV2()->send(new DeleteOrderShipmentRequest(
    orderId: 100,
    shipmentId: 5,
));
```

#### Order Statuses

**Get all Order Statuses**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderStatusesRequest;

$response = BigcommerceHttp::managementV2()->send(new GetOrderStatusesRequest());

$result = $response->json();
```

**Get a single Order Status**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderStatusRequest;

$response = BigcommerceHttp::managementV2()->send(new GetOrderStatusRequest(
    statusId: 11,
));

$result = $response->json();
```

### Customer Groups, Segments, Subscribers and Wishlists

Customer groups (v2, sent through `BigcommerceHttp::managementV2()`) drive group pricing and category access. Segments and shopper profiles (v3) group shoppers for targeting promotions. Subscribers are newsletter sign-ups, and wishlists are customers' saved product lists.

#### Customer Groups (v2)

**Get all Customer Groups**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Customers\GetCustomerGroupsRequest;

$response = BigcommerceHttp::managementV2()->send(new GetCustomerGroupsRequest(
    queryParams: ['is_default' => false],
));

$result = $response->json();
```

**Create a Customer Group**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Customers\CreateCustomerGroupRequest;

$response = BigcommerceHttp::managementV2()->send(new CreateCustomerGroupRequest(
    payload: ['name' => 'Wholesale', 'discount_rules' => [['type' => 'all', 'method' => 'percent', 'amount' => '10.0000']]],
));
```

**Get a count of Customer Groups**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Customers\GetCustomerGroupsCountRequest;

$response = BigcommerceHttp::managementV2()->send(new GetCustomerGroupsCountRequest());

$result = $response->json();
```

**Get a single Customer Group**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Customers\GetCustomerGroupRequest;

$response = BigcommerceHttp::managementV2()->send(new GetCustomerGroupRequest(
    groupId: 2,
));

$result = $response->json();
```

**Update a Customer Group**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Customers\UpdateCustomerGroupRequest;

$response = BigcommerceHttp::managementV2()->send(new UpdateCustomerGroupRequest(
    groupId: 2,
    payload: ['name' => 'Wholesale (AU)'],
));
```

**Delete a Customer Group**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Customers\DeleteCustomerGroupRequest;

$response = BigcommerceHttp::managementV2()->send(new DeleteCustomerGroupRequest(
    groupId: 2,
));
```

#### Segments

**Get all Segments**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\GetSegmentsRequest;

$response = BigcommerceHttp::management()->send(new GetSegmentsRequest(
    queryParams: ['id:in' => '1f4a2b7c-5d6e-4f80-9a1b-2c3d4e5f6a7b'],
));

$result = $response->json('data');
```

**Create Segments**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\CreateSegmentsRequest;

$response = BigcommerceHttp::management()->send(new CreateSegmentsRequest(
    data: [['name' => 'VIP', 'description' => 'Top spenders']],
));
```

**Update Segments**

Each item must include its `id`.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\UpdateSegmentsRequest;

$response = BigcommerceHttp::management()->send(new UpdateSegmentsRequest(
    data: [['id' => '1f4a2b7c-5d6e-4f80-9a1b-2c3d4e5f6a7b', 'name' => 'VIP (AU)']],
));
```

**Delete Segments**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\DeleteSegmentsRequest;

$response = BigcommerceHttp::management()->send(new DeleteSegmentsRequest(
    queryParams: ['id:in' => '1f4a2b7c-5d6e-4f80-9a1b-2c3d4e5f6a7b'],
));
```

**Get the Shopper Profiles in a Segment**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\GetSegmentShopperProfilesRequest;

$response = BigcommerceHttp::management()->send(new GetSegmentShopperProfilesRequest(
    segmentId: '1f4a2b7c-5d6e-4f80-9a1b-2c3d4e5f6a7b',
    queryParams: ['limit' => 50],
));

$result = $response->json('data');
```

**Add Shopper Profiles to a Segment**

Up to 50 shopper profile IDs per request.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\AddShopperProfilesToSegmentRequest;

$response = BigcommerceHttp::management()->send(new AddShopperProfilesToSegmentRequest(
    segmentId: '1f4a2b7c-5d6e-4f80-9a1b-2c3d4e5f6a7b',
    ids: ['7a6b5c4d-3e2f-4a1b-8c9d-0e1f2a3b4c5d'],
));
```

**Remove Shopper Profiles from a Segment**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\RemoveShopperProfilesFromSegmentRequest;

$response = BigcommerceHttp::management()->send(new RemoveShopperProfilesFromSegmentRequest(
    segmentId: '1f4a2b7c-5d6e-4f80-9a1b-2c3d4e5f6a7b',
    queryParams: ['id:in' => '7a6b5c4d-3e2f-4a1b-8c9d-0e1f2a3b4c5d'],
));
```

#### Shopper Profiles

**Get all Shopper Profiles**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\GetShopperProfilesRequest;

$response = BigcommerceHttp::management()->send(new GetShopperProfilesRequest(
    queryParams: ['limit' => 50],
));

$result = $response->json('data');
```

**Create Shopper Profiles**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\CreateShopperProfilesRequest;

$response = BigcommerceHttp::management()->send(new CreateShopperProfilesRequest(
    data: [['customer_id' => 11]],
));
```

**Delete Shopper Profiles**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\DeleteShopperProfilesRequest;

$response = BigcommerceHttp::management()->send(new DeleteShopperProfilesRequest(
    queryParams: ['id:in' => '7a6b5c4d-3e2f-4a1b-8c9d-0e1f2a3b4c5d'],
));
```

**Get the Segments a Shopper Profile belongs to**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\GetShopperProfileSegmentsRequest;

$response = BigcommerceHttp::management()->send(new GetShopperProfileSegmentsRequest(
    shopperProfileId: '7a6b5c4d-3e2f-4a1b-8c9d-0e1f2a3b4c5d',
    queryParams: ['limit' => 50],
));

$result = $response->json('data');
```

#### Subscribers

**Get all Subscribers**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\GetSubscribersRequest;

$response = BigcommerceHttp::management()->send(new GetSubscribersRequest(
    queryParams: ['email' => 'jane@example.com'],
));

$result = $response->json('data');
```

**Create a Subscriber**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\CreateSubscriberRequest;

$response = BigcommerceHttp::management()->send(new CreateSubscriberRequest(
    payload: ['email' => 'jane@example.com', 'first_name' => 'Jane', 'source' => 'storefront', 'channel_id' => 1],
));
```

**Delete Subscribers matching the given filters**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\DeleteSubscribersRequest;

$response = BigcommerceHttp::management()->send(new DeleteSubscribersRequest(
    queryParams: ['email' => 'jane@example.com'],
));
```

**Get a single Subscriber**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\GetSubscriberRequest;

$response = BigcommerceHttp::management()->send(new GetSubscriberRequest(
    subscriberId: 61,
));

$result = $response->json('data');
```

**Update a Subscriber**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\UpdateSubscriberRequest;

$response = BigcommerceHttp::management()->send(new UpdateSubscriberRequest(
    subscriberId: 61,
    payload: ['first_name' => 'Janet'],
));
```

**Delete a Subscriber**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\DeleteSubscriberRequest;

$response = BigcommerceHttp::management()->send(new DeleteSubscriberRequest(
    subscriberId: 61,
));
```

#### Wishlists

**Get all Wishlists**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\GetWishlistsRequest;

$response = BigcommerceHttp::management()->send(new GetWishlistsRequest(
    queryParams: ['customer_id' => 11],
));

$result = $response->json('data');
```

**Create a Wishlist**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\CreateWishlistRequest;

$response = BigcommerceHttp::management()->send(new CreateWishlistRequest(
    payload: ['customer_id' => 11, 'name' => 'Birthday', 'is_public' => false, 'items' => [['product_id' => 123, 'variant_id' => 456]]],
));
```

**Get a single Wishlist**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\GetWishlistRequest;

$response = BigcommerceHttp::management()->send(new GetWishlistRequest(
    wishlistId: 30,
));

$result = $response->json('data');
```

**Update a Wishlist**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\UpdateWishlistRequest;

$response = BigcommerceHttp::management()->send(new UpdateWishlistRequest(
    wishlistId: 30,
    payload: ['name' => 'Christmas', 'is_public' => true],
));
```

**Delete a Wishlist**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\DeleteWishlistRequest;

$response = BigcommerceHttp::management()->send(new DeleteWishlistRequest(
    wishlistId: 30,
));
```

**Add items to a Wishlist**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\AddWishlistItemsRequest;

$response = BigcommerceHttp::management()->send(new AddWishlistItemsRequest(
    wishlistId: 30,
    payload: ['items' => [['product_id' => 124]]],
));
```

**Delete an item from a Wishlist**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\DeleteWishlistItemRequest;

$response = BigcommerceHttp::management()->send(new DeleteWishlistItemRequest(
    wishlistId: 30,
    itemId: 7,
));
```

### Promotions and Coupons

Promotions (v3) are BigCommerce's current discount engine, covering automatic promotions and coupon promotions with their codes. Legacy coupons are on v2 and sent through `BigcommerceHttp::managementV2()`.

#### Promotions

**Get all Promotions**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\GetPromotionsRequest;

$response = BigcommerceHttp::management()->send(new GetPromotionsRequest(
    queryParams: ['status' => 'ENABLED', 'redemption_type' => 'COUPON'],
));

$result = $response->json('data');
```

**Create a Promotion**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\CreatePromotionRequest;

$response = BigcommerceHttp::management()->send(new CreatePromotionRequest(
    payload: ['name' => '10% off orders over $100', 'redemption_type' => 'AUTOMATIC', 'rules' => [['action' => ['cart_value' => ['discount' => ['percentage_amount' => 10]]], 'condition' => ['cart' => ['minimum_spend' => 100]]]]],
));
```

**Delete multiple Promotions**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\DeletePromotionsRequest;

$response = BigcommerceHttp::management()->send(new DeletePromotionsRequest(
    queryParams: ['id:in' => '12,13'],
));
```

**Archive multiple Promotions**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\ArchivePromotionsRequest;

$response = BigcommerceHttp::management()->send(new ArchivePromotionsRequest(
    ids: [12, 13],
));
```

**Unarchive multiple Promotions**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\UnarchivePromotionsRequest;

$response = BigcommerceHttp::management()->send(new UnarchivePromotionsRequest(
    ids: [12, 13],
));
```

**Get the latest asynchronous Promotion task**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\GetLatestPromotionTaskRequest;

$response = BigcommerceHttp::management()->send(new GetLatestPromotionTaskRequest());

$result = $response->json('data');
```

**Get a single Promotion**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\GetPromotionRequest;

$response = BigcommerceHttp::management()->send(new GetPromotionRequest(
    promotionId: 12,
));

$result = $response->json('data');
```

**Update a Promotion**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\UpdatePromotionRequest;

$response = BigcommerceHttp::management()->send(new UpdatePromotionRequest(
    promotionId: 12,
    payload: ['status' => 'DISABLED'],
));
```

**Delete a Promotion**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\DeletePromotionRequest;

$response = BigcommerceHttp::management()->send(new DeletePromotionRequest(
    promotionId: 12,
));
```

#### Coupon Codes

**Get the coupon codes for a Promotion**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\GetPromotionCodesRequest;

$response = BigcommerceHttp::management()->send(new GetPromotionCodesRequest(
    promotionId: 12,
    queryParams: ['limit' => 50],
));

$result = $response->json('data');
```

**Create a coupon code for a Promotion**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\CreatePromotionCodeRequest;

$response = BigcommerceHttp::management()->send(new CreatePromotionCodeRequest(
    promotionId: 12,
    payload: ['code' => 'SAVE10', 'max_uses' => 100, 'max_uses_per_customer' => 1],
));
```

**Delete multiple coupon codes from a Promotion**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\DeletePromotionCodesRequest;

$response = BigcommerceHttp::management()->send(new DeletePromotionCodesRequest(
    promotionId: 12,
    queryParams: ['id:in' => '77,78'],
));
```

**Generate multiple coupon codes for a Promotion**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\GeneratePromotionCodesRequest;

$response = BigcommerceHttp::management()->send(new GeneratePromotionCodesRequest(
    promotionId: 12,
    payload: ['batch_size' => 100, 'prefix' => 'XMAS-', 'max_uses' => 1],
));
```

**Import coupon codes into a Promotion**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\ImportPromotionCodesRequest;

$response = BigcommerceHttp::management()->send(new ImportPromotionCodesRequest(
    promotionId: 12,
    payload: ['codes' => ['SAVE10A', 'SAVE10B'], 'max_uses' => 1],
));
```

**Reschedule multiple coupon codes on a Promotion**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\ReschedulePromotionCodesRequest;

$response = BigcommerceHttp::management()->send(new ReschedulePromotionCodesRequest(
    promotionId: 12,
    payload: ['ids' => [77, 78], 'start_date' => '2026-12-20T00:00:00+00:00', 'end_date' => '2027-01-05T00:00:00+00:00'],
));
```

**Get a coupon code by its code**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\GetPromotionCodeByCodeRequest;

$response = BigcommerceHttp::management()->send(new GetPromotionCodeByCodeRequest(
    queryParams: ['code' => 'SAVE10'],
));

$result = $response->json('data');
```

**Delete a coupon code by its code**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\DeletePromotionCodeByCodeRequest;

$response = BigcommerceHttp::management()->send(new DeletePromotionCodeByCodeRequest(
    queryParams: ['code' => 'SAVE10'],
));
```

**Delete a coupon code by ID**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\DeletePromotionCodeRequest;

$response = BigcommerceHttp::management()->send(new DeletePromotionCodeRequest(
    promotionId: 12,
    codeId: 77,
));
```

#### Promotion Settings

**Get global Promotion settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\GetPromotionSettingsRequest;

$response = BigcommerceHttp::management()->send(new GetPromotionSettingsRequest());

$result = $response->json('data');
```

**Update global Promotion settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\UpdatePromotionSettingsRequest;

$response = BigcommerceHttp::management()->send(new UpdatePromotionSettingsRequest(
    payload: ['promotions_triggered_by_codes_and_automatic_can_be_applied_together' => true],
));
```

#### Coupons (v2)

**Get all legacy Coupons**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Coupons\GetCouponsRequest;

$response = BigcommerceHttp::managementV2()->send(new GetCouponsRequest(
    queryParams: ['code' => 'SAVE10'],
));

$result = $response->json();
```

**Create a legacy Coupon**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Coupons\CreateCouponRequest;

$response = BigcommerceHttp::managementV2()->send(new CreateCouponRequest(
    payload: ['name' => '10% off', 'code' => 'SAVE10', 'type' => 'percentage_discount', 'amount' => '10', 'applies_to' => ['entity' => 'categories', 'ids' => [0]]],
));
```

**Delete legacy Coupons matching the given filters**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Coupons\DeleteCouponsRequest;

$response = BigcommerceHttp::managementV2()->send(new DeleteCouponsRequest(
    queryParams: ['id:in' => '15,16'],
));
```

**Get a count of legacy Coupons**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Coupons\GetCouponsCountRequest;

$response = BigcommerceHttp::managementV2()->send(new GetCouponsCountRequest());

$result = $response->json();
```

**Update a legacy Coupon**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Coupons\UpdateCouponRequest;

$response = BigcommerceHttp::managementV2()->send(new UpdateCouponRequest(
    couponId: 15,
    payload: ['enabled' => false],
));
```

**Delete a legacy Coupon**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Coupons\DeleteCouponRequest;

$response = BigcommerceHttp::managementV2()->send(new DeleteCouponRequest(
    couponId: 15,
));
```

### Carts and Checkouts (Management API)

Server-side cart and checkout management, authenticated with your API token instead of the shopper's storefront session. Use these for headless storefronts, or to build carts and orders on behalf of shoppers. For browser/same-origin usage, see the [Storefront API](#storefront-api) sections.

#### Carts

**Create a Cart**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\CreateManagementCartRequest;

$response = BigcommerceHttp::management()->send(new CreateManagementCartRequest(
    payload: ['customer_id' => 11, 'channel_id' => 1, 'line_items' => [['product_id' => 123, 'variant_id' => 456, 'quantity' => 1]]],
    queryParams: ['include' => 'redirect_urls'],
));
```

**Get a Cart**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\GetManagementCartRequest;

$response = BigcommerceHttp::management()->send(new GetManagementCartRequest(
    cartId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
    queryParams: ['include' => 'line_items.physical_items.options'],
));

$result = $response->json('data');
```

**Update a Cart's customer**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\UpdateManagementCartCustomerRequest;

$response = BigcommerceHttp::management()->send(new UpdateManagementCartCustomerRequest(
    cartId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
    payload: ['customer_id' => 12],
));
```

**Delete a Cart**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\DeleteManagementCartRequest;

$response = BigcommerceHttp::management()->send(new DeleteManagementCartRequest(
    cartId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
));
```

**Add line items to a Cart**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\AddManagementCartLineItemsRequest;

$response = BigcommerceHttp::management()->send(new AddManagementCartLineItemsRequest(
    cartId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
    payload: ['line_items' => [['product_id' => 124, 'quantity' => 2]]],
    queryParams: ['include' => 'redirect_urls'],
));
```

**Update a line item in a Cart**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\UpdateManagementCartLineItemRequest;

$response = BigcommerceHttp::management()->send(new UpdateManagementCartLineItemRequest(
    cartId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
    itemId: '7',
    payload: ['line_item' => ['product_id' => 124, 'quantity' => 3]],
    queryParams: ['include' => 'redirect_urls'],
));
```

**Delete a line item from a Cart**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\DeleteManagementCartLineItemRequest;

$response = BigcommerceHttp::management()->send(new DeleteManagementCartLineItemRequest(
    cartId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
    itemId: '7',
    queryParams: ['include' => 'redirect_urls'],
));
```

**Create redirect URLs for a Cart**

Returns `cart_url`, `checkout_url` and `embedded_checkout_url` for sending the shopper to the hosted cart or checkout.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\CreateCartRedirectUrlsRequest;

$response = BigcommerceHttp::management()->send(new CreateCartRedirectUrlsRequest(
    cartId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
    payload: ['query_params' => ['utm_source' => 'app']],
));
```

#### Cart Settings

**Get global cart settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\GetCartSettingsRequest;

$response = BigcommerceHttp::management()->send(new GetCartSettingsRequest());

$result = $response->json('data');
```

**Update global cart settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\UpdateCartSettingsRequest;

$response = BigcommerceHttp::management()->send(new UpdateCartSettingsRequest(
    payload: ['allow_purchasing' => true],
));
```

**Get a channel's cart settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\GetChannelCartSettingsRequest;

$response = BigcommerceHttp::management()->send(new GetChannelCartSettingsRequest(
    channelId: 1,
));

$result = $response->json('data');
```

**Update a channel's cart settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\UpdateChannelCartSettingsRequest;

$response = BigcommerceHttp::management()->send(new UpdateChannelCartSettingsRequest(
    channelId: 1,
    payload: ['allow_purchasing' => false],
));
```

#### Cart Metafields

**Get Cart Metafields**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\GetCartMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new GetCartMetafieldsRequest(
    cartId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
    queryParams: ['namespace' => 'App'],
));

$result = $response->json('data');
```

**Create a Cart Metafield**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\CreateCartMetafieldRequest;

$response = BigcommerceHttp::management()->send(new CreateCartMetafieldRequest(
    cartId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
    namespace: 'Warehouse',
    key: 'Location',
    value: 'A1',
    permissionSet: 'write',
));
```

**Get a Cart Metafield**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\GetCartMetafieldRequest;

$response = BigcommerceHttp::management()->send(new GetCartMetafieldRequest(
    cartId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
    metafieldId: 42,
));

$result = $response->json('data');
```

**Update a Cart Metafield**

Only the fields you pass are sent.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\UpdateCartMetafieldRequest;

$response = BigcommerceHttp::management()->send(new UpdateCartMetafieldRequest(
    cartId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
    metafieldId: 42,
    value: 'B2',
));
```

**Delete a Cart Metafield**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\DeleteCartMetafieldRequest;

$response = BigcommerceHttp::management()->send(new DeleteCartMetafieldRequest(
    cartId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
    metafieldId: 42,
));
```

**Get metafields across all Carts**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\GetCartsMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new GetCartsMetafieldsRequest(
    queryParams: ['namespace' => 'App'],
));

$result = $response->json('data');
```

**Create multiple Cart Metafields**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\CreateCartsMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new CreateCartsMetafieldsRequest(
    data: [['resource_id' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', 'namespace' => 'App', 'key' => 'gift', 'value' => 'yes', 'permission_set' => 'write']],
));
```

**Update multiple Cart Metafields**

Each item must include its `id`.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\UpdateCartsMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new UpdateCartsMetafieldsRequest(
    data: [['id' => 42, 'value' => 'no']],
));
```

**Delete multiple Cart Metafields**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\DeleteCartsMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new DeleteCartsMetafieldsRequest(
    ids: [42, 43],
));
```

#### Checkouts

**Get a Checkout**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\GetManagementCheckoutRequest;

$response = BigcommerceHttp::management()->send(new GetManagementCheckoutRequest(
    checkoutId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
    queryParams: ['include' => 'consignments.available_shipping_options'],
));

$result = $response->json('data');
```

**Update a Checkout's customer message**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\UpdateManagementCheckoutRequest;

$response = BigcommerceHttp::management()->send(new UpdateManagementCheckoutRequest(
    checkoutId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
    payload: ['customer_message' => 'Please leave at the door'],
));
```

**Add a billing address to a Checkout**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\AddManagementCheckoutBillingAddressRequest;

$response = BigcommerceHttp::management()->send(new AddManagementCheckoutBillingAddressRequest(
    checkoutId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
    payload: ['first_name' => 'Jane', 'last_name' => 'Doe', 'email' => 'jane@example.com', 'address1' => '1 Example St', 'city' => 'Melbourne', 'country_code' => 'AU', 'postal_code' => '3000'],
));
```

**Update a Checkout's billing address**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\UpdateManagementCheckoutBillingAddressRequest;

$response = BigcommerceHttp::management()->send(new UpdateManagementCheckoutBillingAddressRequest(
    checkoutId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
    addressId: '4',
    payload: ['postal_code' => '3001'],
));
```

**Add consignments (shipping addresses and line items) to a Checkout**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\CreateManagementCheckoutConsignmentsRequest;

$response = BigcommerceHttp::management()->send(new CreateManagementCheckoutConsignmentsRequest(
    checkoutId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
    data: [['address' => ['country_code' => 'AU', 'postal_code' => '3000'], 'line_items' => [['item_id' => 'a1b2c3', 'quantity' => 1]]]],
    queryParams: ['include' => 'consignments.available_shipping_options'],
));
```

**Update a consignment, for example to select a shipping option**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\UpdateManagementCheckoutConsignmentRequest;

$response = BigcommerceHttp::management()->send(new UpdateManagementCheckoutConsignmentRequest(
    checkoutId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
    consignmentId: '8',
    payload: ['shipping_option_id' => 'abc123'],
    queryParams: ['include' => 'consignments.available_shipping_options'],
));
```

**Delete a consignment from a Checkout**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\DeleteManagementCheckoutConsignmentRequest;

$response = BigcommerceHttp::management()->send(new DeleteManagementCheckoutConsignmentRequest(
    checkoutId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
    consignmentId: '8',
));
```

**Apply a coupon code to a Checkout**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\AddManagementCheckoutCouponRequest;

$response = BigcommerceHttp::management()->send(new AddManagementCheckoutCouponRequest(
    checkoutId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
    payload: ['coupon_code' => 'SAVE10'],
));
```

**Remove a coupon code from a Checkout**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\DeleteManagementCheckoutCouponRequest;

$response = BigcommerceHttp::management()->send(new DeleteManagementCheckoutCouponRequest(
    checkoutId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
    couponCode: 'SAVE10',
));
```

**Apply a manual discount to a Checkout's line items**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\AddManagementCheckoutDiscountRequest;

$response = BigcommerceHttp::management()->send(new AddManagementCheckoutDiscountRequest(
    checkoutId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
    payload: ['cart' => ['discounts' => [['discounted_amount' => 5, 'name' => 'Loyalty']]]],
));
```

**Add fees to a Checkout**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\AddCheckoutFeesRequest;

$response = BigcommerceHttp::management()->send(new AddCheckoutFeesRequest(
    checkoutId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
    payload: ['fees' => [['type' => 'custom_fee', 'name' => 'Handling', 'display_name' => 'Handling', 'cost' => 2.5, 'source' => 'app']]],
));
```

**Update fees on a Checkout**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\UpdateCheckoutFeesRequest;

$response = BigcommerceHttp::management()->send(new UpdateCheckoutFeesRequest(
    checkoutId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
    payload: ['fees' => [['id' => 'f1', 'cost' => 3]]],
));
```

**Create an order from a Checkout**

Returns the new order ID, which can then be paid with the Payments API.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\CreateOrderFromCheckoutRequest;

$response = BigcommerceHttp::management()->send(new CreateOrderFromCheckoutRequest(
    checkoutId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
));
```

**Create a checkout token**

A checkout token is used for headless checkout flows.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\CreateCheckoutTokenRequest;

$response = BigcommerceHttp::management()->send(new CreateCheckoutTokenRequest(
    checkoutId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
    payload: ['maxUses' => 1, 'ttl' => 600],
));
```

#### Checkout Settings

**Get global checkout settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\GetCheckoutSettingsRequest;

$response = BigcommerceHttp::management()->send(new GetCheckoutSettingsRequest());

$result = $response->json('data');
```

**Update global checkout settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\UpdateCheckoutSettingsRequest;

$response = BigcommerceHttp::management()->send(new UpdateCheckoutSettingsRequest(
    payload: ['custom_checkout_script_url' => 'https://example.com/checkout.js'],
));
```

**Get a channel's checkout settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\GetChannelCheckoutSettingsRequest;

$response = BigcommerceHttp::management()->send(new GetChannelCheckoutSettingsRequest(
    channelId: 1,
));

$result = $response->json('data');
```

**Update a channel's checkout settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\UpdateChannelCheckoutSettingsRequest;

$response = BigcommerceHttp::management()->send(new UpdateChannelCheckoutSettingsRequest(
    channelId: 1,
    payload: ['custom_checkout_script_url' => 'https://example.com/checkout.js'],
));
```

### Payments and Abandoned Carts

Processing a payment takes two steps. First, create a payment access token for an existing order through the Management API. Then process the payment with that token through `BigcommerceHttp::payments()`, which talks to `payments.bigcommerce.com`.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Payments\CreatePaymentAccessTokenRequest;
use RobMellett\BigcommerceHttp\Requests\Payments\ProcessPaymentRequest;

$token = BigcommerceHttp::management()
    ->send(new CreatePaymentAccessTokenRequest(payload: ['order' => ['id' => 100]]))
    ->json('data.id');

$payment = BigcommerceHttp::payments(paymentAccessToken: $token)
    ->send(new ProcessPaymentRequest(payload: [
        'payment' => [
            'instrument' => ['type' => 'stored_card', 'token' => '...'],
            'payment_method_id' => 'stripe.card',
        ],
    ]))
    ->json('data');
```

Abandoned cart endpoints read carts from abandoned cart recovery links, and manage recovery settings and email templates.

#### Payments

**Create a payment access token for an Order**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Payments\CreatePaymentAccessTokenRequest;

$response = BigcommerceHttp::management()->send(new CreatePaymentAccessTokenRequest(
    payload: ['order' => ['id' => 100, 'is_recurring' => false]],
));
```

**Get the payment methods accepted for an Order or Checkout**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Payments\GetAcceptedPaymentMethodsRequest;

$response = BigcommerceHttp::management()->send(new GetAcceptedPaymentMethodsRequest(
    queryParams: ['order_id' => 100],
));

$result = $response->json('data');
```

**Process a payment for an Order**

Requires a payment access token from CreatePaymentAccessTokenRequest.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Payments\ProcessPaymentRequest;

$paymentAccessToken = '...'; // from CreatePaymentAccessTokenRequest

$response = BigcommerceHttp::payments(paymentAccessToken: $paymentAccessToken)->send(new ProcessPaymentRequest(
    payload: ['payment' => ['instrument' => ['type' => 'stored_card', 'token' => 'abc'], 'payment_method_id' => 'stripe.card']],
));
```

#### Abandoned Carts

**Get an abandoned cart by its recovery token**

The token comes from the abandoned cart recovery link (`t` parameter).

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts\GetAbandonedCartRequest;

$response = BigcommerceHttp::management()->send(new GetAbandonedCartRequest(
    token: 'abc123',
));

$result = $response->json('data');
```

**Get global abandoned cart settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts\GetAbandonedCartSettingsRequest;

$response = BigcommerceHttp::management()->send(new GetAbandonedCartSettingsRequest());

$result = $response->json('data');
```

**Update global abandoned cart settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts\UpdateAbandonedCartSettingsRequest;

$response = BigcommerceHttp::management()->send(new UpdateAbandonedCartSettingsRequest(
    payload: ['enable_notification' => true, 'notify_at_minutes' => 60],
));
```

**Get a channel's abandoned cart settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts\GetChannelAbandonedCartSettingsRequest;

$response = BigcommerceHttp::management()->send(new GetChannelAbandonedCartSettingsRequest(
    channelId: 1,
));

$result = $response->json('data');
```

**Update a channel's abandoned cart settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts\UpdateChannelAbandonedCartSettingsRequest;

$response = BigcommerceHttp::management()->send(new UpdateChannelAbandonedCartSettingsRequest(
    channelId: 1,
    payload: ['enable_notification' => false],
));
```

#### Abandoned Cart Emails

**Get all abandoned cart email templates**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts\GetAbandonedCartEmailTemplatesRequest;

$response = BigcommerceHttp::management()->send(new GetAbandonedCartEmailTemplatesRequest(
    queryParams: ['channel_id' => 1],
));

$result = $response->json('data');
```

**Create an abandoned cart email template**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts\CreateAbandonedCartEmailTemplateRequest;

$response = BigcommerceHttp::management()->send(new CreateAbandonedCartEmailTemplateRequest(
    payload: ['notify_at_minutes' => 60, 'email_subject' => 'You left something behind', 'is_active' => true],
    queryParams: ['channel_id' => 1],
));
```

**Get an abandoned cart email template**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts\GetAbandonedCartEmailTemplateRequest;

$response = BigcommerceHttp::management()->send(new GetAbandonedCartEmailTemplateRequest(
    emailTemplateId: 5,
    queryParams: ['channel_id' => 1],
));

$result = $response->json('data');
```

**Update an abandoned cart email template**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts\UpdateAbandonedCartEmailTemplateRequest;

$response = BigcommerceHttp::management()->send(new UpdateAbandonedCartEmailTemplateRequest(
    emailTemplateId: 5,
    payload: ['email_subject' => 'Still thinking it over?'],
    queryParams: ['channel_id' => 1],
));
```

**Delete an abandoned cart email template**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts\DeleteAbandonedCartEmailTemplateRequest;

$response = BigcommerceHttp::management()->send(new DeleteAbandonedCartEmailTemplateRequest(
    emailTemplateId: 5,
    queryParams: ['channel_id' => 1],
));
```

**Get the default abandoned cart email template**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts\GetDefaultAbandonedCartEmailTemplateRequest;

$response = BigcommerceHttp::management()->send(new GetDefaultAbandonedCartEmailTemplateRequest(
    queryParams: ['channel_id' => 1],
));

$result = $response->json('data');
```

**Get abandoned cart email settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts\GetAbandonedCartEmailSettingsRequest;

$response = BigcommerceHttp::management()->send(new GetAbandonedCartEmailSettingsRequest(
    queryParams: ['channel_id' => 1],
));

$result = $response->json('data');
```

**Update abandoned cart email settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts\UpdateAbandonedCartEmailSettingsRequest;

$response = BigcommerceHttp::management()->send(new UpdateAbandonedCartEmailSettingsRequest(
    payload: ['use_global' => false],
    queryParams: ['channel_id' => 1],
));
```

### Storefront Content

Sites and routes (storefront URLs per channel), 301 redirects, web pages, scripts injected into storefront pages, Page Builder widgets, and Stencil themes.

#### Sites and Routes

**Get all Sites**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Sites\GetSitesRequest;

$response = BigcommerceHttp::management()->send(new GetSitesRequest(
    queryParams: ['channel_id:in' => '1'],
));

$result = $response->json('data');
```

**Create a Site**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Sites\CreateSiteRequest;

$response = BigcommerceHttp::management()->send(new CreateSiteRequest(
    payload: ['url' => 'https://shop.example.com', 'channel_id' => 2],
));
```

**Get a single Site**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Sites\GetSiteRequest;

$response = BigcommerceHttp::management()->send(new GetSiteRequest(
    siteId: 1000,
    queryParams: ['include' => 'urls'],
));

$result = $response->json('data');
```

**Update a Site**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Sites\UpdateSiteRequest;

$response = BigcommerceHttp::management()->send(new UpdateSiteRequest(
    siteId: 1000,
    payload: ['url' => 'https://www.example.com'],
));
```

**Delete a Site**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Sites\DeleteSiteRequest;

$response = BigcommerceHttp::management()->send(new DeleteSiteRequest(
    siteId: 1000,
));
```

**Get a Site's Routes**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Sites\GetSiteRoutesRequest;

$response = BigcommerceHttp::management()->send(new GetSiteRoutesRequest(
    siteId: 1000,
    queryParams: ['type' => 'product'],
));

$result = $response->json('data');
```

**Create a Site Route**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Sites\CreateSiteRouteRequest;

$response = BigcommerceHttp::management()->send(new CreateSiteRouteRequest(
    siteId: 1000,
    payload: ['type' => 'product', 'matching' => '*', 'route' => '/p/{id}'],
));
```

**Update a Site's Routes in batch**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Sites\UpdateSiteRoutesRequest;

$response = BigcommerceHttp::management()->send(new UpdateSiteRoutesRequest(
    siteId: 1000,
    data: [['id' => 14, 'route' => '/products/{id}']],
));
```

**Get a single Site Route**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Sites\GetSiteRouteRequest;

$response = BigcommerceHttp::management()->send(new GetSiteRouteRequest(
    siteId: 1000,
    routeId: 14,
));

$result = $response->json('data');
```

**Update a Site Route**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Sites\UpdateSiteRouteRequest;

$response = BigcommerceHttp::management()->send(new UpdateSiteRouteRequest(
    siteId: 1000,
    routeId: 14,
    payload: ['route' => '/products/{id}'],
));
```

**Delete a Site Route**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Sites\DeleteSiteRouteRequest;

$response = BigcommerceHttp::management()->send(new DeleteSiteRouteRequest(
    siteId: 1000,
    routeId: 14,
));
```

**Get a Site's SSL certificate**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Sites\GetSiteCertificateRequest;

$response = BigcommerceHttp::management()->send(new GetSiteCertificateRequest(
    siteId: 1000,
));

$result = $response->json('data');
```

**Upload or replace a Site's SSL certificate**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Sites\UpsertSiteCertificateRequest;

$response = BigcommerceHttp::management()->send(new UpsertSiteCertificateRequest(
    siteId: 1000,
    payload: ['certificate' => '-----BEGIN CERTIFICATE-----...', 'private_key' => '-----BEGIN PRIVATE KEY-----...'],
));
```

**Get SSL certificates across all Sites**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Sites\GetSiteCertificatesRequest;

$response = BigcommerceHttp::management()->send(new GetSiteCertificatesRequest(
    queryParams: ['limit' => 50],
));

$result = $response->json('data');
```

#### Redirects

**Get all Redirects**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Redirects\GetRedirectsRequest;

$response = BigcommerceHttp::management()->send(new GetRedirectsRequest(
    queryParams: ['site_id' => 1000, 'keyword' => 'old'],
));

$result = $response->json('data');
```

**Create or update Redirects**

An existing redirect with the same `from_path` and `site_id` is overwritten.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Redirects\UpsertRedirectsRequest;

$response = BigcommerceHttp::management()->send(new UpsertRedirectsRequest(
    data: [['from_path' => '/old-page', 'site_id' => 1000, 'to' => ['type' => 'url', 'url' => 'https://example.com/new-page']]],
));
```

**Delete Redirects**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Redirects\DeleteRedirectsRequest;

$response = BigcommerceHttp::management()->send(new DeleteRedirectsRequest(
    queryParams: ['id:in' => '1,2'],
));
```

**Get Redirect import/export jobs**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Redirects\GetRedirectImportExportJobsRequest;

$response = BigcommerceHttp::management()->send(new GetRedirectImportExportJobsRequest(
    queryParams: ['limit' => 50],
));

$result = $response->json('data');
```

**Start a Redirect export job**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Redirects\CreateRedirectExportJobRequest;

$response = BigcommerceHttp::management()->send(new CreateRedirectExportJobRequest(
    payload: ['site_id' => 1000, 'include_dynamic_target_urls' => true],
));
```

**Stream the events of a Redirect export job**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Redirects\GetRedirectExportEventsRequest;

$response = BigcommerceHttp::management()->send(new GetRedirectExportEventsRequest(
    uuid: '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b',
));

$result = $response->json('data');
```

**Stream the events of a Redirect import job**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Redirects\GetRedirectImportEventsRequest;

$response = BigcommerceHttp::management()->send(new GetRedirectImportEventsRequest(
    uuid: '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b',
));

$result = $response->json('data');
```

**Download a Redirect export file**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Redirects\DownloadRedirectExportRequest;

$response = BigcommerceHttp::management()->send(new DownloadRedirectExportRequest(
    uuid: '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b',
));

$result = $response->json('data');
```

#### Pages

**Get all Pages**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Pages\GetPagesRequest;

$response = BigcommerceHttp::management()->send(new GetPagesRequest(
    queryParams: ['channel_id' => 1, 'is_visible' => true],
));

$result = $response->json('data');
```

**Create Pages**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Pages\CreatePagesRequest;

$response = BigcommerceHttp::management()->send(new CreatePagesRequest(
    data: [['name' => 'About us', 'type' => 'page', 'body' => '<p>Hello</p>', 'is_visible' => true, 'channel_id' => 1]],
));
```

**Update Pages**

Each item must include its `id`.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Pages\UpdatePagesRequest;

$response = BigcommerceHttp::management()->send(new UpdatePagesRequest(
    data: [['id' => 25, 'name' => 'About']],
));
```

**Delete Pages**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Pages\DeletePagesRequest;

$response = BigcommerceHttp::management()->send(new DeletePagesRequest(
    queryParams: ['id:in' => '25,26'],
));
```

**Get a single Page**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Pages\GetPageRequest;

$response = BigcommerceHttp::management()->send(new GetPageRequest(
    pageId: 25,
));

$result = $response->json('data');
```

**Update a Page**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Pages\UpdatePageRequest;

$response = BigcommerceHttp::management()->send(new UpdatePageRequest(
    pageId: 25,
    payload: ['body' => '<p>Updated</p>'],
));
```

**Delete a Page**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Pages\DeletePageRequest;

$response = BigcommerceHttp::management()->send(new DeletePageRequest(
    pageId: 25,
));
```

#### Scripts

**Get all Scripts**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Scripts\GetScriptsRequest;

$response = BigcommerceHttp::management()->send(new GetScriptsRequest(
    queryParams: ['channel_id:in' => '1'],
));

$result = $response->json('data');
```

**Create a Script**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Scripts\CreateScriptRequest;

$response = BigcommerceHttp::management()->send(new CreateScriptRequest(
    payload: ['name' => 'Analytics', 'kind' => 'src', 'src' => 'https://example.com/analytics.js', 'load_method' => 'default', 'location' => 'footer', 'visibility' => 'all_pages', 'consent_category' => 'analytics'],
));
```

**Get a single Script**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Scripts\GetScriptRequest;

$response = BigcommerceHttp::management()->send(new GetScriptRequest(
    uuid: '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b',
));

$result = $response->json('data');
```

**Update a Script**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Scripts\UpdateScriptRequest;

$response = BigcommerceHttp::management()->send(new UpdateScriptRequest(
    uuid: '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b',
    payload: ['enabled' => false],
));
```

**Delete a Script**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Scripts\DeleteScriptRequest;

$response = BigcommerceHttp::management()->send(new DeleteScriptRequest(
    uuid: '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b',
));
```

#### Widgets

**Get all Widget Templates**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\GetWidgetTemplatesRequest;

$response = BigcommerceHttp::management()->send(new GetWidgetTemplatesRequest(
    queryParams: ['limit' => 50],
));

$result = $response->json('data');
```

**Create a Widget Template**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\CreateWidgetTemplateRequest;

$response = BigcommerceHttp::management()->send(new CreateWidgetTemplateRequest(
    payload: ['name' => 'Banner', 'template' => '<h1>{{title}}</h1>'],
));
```

**Get a single Widget Template**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\GetWidgetTemplateRequest;

$response = BigcommerceHttp::management()->send(new GetWidgetTemplateRequest(
    uuid: '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b',
));

$result = $response->json('data');
```

**Update a Widget Template**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\UpdateWidgetTemplateRequest;

$response = BigcommerceHttp::management()->send(new UpdateWidgetTemplateRequest(
    uuid: '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b',
    payload: ['template' => '<h2>{{title}}</h2>'],
));
```

**Delete a Widget Template**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\DeleteWidgetTemplateRequest;

$response = BigcommerceHttp::management()->send(new DeleteWidgetTemplateRequest(
    uuid: '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b',
));
```

**Render a preview of a Widget Template**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\PreviewWidgetTemplateRequest;

$response = BigcommerceHttp::management()->send(new PreviewWidgetTemplateRequest(
    uuid: '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b',
    payload: ['widget_configuration' => ['title' => 'Summer sale']],
));
```

**Get all Widgets**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\GetWidgetsRequest;

$response = BigcommerceHttp::management()->send(new GetWidgetsRequest(
    queryParams: ['limit' => 50],
));

$result = $response->json('data');
```

**Create a Widget**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\CreateWidgetRequest;

$response = BigcommerceHttp::management()->send(new CreateWidgetRequest(
    payload: ['name' => 'Summer banner', 'widget_template_uuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', 'widget_configuration' => ['title' => 'Summer sale']],
));
```

**Get a single Widget**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\GetWidgetRequest;

$response = BigcommerceHttp::management()->send(new GetWidgetRequest(
    uuid: '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b',
));

$result = $response->json('data');
```

**Update a Widget**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\UpdateWidgetRequest;

$response = BigcommerceHttp::management()->send(new UpdateWidgetRequest(
    uuid: '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b',
    payload: ['widget_configuration' => ['title' => 'Winter sale']],
));
```

**Delete a Widget**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\DeleteWidgetRequest;

$response = BigcommerceHttp::management()->send(new DeleteWidgetRequest(
    uuid: '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b',
));
```

**Get all Placements**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\GetPlacementsRequest;

$response = BigcommerceHttp::management()->send(new GetPlacementsRequest(
    queryParams: ['limit' => 50],
));

$result = $response->json('data');
```

**Create a Placement**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\CreatePlacementRequest;

$response = BigcommerceHttp::management()->send(new CreatePlacementRequest(
    payload: ['widget_uuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', 'template_file' => 'pages/home', 'region' => 'home_below_menu', 'status' => 'active'],
));
```

**Get a single Placement**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\GetPlacementRequest;

$response = BigcommerceHttp::management()->send(new GetPlacementRequest(
    uuid: '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b',
));

$result = $response->json('data');
```

**Update a Placement**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\UpdatePlacementRequest;

$response = BigcommerceHttp::management()->send(new UpdatePlacementRequest(
    uuid: '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b',
    payload: ['status' => 'inactive'],
));
```

**Delete a Placement**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\DeletePlacementRequest;

$response = BigcommerceHttp::management()->send(new DeletePlacementRequest(
    uuid: '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b',
));
```

**Get the content regions of a theme template file**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\GetContentRegionsRequest;

$response = BigcommerceHttp::management()->send(new GetContentRegionsRequest(
    queryParams: ['templateFile' => 'pages/home'],
));

$result = $response->json('data');
```

#### Themes

**Get all Themes**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Themes\GetThemesRequest;

$response = BigcommerceHttp::management()->send(new GetThemesRequest(
    queryParams: ['limit' => 50],
));

$result = $response->json('data');
```

**Get a single Theme**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Themes\GetThemeRequest;

$response = BigcommerceHttp::management()->send(new GetThemeRequest(
    uuid: '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b',
));

$result = $response->json('data');
```

**Delete a Theme**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Themes\DeleteThemeRequest;

$response = BigcommerceHttp::management()->send(new DeleteThemeRequest(
    uuid: '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b',
));
```

**Start a Theme download job**

Poll the returned job with GetThemeJobRequest for the download URL.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Themes\DownloadThemeRequest;

$response = BigcommerceHttp::management()->send(new DownloadThemeRequest(
    uuid: '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b',
    payload: ['which' => 'last_activated'],
));
```

**Activate a Theme variation**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Themes\ActivateThemeRequest;

$response = BigcommerceHttp::management()->send(new ActivateThemeRequest(
    payload: ['variation_id' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', 'which' => 'original'],
));
```

**Get a Theme job's status and result**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Themes\GetThemeJobRequest;

$response = BigcommerceHttp::management()->send(new GetThemeJobRequest(
    jobId: 'job-123',
));

$result = $response->json('data');
```

**Get a Theme's configurations**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Themes\GetThemeConfigurationsRequest;

$response = BigcommerceHttp::management()->send(new GetThemeConfigurationsRequest(
    uuid: '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b',
    queryParams: ['channel_id:in' => '1'],
));

$result = $response->json('data');
```

**Validate a Theme configuration**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Themes\ValidateThemeConfigurationRequest;

$response = BigcommerceHttp::management()->send(new ValidateThemeConfigurationRequest(
    uuid: '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b',
    payload: ['variation_id' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', 'settings' => ['color-primary' => '#000000']],
));
```

**Get the custom templates of a Theme version**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Themes\GetThemeCustomTemplatesRequest;

$response = BigcommerceHttp::management()->send(new GetThemeCustomTemplatesRequest(
    versionUuid: '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b',
));

$result = $response->json('data');
```

### Webhooks

Webhooks notify your app of store events (for example `store/order/created` or `store/product/updated`) by POSTing to a destination URL.

#### Webhooks

**Get all Webhooks**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Webhooks\GetWebhooksRequest;

$response = BigcommerceHttp::management()->send(new GetWebhooksRequest(
    queryParams: ['is_active' => true, 'scope' => 'store/order/*'],
));

$result = $response->json('data');
```

**Create a Webhook**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Webhooks\CreateWebhookRequest;

$response = BigcommerceHttp::management()->send(new CreateWebhookRequest(
    payload: ['scope' => 'store/order/created', 'destination' => 'https://example.com/webhooks/bigcommerce', 'is_active' => true, 'headers' => ['X-Secret' => 'shh']],
));
```

**Get a single Webhook**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Webhooks\GetWebhookRequest;

$response = BigcommerceHttp::management()->send(new GetWebhookRequest(
    webhookId: 22,
));

$result = $response->json('data');
```

**Update a Webhook**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Webhooks\UpdateWebhookRequest;

$response = BigcommerceHttp::management()->send(new UpdateWebhookRequest(
    webhookId: 22,
    payload: ['is_active' => false],
));
```

**Delete a Webhook**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Webhooks\DeleteWebhookRequest;

$response = BigcommerceHttp::management()->send(new DeleteWebhookRequest(
    webhookId: 22,
));
```

#### Webhook Admin

**Get webhook admin information**

Returns blocked domains and the email addresses notified when a webhook is deactivated.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Webhooks\GetWebhooksAdminRequest;

$response = BigcommerceHttp::management()->send(new GetWebhooksAdminRequest(
    queryParams: ['is_active' => false],
));

$result = $response->json('data');
```

**Update webhook admin notification settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Webhooks\UpdateWebhooksAdminRequest;

$response = BigcommerceHttp::management()->send(new UpdateWebhooksAdminRequest(
    payload: ['emails' => ['dev@example.com']],
));
```

### Store Setup

Store-wide configuration: store information and metafields, currencies, shipping zones and methods, tax zones, rates and settings, and the v3 settings endpoints. Store information, currencies and shipping zones are v2-only and sent through `BigcommerceHttp::managementV2()`. Most v3 settings accept an optional `channel_id` query parameter for channel-level overrides.

#### Store Information

**Get store information**

Returns the store's name, domain, currency, timezone, plan and feature flags.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Store\GetStoreInformationRequest;

$response = BigcommerceHttp::managementV2()->send(new GetStoreInformationRequest());

$result = $response->json();
```

**Get the store's current system time**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Store\GetStoreTimeRequest;

$response = BigcommerceHttp::managementV2()->send(new GetStoreTimeRequest());

$result = $response->json();
```

**Get Store Metafields**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Store\GetStoreMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new GetStoreMetafieldsRequest(
    queryParams: ['namespace' => 'Warehouse'],
));

$result = $response->json('data');
```

**Create multiple Store Metafields**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Store\CreateStoreMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new CreateStoreMetafieldsRequest(
    data: [['namespace' => 'Warehouse', 'key' => 'Location', 'value' => 'A1', 'permission_set' => 'write']],
));
```

**Update multiple Store Metafields**

Each item must include its `id`.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Store\UpdateStoreMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new UpdateStoreMetafieldsRequest(
    data: [['id' => 42, 'value' => 'B2']],
));
```

**Delete multiple Store Metafields**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Store\DeleteStoreMetafieldsRequest;

$response = BigcommerceHttp::management()->send(new DeleteStoreMetafieldsRequest(
    ids: [42, 43],
));
```

**Get a Store Metafield**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Store\GetStoreMetafieldRequest;

$response = BigcommerceHttp::management()->send(new GetStoreMetafieldRequest(
    metafieldId: 42,
));

$result = $response->json('data');
```

**Update a Store Metafield**

Only the fields you pass are sent.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Store\UpdateStoreMetafieldRequest;

$response = BigcommerceHttp::management()->send(new UpdateStoreMetafieldRequest(
    metafieldId: 42,
    value: 'B2',
));
```

**Delete a Store Metafield**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Store\DeleteStoreMetafieldRequest;

$response = BigcommerceHttp::management()->send(new DeleteStoreMetafieldRequest(
    metafieldId: 42,
));
```

#### Currencies (v2)

**Get all Currencies**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Currencies\GetCurrenciesRequest;

$response = BigcommerceHttp::managementV2()->send(new GetCurrenciesRequest(
    queryParams: ['limit' => 50],
));

$result = $response->json();
```

**Create a Currency**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Currencies\CreateCurrencyRequest;

$response = BigcommerceHttp::managementV2()->send(new CreateCurrencyRequest(
    payload: ['currency_code' => 'NZD', 'country_iso2' => 'NZ', 'currency_exchange_rate' => '1.0900', 'token' => '$', 'enabled' => true],
));
```

**Get a single Currency**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Currencies\GetCurrencyRequest;

$response = BigcommerceHttp::managementV2()->send(new GetCurrencyRequest(
    currencyId: 2,
));

$result = $response->json();
```

**Update a Currency**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Currencies\UpdateCurrencyRequest;

$response = BigcommerceHttp::managementV2()->send(new UpdateCurrencyRequest(
    currencyId: 2,
    payload: ['currency_exchange_rate' => '1.1000'],
));
```

**Delete a Currency**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Currencies\DeleteCurrencyRequest;

$response = BigcommerceHttp::managementV2()->send(new DeleteCurrencyRequest(
    currencyId: 2,
));
```

#### Shipping Zones and Methods (v2)

**Get all Shipping Zones**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Shipping\GetShippingZonesRequest;

$response = BigcommerceHttp::managementV2()->send(new GetShippingZonesRequest());

$result = $response->json();
```

**Create a Shipping Zone**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Shipping\CreateShippingZoneRequest;

$response = BigcommerceHttp::managementV2()->send(new CreateShippingZoneRequest(
    payload: ['name' => 'Australia', 'type' => 'country', 'locations' => [['country_iso2' => 'AU']]],
));
```

**Get a single Shipping Zone**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Shipping\GetShippingZoneRequest;

$response = BigcommerceHttp::managementV2()->send(new GetShippingZoneRequest(
    zoneId: 3,
));

$result = $response->json();
```

**Update a Shipping Zone**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Shipping\UpdateShippingZoneRequest;

$response = BigcommerceHttp::managementV2()->send(new UpdateShippingZoneRequest(
    zoneId: 3,
    payload: ['name' => 'Australia (mainland)'],
));
```

**Delete a Shipping Zone**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Shipping\DeleteShippingZoneRequest;

$response = BigcommerceHttp::managementV2()->send(new DeleteShippingZoneRequest(
    zoneId: 3,
));
```

**Get the Shipping Methods in a zone**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Shipping\GetShippingMethodsRequest;

$response = BigcommerceHttp::managementV2()->send(new GetShippingMethodsRequest(
    zoneId: 3,
));

$result = $response->json();
```

**Create a Shipping Method in a zone**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Shipping\CreateShippingMethodRequest;

$response = BigcommerceHttp::managementV2()->send(new CreateShippingMethodRequest(
    zoneId: 3,
    payload: ['name' => 'Flat rate', 'type' => 'perorder', 'settings' => ['rate' => 9.95], 'enabled' => true],
));
```

**Get a single Shipping Method**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Shipping\GetShippingMethodRequest;

$response = BigcommerceHttp::managementV2()->send(new GetShippingMethodRequest(
    zoneId: 3,
    methodId: 6,
));

$result = $response->json();
```

**Update a Shipping Method**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Shipping\UpdateShippingMethodRequest;

$response = BigcommerceHttp::managementV2()->send(new UpdateShippingMethodRequest(
    zoneId: 3,
    methodId: 6,
    payload: ['settings' => ['rate' => 12.95]],
));
```

**Delete a Shipping Method**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Shipping\DeleteShippingMethodRequest;

$response = BigcommerceHttp::managementV2()->send(new DeleteShippingMethodRequest(
    zoneId: 3,
    methodId: 6,
));
```

**Connect a shipping carrier**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Shipping\CreateShippingCarrierConnectionRequest;

$response = BigcommerceHttp::managementV2()->send(new CreateShippingCarrierConnectionRequest(
    payload: ['carrier_id' => 'auspost', 'connection' => ['auth_key' => 'xxxx', 'test_mode' => false]],
));
```

**Update a shipping carrier connection**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Shipping\UpdateShippingCarrierConnectionRequest;

$response = BigcommerceHttp::managementV2()->send(new UpdateShippingCarrierConnectionRequest(
    payload: ['carrier_id' => 'auspost', 'connection' => ['test_mode' => true]],
));
```

**Disconnect a shipping carrier**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Shipping\DeleteShippingCarrierConnectionRequest;

$response = BigcommerceHttp::managementV2()->send(new DeleteShippingCarrierConnectionRequest(
    payload: ['carrier_id' => 'auspost'],
));
```

#### Shipping Settings (v3)

**Get global shipping settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Shipping\GetShippingSettingsRequest;

$response = BigcommerceHttp::management()->send(new GetShippingSettingsRequest());

$result = $response->json('data');
```

**Update global shipping settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Shipping\UpdateShippingSettingsRequest;

$response = BigcommerceHttp::management()->send(new UpdateShippingSettingsRequest(
    payload: ['checkout' => ['shipping_quotes' => ['enabled' => true]]],
));
```

**Get a channel's shipping settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Shipping\GetChannelShippingSettingsRequest;

$response = BigcommerceHttp::management()->send(new GetChannelShippingSettingsRequest(
    channelId: 1,
));

$result = $response->json('data');
```

**Update a channel's shipping settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Shipping\UpdateChannelShippingSettingsRequest;

$response = BigcommerceHttp::management()->send(new UpdateChannelShippingSettingsRequest(
    channelId: 1,
    payload: ['checkout' => ['shipping_quotes' => ['enabled' => false]]],
));
```

**Get customs information for products**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Shipping\GetProductsCustomsInformationRequest;

$response = BigcommerceHttp::management()->send(new GetProductsCustomsInformationRequest(
    queryParams: ['product_id:in' => '123,124'],
));

$result = $response->json('data');
```

**Create or update customs information for products**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Shipping\UpsertProductsCustomsInformationRequest;

$response = BigcommerceHttp::management()->send(new UpsertProductsCustomsInformationRequest(
    data: [['product_id' => 123, 'country_of_origin' => 'AU', 'commodity_description' => 'Notebook', 'international_shipping' => true, 'hs_codes' => ['ALL' => '4820.10']]],
));
```

**Delete customs information for products**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Shipping\DeleteProductsCustomsInformationRequest;

$response = BigcommerceHttp::management()->send(new DeleteProductsCustomsInformationRequest(
    queryParams: ['product_id:in' => '123,124'],
));
```

#### Tax

**Get all Tax Zones**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Tax\GetTaxZonesRequest;

$response = BigcommerceHttp::management()->send(new GetTaxZonesRequest(
    queryParams: ['limit' => 50],
));

$result = $response->json('data');
```

**Create Tax Zones**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Tax\CreateTaxZonesRequest;

$response = BigcommerceHttp::management()->send(new CreateTaxZonesRequest(
    data: [['name' => 'Australia', 'enabled' => true, 'locations' => [['country_code' => 'AU']]]],
));
```

**Update Tax Zones**

Each item must include its `id`.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Tax\UpdateTaxZonesRequest;

$response = BigcommerceHttp::management()->send(new UpdateTaxZonesRequest(
    data: [['id' => 3, 'enabled' => false]],
));
```

**Delete Tax Zones**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Tax\DeleteTaxZonesRequest;

$response = BigcommerceHttp::management()->send(new DeleteTaxZonesRequest(
    queryParams: ['id:in' => '3,4'],
));
```

**Get all Tax Rates**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Tax\GetTaxRatesRequest;

$response = BigcommerceHttp::management()->send(new GetTaxRatesRequest(
    queryParams: ['tax_zone_id:in' => '3'],
));

$result = $response->json('data');
```

**Create Tax Rates**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Tax\CreateTaxRatesRequest;

$response = BigcommerceHttp::management()->send(new CreateTaxRatesRequest(
    data: [['tax_zone_id' => 3, 'name' => 'GST', 'enabled' => true, 'class_rates' => [['rate' => 10, 'tax_class_id' => 0]]]],
));
```

**Update Tax Rates**

Each item must include its `id`.

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Tax\UpdateTaxRatesRequest;

$response = BigcommerceHttp::management()->send(new UpdateTaxRatesRequest(
    data: [['id' => 1, 'name' => 'GST (10%)']],
));
```

**Delete Tax Rates**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Tax\DeleteTaxRatesRequest;

$response = BigcommerceHttp::management()->send(new DeleteTaxRatesRequest(
    queryParams: ['id:in' => '1,2'],
));
```

**Get tax settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Tax\GetTaxSettingsRequest;

$response = BigcommerceHttp::management()->send(new GetTaxSettingsRequest());

$result = $response->json('data');
```

**Update tax settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Tax\UpdateTaxSettingsRequest;

$response = BigcommerceHttp::management()->send(new UpdateTaxSettingsRequest(
    payload: ['tax_entered_with_prices' => true],
));
```

#### Settings

**Get all web analytics providers**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetAnalyticsProvidersRequest;

$response = BigcommerceHttp::management()->send(new GetAnalyticsProvidersRequest(
    queryParams: ['channel_id' => 1],
));

$result = $response->json('data');
```

**Get a web analytics provider**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetAnalyticsProviderRequest;

$response = BigcommerceHttp::management()->send(new GetAnalyticsProviderRequest(
    settingId: 1,
    queryParams: ['channel_id' => 1],
));

$result = $response->json('data');
```

**Update a web analytics provider**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateAnalyticsProviderRequest;

$response = BigcommerceHttp::management()->send(new UpdateAnalyticsProviderRequest(
    settingId: 1,
    payload: ['enabled' => true, 'data_tag_enabled' => true],
    queryParams: ['channel_id' => 1],
));
```

**Get catalog settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetCatalogSettingsRequest;

$response = BigcommerceHttp::management()->send(new GetCatalogSettingsRequest(
    queryParams: ['channel_id' => 1],
));

$result = $response->json('data');
```

**Update catalog settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateCatalogSettingsRequest;

$response = BigcommerceHttp::management()->send(new UpdateCatalogSettingsRequest(
    payload: ['product_breadcrumbs' => 'show-one'],
    queryParams: ['channel_id' => 1],
));
```

**Get transactional email settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetEmailStatusesSettingsRequest;

$response = BigcommerceHttp::management()->send(new GetEmailStatusesSettingsRequest(
    queryParams: ['channel_id' => 1],
));

$result = $response->json('data');
```

**Update transactional email settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateEmailStatusesSettingsRequest;

$response = BigcommerceHttp::management()->send(new UpdateEmailStatusesSettingsRequest(
    payload: ['account_details_changed' => true],
    queryParams: ['channel_id' => 1],
));
```

**Get inventory settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetInventorySettingsRequest;

$response = BigcommerceHttp::management()->send(new GetInventorySettingsRequest(
    queryParams: ['channel_id' => 1],
));

$result = $response->json('data');
```

**Update inventory settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateInventorySettingsRequest;

$response = BigcommerceHttp::management()->send(new UpdateInventorySettingsRequest(
    payload: ['product_out_of_stock_behavior' => 'label_option'],
    queryParams: ['channel_id' => 1],
));
```

**Get inventory notification settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetInventoryNotificationsSettingsRequest;

$response = BigcommerceHttp::management()->send(new GetInventoryNotificationsSettingsRequest(
    queryParams: ['channel_id' => 1],
));

$result = $response->json('data');
```

**Update inventory notification settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateInventoryNotificationsSettingsRequest;

$response = BigcommerceHttp::management()->send(new UpdateInventoryNotificationsSettingsRequest(
    payload: ['low_stock_notification_address' => ['ops@example.com']],
    queryParams: ['channel_id' => 1],
));
```

**Get logo settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetLogoSettingsRequest;

$response = BigcommerceHttp::management()->send(new GetLogoSettingsRequest(
    queryParams: ['channel_id' => 1],
));

$result = $response->json('data');
```

**Update logo settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateLogoSettingsRequest;

$response = BigcommerceHttp::management()->send(new UpdateLogoSettingsRequest(
    payload: ['logo_type' => 'text', 'logo_text' => 'My Store'],
    queryParams: ['channel_id' => 1],
));
```

**Get enabled storefront search filter settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetSearchFiltersSettingsRequest;

$response = BigcommerceHttp::management()->send(new GetSearchFiltersSettingsRequest(
    queryParams: ['channel_id' => 1],
));

$result = $response->json('data');
```

**Update enabled storefront search filter settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateSearchFiltersSettingsRequest;

$response = BigcommerceHttp::management()->send(new UpdateSearchFiltersSettingsRequest(
    payload: [['id' => 'price', 'display_name' => 'Price', 'type' => 'price']],
    queryParams: ['channel_id' => 1],
));
```

**Get available storefront search filters**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetAvailableSearchFiltersRequest;

$response = BigcommerceHttp::management()->send(new GetAvailableSearchFiltersRequest(
    queryParams: ['channel_id' => 1],
));

$result = $response->json('data');
```

**Get contextual storefront search filter settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetSearchFilterContextsSettingsRequest;

$response = BigcommerceHttp::management()->send(new GetSearchFilterContextsSettingsRequest(
    queryParams: ['channel_id' => 1],
));

$result = $response->json('data');
```

**Update contextual storefront search filter settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateSearchFilterContextsSettingsRequest;

$response = BigcommerceHttp::management()->send(new UpdateSearchFilterContextsSettingsRequest(
    payload: [['channel_id' => 1, 'category_id' => 18, 'data' => [['id' => 'price', 'type' => 'price']]]],
    queryParams: ['channel_id' => 1],
));
```

**Get store locale settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetStoreLocaleSettingsRequest;

$response = BigcommerceHttp::management()->send(new GetStoreLocaleSettingsRequest(
    queryParams: ['channel_id' => 1],
));

$result = $response->json('data');
```

**Update store locale settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateStoreLocaleSettingsRequest;

$response = BigcommerceHttp::management()->send(new UpdateStoreLocaleSettingsRequest(
    payload: ['default_shopper_language' => 'en-AU'],
    queryParams: ['channel_id' => 1],
));
```

**Get store profile settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetStoreProfileSettingsRequest;

$response = BigcommerceHttp::management()->send(new GetStoreProfileSettingsRequest(
    queryParams: ['channel_id' => 1],
));

$result = $response->json('data');
```

**Update store profile settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateStoreProfileSettingsRequest;

$response = BigcommerceHttp::management()->send(new UpdateStoreProfileSettingsRequest(
    payload: ['store_name' => 'My Store', 'store_email' => 'hello@example.com'],
    queryParams: ['channel_id' => 1],
));
```

**Get units of measurement settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetUnitsOfMeasurementSettingsRequest;

$response = BigcommerceHttp::management()->send(new GetUnitsOfMeasurementSettingsRequest(
    queryParams: ['channel_id' => 1],
));

$result = $response->json('data');
```

**Update units of measurement settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateUnitsOfMeasurementSettingsRequest;

$response = BigcommerceHttp::management()->send(new UpdateUnitsOfMeasurementSettingsRequest(
    payload: ['weight_measurement' => 'Kilograms', 'length_measurement' => 'Centimeters'],
    queryParams: ['channel_id' => 1],
));
```

**Get storefront category settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetStorefrontCategorySettingsRequest;

$response = BigcommerceHttp::management()->send(new GetStorefrontCategorySettingsRequest(
    queryParams: ['channel_id' => 1],
));

$result = $response->json('data');
```

**Update storefront category settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateStorefrontCategorySettingsRequest;

$response = BigcommerceHttp::management()->send(new UpdateStorefrontCategorySettingsRequest(
    payload: ['default_product_sort' => 'featured'],
    queryParams: ['channel_id' => 1],
));
```

**Get storefront product settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetStorefrontProductSettingsRequest;

$response = BigcommerceHttp::management()->send(new GetStorefrontProductSettingsRequest(
    queryParams: ['channel_id' => 1],
));

$result = $response->json('data');
```

**Update storefront product settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateStorefrontProductSettingsRequest;

$response = BigcommerceHttp::management()->send(new UpdateStorefrontProductSettingsRequest(
    payload: ['show_product_price' => true],
    queryParams: ['channel_id' => 1],
));
```

**Get storefront robots.txt settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetStorefrontRobotsTxtSettingsRequest;

$response = BigcommerceHttp::management()->send(new GetStorefrontRobotsTxtSettingsRequest(
    queryParams: ['channel_id' => 1],
));

$result = $response->json('data');
```

**Update storefront robots.txt settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateStorefrontRobotsTxtSettingsRequest;

$response = BigcommerceHttp::management()->send(new UpdateStorefrontRobotsTxtSettingsRequest(
    payload: ['robots_txt_ssl' => 'User-agent: *'],
    queryParams: ['channel_id' => 1],
));
```

**Get storefront search settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetStorefrontSearchSettingsRequest;

$response = BigcommerceHttp::management()->send(new GetStorefrontSearchSettingsRequest(
    queryParams: ['channel_id' => 1],
));

$result = $response->json('data');
```

**Update storefront search settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateStorefrontSearchSettingsRequest;

$response = BigcommerceHttp::management()->send(new UpdateStorefrontSearchSettingsRequest(
    payload: ['content_product_sort' => 'relevance'],
    queryParams: ['channel_id' => 1],
));
```

**Get storefront security settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetStorefrontSecuritySettingsRequest;

$response = BigcommerceHttp::management()->send(new GetStorefrontSecuritySettingsRequest(
    queryParams: ['channel_id' => 1],
));

$result = $response->json('data');
```

**Update storefront security settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateStorefrontSecuritySettingsRequest;

$response = BigcommerceHttp::management()->send(new UpdateStorefrontSecuritySettingsRequest(
    payload: ['hsts' => ['enabled' => true, 'max_age' => 31536000]],
    queryParams: ['channel_id' => 1],
));
```

**Get storefront SEO settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetStorefrontSeoSettingsRequest;

$response = BigcommerceHttp::management()->send(new GetStorefrontSeoSettingsRequest(
    queryParams: ['channel_id' => 1],
));

$result = $response->json('data');
```

**Update storefront SEO settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateStorefrontSeoSettingsRequest;

$response = BigcommerceHttp::management()->send(new UpdateStorefrontSeoSettingsRequest(
    payload: ['page_title' => 'My Store', 'meta_description' => 'Quality goods'],
    queryParams: ['channel_id' => 1],
));
```

**Get storefront status settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetStorefrontStatusSettingsRequest;

$response = BigcommerceHttp::management()->send(new GetStorefrontStatusSettingsRequest(
    queryParams: ['channel_id' => 1],
));

$result = $response->json('data');
```

**Update storefront status settings**

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateStorefrontStatusSettingsRequest;

$response = BigcommerceHttp::management()->send(new UpdateStorefrontStatusSettingsRequest(
    payload: ['down_for_maintenance_message' => 'Back soon', 'prelaunch_password' => 'secret'],
    queryParams: ['channel_id' => 1],
));
```

## Testing

```bash
composer test
```

### Mocking BigCommerce responses in your own tests

Because every endpoint is a Saloon `Request` class, you never need to hit the real BigCommerce API (or a HTTP-level fake like Guzzle's mock handler) to test code that uses this package. Saloon ships a `MockClient` that intercepts requests per-connector or globally and returns canned `MockResponse`s instead.

**Mocking a connector you construct directly**

Attach the mock client to the connector instance with `withMockClient()`:

```php
use RobMellett\BigcommerceHttp\Connectors\ManagementApiConnector;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductRequest;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

$mockClient = new MockClient([
    GetProductRequest::class => MockResponse::make(['data' => ['id' => 123, 'name' => 'Smith Journal 13']], 200),
]);

$connector = new ManagementApiConnector(storeHash: 'abc123', accessToken: 'token');
$connector->withMockClient($mockClient);

$response = $connector->send(new GetProductRequest(productId: 123));

$product = $response->json('data'); // ['id' => 123, 'name' => 'Smith Journal 13']

$mockClient->assertSent(GetProductRequest::class);
```

**Mocking the `BigcommerceHttp` facade / config-driven connectors**

The facade's `management()`, `managementV2()`, `storefront()` and `payments()` methods build a fresh connector on every call, so there's nothing to call `withMockClient()` on ahead of time. Instead, register a *global* mock client — Saloon checks for one automatically on every connector and request. `MockClient::global()` only registers a client once per process (later calls are ignored), so reset it in `tearDown()` or it'll leak mocked responses into your next test:

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductsRequest;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

class ListsProductsTest extends TestCase
{
    protected function tearDown(): void
    {
        MockClient::destroyGlobal();

        parent::tearDown();
    }

    public function test_it_lists_products_from_bigcommerce(): void
    {
        $mockClient = MockClient::global([
            GetProductsRequest::class => MockResponse::make([
                'data' => [
                    ['id' => 123, 'name' => 'Smith Journal 13'],
                ],
            ], 200),
        ]);

        $response = BigcommerceHttp::management()->send(new GetProductsRequest());

        $this->assertSame('Smith Journal 13', $response->json('data.0.name'));
        $mockClient->assertSent(GetProductsRequest::class);
    }
}
```

**Matching by URL and asserting request contents**

You can also key mock responses off a URL pattern (with wildcards) instead of a request class, and inspect the actual request that was sent — handy for asserting the payload your code built is correct. `assertSent()` accepts a closure typed against the request class, which receives the sent request instance:

```php
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductRequest;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

$mockClient = MockClient::global([
    'api.bigcommerce.com/stores/*/v3/catalog/products/*' => MockResponse::make(['data' => ['id' => 123]], 200),
]);

// ...call code that sends a GetProductRequest...

$mockClient->assertSent(function (GetProductRequest $request) {
    return $request->resolveEndpoint() === '/catalog/products/123';
});
```

**Simulating errors**

Return a non-2xx `MockResponse` to exercise your error handling — every connector throws on failure responses (see [Error handling](#error-handling)), so a mocked 404/422/500 will raise the same `Saloon\Exceptions\Request\...` exceptions your code catches in production:

```php
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductRequest;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Exceptions\Request\Statuses\NotFoundException;

$mockClient = MockClient::global([
    GetProductRequest::class => MockResponse::make(['title' => 'Not Found'], 404),
]);

$this->expectException(NotFoundException::class);

BigcommerceHttp::management()->send(new GetProductRequest(productId: 999));
```

See Saloon's [testing documentation](https://docs.saloon.dev/testing/mocking-responses) for the full `MockClient`/`MockResponse` API, including sequenced responses, fixtures recorded from real requests, and more assertion helpers (`assertSentCount()`, `assertNotSent()`, `assertNothingSent()`, etc.).

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review [our security policy](../../security/policy) on how to report security vulnerabilities.

## Credits

- [Rob Mellett](https://github.com/robmellett)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.

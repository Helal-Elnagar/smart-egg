# GateWays Module

Modular payment gateway integration using the Strategy pattern. The default driver is Paymob.

## Configuration

Add the following environment variables:

```
PAYMENT_GATEWAY=paymob
PAYMOB_BASE_URL=https://accept.paymob.com/api
PAYMOB_API_KEY=your_api_key
PAYMOB_INTEGRATION_ID=123456
PAYMOB_IFRAME_ID=7890
PAYMOB_HMAC_SECRET=your_hmac_secret
PAYMENT_SUCCESS_REDIRECT=/gateways/paymob/success
PAYMENT_ERROR_REDIRECT=/gateways/paymob/error
```

## Usage

- Initiate a payment by POSTing to `gateways/paymob/pay` with `amount_cents` and optional `currency` and `billing_data`.
- Handle webhook notifications at `api/v1/paymob/webhook`. HMAC signatures are validated.
- Success and error redirects render Blade views at `gateways::success` and `gateways::error`.

## Adding a New Gateway

1. Create a class extending `Modules\\GateWays\\Gateways\\PaymentGateway`.
2. Implement required methods.
3. Add driver configuration under `config/gateways.php`.
4. Register routes and controller actions as needed.


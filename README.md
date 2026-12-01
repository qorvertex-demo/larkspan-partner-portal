> **Part of the [QorVertex live demo](https://qorvertex.com).** A small sample application that shows one part of Larkspan Outfitters, a fictional retailer whose repositories span two generations of technology, coupled through shared databases, message queues and API contracts. It is intentionally minimal and not production code.

# partner-portal

> **Larkspan Outfitters is a fictional company.** This repository is sample code
> written for the QorVertex demo; the business, its people and its data are invented.

Order entry for wholesale partners, a **Laravel** application that came with a
2020 acquisition (now on Laravel 12). It was integrated the quick way: it reads
the storefront's own tables directly with **Eloquent** — tables it does not own —
and places orders through `order-service`'s REST API with **Guzzle**.

| | |
|---|---|
| database | PostgreSQL `commerce` (owned by `commerce-db`), read-only: `commerce.products`, `commerce.orders`, `commerce.order_lines` |
| database | its own MySQL: `partners` |
| calls | `order-service` `POST /api/orders`, `POST /api/orders/{orderNumber}/cancel` |
| exposes | `/catalog`, `/orders` (signed-in partners) |

A change to `commerce.orders` or `commerce.products` reaches this portal even
though nothing in `commerce-db` mentions it — the coupling exists only in the
model classes here.

## Test

```sh
composer install
vendor/bin/phpunit      # the basket-to-order rules
```

The portal needs both databases and `order-service` to run, and was not run for
the demo.

## License

MIT

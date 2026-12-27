# What this package owns

The connection to GPTZero, the outside service that gives us AI-text checks.

- `api.gptzero.me`: the service's own address; only this package sends requests to it.

## How to call it

- Call `hexa_package_gptzero\Services\GptZeroService`: AI-text checks from GPTZero.

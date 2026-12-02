# Omnipay: CBA Connected Payments

Work-in-progress

See [CBA Connected Payments integration guide](https://docs.connectedpayments.cba.com.au/docs/integrations/overview).

> NOTE: Notification handling is currently implemented as a request as CBA has not yet provided a way to sign notifications so we can verify their authenticity. You will have to provide the merchant reference via the `transactionId` parameter.

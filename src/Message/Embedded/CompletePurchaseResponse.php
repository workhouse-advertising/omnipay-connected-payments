<?php

namespace Omnipay\ConnectedPayments\Message\Embedded;

use Omnipay\ConnectedPayments\Message\AbstractResponse;
use Omnipay\ConnectedPayments\Traits\TransactionQueryResponse;

class CompletePurchaseResponse extends AbstractResponse
{
    use TransactionQueryResponse;

    /**
     * @inheritDoc
     */
    public function isSuccessful()
    {
        // NOTE: CBA have requested that both the response code _and_ the
        //       transaction status is checked to be successful.
        return $this->isSuccessResponseCode($this->getResponseCode())
            && $this->isSuccessTransactionStatusCode($this->getTransactionStatusCode());
    }

    /**
     * @inheritDoc
     */
    public function getMessage()
    {
        $responseCode = $this->getResponseCode();
        return $responseCode ? $this->getMessageForResponseCode($responseCode) : null;
    }
}

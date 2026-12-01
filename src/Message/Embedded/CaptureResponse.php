<?php

namespace Omnipay\ConnectedPayments\Message\Embedded;

use Omnipay\ConnectedPayments\Message\AbstractResponse;
use Omnipay\ConnectedPayments\Traits\HasTransactionAmounts;

class CaptureResponse extends AbstractResponse
{
    use HasTransactionAmounts;

    /**
     * @inheritDoc
     */
    public function isSuccessful()
    {
        // NOTE: Capture responses do not appear to contain any statuses so
        //       we cannot additionally validate on those.
        return $this->isSuccessResponseCode($this->getResponseCode());
    }

    /**
     * @inheritDoc
     */
    public function getResponseCode()
    {
        return $this->getTransaction()['responseCode'] ?? null;
    }

    /**
     * @inheritDoc
     */
    public function getTransactionReference()
    {
        return $this->getTransaction()['txnReference'] ?? null;
    }

    /**
     * Get the transaction data.
     *
     * @return array
     */
    public function getTransaction(): array
    {
        return (array) ($this->getData() ?? []);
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

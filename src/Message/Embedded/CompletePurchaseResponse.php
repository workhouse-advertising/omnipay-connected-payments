<?php

namespace Omnipay\ConnectedPayments\Message\Embedded;

use Omnipay\ConnectedPayments\Message\AbstractRequest;
use Omnipay\ConnectedPayments\Message\AbstractResponse;
use Omnipay\ConnectedPayments\Traits\HasTransactionAmounts;

class CompletePurchaseResponse extends AbstractResponse
{
    use HasTransactionAmounts;

    /**
     * @inheritDoc
     */
    public function isSuccessful()
    {
        // NOTE: CBA have requested that both the response code _and_ the
        //       transaction status is checked to be successful.
        return $this->isSuccessResponseCode($this->getResponseCode())
            && $this->isSuccessTransactionStatus($this->getTransactionStatus());
    }

    /**
     * @inheritDoc
     */
    public function getMessage()
    {
        $responseCode = $this->getResponseCode();
        return $responseCode ? $this->getMessageForResponseCode($responseCode) : null;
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
        return $this->getTransaction()['transactionId'] ?? null;
    }

    /**
     * Get the transaction status.
     *
     * @return string|null
     */
    public function getTransactionStatus()
    {
        return $this->getTransaction()['transactionStatus'] ?? null;
    }

    /**
     * Get the transaction type.
     *
     * @return string|null
     */
    public function getTransactionType()
    {
        return $this->getTxnType();
    }

    /**
     * Get the value for `txnType`.
     *
     * @return string|null
     */
    public function getTxnType()
    {
        return $this->getTransaction()['txnType'] ?? null;
    }

    /**
     * Get the captured amount .
     *
     * @return float|string
     */
    public function getTransactionCapturedAmount()
    {
        return $this->getDecimalAmountForInteger($this->getTransactionCapturedAmountInteger());
    }

    /**
     * Get the captured amount in cents.
     *
     * @return int
     */
    public function getTransactionCapturedAmountInteger(): int
    {
        return (int) ($this->getTransaction()['capturedAmount'] ?? 0);
    }

    /**
     * Get the remaining amount to capture.
     *
     * @return float|string
     */
    public function getTransactionCapturedAmountRemaining()
    {
        return $this->getTransactionAmount() - $this->getTransactionCapturedAmount();
    }

    /**
     * Get the remaining amount to capture in cents.
     *
     * @return int
     */
    public function getTransactionCapturedAmountRemainingInteger(): int
    {
        return (int) ($this->getTransactionAmountInteger() - $this->getTransactionCapturedAmountInteger());
    }

    /**
     * Whether or not the transaction has already been captured.
     *
     * @return bool
     */
    public function alreadyCaptured(): bool
    {
        return $this->getTransactionCapturedAmountRemaining() <= 0;
    }

    /**
     * Whether or not the transaction has already been at least partially captured.
     *
     * @return bool
     */
    public function alreadyPartiallyCaptured(): bool
    {
        return $this->getTransactionCapturedAmount() > 0;
    }

    /**
     * Whether or not the transaction requires capture.
     *
     * @return bool
     */
    public function requiresCapture(): bool
    {
        // TODO: Confirm that transaction type filtering is fine like this.
        // TODO: Check and confirm which method we should use for whether or not this transaction
        //       still requires capture or not.
        //       Will we ever have to deal with partial captures at all?
        return $this->getTxnType() == AbstractRequest::TXN_TYPE_PRE_AUTH
            && !$this->alreadyCaptured();
            // && !$this->alreadyPartiallyCaptured();
    }

    /**
     * Get the returned transactions.
     *
     * @return array
     */
    public function getTransactions(): array
    {
        return (array) ($this->getData()['dynamicQuery']['items'] ?? []);
    }

    /**
     * Get the first matching transaction.
     * TODO: Need to confirm whether or not we can expect only a single transaction to be
     *       returned and consider what we should do if more than one can be returned.
     *       We could simply reject the transaction or could consider filtering to only successful
     *       transactions.
     *
     * @return array
     */
    public function getTransaction(): array
    {
        // TODO: Check and confirm whether or not we could have multiple transactions
        //       returned that contain the exact same `merchantReference` and how we should
        //       go about handling these.
        return (array) ($this->getTransactions()[0] ?? []);
    }
}

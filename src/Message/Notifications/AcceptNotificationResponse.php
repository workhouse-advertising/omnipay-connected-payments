<?php

namespace Omnipay\ConnectedPayments\Message\Notifications;

use Omnipay\Common\Message\NotificationInterface;
use Omnipay\ConnectedPayments\Message\AbstractResponse;
use Omnipay\ConnectedPayments\Traits\TransactionQueryResponse;

class AcceptNotificationResponse extends AbstractResponse implements NotificationInterface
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
    public function getTransactionStatus()
    {
        // `NotificationInterface::STATUS_PENDING` or `NotificationInterface::STATUS_COMPLETED` or `NotificationInterface::STATUS_FAILED`
        return $this->isSuccessful() ? NotificationInterface::STATUS_COMPLETED : NotificationInterface::STATUS_FAILED;
    }

    /**
     * @inheritDoc
     */
    public function getMessage()
    {
        $responseCode = $this->getResponseCode();
        $message = $responseCode ? $this->getMessageForResponseCode($responseCode) : null;
        return $message ?? $this->getTransaction()['message'] ?? null;
    }
}

<?php

namespace Omnipay\ConnectedPayments\Message\Embedded;

use Omnipay\Common\Exception\InvalidRequestException;
use Omnipay\ConnectedPayments\Message\AbstractRequest;

class CompletePurchaseRequest extends AbstractRequest
{
    /**
     * @inheritDoc
     */
    public function getData()
    {
        $this->validate(
            'transactionId',
            'userName',
            'password',
        );

        // Safety to ensure that a valid transaction ID is set.
        if (!trim($this->getTransactionId() ?? '')) { // @phpstan-ignore nullCoalesce.expr
            throw new InvalidRequestException('Invalid transaction ID specified.');
        }

        return [
            'userName' => $this->getUserName(),
            'password' => $this->getPassword(),
            // NOTE: Need to set `startEventTime` to `0` otherwise
            //        the defaults filter only to the current day.
            'startEventTime' => 0,
            'filterCriteria' => [
                'merchantReference' => [
                    'operator' => 'EQ',
                    'value' => $this->getTransactionId(),
                ],
            ],
        ];
    }

    /**
     * @inheritDoc
     */
    public function getEndpoint(): string
    {
        return sprintf('%s/merchanthub/api/v1/dynamicquery/transaction/list', $this->getBaseEndpoint());
    }

    /**
     * @inheritDoc
     */
    public function getMethod(): string
    {
        return 'POST';
    }

    /**
     * @inheritDoc
     */
    public function getResponseClass(): string
    {
        return \Omnipay\ConnectedPayments\Message\Embedded\CompletePurchaseResponse::class;
    }
}

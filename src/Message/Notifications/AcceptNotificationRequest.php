<?php

namespace Omnipay\ConnectedPayments\Message\Notifications;

use Omnipay\Common\Exception\InvalidRequestException;
use Omnipay\ConnectedPayments\Message\AbstractRequest;
use Omnipay\ConnectedPayments\Message\Embedded\CompletePurchaseRequest;

class AcceptNotificationRequest extends CompletePurchaseRequest
{
    /**
     * @inheritDoc
     */
    public function getData()
    {
        // TODO: Add support for signature verification if/when CBA add support for it.
        // $this->validateRequestSignature();

        return parent::getData();
    }

    // /**
    //  * Validate the incoming request signature.
    //  *
    //  * NOTE: This currently does nothing and is a placeholder for implementation
    //  *       if/when CBA add support for request signing.
    //  *
    //  * @throws InvalidRequestException
    //  */
    // protected function validateRequestSignature()
    // {
    //     // TODO: Will also need to consider validating query parameters if we're going
    //     //       to utilise `$this->httpRequest->query->get('merchReference')` although
    //     //       that would only be a concern if request signing was to ever be implemented
    //     //       by CBA.

    //     // TODO: Implement this if/when needed.
    //     // $rawBody = $this->httpRequest->getContent();
    //     // $signature = $this->httpRequest->headers->get('X-Signature');
    //     // $secret = $this->getSharedSecret();
    //     // // Verify signature before trusting anything in the payload.
    //     // $expectedSignature = hash_hmac('sha256', $rawBody, $this->getSharedSecret());
    //     // if (!$signature || !hash_equals($expectedSignature, $signature)) {
    //     //     throw new InvalidRequestException('Invalid webhook signature.');
    //     // }

    //     // TODO: Will need to also throw an Exception if `merchReference` in the request data
    //     //       doesn't match the supplied transaction ID.
    // }

    // /**
    //  * @return mixed
    //  */
    // public function getMerchReference()
    // {
    //     return $this->getParameter('merchReference');
    // }

    // /**
    //  * @param mixed $value
    //  * @return $this
    //  */
    // public function setMerchReference($value)
    // {
    //     return $this->setParameter('merchReference', $value);
    // }

    /**
     * @inheritDoc
     */
    public function getResponseClass(): string
    {
        return \Omnipay\ConnectedPayments\Message\Notifications\AcceptNotificationResponse::class;
    }
}

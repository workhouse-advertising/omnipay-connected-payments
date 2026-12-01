<?php

namespace Omnipay\ConnectedPayments\Traits;

use Money\Currencies\ISOCurrencies;
use Money\Currency;
use Money\Formatter\DecimalMoneyFormatter;
use Money\Money;

trait HasTransactionAmounts
{
    /**
     * Get the transaction currency.
     *
     * @return string|null
     */
    public function getTransactionCurrency()
    {
        return $this->getTransaction()['currency'] ?? null;
    }

    /**
     * Get the transaction amount.
     *
     * @return float|string
     */
    public function getTransactionAmount()
    {
        return $this->getDecimalAmountForInteger($this->getTransactionAmountInteger());
    }

    /**
     * Get the transaction amount in cents.
     *
     * @return int
     */
    public function getTransactionAmountInteger(): int
    {
        return (int) ($this->getTransaction()['amount'] ?? 0);
    }

    /**
     * Get the decimal amount for a given integer.
     *
     * @param int $amount
     * @return float|string
     */
    protected function getDecimalAmountForInteger($amount)
    {
        $currency = new Currency($this->getTransactionCurrency() ?: 'AUD');
        $money = new Money((int) $amount, $currency);
        return (new DecimalMoneyFormatter(new ISOCurrencies()))->format($money);
    }
}

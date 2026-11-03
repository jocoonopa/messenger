<?php

declare(strict_types=1);

namespace Kerox\Messenger\Model\Callback\Payment;

use Illuminate\Support\Arr;

class PaymentCredential
{
    /**
     * @var string
     */
    protected $providerType;

    /**
     * @var string
     */
    protected $chargeId;

    /**
     * @var string|null
     */
    protected $tokenizedCard;

    /**
     * @var string|null
     */
    protected $tokenizedCvv;

    /**
     * @var string|null
     */
    protected $tokenExpiryMonth;

    /**
     * @var string|null
     */
    protected $tokenExpiryYear;

    /**
     * @var string
     */
    protected $fbPaymentId;

    /**
     * PaymentCredential constructor.
     *
     * @param string $tokenizedCard
     * @param string $tokenizedCvv
     * @param string $tokenExpiryMonth
     * @param string $tokenExpiryYear
     */
    public function __construct(
        string $providerType,
        string $chargeId,
        ?string $tokenizedCard,
        ?string $tokenizedCvv,
        ?string $tokenExpiryMonth,
        ?string $tokenExpiryYear,
        string $fbPaymentId
    ) {
        $this->providerType = $providerType;
        $this->chargeId = $chargeId;
        $this->tokenizedCard = $tokenizedCard;
        $this->tokenizedCvv = $tokenizedCvv;
        $this->tokenExpiryMonth = $tokenExpiryMonth;
        $this->tokenExpiryYear = $tokenExpiryYear;
        $this->fbPaymentId = $fbPaymentId;
    }

    public function getProviderType(): string
    {
        return $this->providerType;
    }

    public function getChargeId(): string
    {
        return $this->chargeId;
    }

    public function getTokenizedCard(): ?string
    {
        return $this->tokenizedCard;
    }

    public function getTokenizedCvv(): ?string
    {
        return $this->tokenizedCvv;
    }

    public function getTokenExpiryMonth(): ?string
    {
        return $this->tokenExpiryMonth;
    }

    public function getTokenExpiryYear(): ?string
    {
        return $this->tokenExpiryYear;
    }

    public function getFbPaymentId(): string
    {
        return $this->fbPaymentId;
    }

    /**
     * @return \Kerox\Messenger\Model\Callback\Payment\PaymentCredential
     */
    public static function create(array $callbackData): self
    {
        $tokenizedCard = Arr::get($callbackData, 'tokenized_card');
        $tokenizedCvv = Arr::get($callbackData, 'tokenized_cvv');
        $tokenExpiryMonth = Arr::get($callbackData, 'token_expiry_month');
        $tokenExpiryYear = Arr::get($callbackData, 'token_expiry_year');

        return new self(
            Arr::get($callbackData, 'provider_type'),
            Arr::get($callbackData, 'charge_id'),
            $tokenizedCard,
            $tokenizedCvv,
            $tokenExpiryMonth,
            $tokenExpiryYear,
            Arr::get($callbackData, 'fb_payment_id')
        );
    }
}

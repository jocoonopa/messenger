<?php

declare(strict_types=1);

namespace Kerox\Messenger\Model\Callback;

use Illuminate\Support\Arr;
use Kerox\Messenger\Model\Callback\Payment\RequestedUserInfo;
use Kerox\Messenger\Model\Common\Address;

class PreCheckout
{
    /**
     * @var string
     */
    protected $payload;

    /**
     * @var \Kerox\Messenger\Model\Callback\Payment\RequestedUserInfo
     */
    protected $requestedUserInfo;

    /**
     * @var array
     */
    protected $amount;

    /**
     * PreCheckout constructor.
     */
    public function __construct(string $payload, RequestedUserInfo $requestedUserInfo, array $amount)
    {
        $this->payload = $payload;
        $this->requestedUserInfo = $requestedUserInfo;
        $this->amount = $amount;
    }

    public function getPayload(): string
    {
        return $this->payload;
    }

    public function getRequestedUserInfo(): RequestedUserInfo
    {
        return $this->requestedUserInfo;
    }

    public function getShippingAddress(): Address
    {
        return $this->requestedUserInfo->getShippingAddress();
    }

    public function getCurrency(): ?string
    {
        return $this->amount['currency'] ?? null;
    }

    public function getAmount(): ?string
    {
        return $this->amount['amount'] ?? null;
    }

    /**
     * @return \Kerox\Messenger\Model\Callback\PreCheckout
     */
    public static function create(array $callbackData): self
    {
        $requestedUserInfo = RequestedUserInfo::create(Arr::get($callbackData, 'requested_user_info'));

        return new self(Arr::get($callbackData, 'payload'), $requestedUserInfo, Arr::get($callbackData, 'amount'));
    }
}

<?php

declare(strict_types=1);

namespace Kerox\Messenger\Model\Callback\Payment;

use Illuminate\Support\Arr;
use Kerox\Messenger\Model\Common\Address;

class RequestedUserInfo
{
    /**
     * @var \Kerox\Messenger\Model\Common\Address
     */
    protected $shippingAddress;

    /**
     * @var string
     */
    protected $contactName;

    /**
     * @var string|null
     */
    protected $contactEmail;

    /**
     * @var string|null
     */
    protected $contactPhone;

    /**
     * RequestedUserInfo constructor.
     */
    public function __construct(
        Address $shippingAddress,
        string $contactName,
        ?string $contactEmail = null,
        ?string $contactPhone = null
    ) {
        $this->shippingAddress = $shippingAddress;
        $this->contactName = $contactName;
        $this->contactEmail = $contactEmail;
        $this->contactPhone = $contactPhone;
    }

    public function getShippingAddress(): Address
    {
        return $this->shippingAddress;
    }

    public function getContactName(): string
    {
        return $this->contactName;
    }

    public function getContactEmail(): ?string
    {
        return $this->contactEmail;
    }

    public function getContactPhone(): ?string
    {
        return $this->contactPhone;
    }

    /**
     * @return \Kerox\Messenger\Model\Callback\Payment\RequestedUserInfo
     */
    public static function create(array $callbackData): self
    {
        $shippingAddress = Address::fromPayload(Arr::get($callbackData, 'shipping_address'));

        $contactEmail = Arr::get($callbackData, 'contact_email');
        $contactPhone = Arr::get($callbackData, 'contact_phone');

        return new self($shippingAddress, Arr::get($callbackData, 'contact_name'), $contactEmail, $contactPhone);
    }
}

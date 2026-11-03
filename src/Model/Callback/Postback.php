<?php

declare(strict_types=1);

namespace Kerox\Messenger\Model\Callback;

use Illuminate\Support\Arr;

class Postback
{
    /**
     * @var string
     */
    protected $mid;

    /**
     * @var string
     */
    protected $title;

    /**
     * @var string|null
     */
    protected $payload;

    /**
     * @var \Kerox\Messenger\Model\Callback\Referral|null
     */
    protected $referral;

    /**
     * Postback constructor.
     *
     * @param \Kerox\Messenger\Model\Callback\Referral $referral
     */
    public function __construct(string $title, ?string $payload = null, ?Referral $referral = null, $mid = null)
    {
        $this->title = $title;
        $this->payload = $payload;
        $this->referral = $referral;
        $this->mid = $mid;
    }

    public function getMid(): ?string
    {
        return $this->mid;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function hasPayload(): bool
    {
        return $this->payload !== null;
    }

    public function getPayload(): ?string
    {
        return $this->payload;
    }

    public function hasReferral(): bool
    {
        return $this->referral !== null;
    }

    /**
     * @return \Kerox\Messenger\Model\Callback\Referral|null
     */
    public function getReferral(): ?Referral
    {
        return $this->referral;
    }

    /**
     * @return \Kerox\Messenger\Model\Callback\Postback
     */
    public static function create(array $callbackData): self
    {
        $payload = Arr::get($callbackData, 'payload');
        $referral = Arr::get($callbackData, 'referral') !== null ? Referral::create(Arr::get($callbackData, 'referral')) : null;
        $mid = Arr::get($callbackData, 'mid');

        return new self(Arr::get($callbackData, 'title'), $payload, $referral, $mid);
    }
}

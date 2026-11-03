<?php

declare(strict_types=1);

namespace Kerox\Messenger\Event;

use Illuminate\Support\Arr;
use Kerox\Messenger\Model\Callback\PreCheckout;

class PreCheckoutEvent extends AbstractEvent
{
    public const NAME = 'pre_checkout';

    /**
     * @var int
     */
    protected $timestamp;

    /**
     * @var \Kerox\Messenger\Model\Callback\PreCheckout
     */
    protected $preCheckout;

    /**
     * PaymentEvent constructor.
     */
    public function __construct(string $senderId, string $recipientId, int $timestamp, PreCheckout $preCheckout)
    {
        parent::__construct($senderId, $recipientId);

        $this->timestamp = $timestamp;
        $this->preCheckout = $preCheckout;
    }

    public function getTimestamp(): int
    {
        return $this->timestamp;
    }

    public function getPreCheckout(): PreCheckout
    {
        return $this->preCheckout;
    }

    public function getName(): string
    {
        return self::NAME;
    }

    /**
     * @return \Kerox\Messenger\Event\PreCheckoutEvent
     */
    public static function create(array $payload): self
    {
        $senderId = Arr::get($payload, 'sender.id');
        $recipientId = Arr::get($payload, 'recipient.id');
        $timestamp = Arr::get($payload, 'timestamp');
        $payment = PreCheckout::create(Arr::get($payload, 'pre_checkout'));

        return new self($senderId, $recipientId, $timestamp, $payment);
    }
}

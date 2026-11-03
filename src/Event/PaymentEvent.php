<?php

declare(strict_types=1);

namespace Kerox\Messenger\Event;

use Illuminate\Support\Arr;
use Kerox\Messenger\Model\Callback\Payment;

class PaymentEvent extends AbstractEvent
{
    public const NAME = 'payment';

    /**
     * @var int
     */
    protected $timestamp;

    /**
     * @var \Kerox\Messenger\Model\Callback\Payment
     */
    protected $payment;

    /**
     * PaymentEvent constructor.
     */
    public function __construct(string $senderId, string $recipientId, int $timestamp, Payment $payment)
    {
        parent::__construct($senderId, $recipientId);

        $this->timestamp = $timestamp;
        $this->payment = $payment;
    }

    public function getTimestamp(): int
    {
        return $this->timestamp;
    }

    public function getPayment(): Payment
    {
        return $this->payment;
    }

    public function getName(): string
    {
        return self::NAME;
    }

    /**
     * @return \Kerox\Messenger\Event\PaymentEvent
     */
    public static function create(array $payload): self
    {
        $senderId = Arr::get($payload, 'sender.id');
        $recipientId = Arr::get($payload, 'recipient.id');
        $timestamp = Arr::get($payload, 'timestamp');
        $payment = Payment::create(Arr::get($payload, 'payment'));

        return new self($senderId, $recipientId, $timestamp, $payment);
    }
}

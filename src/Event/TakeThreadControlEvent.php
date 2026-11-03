<?php

declare(strict_types=1);

namespace Kerox\Messenger\Event;

use Illuminate\Support\Arr;
use Kerox\Messenger\Model\Callback\TakeThreadControl;

class TakeThreadControlEvent extends AbstractEvent
{
    public const NAME = 'take_thread_control';

    /**
     * @var int
     */
    protected $timestamp;

    /**
     * @var \Kerox\Messenger\Model\Callback\TakeThreadControl
     */
    protected $takeThreadControl;

    /**
     * TakeThreadControlEvent constructor.
     */
    public function __construct(
        string $senderId,
        string $recipientId,
        int $timestamp,
        TakeThreadControl $takeThreadControl
    ) {
        parent::__construct($senderId, $recipientId);

        $this->timestamp = $timestamp;
        $this->takeThreadControl = $takeThreadControl;
    }

    public function getTimestamp(): int
    {
        return $this->timestamp;
    }

    public function getTakeThreadControl(): TakeThreadControl
    {
        return $this->takeThreadControl;
    }

    public function getName(): string
    {
        return self::NAME;
    }

    /**
     * @return \Kerox\Messenger\Event\TakeThreadControlEvent
     */
    public static function create(array $payload): self
    {
        $senderId = Arr::get($payload, 'sender.id');
        $recipientId = Arr::get($payload, 'recipient.id');
        $timestamp = Arr::get($payload, 'timestamp');
        $takeThreadControl = TakeThreadControl::create(Arr::get($payload, 'take_thread_control'));

        return new self($senderId, $recipientId, $timestamp, $takeThreadControl);
    }
}

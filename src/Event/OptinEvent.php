<?php

declare(strict_types=1);

namespace Kerox\Messenger\Event;

use Illuminate\Support\Arr;
use Kerox\Messenger\Model\Callback\Optin;

class OptinEvent extends AbstractEvent
{
    public const NAME = 'optin';

    /**
     * @var int
     */
    protected $timestamp;

    /**
     * @var \Kerox\Messenger\Model\Callback\Optin
     */
    protected $optin;

    /**
     * OptinEvent constructor.
     */
    public function __construct(string $senderId, string $recipientId, int $timestamp, Optin $optin)
    {
        parent::__construct($senderId, $recipientId);

        $this->timestamp = $timestamp;
        $this->optin = $optin;
    }

    public function getTimestamp(): int
    {
        return $this->timestamp;
    }

    public function getOptin(): Optin
    {
        return $this->optin;
    }

    public function getName(): string
    {
        return self::NAME;
    }

    /**
     * @return \Kerox\Messenger\Event\OptinEvent
     */
    public static function create(array $payload): self
    {
        $senderId = Arr::get($payload, 'sender.id') ?? '';
        $recipientId = Arr::get($payload, 'recipient.id');
        $timestamp = Arr::get($payload, 'timestamp');
        $optin = Optin::create(Arr::get($payload, 'optin'));

        return new self($senderId, $recipientId, $timestamp, $optin);
    }
}

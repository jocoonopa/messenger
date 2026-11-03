<?php

declare(strict_types=1);

namespace Kerox\Messenger\Event;

use Illuminate\Support\Arr;
use Kerox\Messenger\Model\Callback\AccountLinking;

class AccountLinkingEvent extends AbstractEvent
{
    public const NAME = 'account_linking';

    /**
     * @var int
     */
    protected $timestamp;

    /**
     * @var \Kerox\Messenger\Model\Callback\AccountLinking
     */
    protected $accountLinking;

    /**
     * AccountLinkingEvent constructor.
     */
    public function __construct(string $senderId, string $recipientId, int $timestamp, AccountLinking $accountLinking)
    {
        parent::__construct($senderId, $recipientId);

        $this->timestamp = $timestamp;
        $this->accountLinking = $accountLinking;
    }

    public function getTimestamp(): int
    {
        return $this->timestamp;
    }

    public function getAccountLinking(): AccountLinking
    {
        return $this->accountLinking;
    }

    public function getName(): string
    {
        return self::NAME;
    }

    /**
     * @return \Kerox\Messenger\Event\AccountLinkingEvent
     */
    public static function create(array $payload): self
    {
        $senderId = Arr::get($payload, 'sender.id');
        $recipientId = Arr::get($payload, 'recipient.id');
        $timestamp = Arr::get($payload, 'timestamp');
        $accountLinking = AccountLinking::create(Arr::get($payload, 'account_linking'));

        return new self($senderId, $recipientId, $timestamp, $accountLinking);
    }
}

<?php

declare(strict_types=1);

namespace Kerox\Messenger\Event;

use Illuminate\Support\Arr;
use Kerox\Messenger\Model\Callback\PolicyEnforcement;

class PolicyEnforcementEvent extends AbstractEvent
{
    public const NAME = 'policy_enforcement';

    /**
     * @var int
     */
    protected $timestamp;

    /**
     * @var \Kerox\Messenger\Model\Callback\PolicyEnforcement
     */
    protected $policyEnforcement;

    /**
     * ReadEvent constructor.
     */
    public function __construct(
        string $senderId,
        string $recipientId,
        int $timestamp,
        PolicyEnforcement $policyEnforcement
    ) {
        parent::__construct($senderId, $recipientId);

        $this->timestamp = $timestamp;
        $this->policyEnforcement = $policyEnforcement;
    }

    public function getTimestamp(): int
    {
        return $this->timestamp;
    }

    public function getPolicyEnforcement(): PolicyEnforcement
    {
        return $this->policyEnforcement;
    }

    public function getName(): string
    {
        return self::NAME;
    }

    /**
     * @return \Kerox\Messenger\Event\PolicyEnforcementEvent
     */
    public static function create(array $payload): self
    {
        $senderId = Arr::get($payload, 'sender.id') ?? '';
        $recipientId = Arr::get($payload, 'recipient.id');
        $timestamp = Arr::get($payload, 'timestamp');
        $policyEnforcement = PolicyEnforcement::create($payload['policy-enforcement']);

        return new self($senderId, $recipientId, $timestamp, $policyEnforcement);
    }
}

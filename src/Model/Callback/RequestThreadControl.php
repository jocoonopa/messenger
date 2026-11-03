<?php

declare(strict_types=1);

namespace Kerox\Messenger\Model\Callback;

use Illuminate\Support\Arr;

class RequestThreadControl
{
    /**
     * @var int
     */
    protected $requestedOwnerAppId;

    /**
     * @var string|null
     */
    protected $metadata;

    /**
     * TakeThreadControl constructor.
     */
    public function __construct(int $requestedOwnerAppId, ?string $metadata)
    {
        $this->requestedOwnerAppId = $requestedOwnerAppId;
        $this->metadata = $metadata;
    }

    public function getRequestedOwnerAppId(): int
    {
        return $this->requestedOwnerAppId;
    }

    public function getMetadata(): ?string
    {
        return $this->metadata;
    }

    /**
     * @return \Kerox\Messenger\Model\Callback\RequestThreadControl
     */
    public static function create(array $callbackData): self
    {
        return new self(Arr::get($callbackData, 'requested_owner_app_id'), Arr::get($callbackData, 'metadata'));
    }
}

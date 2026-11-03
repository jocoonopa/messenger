<?php

declare(strict_types=1);

namespace Kerox\Messenger\Model\Callback;

use Illuminate\Support\Arr;

class MessageEcho extends Message
{
    /**
     * @var bool
     */
    protected $isEcho;

    /**
     * @var int|null
     */
    protected $appId;

    /**
     * @var string|null
     */
    protected $metadata;

    /**
     * MessageEcho constructor.
     */
    public function __construct(
        bool $isEcho,
        ?int $appId,
        string $messageId,
        ?string $metadata = null,
        ?string $text = null,
        ?string $quickReply = null,
        array $attachments = []
    ) {
        parent::__construct($messageId, $text, $quickReply, $attachments);

        $this->isEcho = $isEcho;
        $this->appId = $appId;
        $this->metadata = $metadata;
    }

    public function isEcho(): bool
    {
        return $this->isEcho;
    }

    public function getAppId(): ?int
    {
        return $this->appId;
    }

    public function getMetadata(): ?string
    {
        return $this->metadata;
    }

    /**
     * @return \Kerox\Messenger\Model\Callback\MessageEcho
     */
    public static function create(array $callbackData)
    {
        $appId = Arr::get($callbackData, 'app_id');
        $metadata = Arr::get($callbackData, 'metadata');
        $text = Arr::get($callbackData, 'text');
        $quickReply = Arr::get($callbackData, 'quick_reply.payload');
        $attachments = Arr::get($callbackData, 'attachments') ?? [];

        return new self(
            true,
            $appId,
            Arr::get($callbackData, 'mid'),
            $metadata,
            $text,
            $quickReply,
            $attachments
        );
    }
}

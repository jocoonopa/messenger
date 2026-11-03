<?php

declare(strict_types=1);

namespace Kerox\Messenger\Model\Callback;

use Illuminate\Support\Arr;

class Message
{
    /**
     * @var string
     */
    protected $messageId;

    /**
     * @var string|null
     */
    protected $text;

    /**
     * @var string|null
     */
    protected $quickReply;

    /**
     * @var array
     */
    protected $attachments;

    /**
     * Meta sends two different shapes under `reply_to`, and both Messenger and
     * Instagram can send either one:
     *
     *   reply to a message: ['mid' => '{quoted message mid}']
     *   reply to a story:   ['story' => ['url' => '{url}', 'id' => '{story id}']]
     *
     * Upstream keeps only `reply_to.mid` and stores it as a string. This fork keeps
     * the whole array so that story replies survive, which is why the type here is
     * array and not string.
     *
     * Use isMessageReply() / isStoryReply() to tell the two apart, rather than
     * inspecting the array returned by getReplyTo().
     *
     * @var array|null
     */
    protected $replyTo;

    /**
     * @var array
     */
    protected $entities;

    /**
     * @var array
     */
    protected $traits;

    /**
     * @var array
     */
    protected $detectedLocales;

    protected $isUnsupported;

    /**
     * Message constructor.
     *
     * @param string $text
     * @param string $quickReply
     * @param array|null $replyTo
     */
    public function __construct(
        string $messageId,
        ?string $text = null,
        ?string $quickReply = null,
        array $attachments = [],
        $replyTo = null,
        array $entities = [],
        array $traits = [],
        array $detectedLocales = [],
        $isUnsupported = false
    ) {
        $this->messageId = $messageId;
        $this->text = $text;
        $this->quickReply = $quickReply;
        $this->attachments = $attachments;
        $this->replyTo = $replyTo;
        $this->entities = $entities;
        $this->traits = $traits;
        $this->detectedLocales = $detectedLocales;
        $this->isUnsupported = $isUnsupported;
    }

    public function getMessageId(): string
    {
        return $this->messageId;
    }

    public function setText($value)
    {
        $this->text = (string) $value;

        return $this;
    }

    public function getText(): ?string
    {
        return $this->text;
    }

    public function hasText(): bool
    {
        return $this->text !== null && $this->text !== '';
    }

    public function getQuickReply(): ?string
    {
        return $this->quickReply;
    }

    public function hasQuickReply(): bool
    {
        return $this->quickReply !== null && $this->quickReply !== '';
    }

    public function getAttachments(): array
    {
        return $this->attachments;
    }

    public function hasAttachments(): bool
    {
        return !empty($this->attachments);
    }

    public function hasReplyTo(): bool
    {
        return !empty($this->replyTo);
    }

    public function setReplyTo($replyTo)
    {
        $this->replyTo = $replyTo;

        return $this;
    }

    public function getReplyTo()
    {
        return $this->replyTo;
    }

    public function isReply(): bool
    {
        return $this->replyTo !== null;
    }

    /**
     * The mid of the message this one quotes, or null when this is not a message reply.
     */
    public function getReplyToMid(): ?string
    {
        if (!is_array($this->replyTo)) {
            return null;
        }

        $mid = $this->replyTo['mid'] ?? null;

        return is_string($mid) && $mid !== '' ? $mid : null;
    }

    /**
     * The story this message replies to, or null when this is not a story reply.
     *
     * @return array|null
     */
    public function getReplyToStory(): ?array
    {
        if (!is_array($this->replyTo)) {
            return null;
        }

        $story = $this->replyTo['story'] ?? null;

        return is_array($story) && $story !== [] ? $story : null;
    }

    public function isMessageReply(): bool
    {
        return $this->getReplyToMid() !== null;
    }

    public function isStoryReply(): bool
    {
        return $this->getReplyToStory() !== null;
    }

    public function setEntities($entities): array
    {
        $this->entities = $entities;

        return $this;
    }

    public function getEntities(): array
    {
        return $this->entities;
    }

    public function hasEntities(): bool
    {
        return !empty($this->entities);
    }

    public function getTraits(): array
    {
        return $this->traits;
    }

    public function hasTraits(): bool
    {
        return !empty($this->traits);
    }

    public function getDetectedLocales(): array
    {
        return $this->detectedLocales;
    }

    public function hasDetectedLocales(): bool
    {
        return !empty($this->detectedLocales);
    }

    /**
     * @return \Kerox\Messenger\Model\Callback\Message
     */
    public static function create(array $callbackData)
    {
        $text = Arr::get($callbackData, 'text');
        $attachments = Arr::get($callbackData, 'attachments') ?? [];
        $quickReply = Arr::get($callbackData, 'quick_reply.payload');

        // `reply_to` carries one of two shapes. Which one arrives depends on what the
        // user replied to, NOT on the platform: Messenger and Instagram both send
        // either shape.
        //
        // << reply to a message >> (Messenger and Instagram)
        // [
        //     "mid" => "{mid}",
        //     "text" => "supersport",
        //     "reply_to" => [
        //         "mid" => "{quoted message mid}",
        //     ],
        // ]
        // ------------------------------------------------
        // << reply to a story >> (Instagram)
        // [
        //     "mid" => "{mid}",
        //     "text" => "reply event",
        //     "reply_to" => [
        //         "story" => [
        //             "url" => "{url}",
        //             "id" => "18171245791202044",
        //         ],
        //     ],
        // ]

        $replyTo = Arr::get($callbackData, 'reply_to');
        $entities = Arr::get($callbackData, 'nlp.entities') ?? [];
        $traits = Arr::get($callbackData, 'nlp.traits') ?? [];
        $detectedLocales = Arr::get($callbackData, 'nlp.detected_locales') ?? [];
        $isunsupported = Arr::get($callbackData, 'is_unsupported') ?? false;

        return new self(
            Arr::get($callbackData, 'mid'),
            $text,
            $quickReply,
            $attachments,
            $replyTo,
            $entities,
            $traits,
            $detectedLocales,
            $isunsupported
        );
    }

    /**
     * @param array $detectedLocales
     *
     * @return self
     */
    public function setDetectedLocales(array $detectedLocales)
    {
        $this->detectedLocales = $detectedLocales;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getIsUnsupported()
    {
        return $this->isUnsupported;
    }

    /**
     * @param mixed $isUnsupported
     *
     * @return self
     */
    public function setIsUnsupported($isUnsupported)
    {
        $this->isUnsupported = $isUnsupported;

        return $this;
    }
}

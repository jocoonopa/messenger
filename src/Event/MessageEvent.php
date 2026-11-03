<?php

declare(strict_types=1);

namespace Kerox\Messenger\Event;

use Illuminate\Support\Arr;
use Kerox\Messenger\Model\Callback\Message;

class MessageEvent extends AbstractEvent
{
    public const NAME = 'message';

    /**
     * @var int
     */
    protected $timestamp;

    /**
     * @var \Kerox\Messenger\Model\Callback\Message
     */
    protected $message;

    protected $attachmentIndex;

    /**
     * MessageEvent constructor.
     */
    public function __construct(string $senderId, string $recipientId, int $timestamp, Message $message)
    {
        parent::__construct($senderId, $recipientId);

        $this->timestamp = $timestamp;
        $this->message = $message;
    }

    public function getTimestamp(): int
    {
        return $this->timestamp;
    }

    public function getMessage(): Message
    {
        return $this->message;
    }

    public function getName(): string
    {
        return self::NAME;
    }

    public function isQuickReply(): bool
    {
        return $this->message->hasQuickReply();
    }

    /**
     * @return \Kerox\Messenger\Event\MessageEvent
     */
    public static function create(array $payload): ?self
    {
        $senderId = Arr::get($payload, 'sender.id');
        $recipientId = Arr::get($payload, 'recipient.id');
        $timestamp = Arr::get($payload, 'timestamp');

        if (blank($senderId)) {
            return null;
        }

        // Meta sends system notices in the thread as `message.admin_text` — for example
        // when its built-in AI agent hands a conversation over to a human. Those carry no
        // `mid`, no `text` and no `attachments`, and Message::create() reads
        // $callbackData['mid'] without a default, so it raises "Undefined array key mid"
        // and takes the whole webhook request down with it.
        //
        // Without a mid there is nothing to key the message on, so treat it the same way
        // as a missing sender: return null and let Entry::create() skip it.
        if (blank(Arr::get($payload, 'message.mid'))) {
            return null;
        }

        $message = Message::create(Arr::get($payload, 'message'));

        return new self($senderId, $recipientId, $timestamp, $message);
    }

    /**
     * @return mixed
     */
    public function getAttachmentIndex()
    {
        return $this->attachmentIndex;
    }

    /**
     * @param mixed $attachmentIndex
     *
     * @return self
     */
    public function setAttachmentIndex($attachmentIndex)
    {
        $this->attachmentIndex = $attachmentIndex;

        return $this;
    }
}

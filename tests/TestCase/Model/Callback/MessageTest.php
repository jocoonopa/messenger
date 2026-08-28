<?php

declare(strict_types=1);

namespace Kerox\Messenger\Tests\TestCase\Model\Callback;

use Kerox\Messenger\Model\Callback\Message;
use PHPUnit\Framework\TestCase;

class MessageTest extends TestCase
{
    public function testMessageModelWithEmptyStringAndEmptyQuickReply(): void
    {
        $message = Message::create([
            'mid' => 'mid.1457764197618:41d102a3e1ae206a38',
            'text' => '',
            'quick_reply' => [
                'payload' => '',
            ],
            'attachments' => [],
            'entities' => [],
            'traits' => [],
            'detected_locales' => [],
        ]);

        self::assertSame('mid.1457764197618:41d102a3e1ae206a38', $message->getMessageId());
        self::assertSame('', $message->getText());
        self::assertSame('', $message->getQuickReply());
        self::assertSame([], $message->getAttachments());
        self::assertSame([], $message->getEntities());
        self::assertSame([], $message->getTraits());
        self::assertSame([], $message->getDetectedLocales());
        self::assertFalse($message->hasText());
        self::assertFalse($message->hasQuickReply());
        self::assertFalse($message->hasAttachments());
        self::assertFalse($message->hasEntities());
        self::assertFalse($message->hasTraits());
        self::assertFalse($message->hasDetectedLocales());
    }

    public function testMessageModelWithoutReplyTo(): void
    {
        $message = Message::create([
            'mid' => 'mid.1457764197618:41d102a3e1ae206a38',
            'text' => 'no reply here',
        ]);

        self::assertNull($message->getReplyTo());
        self::assertFalse($message->hasReplyTo());
        self::assertFalse($message->isReply());
        self::assertNull($message->getReplyToMid());
        self::assertNull($message->getReplyToStory());
        self::assertFalse($message->isMessageReply());
        self::assertFalse($message->isStoryReply());
    }

    public function testMessageModelWithReplyToMessage(): void
    {
        $message = Message::create([
            'mid' => 'NEW_MESSAGE_ID',
            'text' => 'supersport',
            'reply_to' => [
                'mid' => 'ORIGINAL_MESSAGE_ID',
            ],
        ]);

        self::assertSame(['mid' => 'ORIGINAL_MESSAGE_ID'], $message->getReplyTo());
        self::assertTrue($message->isReply());
        self::assertSame('ORIGINAL_MESSAGE_ID', $message->getReplyToMid());
        self::assertTrue($message->isMessageReply());
        self::assertNull($message->getReplyToStory());
        self::assertFalse($message->isStoryReply());
    }

    public function testMessageModelWithReplyToStory(): void
    {
        $message = Message::create([
            'mid' => 'NEW_MESSAGE_ID',
            'text' => 'reply event',
            'reply_to' => [
                'story' => [
                    'url' => 'https://example.com/story.jpg',
                    'id' => '18171245791202044',
                ],
            ],
        ]);

        self::assertTrue($message->isReply());
        self::assertTrue($message->isStoryReply());
        self::assertSame(
            [
                'url' => 'https://example.com/story.jpg',
                'id' => '18171245791202044',
            ],
            $message->getReplyToStory()
        );
        self::assertNull($message->getReplyToMid());
        self::assertFalse($message->isMessageReply());
    }

    /**
     * setReplyTo() is untyped and callers outside this package may still pass the
     * upstream string shape, so neither accessor may fatal on a non-array value.
     */
    public function testReplyToAccessorsTolerateNonArrayValue(): void
    {
        $message = Message::create([
            'mid' => 'NEW_MESSAGE_ID',
            'text' => 'supersport',
        ]);

        $message->setReplyTo('ORIGINAL_MESSAGE_ID');

        self::assertTrue($message->isReply());
        self::assertNull($message->getReplyToMid());
        self::assertNull($message->getReplyToStory());
        self::assertFalse($message->isMessageReply());
        self::assertFalse($message->isStoryReply());
    }
}

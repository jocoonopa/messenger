<?php

declare(strict_types=1);

namespace Kerox\Messenger\Tests\TestCase\Model\Callback;

use Kerox\Messenger\Event\MessageEvent;
use Kerox\Messenger\Model\Callback\Entry;
use Kerox\Messenger\Model\Callback\Message;
use PHPUnit\Framework\TestCase;

class EntryTest extends TestCase
{
    public function testEntryCallback(): void
    {
        $payload = [
            'id' => 'PAGE_ID',
            'time' => 1458692752478,
            'messaging' => [
                [
                    'sender' => [
                        'id' => 'USER_ID',
                    ],
                    'recipient' => [
                        'id' => 'PAGE_ID',
                    ],
                    'timestamp' => 1458692752478,
                    'message' => [
                        'mid' => 'mid.1457764197618:41d102a3e1ae206a38',
                        'text' => 'hello, world!',
                        'quick_reply' => [
                            'payload' => 'DEVELOPER_DEFINED_PAYLOAD',
                        ],
                    ],
                ],
            ],
        ];

        $messageEvent = new MessageEvent('USER_ID', 'PAGE_ID', 1458692752478, new Message('mid.1457764197618:41d102a3e1ae206a38', 'hello, world!', 'DEVELOPER_DEFINED_PAYLOAD'));
        $entry = Entry::create($payload);

        self::assertSame('PAGE_ID', $entry->getId());
        self::assertSame(1458692752478, $entry->getTime());
        self::assertEquals([$messageEvent], $entry->getEvents());
    }

    /**
     * 同一個 entry 裡有一個事件解析失敗時，只跳過那一個並記在 getSkippedEvents()，其他事件照常解析。
     */
    public function testMalformedEventIsSkippedWithoutDroppingOthers(): void
    {
        $payload = [
            'id' => 'PAGE_ID',
            'time' => 1458692752478,
            'messaging' => [
                [
                    'sender' => [
                        'id' => 'USER_ID',
                    ],
                    'recipient' => [
                        'id' => 'PAGE_ID',
                    ],
                    'timestamp' => 1458692752478,
                    'optin' => [
                        'ref' => 'PASS_THROUGH_PARAM',
                    ],
                ],
                [
                    'sender' => [
                        'id' => 'USER_ID',
                    ],
                    'recipient' => [
                        'id' => 'PAGE_ID',
                    ],
                    'timestamp' => 1458692752478,
                    'message' => [
                        'mid' => 'mid.1457764197618:41d102a3e1ae206a38',
                        'text' => 'hello, world!',
                    ],
                ],
            ],
        ];

        $entry = Entry::create($payload);

        self::assertCount(1, $entry->getEvents());

        self::assertInstanceOf(MessageEvent::class, $entry->getEvents()[0]);

        self::assertCount(1, $entry->getSkippedEvents());

        self::assertSame('messaging', $entry->getSkippedEvents()[0]['channel']);

        self::assertSame('optin', $entry->getSkippedEvents()[0]['event_type']);

        self::assertSame(\TypeError::class, $entry->getSkippedEvents()[0]['exception']);

        self::assertStringContainsString('$title', $entry->getSkippedEvents()[0]['message']);
    }

    /**
     * messaging 裡混了一個非陣列成員時，只跳過它，後面的正常事件照常解析。
     */
    public function testNonArrayEventMemberIsSkipped(): void
    {
        $payload = [
            'id' => 'PAGE_ID',
            'time' => 1458692752478,
            'messaging' => [
                null,
                [
                    'sender' => [
                        'id' => 'USER_ID',
                    ],
                    'recipient' => [
                        'id' => 'PAGE_ID',
                    ],
                    'timestamp' => 1458692752478,
                    'message' => [
                        'mid' => 'mid.1457764197618:41d102a3e1ae206a38',
                        'text' => 'hello, world!',
                    ],
                ],
            ],
        ];

        $entry = Entry::create($payload);

        self::assertCount(1, $entry->getEvents());

        self::assertSame('null', $entry->getSkippedEvents()[0]['event_type']);
    }
}

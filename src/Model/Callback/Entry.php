<?php

declare(strict_types=1);

namespace Kerox\Messenger\Model\Callback;

use Illuminate\Support\Arr;
use Kerox\Messenger\Event\EventFactory;
use ArgumentCountError;
use ErrorException;
use Throwable;
use TypeError;

class Entry
{
    private const CHANNELS = [
        'messaging',
        'standby',
        'changes',
    ];

    /**
     * @var string
     */
    protected $id;

    /**
     * @var int
     */
    protected $time;

    /**
     * @var array
     */
    protected $events;

    /**
     * 解析失敗而被跳過的事件；只有事件種類與錯誤，不含 payload。
     *
     * @var array<int, array{channel: string, event_type: string, exception: string, message: ?string}>
     */
    protected $skippedEvents;

    /**
     * Entry constructor.
     */
    public function __construct(string $id, int $time, array $events, array $skippedEvents = [])
    {
        $this->id = $id;
        $this->time = $time;
        $this->events = $events;
        $this->skippedEvents = $skippedEvents;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getTime(): int
    {
        return $this->time;
    }

    public function getEvents(): array
    {
        return $this->events;
    }

    /**
     * @return array<int, array{channel: string, event_type: string, exception: string, message: ?string}>
     */
    public function getSkippedEvents(): array
    {
        return $this->skippedEvents;
    }

    /**
     * @param $entry
     * @param $object
     * @return \Kerox\Messenger\Model\Callback\Entry
     */
    public static function create(array $entry, $object = null): self
    {
        $events = [];

        $skippedEvents = [];

        foreach (self::CHANNELS as $channel) {
            foreach (Arr::get($entry, $channel) ?? [] as $payload) {
                try {
                    $event = EventFactory::create([
                        ...$payload,
                        'object' => $object,
                        'recipient_id' => Arr::get($entry, 'id'),
                    ]);
                } catch (Throwable $e) {
                    $skippedEvents[] = [
                        'channel' => $channel,
                        'event_type' => is_array($payload) ? self::resolveEventType($payload) : get_debug_type($payload),
                        'exception' => $e::class,
                        'message' => self::resolveSafeMessage($e),
                    ];

                    continue;
                }

                if (blank($event)) {
                    continue;
                }

                $events[] = $event;
            }
        }

        return new self(Arr::get($entry, 'id'), Arr::get($entry, 'time'), $events, $skippedEvents);
    }

    /**
     * 只保留不會夾帶 payload 值的錯誤訊息（型別錯誤、缺 key）；其他例外（例如 ValueError、日期解析）可能把欄位值寫進訊息，只回傳 null。
     */
    private static function resolveSafeMessage(Throwable $e): ?string
    {
        if ($e instanceof TypeError || $e instanceof ArgumentCountError || $e instanceof ErrorException) {
            return $e->getMessage();
        }

        return null;
    }

    /**
     * 用來記錄被跳過的事件是哪一種：messaging 取 EventFactory::EVENTS 中第一個出現的 key，changes 取 field。
     */
    private static function resolveEventType(array $payload): string
    {
        foreach (array_keys(EventFactory::EVENTS) as $type) {
            if (array_key_exists($type, $payload)) {
                return $type;
            }
        }

        return (string) (Arr::get($payload, 'field') ?? 'unknown');
    }
}

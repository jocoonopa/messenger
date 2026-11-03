<?php

declare(strict_types=1);

namespace Kerox\Messenger\Model\Callback;

use Illuminate\Support\Arr;

class Read
{
    /**
     * @var int
     */
    protected $watermark;

    /**
     * Read constructor.
     */
    public function __construct(int $watermark)
    {
        $this->watermark = $watermark;
    }

    public function getWatermark(): int
    {
        return $this->watermark;
    }

    /**
     * @return \Kerox\Messenger\Model\Callback\Read
     */
    public static function create(array $callbackData): self
    {
        return new self(Arr::get($callbackData, 'watermark') ?? 0);
    }
}

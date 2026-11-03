<?php

declare(strict_types=1);

namespace Kerox\Messenger\Model\Callback;

use Illuminate\Support\Arr;

class Referral
{
    /**
     * @var string|null
     */
    protected $ref;

    /**
     * @var string|null
     */
    protected $source;

    /**
     * @var string|null
     */
    protected $type;

    /**
     * Referral constructor.
     */
    public function __construct(?string $ref, ?string $source, ?string $type)
    {
        $this->ref = $ref;
        $this->source = $source;
        $this->type = $type;
    }

    public function getRef(): ?string
    {
        return $this->ref;
    }

    public function getSource(): ?string
    {
        return $this->source;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    /**
     * @return \Kerox\Messenger\Model\Callback\Referral
     */
    public static function create(array $callbackData): self
    {
        $ref = Arr::get($callbackData, 'ref');
        $source = Arr::get($callbackData, 'source');
        $type = Arr::get($callbackData, 'type');

        return new self($ref, $source, $type);
    }
}

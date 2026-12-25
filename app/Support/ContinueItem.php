<?php

namespace App\Support;

use App\Models\Episode;
use App\Models\Title;

class ContinueItem
{
    public function __construct(
        public Title $title,
        public ?Episode $episode,
        public int $positionSeconds,
        public int $durationSeconds,
        public bool $startsNext,
    ) {}

    public function percent(): int
    {
        if ($this->durationSeconds <= 0) {
            return 0;
        }

        return (int) min(100, round($this->positionSeconds / $this->durationSeconds * 100));
    }

    public function placeLabel(): ?string
    {
        if ($this->episode === null) {
            return null;
        }

        $label = 'Сезон '.$this->episode->season->number.', серия '.$this->episode->number;

        return $this->episode->name ? $label.' – '.$this->episode->name : $label;
    }
}

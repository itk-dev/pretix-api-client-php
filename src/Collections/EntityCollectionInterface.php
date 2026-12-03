<?php

namespace ItkDev\Pretix\Api\Collections;

use Doctrine\Common\Collections\Collection;

interface EntityCollectionInterface extends Collection
{
    public function toArray(bool $recursive = true): array;
}

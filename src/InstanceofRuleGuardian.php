<?php

namespace Aegisora\RuleGuardians\InstanceofRule;

use Aegisora\Guardian\Guardian;
use Throwable;

class InstanceofRuleGuardian
{
    private Guardian $guardian;

    public function __construct(
        Guardian $guardian
    ) {
        $this->guardian = $guardian;
    }

    public function validate(
        $value,
        string $targetClassName,
        ?Throwable $exception = null
    ): void {
    }
}

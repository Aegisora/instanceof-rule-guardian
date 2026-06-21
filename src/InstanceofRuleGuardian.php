<?php

namespace Aegisora\RuleGuardians\InstanceofRule;

use Aegisora\Guardian\Guardian;
use Aegisora\Rules\InstanceofRule;
use Throwable;

class InstanceofRuleGuardian
{
    private Guardian $guardian;

    public function __construct(
        Guardian $guardian
    ) {
        $this->guardian = $guardian;
    }

    /**
     * @throws Throwable
     * @throws \Aegisora\Guardian\Exceptions\GuardianExecutingRuleException
     * @throws \Aegisora\Guardian\Exceptions\GuardianValidationException
     */
    public function check(
        $value,
        string $targetClassName,
        ?Throwable $exception = null
    ): void {
        $this->guardian->check($value, InstanceofRule::create($targetClassName), $exception);
    }
}

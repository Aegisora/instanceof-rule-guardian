<?php

namespace Aegisora\RuleGuardians\InstanceofRule;

use Aegisora\Guardian\Exceptions\GuardianExecutingRuleException;
use Aegisora\Guardian\Exceptions\GuardianValidationException;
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
     * @param mixed $value
     * @throws GuardianExecutingRuleException
     * @throws GuardianValidationException
     * @throws Throwable
     */
    public function check(
        $value,
        string $targetClassName,
        ?Throwable $exception = null
    ): void {
        $this->guardian->check($value, InstanceofRule::create($targetClassName), $exception);
    }
}

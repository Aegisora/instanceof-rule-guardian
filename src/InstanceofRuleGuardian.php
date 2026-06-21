<?php

namespace Aegisora\RuleGuardians\InstanceofRule;

use Aegisora\Guardian\Guardian;

class InstanceofRuleGuardian
{
    private Guardian $guardian;

    public function __construct(
        Guardian $guardian
    ) {
        $this->guardian = $guardian;
    }
}

<?php

namespace Aegisora\RuleGuardians\InstanceofRule\Tests\Unit;

use Aegisora\Guardian\Guardian;
use Aegisora\RuleGuardians\InstanceofRule\InstanceofRuleGuardian;
use PHPUnit\Framework\TestCase;

class InstanceofRuleGuardianTest extends TestCase
{
    private InstanceofRuleGuardian $guardian;

    protected function setUp(): void
    {
        parent::setUp();

        $this->guardian = new InstanceofRuleGuardian(
            new Guardian()
        );
    }
}

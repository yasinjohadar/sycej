<?php

namespace App\Policies;

/**
 * No owner column — permission alone decides.
 */
class InitiativePolicy extends BasePolicy
{
    protected string $resource = 'initiatives';
}

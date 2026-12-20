<?php

namespace App\Policies;

/**
 * Applications come from the public form and have no owner — permission alone decides.
 */
class MembershipApplicationPolicy extends BasePolicy
{
    protected string $resource = 'membership-applications';
}

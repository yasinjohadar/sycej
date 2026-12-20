<?php

namespace App\Policies;

/**
 * No owner column — permission alone decides.
 */
class PublicationPolicy extends BasePolicy
{
    protected string $resource = 'publications';
}

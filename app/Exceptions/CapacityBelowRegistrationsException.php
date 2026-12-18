<?php

namespace App\Exceptions;

class CapacityBelowRegistrationsException extends BusinessRuleException
{
    protected function translationKey(): string
    {
        return 'business_rules.capacity_below_registrations';
    }
}

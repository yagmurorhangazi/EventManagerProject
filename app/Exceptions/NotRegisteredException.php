<?php

namespace App\Exceptions;

class NotRegisteredException extends BusinessRuleException
{
    protected function translationKey(): string
    {
        return 'business_rules.not_registered';
    }
}

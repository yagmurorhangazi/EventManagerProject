<?php

namespace App\Exceptions;

class AlreadyRegisteredException extends BusinessRuleException
{
    protected function translationKey(): string
    {
        return 'business_rules.already_registered';
    }
}

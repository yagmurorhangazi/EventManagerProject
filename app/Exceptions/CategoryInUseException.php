<?php

namespace App\Exceptions;

class CategoryInUseException extends BusinessRuleException
{
    protected function translationKey(): string
    {
        return 'business_rules.category_in_use';
    }
}

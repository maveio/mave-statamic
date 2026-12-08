<?php

namespace StatamicMave\Tags;

use Statamic\Tags\Tags;

class MaveTag extends Tags
{
    protected static $handle = 'mave';

    public function wildcard($fieldName)
    {
        return $this->context->raw($fieldName);
    }
}

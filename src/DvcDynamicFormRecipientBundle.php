<?php

declare(strict_types=1);

namespace Dvc\DynamicFormRecipientBundle;

use Symfony\Component\HttpKernel\Bundle\Bundle;

class DvcDynamicFormRecipientBundle extends Bundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }
}

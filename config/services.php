<?php

declare(strict_types=1);

use Dvc\DynamicFormRecipientBundle\EventListener\DynamicRecipientListener;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $containerConfigurator): void {
    $services = $containerConfigurator->services();

    $services
        ->defaults()
        ->autoconfigure()
        ->autowire()
        ->public(false)
    ;

    $services
        ->load('Dvc\\DynamicFormRecipientBundle\\', __DIR__.'/../src')
        ->exclude([
            __DIR__.'/../src/ContaoManager',
            __DIR__.'/../src/DependencyInjection',
            __DIR__.'/../src/DvcDynamicFormRecipientBundle.php',
        ])
    ;

    $services
        ->set(DynamicRecipientListener::class)
        ->autoconfigure()
        ->autowire()
        ->public()
    ;
};

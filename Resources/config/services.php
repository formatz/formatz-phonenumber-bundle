<?php

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

/*
 * Service definitions of the bundle (PHP format).
 *
 * The XML configuration format is deprecated since Symfony 7.4 and no longer
 * supported in Symfony 8.0: this file replaces Resources/config/services.xml.
 */
return static function (ContainerConfigurator $container): void {
    $services = $container->services();

    // Example:
    // $services->set('formatz_phone_number.example', \Formatz\Bundle\PhoneNumberBundle\Example::class)
    //     ->args([
    //         service('service_id'),
    //         'plain_value',
    //         param('parameter_name'),
    //     ]);
};

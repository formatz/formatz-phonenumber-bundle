<?php

namespace Formatz\Bundle\PhoneNumberBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

/**
 * This is the class that validates and merges configuration from your app/config files.
 *
 * @see https://symfony.com/doc/current/bundles/configuration.html
 */
class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('formatz_phone_number');

        // Here you should define the parameters that are allowed to
        // configure your bundle, starting from $treeBuilder->getRootNode().
        // See the documentation linked above for more information on that topic.

        return $treeBuilder;
    }
}

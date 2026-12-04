<?php

namespace Braincrafted\Bundle\BootstrapBundle\Tests\DependencyInjection;

use Braincrafted\Bundle\BootstrapBundle\Command\GenerateCommand;
use Braincrafted\Bundle\BootstrapBundle\Command\InstallCommand;
use Braincrafted\Bundle\BootstrapBundle\DependencyInjection\BraincraftedBootstrapExtension;
use Braincrafted\Bundle\BootstrapBundle\DependencyInjection\Configuration;
use Braincrafted\Bundle\BootstrapBundle\Session\FlashMessage;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;

#[Group('unit')]
class BraincraftedBootstrapExtensionTest extends TestCase
{
    private BraincraftedBootstrapExtension $extension;

    protected function setUp(): void
    {
        $this->extension = new BraincraftedBootstrapExtension();
    }

    public function testLoad(): void
    {
        $container = new ContainerBuilder();

        $this->extension->load([], $container);

        $this->assertSame('less', $container->getParameter('braincrafted_bootstrap.css_preprocessor'));
        $this->assertSame('glyphicon', $container->getParameter('braincrafted_bootstrap.icon_prefix'));
        $this->assertSame('%kernel.project_dir%/vendor/twbs/bootstrap', $container->getParameter('braincrafted_bootstrap.assets_dir'));
        $this->assertSame('%kernel.project_dir%/vendor/fortawesome/font-awesome', $container->getParameter('braincrafted_bootstrap.fontawesome_dir'));
        $this->assertSame('%kernel.project_dir%/public/fonts', $container->getParameter('braincrafted_bootstrap.fonts_dir'));
        $this->assertSame(
            [
                'variables_file'     => null,
                'bootstrap_output'   => Configuration::DEFAULT_BOOTSTRAP_OUTPUT,
                'bootstrap_template' => Configuration::DEFAULT_BOOTSTRAP_TEMPLATE,
            ],
            $container->getParameter('braincrafted_bootstrap.customize')
        );

        $this->assertTrue($container->hasDefinition('braincrafted_bootstrap.flash'));
        $this->assertTrue($container->hasAlias(FlashMessage::class));
        $this->assertSame('request_stack', (string) $container->getDefinition('braincrafted_bootstrap.flash')->getArgument(0));

        foreach ([
            'braincrafted_bootstrap.command.generate' => [GenerateCommand::class, 'braincrafted:bootstrap:generate'],
            'braincrafted_bootstrap.command.install'  => [InstallCommand::class, 'braincrafted:bootstrap:install'],
        ] as $id => [$class, $name]) {
            $definition = $container->getDefinition($id);
            $this->assertSame($class, $definition->getClass());
            $this->assertSame([['command' => $name]], $definition->getTag('console.command'));
        }

        foreach ([
            'braincrafted_bootstrap.form.type.collection',
            'braincrafted_bootstrap.form.type.money',
            'braincrafted_bootstrap.form.type.form_actions',
            'braincrafted_bootstrap.form.type.form_control_static',
        ] as $id) {
            $this->assertTrue($container->getDefinition($id)->hasTag('form.type'), $id);
        }
    }

    public function testLoadWithSass(): void
    {
        $container = new ContainerBuilder();

        $this->extension->load([['css_preprocessor' => 'sass']], $container);

        $this->assertSame(Configuration::DEFAULT_ASSETS_DIR_SASS, $container->getParameter('braincrafted_bootstrap.assets_dir'));
        $customize = $container->getParameter('braincrafted_bootstrap.customize');
        $this->assertSame(Configuration::DEFAULT_BOOTSTRAP_OUTPUT_SASS, $customize['bootstrap_output']);
        $this->assertSame(Configuration::DEFAULT_BOOTSTRAP_TEMPLATE_SASS, $customize['bootstrap_template']);
    }

    public function testPrepend(): void
    {
        $container = new ContainerBuilder();
        $container->setParameter('kernel.bundles', [
            'AsseticBundle'      => '',
            'TwigBundle'         => '',
            'KnpMenuBundle'      => '',
            'KnpPaginatorBundle' => '',
        ]);
        foreach (['assetic', 'twig', 'knp_menu', 'knp_paginator'] as $alias) {
            $container->registerExtension($this->createStubExtension($alias));
        }

        $this->extension->prepend($container);

        $this->assertSame(
            [['form_themes' => ['@BraincraftedBootstrap/Form/bootstrap.html.twig']]],
            $container->getExtensionConfig('twig')
        );
        $this->assertSame(
            [['twig' => ['template' => '@BraincraftedBootstrap/Menu/bootstrap.html.twig']]],
            $container->getExtensionConfig('knp_menu')
        );
        $this->assertSame(
            [['template' => ['pagination' => '@BraincraftedBootstrap/Pagination/bootstrap.html.twig']]],
            $container->getExtensionConfig('knp_paginator')
        );
        $this->assertArrayHasKey('assets', $container->getExtensionConfig('assetic')[0]);
    }

    public function testPrependWithoutBundles(): void
    {
        $container = new ContainerBuilder();
        $container->setParameter('kernel.bundles', []);
        $container->registerExtension($this->createStubExtension('twig'));

        $this->extension->prepend($container);

        $this->assertSame([], $container->getExtensionConfig('twig'));
    }

    private function createStubExtension(string $alias): Extension
    {
        return new class($alias) extends Extension {
            public function __construct(private readonly string $alias)
            {
            }

            public function load(array $configs, ContainerBuilder $container): void
            {
            }

            public function getAlias(): string
            {
                return $this->alias;
            }
        };
    }
}

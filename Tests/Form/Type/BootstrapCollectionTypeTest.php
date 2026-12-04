<?php

namespace Braincrafted\Bundle\BootstrapBundle\Tests\Type;

use PHPUnit\Framework\Attributes\Group;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;

use \Mockery as m;

use Braincrafted\Bundle\BootstrapBundle\Form\Type\BootstrapCollectionType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;

/**
 * BootstrapCollectionTypeTest
 */
#[Group('unit')]
class BootstrapCollectionTypeTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    /** @var BootstrapCollectionType */
    private $type;

    protected function setUp(): void
    {
        $this->type = new BootstrapCollectionType;
    }

    public function testBuildView()
    {
        $view = new FormView();
        $prototypeView = new FormView();

        $prototype = m::mock('Symfony\Component\Form\FormInterface');
        $prototype->shouldReceive('createView')->with($view)->once()->andReturn($prototypeView);

        $config = m::mock('Symfony\Component\Form\FormConfigInterface');
        $config->shouldReceive('hasAttribute')->andReturn(true);
        $config->shouldReceive('getAttribute')->andReturn($prototype);

        $form = m::mock('Symfony\Component\Form\FormInterface');
        $form->shouldReceive('getConfig')->andReturn($config);

        $this->type->buildView($view, $form, array(
            'allow_add'             => true,
            'allow_delete'          => false,
            'add_button_text'       => 'Add',
            'add_button_class'      => 'btn btn-primary btn-sm',
            'delete_button_text'    => 'Delete',
            'delete_button_class'   => 'btn btn-danger btn-sm',
            'sub_widget_col'        => 2,
            'button_col'            => 2,
            'prototype_name'        => '___name___'
        ));

        $this->assertSame($prototypeView, $view->vars['prototype']);
        // "allow_delete" is false, so the button columns are added to the widget columns
        $this->assertSame(4, $view->vars['sub_widget_col']);
        $this->assertSame('___name___', $view->vars['prototype_name']);
    }

    public function testConfigureOptions()
    {
        $resolver = new OptionsResolver();

        $this->type->configureOptions($resolver);
        $options = $resolver->resolve();

        $this->assertSame(TextType::class, $options['entry_type']);
        $this->assertSame(['block_name' => 'entry'], $options['options']);
        $this->assertSame('__name__', $options['prototype_name']);
    }

    public function testOptionsOptionIsDeprecatedWhenPassed(): void
    {
        $resolver = new OptionsResolver();
        $this->type->configureOptions($resolver);

        $this->expectUserDeprecationMessage(
            'Since yoopies/bootstrap-bundle 3.0: The option "options" of the "bootstrap_collection" form type has no effect and is deprecated, use "entry_options" instead.'
        );

        $resolver->resolve(['options' => ['label' => false]]);
    }

    public function testGetParent()
    {
        $this->assertEquals(CollectionType::class, $this->type->getParent());
    }

    public function testGetBlockPrefix()
    {
        $this->assertEquals('bootstrap_collection', $this->type->getBlockPrefix());
    }
}

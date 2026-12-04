<?php

namespace Braincrafted\Bundle\BootstrapBundle\Tests\Form\Extension;

use PHPUnit\Framework\Attributes\DataProvider;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use PHPUnit\Framework\TestCase;

use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use \Mockery as m;
use Braincrafted\Bundle\BootstrapBundle\Form\Extension\InputGroupButtonExtension;
use Symfony\Component\Form\FormView;

class InputGroupButtonExtensionTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    /**
     * @var InputGroupButtonExtension
     */
    private $extension;

    protected function setUp(): void
    {
        $this->extension = new InputGroupButtonExtension();
    }

    public function testBuildView()
    {

        $optionsBoth = array(
            'attr' => array(
                'input_group' => array(
                    'button_prepend' => array('name' => 'prepend', 'type' => SubmitType::class, 'options' => array()),
                    'button_append' => array('name' => 'append', 'type' => SubmitType::class, 'options' => array())
                )
            ),
        );

        $buttonPrepend = m::mock('Symfony\Component\Form\Button');
        $prependView = new FormView();
        $buttonPrepend->shouldReceive('createView')->andReturn($prependView);

        $buttonAppend = m::mock('Symfony\Component\Form\Button');
        $appendView = new FormView();
        $buttonAppend->shouldReceive('createView')->andReturn($appendView);

        $buttonBuilderPrepend = m::mock('Symfony\Component\Form\ButtonBuilder');
        $buttonBuilderPrepend->shouldReceive('getForm')->andReturn($buttonPrepend);

        $buttonBuilderAppend = m::mock('Symfony\Component\Form\ButtonBuilder');
        $buttonBuilderAppend->shouldReceive('getForm')->andReturn($buttonAppend);

        $builder = m::mock('Symfony\Component\Form\FormBuilderInterface');
        $builder->shouldReceive('create')->with('prepend', m::any(), m::any())->andReturn($buttonBuilderPrepend);
        $builder->shouldReceive('create')->with('append', m::any(), m::any())->andReturn($buttonBuilderAppend);
        $builder->shouldReceive('getName')->andReturn('input_name');

        $this->extension->buildForm($builder, $optionsBoth);

        $view = new FormView();
        $type = m::mock('Symfony\Component\Form\FormInterface');
        $type->shouldReceive('getName')->andReturn('input_name');

        $this->extension->buildView($view, $type, array());

        $this->assertArrayHasKey('input_group_button_prepend', $view->vars);
        $this->assertArrayHasKey('input_group_button_append', $view->vars);
        $this->assertSame($prependView, $view->vars['input_group_button_prepend']);
        $this->assertSame($appendView, $view->vars['input_group_button_append']);
    }

    #[DataProvider('provideForform')]
    public function testBuildForm($options)
    {
        $button = m::mock('\Symfony\Component\Form\ButtonBuilder');

        $builder = m::mock('Symfony\Component\Form\FormBuilderInterface');
        $builder->shouldReceive('getName')->andReturn('input_name');

        if (isset($options['attr']['input_group']['button_prepend'])) {
            $builder->shouldReceive('create')->with('prepend', SubmitType::class, array())->andReturn($button)->once();
        }

        if (isset($options['attr']['input_group']['button_append'])) {
            $builder->shouldReceive('create')->with('append', SubmitType::class, array())->andReturn($button)->once();
        }

        $this->extension->buildForm($builder, $options);

        $view = new FormView();
        $form = m::mock('Symfony\Component\Form\FormInterface');
        $form->shouldReceive('getName')->andReturn('other_input');
        $this->extension->buildView($view, $form, $options);
        $this->assertArrayNotHasKey('input_group_button_prepend', $view->vars);
    }

    public static function provideForform(): array
    {

        $optionsBoth = array(
            'attr' => array(
                'input_group' => array(
                    'button_prepend' => array('name' => 'prepend', 'type' => SubmitType::class, 'options' => array()),
                    'button_append' => array('name' => 'append', 'type' => SubmitType::class, 'options' => array())
                )
            ),
        );

        $optionsOne = array(
            'attr' => array(
                'input_group' => array(
                    'button_append' => array('name' => 'append', 'type' => SubmitType::class, 'options' => array())
                )
            ),
        );

        $optionsNone = array(
            'attr' => array(
                'input_group' => array(
                )
            ),
        );

        return array(
            array($optionsBoth),
            array($optionsOne),
            array($optionsNone),
            array(array()),
        );
    }

    public function testGetExtendedTypes()
    {
        $this->assertSame([TextType::class], InputGroupButtonExtension::getExtendedTypes());
    }
}

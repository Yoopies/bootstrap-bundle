<?php

namespace Braincrafted\Bundle\BootstrapBundle\Tests\Type;

use PHPUnit\Framework\Attributes\Group;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use PHPUnit\Framework\TestCase;

use Braincrafted\Bundle\BootstrapBundle\Form\Type\FormActionsType;
use Mockery as m;
use Symfony\Component\Form\ButtonBuilder;
use Symfony\Component\Form\FormBuilder;

use Symfony\Component\Form\Extension\Core\Type\ButtonType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

/**
 * Class FormActionsTypeTest
 */
#[Group('unit')]
class FormActionsTypeTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    /**
     * @var FormActionsType
     */
    protected $type;

    protected function setUp(): void
    {
        parent::setUp();
        $this->type = new FormActionsType();
    }

    public function testBuildForm()
    {
        $builder = m::mock('Symfony\Component\Form\FormBuilderInterface');

        $input = array(
            'buttons' => array(
                'save' => array('type' => SubmitType::class, 'options' => array('label' => 'button.save')),
                'cancel' => array('type' => ButtonType::class, 'options' => array('label' => 'button.cancel')),
            )
        );

                $builder->shouldReceive('add')
            ->with(m::anyOf('save', 'cancel'), m::anyOf(SubmitType::class, ButtonType::class), m::hasKey('label'))
            ->twice()
            ->andReturnSelf();

        $this->type = new FormActionsType();
        $this->type->buildForm($builder, $input);
    }

    public function testBuildView()
    {
        $view    = m::mock('Symfony\Component\Form\FormView');
        $form    = m::mock('Symfony\Component\Form\FormInterface');
        $button  = m::mock('Symfony\Component\Form\Button');
        $options = array();

        $buttons = array(
            $button,
            $button
        );

        $form->shouldReceive('count')->andReturn(2)->once();
        $form->shouldReceive('all')->andReturn($buttons)->once();

        $this->type = new FormActionsType();
        $this->type->buildView($view, $form, $options);
    }

    public function testBuildViewWithBadField()
    {
        $this->expectException(\InvalidArgumentException::class);

        $view    = m::mock('Symfony\Component\Form\FormView');
        $form    = m::mock('Symfony\Component\Form\FormInterface');
        $button  = m::mock('Symfony\Component\Form\Button');
        $input   = m::mock('Symfony\Component\Form\FormInterface');
        $options = array();

        $buttons = array(
            $button,
            $button,
            $input
        );

        $form->shouldReceive('count')->andReturn(2)->once();
        $form->shouldReceive('all')->andReturn($buttons)->once();

        $this->type = new FormActionsType();
        $this->type->buildView($view, $form, $options);
    }

    public function testConfigureOptions()
    {

        $defaults = array(
            'buttons'        => array(),
            'options'        => array(),
            'mapped'         => false,
        );

        $resolver = m::mock('Symfony\Component\OptionsResolver\OptionsResolver');
        $resolver->shouldReceive('setDefaults')->with($defaults)->once();

        $this->type->configureOptions($resolver);
    }

    public function testGetBlockPrefix()
    {
        $this->assertEquals('form_actions', $this->type->getBlockPrefix());
    }
}

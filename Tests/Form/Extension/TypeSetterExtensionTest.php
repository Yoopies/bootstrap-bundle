<?php

namespace Braincrafted\Bundle\BootstrapBundle\Tests\Form\Extension;

use PHPUnit\Framework\Attributes\Group;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use PHPUnit\Framework\TestCase;

use \Mockery as m;

use Braincrafted\Bundle\BootstrapBundle\Form\Extension\TypeSetterExtension;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\FormView;

/**
 * TypeSetterExtensionTest
 */
#[Group('unit')]
class TypeSetterExtensionTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    /** @var TypeSetterExtension */
    private $extension;

    protected function setUp(): void
    {
        $this->extension = new TypeSetterExtension;
    }

    public function testBuildView()
    {
        $view = new FormView();
        $type = m::mock('Symfony\Component\Form\ResolvedFormTypeInterface');
        $type->shouldReceive('getBlockPrefix')->andReturn('text');
        $config = m::mock('Symfony\Component\Form\FormConfigInterface');
        $config->shouldReceive('getType')->andReturn($type);
        $form = m::mock('Symfony\Component\Form\FormInterface');
        $form->shouldReceive('getConfig')->andReturn($config);

        $this->extension->buildView($view, $form, array());

        $this->assertSame('text', $view->vars['original_type']);
    }

    public function testGetExtendedTypes()
    {
        $this->assertSame([FormType::class], TypeSetterExtension::getExtendedTypes());
    }
}

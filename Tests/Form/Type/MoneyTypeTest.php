<?php

namespace Braincrafted\Bundle\BootstrapBundle\Tests\Type;

use PHPUnit\Framework\Attributes\Group;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use PHPUnit\Framework\Attributes\RequiresPhpExtension;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\FormView;

use \Mockery as m;

use Braincrafted\Bundle\BootstrapBundle\Form\Type\MoneyType;

/**
 * MoneyTypeTest
 */
#[Group('unit')]
class MoneyTypeTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    /** @var MoneyType */
    private $type;

    protected function setUp(): void
    {
        $this->type = new MoneyType;
    }

    public function testBuildViewLeftSide(): void
    {
        $view = new FormView();
        $form = m::mock('Symfony\Component\Form\FormInterface');

        $default = \Locale::getDefault();
        \Locale::setDefault('en');
        try {
            $this->type->buildView($view, $form, array('currency' => 'EUR'));
        } finally {
            \Locale::setDefault($default);
        }

        $this->assertSame('{{ tag_start }}€{{ tag_end }} {{ widget }}', $view->vars['money_pattern']);
    }

    #[RequiresPhpExtension('intl')]
    public function testBuildViewRightSide(): void
    {
        $view = new FormView();
        $form = m::mock('Symfony\Component\Form\FormInterface');

        $default = \Locale::getDefault();
        \Locale::setDefault('fr-CA');
        try {
            $this->type->buildView($view, $form, array('currency' => 'EUR'));
        } finally {
            \Locale::setDefault($default);
        }

        $this->assertSame('{{ widget }} {{ tag_start }}€{{ tag_end }}', $view->vars['money_pattern']);
    }

    public function testGetPatternEmpty(): void
    {
        $view = new FormView();
        $form = m::mock('Symfony\Component\Form\FormInterface');

        $this->type->buildView($view, $form, array('currency' => null));

        $this->assertSame('{{ widget }}', $view->vars['money_pattern']);
    }

    public function testGetBlockPrefix()
    {
        $this->assertEquals('money', $this->type->getBlockPrefix());
    }
}

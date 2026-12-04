<?php
/**
 * This file is part of BraincraftedBootstrapBundle.
 *
 * (c) 2012-2013 by Florian Eckerstorfer
 */

namespace Braincrafted\Bundle\BootstrapBundle\Tests\Twig;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

use Braincrafted\Bundle\BootstrapBundle\Twig\BootstrapFormExtension;

/**
 * BootstrapFormExtensionTest
 *
 * This test is only useful if you consider that it will be run by Travis on every supported PHP
 * configuration. We live in a world where should not have too manually test every commit with every
 * version of PHP. And I know exactly that I will commit short array syntax all the time and break
 * compatibility with PHP 5.3
 *
 * @category   Test
 * @package    BraincraftedBootstrapBundle
 * @subpackage Twig
 * @author     Florian Eckerstorfer <florian@eckerstorfer.co>
 * @copyright  2012-2013 Florian Eckerstorfer
 * @license    http://opensource.org/licenses/MIT The MIT License
 * @link       http://bootstrap.braincrafted.com Bootstrap for Symfony2
 */
#[Group('unit')]
class BootstrapFormExtensionTest extends TestCase
{
    /** @var BootstrapFormExtension */
    private $extension;

    /**
     * Set up
     */
    protected function setUp(): void
    {
        $this->extension = new BootstrapFormExtension();
    }

    public function testGetFunctions()
    {
        $this->assertCount(16, $this->extension->getFunctions());
    }

    public function testSetStyleGetStyle()
    {
        $this->extension->setStyle('inline');
        $this->assertEquals('inline', $this->extension->getStyle());
    }

    public function testSetColSizeGetColSize()
    {
        $this->extension->setColSize('sm');
        $this->assertEquals('sm', $this->extension->getColSize());
    }

    public function testSetWidgetColGetWidgetCol()
    {
        $this->extension->setWidgetCol(5);
        $this->assertEquals(5, $this->extension->getWidgetCol());
    }

    public function testSetLabelColGetLabelCol()
    {
        $this->extension->setLabelCol(4);
        $this->assertEquals(4, $this->extension->getLabelCol());
    }

    public function testSetSimpleColGetSimpleCol()
    {
        $this->extension->setSimpleCol(8);
        $this->assertEquals(8, $this->extension->getSimpleCol());
    }

    public function testBackupFormSettingsRestoreFormSettings()
    {
        $this->extension->setStyle('horizontal');
        $this->extension->setColSize('sm');
        $this->extension->setWidgetCol(1);
        $this->extension->setLabelCol(2);
        $this->extension->setSimpleCol(3);

        $this->extension->backupFormSettings();

        $this->extension->setStyle('inline');
        $this->extension->setColSize('lg');
        $this->extension->setWidgetCol(4);
        $this->extension->setLabelCol(5);
        $this->extension->setSimpleCol(6);

        $this->extension->restoreFormSettings();

        $this->assertEquals('horizontal', $this->extension->getStyle());
        $this->assertEquals('sm', $this->extension->getColSize());
        $this->assertEquals(1, $this->extension->getWidgetCol());
        $this->assertEquals(2, $this->extension->getLabelCol());
        $this->assertEquals(3, $this->extension->getSimpleCol());

        // Nothing happens if we try to restore form settings but none exist
        $this->extension->restoreFormSettings();
    }
}

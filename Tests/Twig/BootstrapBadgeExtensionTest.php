<?php
/**
 * This file is part of BraincraftedBootstrapBundle.
 *
 * (c) 2012-2013 by Florian Eckerstorfer
 */

namespace Braincrafted\Bundle\BootstrapBundle\Tests\Twig;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

use Braincrafted\Bundle\BootstrapBundle\Twig\BootstrapBadgeExtension;

/**
 * BootstrapBadgeExtensionTest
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
class BootstrapBadgeExtensionTest extends TestCase
{
    /** @var BootstrapBadgeExtension */
    private $extension;

    /**
     * Set up
     */
    protected function setUp(): void
    {
        $this->extension = new BootstrapBadgeExtension();
    }

    public function testGetFunctions()
    {
        $this->assertCount(1, $this->extension->getFunctions());
    }

    public function testBadgeFunction()
    {
        $this->assertEquals(
            '<span class="badge">Hello World</span>',
            $this->extension->badgeFunction('Hello World'),
            '->badgeFunction() returns the HTML code for the given badge.'
        );
    }
}

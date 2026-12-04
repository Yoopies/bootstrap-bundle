<?php

namespace Braincrafted\Bundle\BootstrapBundle\Tests\Session;

use PHPUnit\Framework\Attributes\Group;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use PHPUnit\Framework\TestCase;

use \Mockery as m;

use Braincrafted\Bundle\BootstrapBundle\Session\FlashMessage;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

/**
 * FlashMessageTest
 */
#[Group('unit')]
class FlashMessageTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    /** @var \Symfony\Component\HttpFoundation\Session\Session|\Mockery\MockInterface */
    private $session;

    /** @var \Symfony\Component\HttpFoundation\Session\Flash\FlashBagInterface|\Mockery\MockInterface */
    private $flashBag;

    /** @var FlashMessage */
    private $flash;

    protected function setUp(): void
    {
        $this->flashBag = m::mock('Symfony\Component\HttpFoundation\Session\Flash\FlashBagInterface');
        $this->session = m::mock('Symfony\Component\HttpFoundation\Session\Session');
        $this->session
            ->shouldReceive('getFlashBag')
            ->withNoArgs()
            ->atLeast()->once()
            ->andReturn($this->flashBag);

        $this->flash = new FlashMessage($this->createRequestStack($this->session));
    }

    /**
     * Tests the alert() method.
     *
     */
    public function testAlert()
    {
        $this->flashBag
            ->shouldReceive('add')
            ->with('alert', 'Foobar Alert')
            ->once();

        $this->flash->alert('Foobar Alert');
    }

    /**
     * Tests the error() method.
     *
     */
    public function testError()
    {
        $this->flashBag
            ->shouldReceive('add')
            ->with('danger', 'Foobar Error')
            ->once();

        $this->flash->error('Foobar Error');
    }

    /**
     * Tests the danger() method.
     *
     */
    public function testDanger()
    {
        $this->flashBag
            ->shouldReceive('add')
            ->with('danger', 'Foobar Error')
            ->once();

        $this->flash->danger('Foobar Error');
    }

    /**
     * Tests the info() method.
     *
     */
    public function testInfo()
    {
        $this->flashBag
            ->shouldReceive('add')
            ->with('info', 'Foobar Info')
            ->once();

        $this->flash->info('Foobar Info');
    }

    /**
     * Tests the success() method.
     *
     */
    public function testSuccess()
    {
        $this->flashBag
            ->shouldReceive('add')
            ->with('success', 'Foobar Success')
            ->once();

        $this->flash->success('Foobar Success');
    }

    public function testReset(): void
    {
        $this->flashBag->shouldReceive('clear')->once();

        $this->flash->reset();
    }

    public function testThrowsWhenSessionHasNoFlashBag(): void
    {
        $this->session->shouldReceive('getFlashBag')->byDefault();
        $this->session->getFlashBag();

        $flash = new FlashMessage($this->createRequestStack(m::mock(SessionInterface::class)));

        $this->expectException(\LogicException::class);

        $flash->info('Foobar Info');
    }

    private function createRequestStack(SessionInterface $session): RequestStack
    {
        $request = new Request();
        $request->setSession($session);

        $requestStack = new RequestStack();
        $requestStack->push($request);

        return $requestStack;
    }
}

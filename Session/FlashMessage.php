<?php
/**
 * This file is part of BraincraftedBootstrapBundle.
 *
 * (c) 2012-2013 by Florian Eckerstorfer
 */

namespace Braincrafted\Bundle\BootstrapBundle\Session;

use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\FlashBagAwareSessionInterface;
use Symfony\Component\HttpFoundation\Session\Flash\FlashBagInterface;

/**
 * FlashMessage
 *
 * @package    BraincraftedBootstrapBundle
 * @subpackage Session
 * @author     Florian Eckerstorfer <florian@eckerstorfer.co>
 * @copyright  2012-2013 Florian Eckerstorfer
 * @license    http://opensource.org/licenses/MIT The MIT License
 * @link       http://bootstrap.braincrafted.com Bootstrap for Symfony2
 */
class FlashMessage
{
    public function __construct(private readonly RequestStack $requestStack)
    {
    }

    /**
     * Sets an alert message.
     *
     * @param string $message The message
     */
    public function alert(string $message): void
    {
        $this->getFlashBag()->add('alert', $message);
    }

    /**
     * Alias for `danger()`.
     *
     * @param string $message The message
     */
    public function error(string $message): void
    {
        $this->danger($message);
    }

    /**
     * Sets a danger message.
     *
     * @param string $message
     */
    public function danger(string $message): void
    {
        $this->getFlashBag()->add('danger', $message);
    }

    /**
     * Sets an info message.
     *
     * @param string $message The message
     */
    public function info(string $message): void
    {
        $this->getFlashBag()->add('info', $message);
    }

    /**
     * Sets a success message.
     *
     * @param string $message The message
     */
    public function success(string $message): void
    {
        $this->getFlashBag()->add('success', $message);
    }

    /**
     * Resets the flash bag.
     */
    public function reset(): void
    {
        $this->getFlashBag()->clear();
    }

    private function getFlashBag(): FlashBagInterface
    {
        $session = $this->requestStack->getSession();

        if (!$session instanceof FlashBagAwareSessionInterface) {
            throw new \LogicException(sprintf('The session must implement "%s" to use flash messages.', FlashBagAwareSessionInterface::class));
        }

        return $session->getFlashBag();
    }
}

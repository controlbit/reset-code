<?php

declare(strict_types=1);

namespace ControlBit\ResetCode;

use ControlBit\ResetCode\DependencyInjection\Extension;
use Doctrine\Bundle\DoctrineBundle\DoctrineBundle;
use Symfony\Component\DependencyInjection\Extension\ExtensionInterface;
use Symfony\Component\DependencyInjection\Kernel\RequiredBundle;
use Symfony\Component\HttpKernel\Bundle\Bundle;

#[RequiredBundle(ResetCode::class)]
final class ResetCode extends Bundle
{
    public function getNamespace(): string
    {
        return 'reset_code';
    }

    public function getContainerExtension(): ExtensionInterface
    {
        return new Extension();
    }
}
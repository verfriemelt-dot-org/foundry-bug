<?php namespace App;

use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\HttpKernel\KernelInterface;

final class Kernel extends \Symfony\Component\HttpKernel\Kernel {
    use MicroKernelTrait;
}

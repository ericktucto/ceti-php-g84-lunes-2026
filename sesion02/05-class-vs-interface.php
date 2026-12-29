<?php declare(strict_types=1);

class Usuario
{}

/*
abstract class Premium
{}
abstract class Loginable
{}

class Cliente extends Premium, Loginable
{

}
*/

interface Premium
{
    public function beneficios(): void;
}

interface Loginable
{
    public function sesion(): void;
}

class Cliente extends Usuario implements Premium, Loginable
{
    #[Override]
    public function beneficios(): void
    {
        throw new \Exception('Not implemented');
    }

    #[Override]
    public function sesion(): void
    {
        throw new \Exception('Not implemented');
    }
}

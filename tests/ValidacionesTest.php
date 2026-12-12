<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../includes/validaciones.php';

final class ValidacionesTest extends TestCase
{
    public function testLargoTexto(): void
    {
        self::assertSame(4, largoTexto('José'));
        self::assertSame(0, largoTexto(''));
    }

    public function testPrimerError(): void
    {
        self::assertSame('Error', primerError(['', 'Error', 'Otro']));
        self::assertSame('', primerError(['', '']));
    }

    public function testValidarTexto(): void
    {
        self::assertSame('', validarTexto('Hola', 'Texto', 2, 10));
        self::assertNotSame('', validarTexto('', 'Texto', 2, 10));
        self::assertNotSame('', validarTexto('A', 'Texto', 2, 10));
        self::assertNotSame('', validarTexto(str_repeat('a', 11), 'Texto', 2, 10));
        self::assertSame('', validarTexto('', 'Texto', 2, 10, false));
    }

    public function testValidarNombrePersona(): void
    {
        self::assertSame('', validarNombrePersona('José María', 'Nombre'));
        self::assertSame('', validarNombrePersona('Patiño', 'Apellido'));
        self::assertNotSame('', validarNombrePersona('Juan123', 'Nombre'));
        self::assertNotSame('', validarNombrePersona('A', 'Nombre'));
    }

    public function testValidarUsuario(): void
    {
        self::assertSame('', validarUsuario('usuario_123'));
        self::assertSame('', validarUsuario('usuario.test'));
        self::assertNotSame('', validarUsuario('ab'));
        self::assertNotSame('', validarUsuario('usuario test'));
        self::assertNotSame('', validarUsuario(str_repeat('a', 31)));
    }

    public function testValidarEmail(): void
    {
        self::assertSame('', validarEmail('usuario@example.com'));
        self::assertNotSame('', validarEmail('correo-invalido'));
        self::assertNotSame('', validarEmail(''));
        self::assertNotSame('', validarEmail(str_repeat('a', 101) . '@example.com'));
    }

    public function testNormalizarCelular(): void
    {
        self::assertSame('3001234567', normalizarCelular('3001234567'));
        self::assertSame('3001234567', normalizarCelular('+57 300 123 4567'));
        self::assertSame('3001234567', normalizarCelular('300-123-4567'));
        self::assertSame('', normalizarCelular('1234567890'));
    }

    public function testFormatoWhatsapp(): void
    {
        self::assertSame('573001234567', formatoWhatsapp('3001234567'));
        self::assertSame('', formatoWhatsapp('123'));
    }

    public function testValidarCelular(): void
    {
        self::assertSame('', validarCelular('3001234567', true));
        self::assertSame('', validarCelular('', false));
        self::assertNotSame('', validarCelular('', true));
        self::assertNotSame('', validarCelular('12345', true));
    }

    public function testValidarPassword(): void
    {
        self::assertSame('', validarPassword('123456', '123456'));
        self::assertNotSame('', validarPassword('12345', '12345'));
        self::assertNotSame('', validarPassword('123456', '654321'));
        self::assertNotSame('', validarPassword('', ''));
        self::assertSame('', validarPassword(str_repeat('a', 72), str_repeat('a', 72)));
        self::assertNotSame('', validarPassword(str_repeat('a', 73), str_repeat('a', 73)));
    }

    public function testParsearPrecio(): void
    {
        self::assertSame(45000.0, parsearPrecio('45000'));
        self::assertSame(45000.0, parsearPrecio('45.000'));
        self::assertSame(45000.0, parsearPrecio('$ 45.000'));
        self::assertSame(45000.50, parsearPrecio('45000,50'));
        self::assertSame(45000.50, parsearPrecio('45000.50'));
        self::assertNull(parsearPrecio('abc'));
    }

    public function testValidarPrecio(): void
    {
        self::assertSame('', validarPrecio('45000'));
        self::assertSame('', validarPrecio('0,50'));
        self::assertSame('', validarPrecio('99999999'));
        self::assertNotSame('', validarPrecio('100000000'));
        self::assertNotSame('', validarPrecio('0'));
        self::assertNotSame('', validarPrecio('-100'));
        self::assertNotSame('', validarPrecio('abc'));
        self::assertNotSame('', validarPrecio(''));
    }

    public function testListaFotos(): void
    {
        self::assertSame(
            ['https://example.com/a.jpg', 'https://example.com/b.jpg'],
            listaFotos('https://example.com/a.jpg, , https://example.com/b.jpg')
        );
        self::assertSame([], listaFotos(''));
    }

    public function testValidarFotos(): void
    {
        self::assertSame('', validarFotos('https://example.com/foto.jpg'));
        self::assertSame('', validarFotos(''));
        self::assertNotSame('', validarFotos('imagen.jpg'));
        self::assertNotSame('', validarFotos('ftp://example.com/foto.jpg'));
    }

    public function testValidarCategoria(): void
    {
        $categorias = [
            ['idcategoria' => 1],
            ['idcategoria' => '2']
        ];

        self::assertSame('', validarCategoria(1, $categorias));
        self::assertSame('', validarCategoria(2, $categorias));
        self::assertNotSame('', validarCategoria(99, $categorias));
    }

    public function testDiasValidos(): void
    {
        self::assertSame('LUN,VIE', diasValidos([
            'VIE' => true,
            'LUN' => true,
            'MAR' => false,
            'INVALIDO' => true
        ]));
        self::assertSame('', diasValidos([]));
    }

    public function testValidarHorario(): void
    {
        self::assertSame('', validarHorario('08:00', '18:00', ''));
        self::assertNotSame('', validarHorario('18:00', '08:00', ''));
        self::assertNotSame('', validarHorario('08:00', '08:00', ''));
        self::assertNotSame('', validarHorario('25:00', '18:00', ''));
        self::assertNotSame('', validarHorario('08:00', '18:00', str_repeat('a', 51)));
    }

    public function testValidarDatosRegistro(): void
    {
        $datos = [
            'primerNombre' => 'Juan',
            'primerApellido' => 'Patiño',
            'username' => 'usuario123',
            'email' => 'usuario@example.com',
            'celular' => '3001234567',
            'password' => '123456',
            'confirmPassword' => '123456'
        ];

        self::assertSame('', validarDatosRegistro($datos));
        $datos['email'] = 'invalido';
        self::assertNotSame('', validarDatosRegistro($datos));
    }

    public function testValidarDatosPerfil(): void
    {
        $datos = [
            'primerNombre' => 'Juan',
            'primerApellido' => 'Patiño',
            'direccion' => 'Calle 10 # 20-30'
        ];

        self::assertSame('', validarDatosPerfil($datos));
        $datos['direccion'] = 'abc';
        self::assertNotSame('', validarDatosPerfil($datos));
    }

    public function testValidarDatosLocal(): void
    {
        $datos = [
            'nomLocal' => 'Tienda de ropa',
            'urlWhatsapp' => '3001234567'
        ];

        self::assertSame('', validarDatosLocal($datos));
        $datos['urlWhatsapp'] = '';
        self::assertNotSame('', validarDatosLocal($datos));
    }

    public function testCorreoDeContactoDelLocal(): void
    {
        // #111: el correo es opcional, pero si se escribe debe ser válido
        $datos = ['nomLocal' => 'Tienda de ropa', 'urlWhatsapp' => '3001234567'];

        $datos['infoContacto'] = 'ventas@milocal.com';
        self::assertSame('', validarDatosLocal($datos));

        $datos['infoContacto'] = '';
        self::assertSame('', validarDatosLocal($datos));

        $datos['infoContacto'] = 'ventas@';
        self::assertStringContainsString('correo de contacto válido', validarDatosLocal($datos));

        $datos['infoContacto'] = str_repeat('a', 190) . '@milocal.com';
        self::assertStringContainsString('200 caracteres', validarDatosLocal($datos));
    }

    public function testValidarDatosProducto(): void
    {
        $datos = [
            'nomProducto' => 'Camiseta',
            'precio' => '45000',
            'seccion' => 'Ofertas',
            'fotosUrl' => 'https://example.com/foto.jpg'
        ];

        self::assertSame('', validarDatosProducto($datos));

        $datos['seccion'] = 'Invalida';
        self::assertNotSame('', validarDatosProducto($datos));

        $datos['seccion'] = 'Ofertas';
        $datos['precio'] = '-100';
        self::assertNotSame('', validarDatosProducto($datos));
    }
}

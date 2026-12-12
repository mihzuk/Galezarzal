<?php

use PHPUnit\Framework\TestCase;

if (!defined('BASE_PATH')) {
    define('BASE_PATH', '/galezarzal');
}

require_once __DIR__ . '/../includes/subidas.php';
require_once __DIR__ . '/../includes/validaciones.php';

/** Fotos subidas reducidas a 1200 px y calidad 80 (#68). */
final class SubidasTest extends TestCase
{
    private string $carpeta;

    protected function setUp(): void
    {
        $this->carpeta = sys_get_temp_dir() . '/galezarzal-subidas-' . bin2hex(random_bytes(4));
        mkdir($this->carpeta);
    }

    protected function tearDown(): void
    {
        array_map('unlink', glob($this->carpeta . '/*') ?: []);
        rmdir($this->carpeta);
    }

    private function crearImagen(int $ancho, int $alto, string $tipo = 'jpg'): string
    {
        $imagen = imagecreatetruecolor($ancho, $alto);
        imagefill($imagen, 0, 0, imagecolorallocate($imagen, 200, 60, 80));
        $ruta = $this->carpeta . '/origen.' . $tipo;
        $tipo === 'png' ? imagepng($imagen, $ruta) : imagejpeg($imagen, $ruta, 95);
        return $ruta;
    }

    public function testFotoHorizontalGrandeQuedaDe1200(): void
    {
        self::assertSame([1200, 900], medidasReducidas(4000, 3000));
    }

    public function testFotoVerticalGrandeQuedaDe1200DeAlto(): void
    {
        self::assertSame([900, 1200], medidasReducidas(3000, 4000));
    }

    public function testFotoPequenaNoSeAgranda(): void
    {
        self::assertSame([800, 600], medidasReducidas(800, 600));
    }

    public function testSubirUnaFotoGrande(): void
    {
        $destino = $this->carpeta . '/reducida.jpg';

        self::assertSame('', guardarFotoReducida($this->crearImagen(4000, 3000), $destino));

        $info = getimagesize($destino);
        self::assertSame(1200, $info[0]);
        self::assertSame(900, $info[1]);
        self::assertSame(IMAGETYPE_JPEG, $info[2]);
    }

    public function testUnPngSeGuardaComoJpeg(): void
    {
        $destino = $this->carpeta . '/reducida.jpg';

        self::assertSame('', guardarFotoReducida($this->crearImagen(1600, 1600, 'png'), $destino));

        $info = getimagesize($destino);
        self::assertSame([1200, 1200, IMAGETYPE_JPEG], [$info[0], $info[1], $info[2]]);
    }

    public function testUnArchivoQueNoEsImagenSeRechaza(): void
    {
        $origen = $this->carpeta . '/foto.jpg';
        file_put_contents($origen, '<?php echo "hola"; ?>');
        $destino = $this->carpeta . '/reducida.jpg';

        self::assertSame('La foto debe ser una imagen JPG, PNG o WebP.', guardarFotoReducida($origen, $destino));
        self::assertFileDoesNotExist($destino);
    }

    public function testSinFotoElegidaNoHaceNada(): void
    {
        self::assertSame(['ruta' => '', 'error' => ''], subirFotoProducto(null));
        self::assertSame(['ruta' => '', 'error' => ''], subirFotoProducto(['error' => UPLOAD_ERR_NO_FILE]));
    }

    public function testFotoDeMasDe8MbSeRechaza(): void
    {
        $resultado = subirFotoProducto(['error' => UPLOAD_ERR_INI_SIZE, 'size' => 0, 'tmp_name' => '']);

        self::assertSame('La foto pesa más de 8 MB. Elige una más liviana.', $resultado['error']);
    }

    public function testLaRutaDeUnaFotoSubidaEsValida(): void
    {
        $ruta = 'uploads/productos/' . str_repeat('a1', 16) . '.jpg';

        self::assertSame('', validarFotos($ruta . ', https://example.com/foto.jpg'));
        self::assertSame('/galezarzal/' . $ruta, resolverImagenProducto($ruta));
    }

    public function testNoSeAceptanOtrasRutasDelServidor(): void
    {
        foreach (['uploads/productos/../../includes/config.php', 'uploads/productos/x.php', 'includes/config.php'] as $ruta) {
            self::assertNotSame('', validarFotos($ruta), $ruta);
            self::assertSame('', resolverImagenProducto($ruta), $ruta);
        }
    }
}

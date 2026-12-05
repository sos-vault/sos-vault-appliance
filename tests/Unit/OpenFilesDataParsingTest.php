<?php

use App\Providers\DataTools;
use Illuminate\Support\Facades\File;

/**
 * DataTools::getOpenFilesData() parses sos_commands/process/lsof_M_-n_-l_-c.
 * On ALT Linux (lsof 4.99) sos's -M flag is rejected, so the file holds only
 * lsof's usage text; that used to be parsed as process rows ("4.99.6" became a
 * PID) and the Summary tool crashed with "Undefined property: stdClass::$4.99.6".
 */
function openFilesDataFor(string $lsofOutput): mixed
{
    $dir = sys_get_temp_dir().'/lsof-parse-'.bin2hex(random_bytes(6));
    File::ensureDirectoryExists("{$dir}/sos_commands/process");
    file_put_contents("{$dir}/sos_commands/process/lsof_M_-n_-l_-c", $lsofOutput);

    $dtools = Mockery::mock(DataTools::class)->makePartial()->shouldAllowMockingProtectedMethods();
    $dtools->shouldReceive('readFileContents')->andReturn(explode("\n", $lsofOutput));

    $reflection = new ReflectionClass(DataTools::class);
    foreach (['path' => $dir, 'cached' => 0] as $property => $value) {
        $reflection->getProperty($property)->setValue($dtools, $value);
    }

    try {
        return $dtools->getOpenFilesData();
    } finally {
        File::deleteDirectory($dir);
    }
}

it('returns no open-file rows when lsof only printed its usage text (ALT Linux)', function () {
    $usage = <<<'TXT'
lsof: illegal option character: M
lsof 4.99.6
 latest revision: https://github.com/lsof-org/lsof
 latest FAQ: https://github.com/lsof-org/lsof/blob/master/00FAQ
 latest (non-formatted) man page: https://github.com/lsof-org/lsof/blob/master/Lsof.8
 usage: [-?abhHKlnNoOPRtUvVX] [+|-c c] [+|-d s] [+D D] [+|-E] [+|-e s] [+|-f[gG]]
 [-F [f]] [-g [s]] [-i [i]] [+|-L [l]] [+m [m]] [-o [o]] [-p s]
 [+|-r [t]] [-s [p:s]] [-S [t]] [-T [t]] [-u s] [+|-w] [-x [fl]] [--] [names]
Use the ``-h'' option to get more help information.
TXT;

    expect(openFilesDataFor($usage))->toBe([]);
});

it('still parses normal lsof output into per-process rows', function () {
    $lsof = <<<'TXT'
COMMAND       PID     USER   FD      TYPE             DEVICE   SIZE/OFF       NODE NAME
systemd         1        0  cwd       DIR                8,1       4096          2 /
systemd         1        0  txt       REG                8,1      98232      19585 /usr/lib/systemd/systemd
sshd          812        0  txt       REG                8,1     950104    1234567 /usr/sbin/sshd
TXT;

    $rows = collect(openFilesDataFor($lsof))->keyBy('PID');

    expect($rows->keys()->all())->toBe([1, 812])
        ->and($rows['1']->FILES)->toBe(2)
        ->and($rows['1']->COMMAND)->toBe('systemd')
        ->and($rows['812']->LSOF_FILENAMES)->toBe('/usr/sbin/sshd');
});

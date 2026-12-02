<?php declare(strict_types=1);

use STDW\Support\Base64;
use STDW\Support\Date;
use STDW\Support\FileSystem;
use STDW\Support\Password;
use STDW\Support\Str;

test('base64 decode rejects invalid characters', function () {
    expect(Base64::decode('%%%%'))->toBeFalse();
});

test('password verify rejects malformed hashes', function () {
    expect(Password::verify('secret', 'not-a-hash'))->toBeFalse();
});

test('password upgrade rejects invalid credentials', function () {
    expect(Password::upgrade('wrong', 'not-a-hash'))->toBeNull();
});

test('date rejects invalid timezones', function () {
    Date::withTimezone('Invalid/Timezone', fn () => null);
})->throws(InvalidArgumentException::class);

test('mask rejects invalid UTF-8 input', function () {
    expect(Str::mask('##', "\xFF"))->toBeNull();
});

test('rrmdir does not follow symlink targets', function () {
    $base = sys_get_temp_dir() . '/support_security_symlink_' . uniqid();
    $outside = sys_get_temp_dir() . '/support_security_target_' . uniqid();
    mkdir($base);
    file_put_contents($outside, 'keep');

    if (@symlink($outside, $base . '/link') === false) {
        FileSystem::rrmdir($base);
        unlink($outside);
        $this->markTestSkipped('Symlinks are not available');
    }

    expect(FileSystem::rrmdir($base))->toBeTrue()
        ->and(file_get_contents($outside))->toBe('keep');

    unlink($outside);
});

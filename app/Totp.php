<?php
declare(strict_types=1);

final class Totp
{
    private const BASE32_ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    public static function randomBase32(int $length = 32): string
    {
        $out = '';
        $max = strlen(self::BASE32_ALPHABET) - 1;
        for ($i = 0; $i < $length; $i++) {
            $out .= self::BASE32_ALPHABET[random_int(0, $max)];
        }
        return $out;
    }

    public static function base32Decode(string $b32): string
    {
        $b32 = strtoupper(preg_replace('/[^A-Z2-7]/i', '', $b32) ?? '');
        if ($b32 === '') {
            return '';
        }
        $buffer = 0;
        $bitsLeft = 0;
        $output = '';
        $len = strlen($b32);
        for ($i = 0; $i < $len; $i++) {
            $val = strpos(self::BASE32_ALPHABET, $b32[$i]);
            if ($val === false) {
                continue;
            }
            $buffer = ($buffer << 5) | $val;
            $bitsLeft += 5;
            if ($bitsLeft >= 8) {
                $bitsLeft -= 8;
                $output .= chr(($buffer >> $bitsLeft) & 0xFF);
            }
        }
        return $output;
    }

    public static function at(string $secret, ?int $timestamp = null, int $period = 30, int $digits = 6): string
    {
        $ts = $timestamp ?? time();
        $counter = intdiv($ts, $period);
        $key = self::base32Decode($secret);
        $binCounter = pack('J', $counter);
        $hash = hash_hmac('sha1', $binCounter, $key, true);
        $offset = ord($hash[strlen($hash) - 1]) & 0x0F;
        $binary = (
            ((ord($hash[$offset]) & 0x7F) << 24) |
            ((ord($hash[$offset + 1]) & 0xFF) << 16) |
            ((ord($hash[$offset + 2]) & 0xFF) << 8) |
            (ord($hash[$offset + 3]) & 0xFF)
        );
        $otp = $binary % (10 ** $digits);
        return str_pad((string)$otp, $digits, '0', STR_PAD_LEFT);
    }

    public static function verify(string $secret, string $code, int $validWindow = 1, int $period = 30, int $digits = 6): bool
    {
        $clean = preg_replace('/\s+/', '', trim($code)) ?? '';
        if (!preg_match('/^\d{' . $digits . '}$/', $clean)) {
            return false;
        }
        $now = time();
        for ($i = -$validWindow; $i <= $validWindow; $i++) {
            $candidate = self::at($secret, $now + ($i * $period), $period, $digits);
            if (hash_equals($candidate, $clean)) {
                return true;
            }
        }
        return false;
    }

    public static function provisioningUri(string $secret, string $name, string $issuer = 'NOHU Cyber-Hub'): string
    {
        $label = rawurlencode($issuer) . ':' . rawurlencode($name);
        $query = http_build_query([
            'secret' => $secret,
            'issuer' => $issuer,
        ], '', '&', PHP_QUERY_RFC3986);
        return 'otpauth://totp/' . $label . '?' . $query;
    }
}

<?php
declare(strict_types=1);

/**
 * Pure-PHP QR Code encoder (ISO/IEC 18004, Byte Mode, ECC-L, Versions 1..10)
 * Outputs a crisp SVG Data URI (no GD dependency required).
 */
final class QrCode
{
    // Version => [totalDataCodewords_L, ecCodewordsPerBlock_L, blocksGroup1, dataCodewordsGroup1, blocksGroup2, dataCodewordsGroup2, alignmentCenters]
    private const SPECS = [
        1  => [19,  7,  1, 19, 0,  0, []],
        2  => [34,  10, 1, 34, 0,  0, [6, 18]],
        3  => [55,  15, 1, 55, 0,  0, [6, 22]],
        4  => [80,  20, 1, 80, 0,  0, [6, 26]],
        5  => [108, 26, 1, 108, 0, 0, [6, 30]],
        6  => [136, 18, 2, 68, 0,  0, [6, 34]],
        7  => [156, 20, 2, 78, 0,  0, [6, 22, 38]],
        8  => [194, 24, 2, 97, 0,  0, [6, 24, 42]],
        9  => [232, 30, 2, 116, 0, 0, [6, 26, 46]],
        10 => [274, 18, 2, 68, 2, 69, [6, 28, 50]],
    ];

    private const VERSION_INFO = [
        7 => 0x07C94,
        8 => 0x085BC,
        9 => 0x09A99,
        10 => 0x0A4D3,
    ];

    private static array $gfExp = [];
    private static array $gfLog = [];

    public static function svgDataUri(string $text, string $fg = '#020617', string $bg = '#ffffff', int $border = 2): string
    {
        $matrix = self::encode($text);
        $size = count($matrix);
        $dim = $size + $border * 2;

        $rects = [];
        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x < $size; $x++) {
                if ($matrix[$y][$x] === 1) {
                    $px = $x + $border;
                    $py = $y + $border;
                    $rects[] = "<rect x=\"{$px}\" y=\"{$py}\" width=\"1\" height=\"1\"/>";
                }
            }
        }

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $dim . ' ' . $dim . '" shape-rendering="crispEdges">'
            . '<rect width="100%" height="100%" fill="' . htmlspecialchars($bg, ENT_QUOTES) . '"/>'
            . '<g fill="' . htmlspecialchars($fg, ENT_QUOTES) . '">' . implode('', $rects) . '</g>'
            . '</svg>';

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    public static function encode(string $text): array
    {
        self::initGf();

        $bytes = array_values(unpack('C*', $text) ?: []);
        $len = count($bytes);

        $version = 0;
        foreach (self::SPECS as $ver => $spec) {
            $capBits = $spec[0] * 8;
            $countBits = $ver <= 9 ? 8 : 16;
            $neededBits = 4 + $countBits + ($len * 8);
            if ($neededBits <= $capBits) {
                $version = $ver;
                break;
            }
        }
        if ($version === 0) {
            throw new RuntimeException('QR payload too long for Versions 1-10.');
        }

        $spec = self::SPECS[$version];
        $totalDataBytes = $spec[0];
        $ecPerBlock = $spec[1];
        $g1Blocks = $spec[2];
        $g1Data = $spec[3];
        $g2Blocks = $spec[4];
        $g2Data = $spec[5];
        $alignCenters = $spec[6];

        // Build bitstream (Byte mode = 0100)
        $bits = [];
        self::appendBits($bits, 0b0100, 4);
        self::appendBits($bits, $len, $version <= 9 ? 8 : 16);
        foreach ($bytes as $b) {
            self::appendBits($bits, $b, 8);
        }

        $maxBits = $totalDataBytes * 8;
        $termLen = min(4, $maxBits - count($bits));
        self::appendBits($bits, 0, $termLen);
        while (count($bits) % 8 !== 0) {
            $bits[] = 0;
        }

        $dataCodewords = [];
        for ($i = 0; $i < count($bits); $i += 8) {
            $val = 0;
            for ($j = 0; $j < 8; $j++) {
                $val = ($val << 1) | $bits[$i + $j];
            }
            $dataCodewords[] = $val;
        }

        $padBytes = [0xEC, 0x11];
        $padIdx = 0;
        while (count($dataCodewords) < $totalDataBytes) {
            $dataCodewords[] = $padBytes[$padIdx % 2];
            $padIdx++;
        }

        // Split into RS blocks
        $dataBlocks = [];
        $ecBlocks = [];
        $offset = 0;
        for ($b = 0; $b < $g1Blocks; $b++) {
            $slice = array_slice($dataCodewords, $offset, $g1Data);
            $offset += $g1Data;
            $dataBlocks[] = $slice;
            $ecBlocks[] = self::rsCompute($slice, $ecPerBlock);
        }
        for ($b = 0; $b < $g2Blocks; $b++) {
            $slice = array_slice($dataCodewords, $offset, $g2Data);
            $offset += $g2Data;
            $dataBlocks[] = $slice;
            $ecBlocks[] = self::rsCompute($slice, $ecPerBlock);
        }

        // Interleave data + ECC
        $finalBytes = [];
        $maxDataLen = max($g1Data, $g2Data);
        for ($i = 0; $i < $maxDataLen; $i++) {
            foreach ($dataBlocks as $blk) {
                if ($i < count($blk)) {
                    $finalBytes[] = $blk[$i];
                }
            }
        }
        for ($i = 0; $i < $ecPerBlock; $i++) {
            foreach ($ecBlocks as $blk) {
                $finalBytes[] = $blk[$i];
            }
        }

        $finalBits = [];
        foreach ($finalBytes as $b) {
            self::appendBits($finalBits, $b, 8);
        }

        // Initialize matrix
        $size = 17 + 4 * $version;
        $modules = array_fill(0, $size, array_fill(0, $size, 0));
        $isFunc = array_fill(0, $size, array_fill(0, $size, false));

        // Function patterns
        self::drawFinder($modules, $isFunc, 0, 0, $size);
        self::drawFinder($modules, $isFunc, $size - 7, 0, $size);
        self::drawFinder($modules, $isFunc, 0, $size - 7, $size);
        self::drawAlignment($modules, $isFunc, $alignCenters, $size);
        self::drawTiming($modules, $isFunc, $size);

        // Dark module
        $modules[4 * $version + 9][8] = 1;
        $isFunc[4 * $version + 9][8] = true;

        // Reserve format info cells
        self::reserveFormatCells($isFunc, $size);
        if ($version >= 7) {
            self::drawVersionInfo($modules, $isFunc, $version, $size);
        }

        // Place data bits (zigzag)
        $bitIdx = 0;
        $bitTotal = count($finalBits);
        for ($right = $size - 1; $right >= 1; $right -= 2) {
            if ($right === 6) {
                $right = 5;
            }
            for ($vert = 0; $vert < $size; $vert++) {
                $upward = ((($right + 1) & 2) === 0);
                $y = $upward ? ($size - 1 - $vert) : $vert;
                for ($j = 0; $j < 2; $j++) {
                    $x = $right - $j;
                    if (!$isFunc[$y][$x]) {
                        $modules[$y][$x] = ($bitIdx < $bitTotal) ? $finalBits[$bitIdx] : 0;
                        $bitIdx++;
                    }
                }
            }
        }

        // Evaluate all 8 masks
        $bestMask = 0;
        $bestPenalty = PHP_INT_MAX;
        $bestMatrix = $modules;

        for ($mask = 0; $mask < 8; $mask++) {
            $cand = $modules;
            for ($y = 0; $y < $size; $y++) {
                for ($x = 0; $x < $size; $x++) {
                    if (!$isFunc[$y][$x] && self::maskBit($mask, $y, $x)) {
                        $cand[$y][$x] ^= 1;
                    }
                }
            }
            self::drawFormatInfo($cand, $mask, $size);
            $penalty = self::penaltyScore($cand, $size);
            if ($penalty < $bestPenalty) {
                $bestPenalty = $penalty;
                $bestMask = $mask;
                $bestMatrix = $cand;
            }
        }

        return $bestMatrix;
    }

    private static function initGf(): void
    {
        if (self::$gfExp !== []) {
            return;
        }
        $x = 1;
        for ($i = 0; $i < 255; $i++) {
            self::$gfExp[$i] = $x;
            self::$gfLog[$x] = $i;
            $x <<= 1;
            if ($x & 0x100) {
                $x ^= 0x11D;
            }
        }
        for ($i = 255; $i < 512; $i++) {
            self::$gfExp[$i] = self::$gfExp[$i - 255];
        }
    }

    private static function gfMul(int $a, int $b): int
    {
        if ($a === 0 || $b === 0) {
            return 0;
        }
        return self::$gfExp[(self::$gfLog[$a] + self::$gfLog[$b]) % 255];
    }

    private static function rsCompute(array $data, int $ecLen): array
    {
        $gen = [1];
        for ($i = 0; $i < $ecLen; $i++) {
            $next = array_fill(0, count($gen) + 1, 0);
            $root = self::$gfExp[$i];
            for ($j = 0; $j < count($gen); $j++) {
                $next[$j] ^= $gen[$j];
                $next[$j + 1] ^= self::gfMul($gen[$j], $root);
            }
            $gen = $next;
        }

        $res = array_fill(0, $ecLen, 0);
        foreach ($data as $b) {
            $factor = $b ^ $res[0];
            array_shift($res);
            $res[] = 0;
            for ($i = 0; $i < $ecLen; $i++) {
                $res[$i] ^= self::gfMul($gen[$i + 1], $factor);
            }
        }
        return $res;
    }

    private static function appendBits(array &$bits, int $val, int $len): void
    {
        for ($i = $len - 1; $i >= 0; $i--) {
            $bits[] = ($val >> $i) & 1;
        }
    }

    private static function drawFinder(array &$m, array &$f, int $x0, int $y0, int $size): void
    {
        for ($dy = -1; $dy <= 7; $dy++) {
            for ($dx = -1; $dx <= 7; $dx++) {
                $x = $x0 + $dx;
                $y = $y0 + $dy;
                if ($x < 0 || $x >= $size || $y < 0 || $y >= $size) {
                    continue;
                }
                $on = ($dx >= 0 && $dx <= 6 && $dy >= 0 && $dy <= 6) && (
                    $dx === 0 || $dx === 6 || $dy === 0 || $dy === 6 ||
                    ($dx >= 2 && $dx <= 4 && $dy >= 2 && $dy <= 4)
                );
                $m[$y][$x] = $on ? 1 : 0;
                $f[$y][$x] = true;
            }
        }
    }

    private static function drawAlignment(array &$m, array &$f, array $centers, int $size): void
    {
        if (count($centers) < 2) {
            return;
        }
        foreach ($centers as $cy) {
            foreach ($centers as $cx) {
                if (($cx <= 8 && $cy <= 8) || ($cx >= $size - 9 && $cy <= 8) || ($cx <= 8 && $cy >= $size - 9)) {
                    continue;
                }
                for ($dy = -2; $dy <= 2; $dy++) {
                    for ($dx = -2; $dx <= 2; $dx++) {
                        $dist = max(abs($dx), abs($dy));
                        $m[$cy + $dy][$cx + $dx] = ($dist === 2 || $dist === 0) ? 1 : 0;
                        $f[$cy + $dy][$cx + $dx] = true;
                    }
                }
            }
        }
    }

    private static function drawTiming(array &$m, array &$f, int $size): void
    {
        for ($i = 8; $i < $size - 8; $i++) {
            $bit = ($i % 2 === 0) ? 1 : 0;
            if (!$f[6][$i]) {
                $m[6][$i] = $bit;
                $f[6][$i] = true;
            }
            if (!$f[$i][6]) {
                $m[$i][6] = $bit;
                $f[$i][6] = true;
            }
        }
    }

    private static function reserveFormatCells(array &$f, int $size): void
    {
        for ($i = 0; $i <= 8; $i++) {
            if ($i !== 6) {
                $f[8][$i] = true;
                $f[$i][8] = true;
            }
        }
        for ($i = $size - 8; $i < $size; $i++) {
            $f[8][$i] = true;
            $f[$i][8] = true;
        }
    }

    private static function drawVersionInfo(array &$m, array &$f, int $version, int $size): void
    {
        $bits = self::VERSION_INFO[$version] ?? 0;
        for ($i = 0; $i < 18; $i++) {
            $bit = ($bits >> $i) & 1;
            $a = intdiv($i, 3);
            $b = $size - 11 + ($i % 3);
            $m[$a][$b] = $bit;
            $f[$a][$b] = true;
            $m[$b][$a] = $bit;
            $f[$b][$a] = true;
        }
    }

    private static function drawFormatInfo(array &$m, int $mask, int $size): void
    {
        // ECC L = 01 -> 5-bit data = (01 << 3) | mask
        $data = (0b01 << 3) | $mask;
        $rem = $data;
        for ($i = 0; $i < 10; $i++) {
            $rem = ($rem << 1) ^ ((($rem >> 9) & 1) * 0x537);
        }
        $bits = (($data << 10) | $rem) ^ 0x5412;

        // Top-left horizontal & vertical
        for ($i = 0; $i <= 5; $i++) {
            $m[8][$i] = ($bits >> (14 - $i)) & 1;
        }
        $m[8][7] = ($bits >> 8) & 1;
        $m[8][8] = ($bits >> 7) & 1;
        $m[7][8] = ($bits >> 6) & 1;
        for ($i = 9; $i <= 14; $i++) {
            $m[14 - $i][8] = ($bits >> (14 - $i)) & 1;
        }

        // Bottom-left vertical & top-right horizontal
        for ($i = 0; $i <= 7; $i++) {
            $m[8][$size - 1 - $i] = ($bits >> $i) & 1;
        }
        for ($i = 8; $i <= 14; $i++) {
            $m[$size - 15 + $i][8] = ($bits >> $i) & 1;
        }
    }

    private static function maskBit(int $mask, int $y, int $x): bool
    {
        return match ($mask) {
            0 => (($y + $x) % 2) === 0,
            1 => ($y % 2) === 0,
            2 => ($x % 3) === 0,
            3 => (($y + $x) % 3) === 0,
            4 => ((intdiv($y, 2) + intdiv($x, 3)) % 2) === 0,
            5 => ((($y * $x) % 2) + (($y * $x) % 3)) === 0,
            6 => (((($y * $x) % 2) + (($y * $x) % 3)) % 2) === 0,
            7 => (((($y + $x) % 2) + (($y * $x) % 3)) % 2) === 0,
            default => false,
        };
    }

    private static function penaltyScore(array $m, int $size): int
    {
        $penalty = 0;

        // N1: adjacent same-color modules in row/col
        for ($y = 0; $y < $size; $y++) {
            $runColor = $m[$y][0];
            $runLen = 1;
            for ($x = 1; $x < $size; $x++) {
                if ($m[$y][$x] === $runColor) {
                    $runLen++;
                } else {
                    if ($runLen >= 5) {
                        $penalty += 3 + ($runLen - 5);
                    }
                    $runColor = $m[$y][$x];
                    $runLen = 1;
                }
            }
            if ($runLen >= 5) {
                $penalty += 3 + ($runLen - 5);
            }
        }
        for ($x = 0; $x < $size; $x++) {
            $runColor = $m[0][$x];
            $runLen = 1;
            for ($y = 1; $y < $size; $y++) {
                if ($m[$y][$x] === $runColor) {
                    $runLen++;
                } else {
                    if ($runLen >= 5) {
                        $penalty += 3 + ($runLen - 5);
                    }
                    $runColor = $m[$y][$x];
                    $runLen = 1;
                }
            }
            if ($runLen >= 5) {
                $penalty += 3 + ($runLen - 5);
            }
        }

        // N2: 2x2 blocks
        for ($y = 0; $y < $size - 1; $y++) {
            for ($x = 0; $x < $size - 1; $x++) {
                $c = $m[$y][$x];
                if ($c === $m[$y][$x + 1] && $c === $m[$y + 1][$x] && $c === $m[$y + 1][$x + 1]) {
                    $penalty += 3;
                }
            }
        }

        // N3: finder-like pattern 1011101 with 4 white either side
        $p1 = [1, 0, 1, 1, 1, 0, 1, 0, 0, 0, 0];
        $p2 = [0, 0, 0, 0, 1, 0, 1, 1, 1, 0, 1];
        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x <= $size - 11; $x++) {
                $ok1 = true;
                $ok2 = true;
                for ($k = 0; $k < 11; $k++) {
                    if ($m[$y][$x + $k] !== $p1[$k]) $ok1 = false;
                    if ($m[$y][$x + $k] !== $p2[$k]) $ok2 = false;
                }
                if ($ok1 || $ok2) $penalty += 40;
            }
        }
        for ($x = 0; $x < $size; $x++) {
            for ($y = 0; $y <= $size - 11; $y++) {
                $ok1 = true;
                $ok2 = true;
                for ($k = 0; $k < 11; $k++) {
                    if ($m[$y + $k][$x] !== $p1[$k]) $ok1 = false;
                    if ($m[$y + $k][$x] !== $p2[$k]) $ok2 = false;
                }
                if ($ok1 || $ok2) $penalty += 40;
            }
        }

        // N4: dark ratio
        $dark = 0;
        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x < $size; $x++) {
                $dark += $m[$y][$x];
            }
        }
        $total = $size * $size;
        $pct = ($dark * 100) / $total;
        $prev = (int)(floor($pct / 5) * 5);
        $next = $prev + 5;
        $penalty += min((int)(abs($prev - 50) / 5), (int)(abs($next - 50) / 5)) * 10;

        return $penalty;
    }
}

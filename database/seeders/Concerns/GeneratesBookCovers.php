<?php

namespace Database\Seeders\Concerns;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait GeneratesBookCovers
{
    /**
     * Buat sampul buku PNG bergaya SIMPUS dan simpan di disk public.
     *
     * @return string|null Path sampul relatif terhadap disk public.
     */
    private function generateCover(
        string $isbn,
        string $title,
        string $author,
        string $publisher,
        int $year,
        string $categoryName,
        string $topColor,
        string $bottomColor,
        string $accentColor,
    ): ?string {
        if (! function_exists('imagecreatetruecolor')) {
            return null;
        }

        $width = 420;
        $height = 620;
        $image = imagecreatetruecolor($width, $height);
        imagealphablending($image, true);

        [$topR, $topG, $topB] = $this->hexToRgb($topColor);
        [$bottomR, $bottomG, $bottomB] = $this->hexToRgb($bottomColor);
        [$accentR, $accentG, $accentB] = $this->hexToRgb($accentColor);

        // Latar gradasi.
        for ($y = 0; $y < $height; $y++) {
            $ratio = $y / ($height - 1);
            $color = imagecolorallocate(
                $image,
                (int) ($topR + ($bottomR - $topR) * $ratio),
                (int) ($topG + ($bottomG - $topG) * $ratio),
                (int) ($topB + ($bottomB - $topB) * $ratio),
            );
            imageline($image, 0, $y, $width - 1, $y, $color);
        }

        // Elemen dekoratif.
        $glow = imagecolorallocatealpha($image, $accentR, $accentG, $accentB, 95);
        imagefilledellipse($image, 360, 155, 320, 320, $glow);
        imageellipse($image, 360, 155, 320, 320, imagecolorallocatealpha($image, 255, 255, 255, 70));
        imagefilledellipse($image, 40, 455, 250, 250, imagecolorallocatealpha($image, 255, 255, 255, 12));

        $line = imagecolorallocatealpha($image, 255, 255, 255, 65);
        for ($i = 0; $i < 7; $i++) {
            imageline($image, 250 + $i * 34, 0, 60 + $i * 34, 250, $line);
        }

        $accent = imagecolorallocate($image, $accentR, $accentG, $accentB);
        $white = imagecolorallocate($image, 255, 255, 255);
        $muted = imagecolorallocate($image, 199, 210, 254);
        $darkBand = imagecolorallocatealpha($image, 0, 0, 0, 70);

        // Pita bawah untuk identitas buku.
        imagefilledrectangle($image, 0, 520, $width, $height, $darkBand);
        imagefilledrectangle($image, 0, 518, $width, 520, $accent);

        $font = $this->coverFont();
        $bold = $this->coverFont(true);

        // Header.
        imagefilledrectangle($image, 32, 34, 38, 54, $accent);
        $this->drawCoverText($image, 'SIMPUS', 50, 51, 16, $bold ?? $font, $white);
        $this->drawCoverText($image, Str::upper($categoryName), $width - 32, 51, 11, $bold ?? $font, $muted, true);
        imageline($image, 32, 78, $width - 32, 78, imagecolorallocatealpha($image, 255, 255, 255, 45));

        // Judul.
        $lines = $this->wrapCoverText($title, 30, $bold ?? $font, 340);
        $titleY = 168;
        imagefilledrectangle($image, 32, $titleY - 24, 38, $titleY + count($lines) * 42 - 46, $accent);
        foreach ($lines as $index => $line) {
            $this->drawCoverText($image, $line, 52, $titleY + $index * 42, 30, $bold ?? $font, $white);
        }

        // Penulis.
        $this->drawCoverText($image, 'OLEH ' . Str::upper($author), 32, 556, 15, $bold ?? $font, $white);
        $this->drawCoverText($image, $publisher . '  ·  ' . $year, 32, 586, 12, $font, $muted);
        $this->drawCoverText($image, $isbn, $width - 32, 586, 11, $font, $muted, true);

        // Bingkai tipis.
        imagerectangle($image, 14, 14, $width - 15, $height - 15, imagecolorallocatealpha($image, 255, 255, 255, 45));

        ob_start();
        imagepng($image, null, 6);
        $contents = ob_get_clean();
        imagedestroy($image);

        $path = 'covers/simpus-' . Str::slug($isbn) . '.png';
        Storage::disk('public')->put($path, $contents);

        return $path;
    }

    private function hexToRgb(string $hex): array
    {
        $hex = ltrim($hex, '#');

        return [
            hexdec(substr($hex, 0, 2)),
            hexdec(substr($hex, 2, 2)),
            hexdec(substr($hex, 4, 2)),
        ];
    }

    private function coverFont(bool $bold = false): ?string
    {
        $file = $bold ? 'segoeuib.ttf' : 'segoeui.ttf';
        $candidates = [
            base_path('resources/fonts/PlusJakartaSans.ttf'),
            base_path('resources/fonts/' . $file),
            'C:\\Windows\\Fonts\\' . $file,
            $bold ? 'C:\\Windows\\Fonts\\arialbd.ttf' : 'C:\\Windows\\Fonts\\arial.ttf',
            $bold ? '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf' : '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf',
        ];

        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    private function wrapCoverText(string $text, float $size, ?string $font, int $maxWidth): array
    {
        $words = preg_split('/\s+/u', trim($text)) ?: [];
        $lines = [];
        $current = '';

        foreach ($words as $word) {
            $candidate = $current === '' ? $word : $current . ' ' . $word;

            if ($current !== '' && $this->coverTextWidth($candidate, $size, $font) > $maxWidth) {
                $lines[] = $current;
                $current = $word;
            } else {
                $current = $candidate;
            }
        }

        if ($current !== '') {
            $lines[] = $current;
        }

        return array_slice($lines, 0, 5);
    }

    private function coverTextWidth(string $text, float $size, ?string $font): float
    {
        if ($font !== null) {
            $box = imagettfbbox($size, 0, $font, $text);

            return $box === false ? 0 : (float) abs($box[4] - $box[0]);
        }

        return strlen($text) * imagefontwidth(5);
    }

    private function drawCoverText($image, string $text, int $x, int $y, float $size, ?string $font, int $color, bool $right = false): void
    {
        $width = $this->coverTextWidth($text, $size, $font);
        $drawX = $right ? (int) ($x - $width) : $x;

        if ($font !== null) {
            imagettftext($image, $size, 0, $drawX, $y, $color, $font, $text);

            return;
        }

        imagestring($image, 5, $drawX, $y - imagefontheight(5), $text, $color);
    }
}

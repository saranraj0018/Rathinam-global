<?php

namespace App\Support;

use App\Models\Application;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

/**
 * One place that builds the application PDF (resources/views/scholar/pdf.blade.php),
 * used by both the applicant download and the admin download, so both look the same.
 */
class ApplicationPdf
{
    /** Bump when the PDF layout changes, so old cached admin PDFs are regenerated. */
    public const VERSION = 'v2';

    public static function storagePath(Application $app): string
    {
        return "generated/{$app->application_no}_application_" . self::VERSION . '.pdf';
    }

    /**
     * @param  array  $images  Extra pages: [['type' => ..., 'name' => ..., 'src' => data-uri], ...]
     *                         (admin only — the uploaded documents rendered as images).
     */
    public static function make(Application $app, array $images = [])
    {
        $app->loadMissing(['languages', 'educations', 'services', 'projects', 'courses', 'aspirations', 'documents']);

        return Pdf::loadView('scholar.pdf', [
            'app'      => $app,
            'logoSrc'  => self::logoSrc(),
            'photoSrc' => self::photoSrc($app),
            'images'   => $images,
        ])->setPaper('a4')
          ->setOption('isPhpEnabled', true);   // only for the "Page X of Y" footer script
    }

    private static function logoSrc(): ?string
    {
        $path = public_path('images/logo.png');

        return is_file($path) ? 'data:image/png;base64,' . base64_encode(file_get_contents($path)) : null;
    }

    /** Applicant photo as a data URI (jpg/png only — DomPDF can't render other formats). */
    private static function photoSrc(Application $app): ?string
    {
        $photo = $app->documents->firstWhere('document_type', 'photo');
        if (! $photo || ! Storage::disk('public')->exists($photo->file_path)) {
            return null;
        }

        $ext = strtolower(pathinfo($photo->file_path, PATHINFO_EXTENSION));
        if (! in_array($ext, ['jpg', 'jpeg', 'png'], true)) {
            return null;
        }

        return 'data:image/' . ($ext === 'png' ? 'png' : 'jpeg') . ';base64,'
            . base64_encode(Storage::disk('public')->get($photo->file_path));
    }
}

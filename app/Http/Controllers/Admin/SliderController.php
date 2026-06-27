<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\HeroSlider;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SliderController extends Controller
{
    public function index() {
        $sliders = HeroSlider::orderBy('display_order')->get();
        return view('admin.sliders.index', compact('sliders'));
    }
    public function create() { return view('admin.sliders.form'); }

    public function store(Request $request) {
        if ($uploadError = $this->resolveImageUploadError($request, true)) {
            return back()->withInput()->withErrors(['image' => $uploadError]);
        }

        $data = $request->validate([
            'title'           => 'nullable|string|max:255',
            'subtitle'        => 'nullable|string|max:500',
            'button_text'     => 'nullable|string|max:100',
            'button_link'     => 'nullable|string|max:255',
            'show_services'   => 'nullable|boolean',
            'button_style'    => 'nullable|in:solid,outline,white,ghost',
            'button_size'     => 'nullable|in:sm,md,lg',
            'button_color'    => 'nullable|string|max:20',
            'button_txt_color'=> 'nullable|string|max:20',
            'display_order'   => 'nullable|integer|min:1',
            'is_active'       => 'nullable|boolean',
            'image'           => 'required|image|max:8192',
        ], [
            'image.image'     => 'Hero image must be a valid JPG, PNG, WEBP, GIF, BMP, or SVG file.',
            'image.max'       => 'Hero image must be 8MB or less.',
        ]);
        if ($request->hasFile('image')) {
            $storedPath = $this->storeNormalizedHeroImage($request->file('image'));
            if (! $storedPath) {
                return back()->withInput()->withErrors(['image' => 'Unable to process hero image. Please try another file.']);
            }

            $data['image_path'] = $storedPath;
        }

        // CTA controls are now in the admin form.
        $data['is_active']        = $request->boolean('is_active');
        $data['show_services']    = $request->boolean('show_services');
        $data['button_style']     = $request->input('button_style', 'solid');
        $data['button_size']      = $request->input('button_size', 'md');
        $data['button_color']     = $request->input('button_color', '#6366f1');
        $data['button_txt_color'] = $request->input('button_txt_color', '#ffffff');
        unset($data['btn_enable']);
        HeroSlider::create($data);
        return redirect()->route('admin.sliders.index')->with('success', 'Slider created.');
    }

    public function edit(HeroSlider $slider) { return view('admin.sliders.form', compact('slider')); }

    public function update(Request $request, HeroSlider $slider) {
        if ($uploadError = $this->resolveImageUploadError($request, false)) {
            return back()->withInput()->withErrors(['image' => $uploadError]);
        }

        $data = $request->validate([
            'title'           => 'nullable|string|max:255',
            'subtitle'        => 'nullable|string|max:500',
            'button_text'     => 'nullable|string|max:100',
            'button_link'     => 'nullable|string|max:255',
            'show_services'   => 'nullable|boolean',
            'button_style'    => 'nullable|in:solid,outline,white,ghost',
            'button_size'     => 'nullable|in:sm,md,lg',
            'button_color'    => 'nullable|string|max:20',
            'button_txt_color'=> 'nullable|string|max:20',
            'display_order'   => 'nullable|integer|min:1',
            'is_active'       => 'nullable|boolean',
            'image'           => 'nullable|image|max:8192',
        ], [
            'image.image'     => 'Hero image must be a valid JPG, PNG, WEBP, GIF, BMP, or SVG file.',
            'image.max'       => 'Hero image must be 8MB or less.',
        ]);
        if ($request->hasFile('image')) {
            $storedPath = $this->storeNormalizedHeroImage($request->file('image'));
            if (! $storedPath) {
                return back()->withInput()->withErrors(['image' => 'Unable to process hero image. Please try another file.']);
            }

            if ($slider->image_path) Storage::disk('public')->delete($slider->image_path);
            $data['image_path'] = $storedPath;
        }

        // CTA controls are now in the admin form.
        $data['is_active']        = $request->boolean('is_active');
        $data['show_services']    = $request->boolean('show_services');
        $data['button_style']     = $request->input('button_style', 'solid');
        $data['button_size']      = $request->input('button_size', 'md');
        $data['button_color']     = $request->input('button_color', '#6366f1');
        $data['button_txt_color'] = $request->input('button_txt_color', '#ffffff');
        $slider->update($data);
        return redirect()->route('admin.sliders.index')->with('success', 'Slider updated.');
    }

    public function destroy(HeroSlider $slider) {
        if ($slider->image_path) Storage::disk('public')->delete($slider->image_path);
        $slider->delete();
        return redirect()->route('admin.sliders.index')->with('success', 'Slider deleted.');
    }

    public function toggle(HeroSlider $slider)
    {
        $slider->update([
            'is_active' => ! $slider->is_active,
        ]);

        return redirect()->route('admin.sliders.index')->with(
            'success',
            $slider->is_active ? 'Slider enabled.' : 'Slider disabled.'
        );
    }

    private function resolveImageUploadError(Request $request, bool $required): ?string
    {
        $file = $request->file('image');

        if ($file && ! $file->isValid()) {
            $this->logUploadFailure($request, $file->getError());
            return $this->mapUploadErrorCode($file->getError(), $required);
        }

        $rawError = data_get($_FILES, 'image.error');
        if ($rawError === null) {
            return $required ? 'Hero image is required.' : null;
        }

        $errorCode = (int) (is_array($rawError) ? reset($rawError) : $rawError);

        if ($errorCode === UPLOAD_ERR_OK) {
            return null;
        }

        if (! $required && $errorCode === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $this->logUploadFailure($request, $errorCode);
        return $this->mapUploadErrorCode($errorCode, $required);
    }

    private function storeNormalizedHeroImage(UploadedFile $file): ?string
    {
        // Keep upload working even when GD is unavailable.
        if (! extension_loaded('gd') || ! function_exists('imagecreatefromstring')) {
            return $file->store('sliders', 'public');
        }

        $raw = @file_get_contents($file->getRealPath());
        if ($raw === false) {
            return $file->store('sliders', 'public');
        }

        $source = @imagecreatefromstring($raw);
        if (! $source) {
            return $file->store('sliders', 'public');
        }

        $targetWidth = 1920;
        $targetHeight = 900;

        $srcWidth = imagesx($source);
        $srcHeight = imagesy($source);

        if ($srcWidth < 1 || $srcHeight < 1) {
            imagedestroy($source);
            return $file->store('sliders', 'public');
        }

        $srcAspect = $srcWidth / $srcHeight;
        $targetAspect = $targetWidth / $targetHeight;

        if ($srcAspect > $targetAspect) {
            $cropWidth = (int) round($srcHeight * $targetAspect);
            $cropHeight = $srcHeight;
            $cropX = (int) floor(($srcWidth - $cropWidth) / 2);
            $cropY = 0;
        } else {
            $cropWidth = $srcWidth;
            $cropHeight = (int) round($srcWidth / $targetAspect);
            $cropX = 0;
            $cropY = (int) floor(($srcHeight - $cropHeight) / 2);
        }

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        if (! $canvas) {
            imagedestroy($source);
            return $file->store('sliders', 'public');
        }

        imagecopyresampled(
            $canvas,
            $source,
            0,
            0,
            $cropX,
            $cropY,
            $targetWidth,
            $targetHeight,
            $cropWidth,
            $cropHeight
        );

        $mime = strtolower((string) $file->getMimeType());
        $extension = 'jpg';

        ob_start();

        if (str_contains($mime, 'png') && function_exists('imagepng')) {
            $extension = 'png';
            imagepng($canvas, null, 6);
        } elseif (str_contains($mime, 'webp') && function_exists('imagewebp')) {
            $extension = 'webp';
            imagewebp($canvas, null, 82);
        } else {
            imagejpeg($canvas, null, 86);
        }

        $binary = ob_get_clean();

        imagedestroy($canvas);
        imagedestroy($source);

        if (! is_string($binary) || $binary === '') {
            return $file->store('sliders', 'public');
        }

        $filename = 'sliders/' . now()->format('YmdHis') . '_' . Str::lower(Str::random(10)) . '.' . $extension;

        return Storage::disk('public')->put($filename, $binary) ? $filename : null;
    }

    private function mapUploadErrorCode(int $errorCode, bool $required): string
    {
        return match ($errorCode) {
            UPLOAD_ERR_INI_SIZE => 'Hero image exceeds PHP upload_max_filesize (' . ini_get('upload_max_filesize') . ') or post_max_size (' . ini_get('post_max_size') . ').',
            UPLOAD_ERR_FORM_SIZE => 'Hero image hit form MAX_FILE_SIZE limit from the request (UPLOAD_ERR_FORM_SIZE). If any hidden MAX_FILE_SIZE field exists, remove or increase it.',
            UPLOAD_ERR_PARTIAL => 'Hero image was only partially uploaded. Please retry the upload.',
            UPLOAD_ERR_NO_FILE => $required
                ? 'Hero image is required.'
                : 'No image file was received by the server.',
            UPLOAD_ERR_NO_TMP_DIR => 'Server upload temp folder is missing. Ensure C:/xampp/tmp exists and is writable.',
            UPLOAD_ERR_CANT_WRITE => 'Server cannot write the uploaded file to disk. Check folder permissions for C:/xampp/tmp and storage.',
            UPLOAD_ERR_EXTENSION => 'A PHP extension stopped the upload. Check Apache/PHP logs for extension errors.',
            default => 'Hero image upload failed with server error code ' . $errorCode . '.',
        };
    }

    private function logUploadFailure(Request $request, int $errorCode): void
    {
        Log::warning('Hero slider image upload failed', [
            'error_code' => $errorCode,
            'content_length' => (int) $request->server('CONTENT_LENGTH', 0),
            'upload_max_filesize' => ini_get('upload_max_filesize'),
            'post_max_size' => ini_get('post_max_size'),
            'memory_limit' => ini_get('memory_limit'),
            'tmp_name' => data_get($_FILES, 'image.tmp_name'),
            'client_name' => data_get($_FILES, 'image.name'),
            'client_size' => data_get($_FILES, 'image.size'),
        ]);
    }
}

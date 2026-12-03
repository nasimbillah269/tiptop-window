<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Admin > Theme Setting: edit the homepage hero slider, product types and videos.
 */
class ThemeSettingController extends Controller
{
    private const UPLOAD_DIR = 'media/home';

    public function index(Request $r)
    {
        $tab = array_key_exists($r->tab, HomeItem::SECTIONS) ? $r->tab : 'hero';

        $items = [];
        foreach (array_keys(HomeItem::SECTIONS) as $section) {
            $items[$section] = HomeItem::section($section)->get();
        }

        return view(adminTheme() . 'theme-setting.themeSetting', [
            'sections' => HomeItem::SECTIONS,
            'items'    => $items,
            'tab'      => $tab,
        ]);
    }

    public function action(Request $r, $action, $id = null)
    {
        if ($action === 'add') {
            return $this->store($r);
        }

        $item = HomeItem::find($id);
        if (!$item) {
            return redirect()->route('admin.themeSetting')->with('error', 'Item not found');
        }

        if ($action === 'update') {
            return $this->update($r, $item);
        }

        if ($action === 'delete') {
            $this->deleteImage($item->image);
            $item->delete();
            return $this->back($item->section, 'Item deleted');
        }

        if ($action === 'toggle') {
            $item->update(['status' => !$item->status]);
            return $this->back($item->section, $item->status ? 'Item is now visible on the homepage' : 'Item is now hidden from the homepage');
        }

        return redirect()->route('admin.themeSetting');
    }

    private function store(Request $r)
    {
        $section = $r->input('section');
        abort_unless(array_key_exists($section, HomeItem::SECTIONS), 404);

        $limit = HomeItem::LIMITS[$section] ?? null;
        if ($limit && HomeItem::where('section', $section)->count() >= $limit) {
            return $this->back($section, null, "This section holds only {$limit} items. Edit or delete one first");
        }

        $data = $this->validated($r, $section, true);

        $data['section'] = $section;
        $data['image']   = $this->saveImage($r);
        $data['sort']    = $data['sort'] ?? ((int) HomeItem::where('section', $section)->max('sort') + 1);
        $data['status']  = true;

        HomeItem::create($data);

        return $this->back($section, 'New item added');
    }

    private function update(Request $r, HomeItem $item)
    {
        $data = $this->validated($r, $item->section, false);
        $data['status'] = $r->boolean('status');

        if ($r->hasFile('image')) {
            $this->deleteImage($item->image);
            $data['image'] = $this->saveImage($r);
        }

        $item->update($data);

        return $this->back($item->section, 'Changes saved');
    }

    private function validated(Request $r, string $section, bool $creating): array
    {
        $rules = [
            'title' => (in_array($section, ['video', 'category']) ? 'nullable' : 'required') . '|string|max:255',
            'image' => ($creating ? 'required' : 'nullable') . '|image|mimes:jpeg,jpg,png,webp|max:4096',
            'sort'  => 'nullable|integer|min:0|max:9999',
        ];
        if ($section === 'video') {
            $rules['youtube'] = 'nullable|string|max:255';
        }

        $messages = [
            'title.required' => 'Please enter a title.',
            'image.required' => 'Please choose an image.',
            'image.image'    => 'The file must be an image (JPG, PNG or WEBP).',
            'image.mimes'    => 'The file must be an image (JPG, PNG or WEBP).',
            'image.max'      => 'The image must be 4 MB or smaller.',
        ];

        $v = $r->validate($rules, $messages);

        $data = ['title' => $v['title'] ?? null];
        if (isset($v['sort'])) {
            $data['sort'] = (int) $v['sort'];
        }

        if ($section === 'video') {
            $raw = $v['youtube'] ?? '';
            $id  = HomeItem::youtubeId($raw);
            if ($raw !== '' && !$id) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'youtube' => 'This does not look like a YouTube link. Paste the link from YouTube, e.g. https://www.youtube.com/watch?v=XXXXXXXXXXX',
                ]);
            }
            $data['youtube'] = $id;
        }

        return $data;
    }

    private function saveImage(Request $r): ?string
    {
        if (!$r->hasFile('image')) {
            return null;
        }
        $file = $r->file('image');
        $name = time() . '_' . Str::random(8) . '.' . strtolower($file->getClientOriginalExtension());
        $file->move(public_path(self::UPLOAD_DIR), $name);

        return self::UPLOAD_DIR . '/' . $name;
    }

    /** Only remove files this screen uploaded; the starter images stay. */
    private function deleteImage(?string $path): void
    {
        if ($path && Str::startsWith($path, self::UPLOAD_DIR . '/')) {
            File::delete(public_path($path));
        }
    }

    private function back(string $section, ?string $message, ?string $error = null)
    {
        $to = redirect()->route('admin.themeSetting', ['tab' => $section]);
        return $error ? $to->with('error', $error) : $to->with('success', $message);
    }
}

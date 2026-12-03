@extends(adminTheme().'layouts.app') @section('title')
<title>{{websiteTitle('Theme Setting')}}</title>
@endsection @push('css')
<style type="text/css">
    .ts-tabs { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; }
    .ts-tab { display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; border-radius: 8px; border: 1px solid #dfe3ea; background: #fff; color: #333; font-weight: 600; cursor: pointer; }
    .ts-tab .count { background: #eef1f6; color: #555; border-radius: 999px; padding: 1px 9px; font-size: 12px; }
    .ts-tab.active { background: #e9a95b; border-color: #e9a95b; color: #fff; }
    .ts-tab.active .count { background: rgba(255,255,255,.3); color: #fff; }
    .ts-panel { display: none; }
    .ts-panel.active { display: block; }
    .ts-help { background: #fff8ee; border: 1px solid #f3dcbc; border-radius: 8px; padding: 12px 16px; margin-bottom: 18px; color: #6b4a1c; }
    .ts-item { border: 1px solid #e6e9ef; border-radius: 10px; overflow: hidden; background: #fff; height: 100%; display: flex; flex-direction: column; }
    .ts-item.hidden-item { opacity: .6; }
    .ts-thumb { position: relative; aspect-ratio: 16 / 9; background: #f2f3f5; }
    .ts-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .ts-thumb .badge { position: absolute; top: 10px; left: 10px; }
    .ts-thumb .yt { position: absolute; top: 10px; right: 10px; }
    .ts-body { padding: 14px; flex: 1; display: flex; flex-direction: column; }
    .ts-body .form-group { margin-bottom: 10px; }
    .ts-body label { font-size: 12px; font-weight: 600; color: #666; margin-bottom: 3px; }
    .ts-actions { display: flex; flex-wrap: wrap; gap: 6px; margin-top: auto; padding-top: 6px; }
    .ts-add-preview { width: 100%; max-width: 320px; aspect-ratio: 16 / 9; border: 2px dashed #d5d9e0; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #999; overflow: hidden; background: #fafbfc; }
    .ts-add-preview img { width: 100%; height: 100%; object-fit: cover; }
</style>
@endpush @section('contents')

<div class="content-header row">
    <div class="content-header-left col-md-6 col-12 mb-2">
        <h3 class="content-header-title mb-0">Theme Setting</h3>
        <div class="row breadcrumbs-top">
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard </a></li>
                    <li class="breadcrumb-item active">Theme Setting</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="content-header-right col-md-6 col-12 mb-md-0 mb-2">
        <div class="btn-group float-md-right">
            <a class="btn btn-outline-primary" href="{{ route('index') }}" target="_blank"><i class="fas fa-external-link-alt"></i> View homepage</a>
        </div>
    </div>
</div>

@include(adminTheme().'alerts')

@if($errors->any())
<div class="alert alert-danger">
    @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
</div>
@endif

@php
    $help = [
        'hero'     => ['Big sliding images at the top of the homepage.', 'Best image size: 1920 × 800 px (wide). Other shapes get trimmed a little at the edges.', true],
        'category' => ['The "পণ্যের ধরন" (product types) image grid. Shown 3 per row.', 'Best image size: 1200 × 765 px.', true],
        'video'    => ['The video gallery. Paste a YouTube link; the image is the cover shown before playing. Shown 3 per row.', 'Best image size: 1280 × 800 px.', false],
        'banner'   => ['The two big side-by-side images with a heading (e.g. ব্র্যান্ড পরিষেবা / বিশ্ব প্রদর্শনী). Order 1 is the left image, Order 2 the right. Images are shown in black & white on the site.', 'Best image size: 1000 × 700 px.', true],
    ];
    $addLabel = ['hero' => 'slide', 'category' => 'product type', 'video' => 'video', 'banner' => 'banner image'];
@endphp

<div class="ts-tabs">
    @foreach($sections as $key => $label)
    <button type="button" class="ts-tab {{ $tab === $key ? 'active' : '' }}" data-tab="{{ $key }}">
        {{ $label }} <span class="count">{{ $items[$key]->count() }}</span>
    </button>
    @endforeach
</div>

@foreach($sections as $section => $label)
@php [$what, $size, $titleShown] = $help[$section]; $titleRequired = $titleShown && $section !== 'category'; @endphp
<div class="ts-panel {{ $tab === $section ? 'active' : '' }}" id="panel-{{ $section }}">

    <div class="ts-help"><strong>{{ $label }}:</strong> {{ $what }} {{ $size }}</div>

    {{-- Add new --}}
    @php $limit = \App\Models\HomeItem::LIMITS[$section] ?? null; @endphp
    @if($limit && $items[$section]->count() >= $limit)
    <div class="alert alert-info">This section shows exactly {{ $limit }} images. Change them below (new image, title or order).</div>
    @else
    <div class="card">
        <div class="card-header" style="border-bottom: 1px solid #e3ebf3;">
            <h4 class="card-title">Add new {{ $addLabel[$section] }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form action="{{ route('admin.themeSettingAction', 'add') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="section" value="{{ $section }}">
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Image <span class="text-danger">*</span></label>
                            <input type="file" name="image" class="form-control ts-file" accept="image/jpeg,image/png,image/webp" required>
                            <small class="text-muted">{{ $size }} JPG, PNG or WEBP, up to 4 MB.</small>
                            <div class="ts-add-preview mt-1">No image chosen</div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <label>{{ $section === 'video' ? 'Video name (not shown on the site)' : 'Title' }}@if($section === 'category') <small class="text-muted">(optional)</small>@endif @if($titleRequired)<span class="text-danger">*</span>@endif</label>
                                <input type="text" name="title" class="form-control" maxlength="255" {{ $titleRequired ? 'required' : '' }}
                                       placeholder="{{ ['hero' => 'e.g. আপনার জানালার জন্য প্রিমিয়াম ব্লাইন্ডস', 'category' => 'e.g. রোলার ব্লাইন্ডস', 'video' => 'e.g. Roller blinds installation', 'banner' => 'e.g. ব্র্যান্ড পরিষেবা'][$section] }}">
                            </div>
                            @if($section === 'video')
                            <div class="form-group">
                                <label>YouTube link</label>
                                <input type="text" name="youtube" class="form-control" maxlength="255" placeholder="https://www.youtube.com/watch?v=...">
                                <small class="text-muted">Leave empty to show "ভিডিও শীঘ্রই আসছে" (coming soon) when clicked.</small>
                            </div>
                            @endif
                            <div class="form-group" style="max-width: 160px;">
                                <label>Order</label>
                                <input type="number" name="sort" class="form-control" min="0" max="9999" placeholder="Last">
                            </div>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Add</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    {{-- Existing items --}}
    <div class="card">
        <div class="card-header" style="border-bottom: 1px solid #e3ebf3;">
            <h4 class="card-title">Current {{ strtolower($label) }} <small class="text-muted">— shown on the homepage in "Order" (smallest first)</small></h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                @if($items[$section]->isEmpty())
                    <p class="text-muted mb-0">Nothing here yet. Add one above. While this is empty, the section is hidden on the homepage.</p>
                @else
                <div class="row">
                    @foreach($items[$section] as $item)
                    <div class="col-xl-4 col-md-6 mb-2">
                        <div class="ts-item {{ $item->status ? '' : 'hidden-item' }}">
                            <div class="ts-thumb">
                                <img src="{{ $item->imageUrl() }}" alt="">
                                @if($item->status)
                                    <span class="badge badge-success">Visible</span>
                                @else
                                    <span class="badge badge-secondary">Hidden</span>
                                @endif
                                @if($section === 'video')
                                    @if($item->youtube)
                                        <a class="badge badge-danger yt" href="https://www.youtube.com/watch?v={{ $item->youtube }}" target="_blank"><i class="fab fa-youtube"></i> YouTube</a>
                                    @else
                                        <span class="badge badge-warning yt">No video yet</span>
                                    @endif
                                @endif
                            </div>
                            <form class="ts-body" action="{{ route('admin.themeSettingAction', ['update', $item->id]) }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label>{{ $section === 'video' ? 'Video name (not shown)' : 'Title' }}@if($section === 'category') <small class="text-muted">(optional)</small>@endif</label>
                                    <input type="text" name="title" class="form-control form-control-sm" value="{{ $item->title }}" maxlength="255" {{ $titleRequired ? 'required' : '' }}>
                                </div>
                                @if($section === 'video')
                                <div class="form-group">
                                    <label>YouTube link</label>
                                    <input type="text" name="youtube" class="form-control form-control-sm" value="{{ $item->youtube ? 'https://www.youtube.com/watch?v='.$item->youtube : '' }}" maxlength="255" placeholder="https://www.youtube.com/watch?v=...">
                                </div>
                                @endif
                                <div class="form-group">
                                    <label>Change image</label>
                                    <input type="file" name="image" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp">
                                </div>
                                <div class="d-flex align-items-end" style="gap: 12px;">
                                    <div class="form-group" style="width: 90px;">
                                        <label>Order</label>
                                        <input type="number" name="sort" class="form-control form-control-sm" value="{{ $item->sort }}" min="0" max="9999">
                                    </div>
                                    <div class="form-group">
                                        <label class="d-flex align-items-center" style="gap: 6px; cursor: pointer;">
                                            <input type="checkbox" name="status" value="1" {{ $item->status ? 'checked' : '' }}> Show on homepage
                                        </label>
                                    </div>
                                </div>
                                <div class="ts-actions">
                                    <button type="submit" class="btn btn-sm btn-success"><i class="fas fa-save"></i> Save</button>
                                    <a href="{{ route('admin.themeSettingAction', ['delete', $item->id]) }}" class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Delete this item? This cannot be undone.')"><i class="fas fa-trash"></i> Delete</a>
                                </div>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endforeach

@endsection @push('js')
<script>
(function () {
    // Tabs (remember the open tab in the URL so it stays open after saving)
    var tabs = document.querySelectorAll('.ts-tab');
    tabs.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var key = btn.getAttribute('data-tab');
            tabs.forEach(function (b) { b.classList.toggle('active', b === btn); });
            document.querySelectorAll('.ts-panel').forEach(function (p) { p.classList.toggle('active', p.id === 'panel-' + key); });
            history.replaceState(null, '', '?tab=' + key);
        });
    });

    // Preview the chosen image before adding
    document.querySelectorAll('.ts-file').forEach(function (input) {
        input.addEventListener('change', function () {
            var box = input.parentNode.querySelector('.ts-add-preview');
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) { box.innerHTML = '<img src="' + e.target.result + '" alt="">'; };
                reader.readAsDataURL(input.files[0]);
            } else {
                box.textContent = 'No image chosen';
            }
        });
    });
})();
</script>
@endpush

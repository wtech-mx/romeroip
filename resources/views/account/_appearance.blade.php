<section class="appearance-settings mt-4"><h2 class="h5">Appearance</h2>
@if(session('appearance_saved'))<p role="status">Appearance saved.</p>@endif
<form action="{{ route('account.appearance') }}" method="post" enctype="multipart/form-data" data-appearance-form>@csrf
<label for="appearance-theme">Theme</label><select id="appearance-theme" name="theme" class="form-control">@foreach(['light'=>'Light Mode','dark'=>'Dark Mode','system'=>'System'] as $value=>$label)<option value="{{ $value }}" @selected(($account->appearance_theme ?? 'light')===$value)>{{ $label }}</option>@endforeach</select>
<label for="appearance-wallpaper">Wallpaper</label><div class="wallpaper-preview" data-wallpaper-preview role="img" aria-label="Wallpaper preview"></div>
<input type="file" id="appearance-wallpaper" name="wallpaper" accept="image/jpeg,image/png,image/webp" class="visually-hidden">
<div class="appearance-actions"><label class="btn" for="appearance-wallpaper" tabindex="0" role="button">Change Wallpaper</label><button class="btn" type="submit" name="action" value="remove" formnovalidate>Remove Wallpaper</button></div>
<label for="wallpaper-intensity">Wallpaper Intensity <output data-intensity-output></output></label><input id="wallpaper-intensity" name="intensity" type="range" min="0" max="100" value="{{ $account->wallpaper_intensity ?? 100 }}">
<label for="wallpaper-blur">Wallpaper Blur <output data-blur-output></output></label><input id="wallpaper-blur" name="blur" type="range" min="0" max="20" value="{{ $account->wallpaper_blur ?? 0 }}">
<p role="alert" data-wallpaper-error @if(!$errors->has('wallpaper')) hidden @endif>{{ $errors->first('wallpaper') }}</p>
<div class="appearance-actions"><button class="btn" type="submit" name="action" value="reset" formnovalidate>Reset to Default</button><button class="btn" type="submit" name="action" value="save">Save Appearance</button></div>
</form></section>
<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    public function photo(Request $request)
    {
        $request->validate(['photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:20480'], ['wallpaper.max'=>'The image exceeds the maximum file size of 20 MB.', 'wallpaper.mimes'=>'Please select a JPG, PNG or WebP image.']);
        $user = $request->user();
        $previous = $user->getAttribute('profile_photo_path');
        $photo = $request->file('photo');
        $name = (string) \Illuminate\Support\Str::uuid().'.'.$photo->extension();
        $photo->move(public_path('uploads/profile'), $name);
        $user->setAttribute('profile_photo_path', 'uploads/profile/'.$name);
        try { $user->save(); }
        catch (\Throwable $error) { @unlink(public_path('uploads/profile/'.$name)); throw $error; }
        $this->deletePhotoFile($previous);
        return redirect()->route('account.profile')->with('account_saved', true);
    }

    public function removePhoto(Request $request)
    {
        $user = $request->user();
        $previous = $user->getAttribute('profile_photo_path');
        $user->setAttribute('profile_photo_path', null);
        $user->save();
        $this->deletePhotoFile($previous);
        return redirect()->route('account.profile')->with('account_saved', true);
    }

    private function deletePhotoFile(?string $path): void
    {
        if ($path && preg_match('~^uploads/profile/[a-f0-9-]+\.(jpg|jpeg|png|webp)$~i', $path)) @unlink(public_path($path));
    }

    public function show(Request $request)
    {
        return view('account.profile', ['account' => $request->user(), 'editing' => false]);
    }

    public function edit(Request $request)
    {
        return view('account.profile', ['account' => $request->user(), 'editing' => true]);
    }

    public function appearance(Request $request) {
        $data=$request->validate(['action'=>'nullable|in:save,reset,remove','theme'=>'required_unless:action,reset|in:light,dark,system', 'intensity'=>'required_unless:action,reset|integer|min:0|max:100','blur'=>'required_unless:action,reset|integer|min:0|max:20','wallpaper'=>'exclude_if:action,reset,remove|nullable|image|mimes:jpg,jpeg,png,webp|max:20480'], ['wallpaper.max'=>'The image exceeds the maximum file size of 20 MB.', 'wallpaper.mimes'=>'Please select a JPG, PNG or WebP image.']);
        $user=$request->user();$old=$user->wallpaper_path;$new=null;
        if(($data['action']??'save')==='reset'){$user->appearance_theme='light';$user->wallpaper_intensity=100;$user->wallpaper_blur=0;$user->wallpaper_path=null;}
        else {
            $user->appearance_theme=$data['theme'];$user->wallpaper_intensity=$data['intensity'];$user->wallpaper_blur=$data['blur'];
            if(($data['action']??'')==='remove')$user->wallpaper_path=null;
            elseif($request->hasFile('wallpaper')) {
                $file=$request->file('wallpaper');$directory=public_path('uploads/wallpapers');if(!is_dir($directory))mkdir($directory,0755,true);
                $new=app(\App\Services\WallpaperImage::class)->store($file, $directory);$user->wallpaper_path=$new;
            }
        }
        try{$user->save();}catch(\Throwable $error){if($new)@unlink(public_path($new));throw $error;}
        if($old&&$old!==$user->wallpaper_path&&preg_match('~^uploads/wallpapers/[a-f0-9-]+\.(jpg|jpeg|png|webp)$~i',$old))@unlink(public_path($old));
        return redirect()->route('account.settings')->with('appearance_saved',true);
    }

    public function results(Request $request)
    {
        $max = count(\App\Support\ResultsColumns::definitions());
        $data = $request->validate([
            'order' => 'required|array|max:'.$max, 'order.*' => 'required|string|distinct',
            'visible' => 'present|array|max:'.$max, 'visible.*' => 'required|string|distinct',
            'widths' => 'required|array|max:'.$max, 'widths.*' => 'integer|min:36|max:800',
        ]);
        $preferences = \App\Support\ResultsColumns::normalize($data);
        $request->user()->setAttribute('results_columns', $preferences);
        $request->user()->save();
        return response()->json($preferences);
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255', 'job_title' => 'sometimes|nullable|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($request->user()->id)],
            'profile_photo_x' => 'sometimes|integer|min:0|max:100', 'profile_photo_y' => 'sometimes|integer|min:0|max:100',
            'profile_photo_zoom' => 'sometimes|numeric|min:1|max:3',
        ]);
        foreach ($data as $key => $value) $request->user()->setAttribute($key, $value);
        $request->user()->save();
        return redirect()->route('account.profile')->with('account_saved', true);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'job_title' => 'sometimes|nullable|string|max:255',
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($request->user()->id)],
            'profile_photo_x' => 'sometimes|integer|min:0|max:100',
            'profile_photo_y' => 'sometimes|integer|min:0|max:100',
            'profile_photo_zoom' => 'sometimes|numeric|min:1|max:3',
            'locale' => ['required', Rule::in(['en', 'es'])],
        ]);
        $request->user()->update(['name' => $data['name'], 'email' => $data['email']]);
        foreach (['job_title', 'profile_photo_x', 'profile_photo_y', 'profile_photo_zoom'] as $field) {
            if (array_key_exists($field, $data)) $request->user()->setAttribute($field, $data[$field]);
        }
        $request->user()->setAttribute('preferred_locale', $data['locale'])->save();
        $request->session()->put('locale', $data['locale']);
        return redirect()->route('account.settings')->with('account_saved', true);
    }
}

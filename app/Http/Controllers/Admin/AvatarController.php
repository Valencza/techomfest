<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Avatar;
use App\Models\Level;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Str;

class AvatarController extends Controller
{
    public function index()
    {
        //
        $cari = request('q');

        $getData = Avatar::orderBy('id_level', 'asc')->with('level');

        if (!empty($cari)) {
            $getData->whereHas('level', function ($query) use ($cari) {
                $query->where('level_name', 'like', '%' . $cari . '%')
                    ->orWhere('title', 'like', '%' . $cari . '%');
            });
        }

        $getData = $getData->paginate(100);

        $data['menu_aktif'] = 'admin.gamification';
        $data['datas'] = $getData;

        return view('page.admin.gamification.avatar.index', $data);
    }

    public function add()
    {
        //
        $imagePath = public_path('assets/img/avatars');

        $data['levels'] = Level::all();
        $data['images'] = File::files($imagePath);
        $data['menu_aktif'] = 'admin.gamification';
        return view('page.admin.gamification.avatar.add', $data);
    }

    public function insert()
    {
        //

        $messages = [
            'attributes' => [
                'level_id' => __('gamification.level'),
                "picture_select" => __("gamification.avatar picture"),
                "avatar_picture" => __("gamification.avatar picture"),
            ],
        ];

        $validatedData = request()->validate([
            'level_id' => 'required',
            // 'avatar_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'picture_select' =>'required',
        ], [], $messages['attributes']);

        $filterPictureLevel = Avatar::where('id_level', $validatedData['level_id'])->get();

        if(request()->hasFile('avatar_picture')) {
            $image = request()->file('avatar_picture');
            $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $image->getClientOriginalExtension();
            $fileName = Str::slug('avatar-' . $validatedData['point']) . (count($filterPictureLevel) == 0 ? '' : '-' . count($filterPictureLevel)) . '.' . $extension;
            $filePath = $image->move(public_path('assets\img\avatars'), $fileName);
        }

        $avatar = New Avatar;
        $avatar->id_level = $validatedData['level_id'];
        // $avatar->avatar_picture = 'avatars/' .$fileName;
        $avatar->avatar_picture = $validatedData['picture_select'];
        $avatar->save();

        return redirect()->route('admin.gamification.avatar.index')->with('notif', "Avatar " . __("notification")["saved successfully"]);
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
        $findAvatar = Avatar::find($id);
        $imagePath = public_path('assets/img/avatars');

        $data['datas'] = $findAvatar;
        $data['levels'] = Level::all();
        $data['images'] = File::files($imagePath);
        $data['menu_aktif'] = 'admin.gamification';
        return view('page.admin.gamification.avatar.edit', $data);
    }

    public function update()
    {
        $messages = [
            'attributes' => [
                'level_id' => __('gamification.level'),
                "picture_select" => __("gamification.avatar picture"),
                "avatar_picture" => __("gamification.avatar picture"),
            ],
        ];

        $validatedData = request()->validate([
            'id' => 'required',
            'id_level' => 'required',
            // 'avatar_picture' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'picture_select' =>'required',
        ], [], $messages["attributes"]);

        $avatar = Avatar::find($validatedData['id']);

        if(request()->hasFile('avatar_picture')) {
            if($avatar->avatar_picture){
                $oldFilePath = public_path('assets/img/' . $avatar->avatar_picture);
                $splitOldFileName = explode('.', pathinfo($avatar->avatar_picture, PATHINFO_FILENAME));

                if(File::exists($oldFilePath)){
                    File::delete($oldFilePath);
                }
            }
            $image = request()->file('avatar_picture');
            $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $image->getClientOriginalExtension();
            $fileName = Str::slug($splitOldFileName[0]) . '.' . $extension;
            $filePath = $image->move(public_path('assets\img\avatars'), $fileName);
        }

        $avatar->id_level = $validatedData['id_level'];
        $avatar->avatar_picture = $validatedData['picture_select'];
        $avatar->save();

        return redirect()->route('admin.gamification.avatar.index')->with('notif', "Avatar " . __("notification")["edited successfully"]);
    }

    public function remove($id)
    {
        //

        $avatar = Avatar::find($id);
        // if($avatar->avatar_picture){
        //     $oldFilePath = public_path('assets/img/' . $avatar->avatar_picture);

        //     if(File::exists($oldFilePath)){
        //         File::delete($oldFilePath);
        //     }
        // }

        $avatar->delete();
        return redirect()->route('admin.gamification.avatar.index')->with('notif', "Avatar " . __("notification")["removed successfully"]);
    }
}

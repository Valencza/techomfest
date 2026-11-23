<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Badge;
use App\Models\Level;
use App\Models\Title;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Str;

class BadgeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //

        $cari = request('q');

        $getData = Badge::orderBy('type', 'asc');

        // if (!empty($cari)) {
        //     $getData->where('badge_name', 'like', '%'.$cari.'%')
        //     ->whereHas('level', function ($query) use ($cari) {
        //         $query->where('level_name', 'like', '%'.$cari.'%');
        //     });
        // }

        $getData = $getData->paginate(100);

        $data['menu_aktif'] = 'admin.gamification';
        $data['datas'] = $getData;

        return view('page.admin.gamification.badge.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function add()
    {
        $imagePath = public_path('assets/img/badges');
        $level = Level::orderBy('id')->get();

        $data['levels'] = $level;
        $data['images'] = File::files($imagePath);
        $data['menu_aktif'] = 'admin.gamification';
        return view('page.admin.gamification.badge.add', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function insert()
    {
        $messages = [
            'attributes' => [
                'badge_for' => 'Badge For',
                'value' => 'Badge Require Value',
                'badge_name' => __('gamification.badge name'),
                "picture_select" => __("gamification.badge picture"),
                "badge_picture" => __("gamification.badge picture"),
            ],
        ];

        $validatedData = request()->validate([
            'badge_for' => 'required|in:level,mission,task,star',
            'value' =>'required|integer|min:0',
            'badge_name' => 'required|string|max:255',
            // 'badge_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'picture_select' => 'required',
        ], [], $messages['attributes']);

        if(request()->hasFile('badge_picture')) {
            $image = request()->file('badge_picture');
            $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $image->getClientOriginalExtension();
            $fileName = Str::slug(request()->badge_name) . '_' . time() . '.' . $extension;
            $filePath = $image->move(public_path('assets\img\badges'), $fileName);
        }

        $badge = New Badge;
        $badge->badge_name = $validatedData['badge_name'];
        $badge->type = $validatedData['badge_for'];
        $badge->value = $validatedData['value'];
        // $badge->badge_picture = 'badges/' .$fileName;
        $badge->badge_picture = $validatedData['picture_select'];
        $badge->save();

        return redirect()->route('admin.gamification.badge.index')->with('notif', __("gamification.badge") . " " . __("notification")["saved successfully"]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $findBadge = Badge::find($id);
        $imagePath = public_path('assets/img/badges');

        $data['images'] = File::files($imagePath);
        $data['menu_aktif'] = 'admin.gamification';
        $data['datas'] = $findBadge;
        return view('page.admin.gamification.badge.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update()
    {
        $messages = [
            'attributes' => [
                'badge_for' => 'Badge For',
                'value' => 'Badge Require Value',
                'badge_name' => __('gamification.badge name'),
                "picture_select" => __("gamification.badge picture"),
                "badge_picture" => __("gamification.badge picture"),
            ],
        ];

        $validatedData = request()->validate([
            'id' => 'required',
            'badge_for' => 'required|in:level,mission,task,star',
            'value' =>'required|integer|min:0',
            'badge_name' => 'required|string|max:255',
            // 'badge_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'picture_select' => 'required',
        ], [], $messages['attributes']);

        $badge = Badge::find($validatedData['id']);

        if(request()->hasFile('badge_picture')) {
            if($badge->badge_picture){
                $oldFilePath = public_path('assets/img/' . $badge->badge_picture);

                if(File::exists($oldFilePath)){
                    File::delete($oldFilePath);
                }
            }
            $image = request()->file('badge_picture');
            $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $image->getClientOriginalExtension();
            $fileName = Str::slug(request()->badge_name) . '_' . time() . '.' . $extension;
            $filePath = $image->move(public_path('assets\img\badges'), $fileName);
            $badge->badge_picture = 'badges/' .$fileName;
        }

        $badge->badge_name = $validatedData['badge_name'];
        $badge->type = $validatedData['badge_for'];
        $badge->value = $validatedData['value'];
        $badge->badge_picture = $validatedData['picture_select'];

        $badge->save();

        return redirect()->route('admin.gamification.badge.index')->with('notif', __("gamification.badge") . " " . __("notification")["edited successfully"]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function remove($id)
    {
        //

        $badge = Badge::find($id);
        // if($badge->badge_picture){
        //     $oldFilePath = public_path('assets/img/' . $badge->badge_picture);

        //     if(File::exists($oldFilePath)){
        //         File::delete($oldFilePath);
        //     }
        // }

        $badge->delete();

        return redirect()->route('admin.gamification.badge.index')->with('notif', __("gamification.badge") . " " . __("notification")["removed successfully"]);
    }
}

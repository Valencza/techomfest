<?php

namespace App\Http\Controllers\Asesor;

use App\Http\Controllers\Controller;
use App\Models\Frame;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FrameController extends Controller
{
    public function index()
    {
        //
        $cari = request('q');

        $getData = Frame::orderBy('require_star', 'asc');

        if (!empty($cari)) {
            $getData->where('require_star', $cari);
        }

        $getData = $getData->paginate(100);

        $data['menu_aktif'] = 'asesor.gamification';
        $data['datas'] = $getData;

        return view('page.asesor.gamification.frame.index', $data);
    }

    public function add()
    {
        //
        $imagePath = public_path('assets/img/frames');

        $data['images'] = File::files($imagePath);
        $data['menu_aktif'] = 'asesor.gamification';
        return view('page.asesor.gamification.frame.add', $data);
    }

    public function insert()
    {
        //

        $messages = [
            'attributes' => [
                'require_star' => 'require star',
                "picture_select" => 'frame picture',
                "frame_picture" => 'frame picture',
            ],
        ];

        $validatedData = request()->validate([
            'require_star' => 'required|numeric|min:1',
            // 'frame_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'picture_select' =>'required',
        ], [], $messages['attributes']);


        if(request()->hasFile('frame_picture')) {
            $image = request()->file('frame_picture');
            $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $image->getClientOriginalExtension();
            $fileName = Str::slug('frame-' . $validatedData['require_star']) . $extension;
            $filePath = $image->move(public_path('assets\img\frames'), $fileName);
        }

        $frame = New frame;
        // $frame->frame_picture = 'frames/' .$fileName;
        $frame->frame_picture = $validatedData['picture_select'];
        $frame->require_star = $validatedData['require_star'];
        $frame->save();

        return redirect()->route('asesor.gamification.frame.index')->with('notif', "frame " . __("notification")["saved successfully"]);
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
        $findFrame = Frame::find($id);
        $imagePath = public_path('assets/img/frames');

        $data['datas'] = $findFrame;
        $data['images'] = File::files($imagePath);
        $data['menu_aktif'] = 'asesor.gamification';
        return view('page.asesor.gamification.frame.edit', $data);
    }

    public function update()
    {
        $messages = [
            'attributes' => [
                'require_star' => 'require star',
                "picture_select" => 'frame picture',
                "frame_picture" => 'frame picture',
            ],
        ];

        $validatedData = request()->validate([
            'id' => 'required',
            'require_star' => 'required|numeric|min:1',
            // 'frame_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'picture_select' =>'required',
        ], [], $messages["attributes"]);

        $frame = Frame::find($validatedData['id']);

        if(request()->hasFile('frame_picture')) {
            if($frame->frame_picture){
                $oldFilePath = public_path('assets/img/' . $frame->frame_picture);
                $splitOldFileName = explode('.', pathinfo($frame->frame_picture, PATHINFO_FILENAME));

                if(File::exists($oldFilePath)){
                    File::delete($oldFilePath);
                }
            }
            $image = request()->file('frame_picture');
            $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $image->getClientOriginalExtension();
            $fileName = Str::slug($splitOldFileName[0]) . '.' . $extension;
            $filePath = $image->move(public_path('assets\img\frames'), $fileName);
        }

        $frame->require_star = $validatedData['require_star'];
        $frame->frame_picture = $validatedData['picture_select'];
        $frame->save();

        return redirect()->route('asesor.gamification.frame.index')->with('notif', "Frame " . __("notification")["edited successfully"]);
    }

    public function remove($id)
    {
        $frame = Frame::find($id);
        // if($frame->frame_picture){
        //     $oldFilePath = public_path('assets/img/' . $frame->frame_picture);

        //     if(File::exists($oldFilePath)){
        //         File::delete($oldFilePath);
        //     }
        // }

        $frame->delete();
        return redirect()->route('asesor.gamification.frame.index')->with('notif', "Frame " . __("notification")["removed successfully"]);
    }
}

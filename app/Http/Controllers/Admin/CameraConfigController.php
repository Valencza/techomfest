<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CameraConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CameraConfigController extends Controller
{
    public function index()
    {
        $menu_aktif = 'admin.camera.settings';

        $datas = CameraConfig::orderBy('id', 'asc')->get();

        return view('page.admin.camera.settings.index', compact(
            'menu_aktif',
            'datas'
        ));
    }

    public function edit()
    {
        $menu_aktif = 'admin.camera.settings';

        $datas = CameraConfig::orderBy('id', 'asc')->get();

        return view('page.admin.camera.settings.edit', compact(
            'menu_aktif',
            'datas'
        ));
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'camera' => 'required|array',

            'camera.*.id' => 'required|exists:camera_configs,id',
            'camera.*.interval_ms' => 'required|integer|min:100',
            'camera.*.score_threshold' => 'required|numeric|min:0|max:1',
            'camera.*.min_confidence' => 'required|numeric|min:0|max:1',
            'camera.*.save_interval_ms' => 'required|integer|min:100',
            'camera.*.max_retry' => 'required|integer|min:1|max:10',
        ], [
            'camera.required' => __('camera-setup.validation.camera required'),

            'camera.*.interval_ms.required' => __('camera-setup.validation.interval required'),
            'camera.*.interval_ms.min' => __('camera-setup.validation.interval min'),

            'camera.*.score_threshold.required' => __('camera-setup.validation.score threshold required'),
            'camera.*.score_threshold.min' => __('camera-setup.validation.score threshold min'),
            'camera.*.score_threshold.max' => __('camera-setup.validation.score threshold max'),

            'camera.*.min_confidence.required' => __('camera-setup.validation.min confidence required'),
            'camera.*.min_confidence.min' => __('camera-setup.validation.min confidence min'),
            'camera.*.min_confidence.max' => __('camera-setup.validation.min confidence max'),

            'camera.*.save_interval_ms.required' => __('camera-setup.validation.save interval required'),
            'camera.*.save_interval_ms.min' => __('camera-setup.validation.save interval min'),

            'camera.*.max_retry.required' => __('camera-setup.validation.max retry required'),
            'camera.*.max_retry.min' => __('camera-setup.validation.max retry min'),
            'camera.*.max_retry.max' => __('camera-setup.validation.max retry max'),
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        foreach ($request->camera as $item) {
            $config = CameraConfig::findOrFail($item['id']);

            $config->update([
                'interval_ms' => $item['interval_ms'],
                'score_threshold' => $item['score_threshold'],
                'min_confidence' => $item['min_confidence'],
                'save_interval_ms' => $item['save_interval_ms'],
                'save_on_change_only' => isset($item['save_on_change_only']) ? 1 : 0,
                'max_retry' => $item['max_retry'],
                'save_expression_image' => isset($item['save_expression_image']) ? 1 : 0,
            ]);
        }

        return redirect()
            ->route('admin.camera.settings.index')
            ->with('success', __('camera-setup.update success'));
    }
}

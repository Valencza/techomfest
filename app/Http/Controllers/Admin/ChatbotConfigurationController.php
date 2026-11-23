<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prompt;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;

class ChatbotConfigurationController extends Controller
{
    private function getExternalCloudModels()
    {
        return collect([
            ['name' => 'gemini-2.5-flash-lite'],
            ['name' => 'gemini-2.0-flash-lite'],
            ['name' => 'gemini-2.5-flash'],
            ['name' => 'gemini-2.0-flash'],
            ['name' => 'gemini-flash-latest'],
        ]);
    }

    private function getAvailableModels()
    {
        if (env('TYPE_SERVER_CLOUD') == 'external') {
            return $this->getExternalCloudModels();
        }

        $getModels = Http::timeout(5)->get('127.0.0.1:11434/api/tags')->json();

        if (!isset($getModels['models']) || empty($getModels['models'])) {
            throw new \RuntimeException('No AI models found.');
        }

        return collect($getModels['models'])->map(function ($model) {
            return [
                'name' => $model['name'],
            ];
        });
    }

    public function index()
    {
        $cari = request('q');

        if (!empty($cari)) {
            $data['cari'] = $cari;
        } else {
            $data['cari'] = '';
        }

        $getPrompts = Prompt::when($cari, function ($query) use ($cari) {
            return $query->where('nameProfile', 'like', '%' . $cari . '%')
                ->orWhere('prompt', 'like', '%' . $cari . '%');
        })->paginate(10);

        $data['menu_aktif'] = "promptsConfiguration";
        $data['getPrompts'] = $getPrompts;
        $data['datas'] = $getPrompts;
        $prompts = Prompt::all();
        return view('page.admin.chatbot.configuration.index', $data);
    }

    public function create()
    {
        try {
            $models = $this->getAvailableModels();
        } catch (ConnectionException $e) {
            return redirect()->back()->with('error', 'Gagal menghubungi server AI. Silakan periksa koneksi atau server tujuan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengambil data model: ' . $e->getMessage());
        }

        $data['menu_aktif'] = "promptsConfiguration";
        $data['getModels'] = $models;

        return view('page.admin.chatbot.configuration.add', $data);
    }

    public function store(Request $request)
    {
        //        dd($request->all());
        $validation = $request->validate([
            'nameProfile' => 'required|string|max:255|unique:prompts',
            'model' => 'required|string',
            'prompt' => 'required|string',
        ]);


        $prompt = Prompt::create([
            'nameProfile' => $validation['nameProfile'],
            'prompt' => $validation['prompt'],
            'modelAI' => $validation['model'],
        ]);

        return redirect()->route('admin.chatconfiguration.index')->with('success', 'Prompt created successfully.');
    }

    public function edit($id)
    {
        $data['menu_aktif'] = "promptsConfiguration";
        $data['prompt'] = Prompt::findOrFail($id);

        try {
            $models = $this->getAvailableModels();
        } catch (ConnectionException $e) {
            return redirect()->back()->with('error', 'Gagal menghubungi server AI. Silakan periksa koneksi atau server tujuan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengambil data model: ' . $e->getMessage());
        }
        $data['getModels'] = $models;

        return view('page.admin.chatbot.configuration.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $prompt = Prompt::findOrFail($id);
        $prompt->nameProfile = $request->input('nameProfile');
        $prompt->prompt = $request->input('prompt');
        $prompt->modelAI = $request->input('model');
        $prompt->save();

        Artisan::call('cache:clear');
        return redirect()->route('admin.chatconfiguration.index')->with('success', 'Prompt updated successfully.');
    }

    public function destroy($id)
    {
        $prompt = Prompt::findOrFail($id);
        $prompt->delete();

        return redirect()->route('admin.chatconfiguration.index')->with('success', 'Prompt deleted successfully.');
    }
}

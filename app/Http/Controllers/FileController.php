<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\File;

use Illuminate\Support\Facades\File as IO;

class FileController extends Controller
{

    public function index(Request $req)
    {
        if (!$req['parent_id'])
            return response(File::whereNull('parent_id')->get());

        return response(File::where('parent_id', $req['parent_id'])->get());
    }

    public function addFolder(Request $req)
    {
        File::create($req->all());
        return response(null);
    }

    public function saveFile(Request $req)
    {
        $data = $req->all();
        $data['name'] = $this->proccessImage($req->file('file'));
        $data['isFile'] = 1;
        File::create($data);
        return response(null);
    }

    public function onDelete(Request $req)
    {
        $data = $req->all();
        if ($data['filename'])
            $this->deleteFile($data['filename']);
        else $this->fetchFiles($data["id"]);
        File::where('id', $data['id'])->delete();
        return response(null);
    }

    private function fetchFiles($id)
    {
        $curr = File::select(['id', 'name', 'isFile'])->where('parent_id', $id)->get();
        foreach ($curr as $file) {
            if ($file['isFile'] == 1) {
                $this->deleteFile($file['name']);
                continue;
            }

            $this->fetchFiles($file['id']);
        }
    }

    private function deleteFile($filename)
    {
        $path = public_path('files\\' . $filename);
        if (IO::exists($path))
            IO::delete($path);
    }

    private function proccessImage($file_to_store)
    {
        $file = $file_to_store;
        $filename = date('YmdHi') . $file->getClientOriginalName();
        $file->move(public_path('files'), $filename);

        return $filename;
    }
}

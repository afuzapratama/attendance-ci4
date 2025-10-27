<?php
namespace App\Controllers;
use App\Models\ClassModel;

class ClassesController extends BaseController
{
    public function index()
    {
        $model = new ClassModel();
        $data['classes'] = $model->orderBy('name', 'asc')->findAll();
        return view('classes/index', $data);
    }

    public function ajaxStore()
    {
        $model = new ClassModel();
        $name = $this->request->getPost('name');
        $code = trim((string)$this->request->getPost('code'));
        $id = $model->insert(['name'=>$name, 'code'=>$code ?: null]);
        if (!$code) {
            $gen = 'KLS' . str_pad((string)$id, 3, '0', STR_PAD_LEFT);
            $model->update($id, ['code'=>$gen]);
        }
        return $this->response->setJSON(['ok'=>true,'id'=>$id]);
    }

    public function ajaxUpdate($id)
    {
        $model = new ClassModel();
        $name = $this->request->getPost('name');
        $code = trim((string)$this->request->getPost('code'));
        if (!$code) $code = 'KLS' . str_pad((string)$id, 3, '0', STR_PAD_LEFT);
        $model->update($id, ['name'=>$name, 'code'=>$code]);
        return $this->response->setJSON(['ok'=>true]);
    }

    public function delete($id)
    {
        $model = new ClassModel();
        $model->delete($id);
        return redirect()->to('/classes')->with('success','Class deleted');
    }
}

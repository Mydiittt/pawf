<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\PostModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class PostAdmin extends BaseController
{
    public function index()
    {
    $post = new PostModel();

    // ambil keyword dari input search
    $keyword = $this->request->getGet('keyword');

    // cek apakah ada keyword
    if ($keyword) {
        $data['posts'] = $post
            ->like('title', $keyword)
            ->orLike('content', $keyword)
            ->findAll();
    } else {
        $data['posts'] = $post->findAll();
    }

    $data['total'] = $post->countAll();
    $data['published'] = $post->where('status', 'published')->countAllResults();
    $data['draft'] = $post->where('status', 'draft')->countAllResults();

    echo view('admin/admin_post_list', $data);
}

    //--------------------------------------------------------------

    public function preview($id)
    {
        $post = new PostModel();
        $data['post'] = $post->where('id', $id)->first();

        if(!$data['post']){
            throw PageNotFoundException::forPageNotFound();
        }
        echo view('post_detail', $data);
    }

    //--------------------------------------------------------------

    public function create()
    {
        // lakukan validasi
        $validation =  \Config\Services::validation();
        $validation->setRules(['title' => 'required']);
        $isDataValid = $validation->withRequest($this->request)->run();

        // jika data valid, simpan ke database
        if($isDataValid){
            $post = new PostModel();
            $post->insert([
                "title" => $this->request->getPost('title'),
                "content" => $this->request->getPost('content'),
                "status" => $this->request->getPost('status'),
                "slug" => url_title($this->request->getPost('title'), '-', TRUE)
            ]);
            return redirect('admin/post');
        }

        // tampilkan form create
        echo view('admin/admin_post_create');
    }

    //--------------------------------------------------------------

    public function edit($id)
    {
        // ambil artikel yang akan diedit
        $post = new PostModel();
        $data['post'] = $post->where('id', $id)->first();

        // lakukan validasi data artikel
        $validation =  \Config\Services::validation();
        $validation->setRules([
            'id' => 'required',
            'title' => 'required'
        ]);
        $isDataValid = $validation->withRequest($this->request)->run();

        // jika data valid, simpan ke database
        if($isDataValid){
            $post->update($id, [
                "title" => $this->request->getPost('title'),
                "content" => $this->request->getPost('content'),
                "status" => $this->request->getPost('status')
            ]);
            return redirect('admin/post');
        }

        // tampilkan form edit
        echo view('admin/admin_post_update', $data);
    }

    //--------------------------------------------------------------

    public function delete($id)
    {
        $post = new PostModel();
        $post->delete($id);
        return redirect('admin/post');
    }

    //--------------------------------------------------------------

    public function setting()
    {
        // Handle form submission for settings
        if ($this->request->getMethod() === 'post') {
            $settings = [
                'blog_title' => $this->request->getPost('blog_title'),
                'blog_description' => $this->request->getPost('blog_description'),
                'posts_per_page' => $this->request->getPost('posts_per_page'),
                'enable_comments' => $this->request->getPost('enable_comments') ? 1 : 0,
                'enable_search' => $this->request->getPost('enable_search') ? 1 : 0,
            ];

            // In a real app, save these to database
            session()->setFlashdata('success', 'Settings updated successfully!');
            return redirect('admin/setting');
        }

        // Get existing settings (from session or default values)
        $data['settings'] = [
            'blog_title' => session()->get('blog_title') ?? 'MyBlog',
            'blog_description' => session()->get('blog_description') ?? 'Welcome to my blog',
            'posts_per_page' => session()->get('posts_per_page') ?? 10,
            'enable_comments' => session()->get('enable_comments') ?? 1,
            'enable_search' => session()->get('enable_search') ?? 1,
        ];

        echo view('admin/admin_setting', $data);
    }
}
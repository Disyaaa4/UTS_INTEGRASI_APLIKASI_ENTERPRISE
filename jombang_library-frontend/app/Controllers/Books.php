<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Books extends Controller
{
    private $apiUrl = 'http://127.0.0.1:8000/api/books'; 

    public function index()
    {
        $books = $this->fetchApi($this->apiUrl);
        return view('books/index', ['books' => $books ?? []]);
    }

    public function create()
    {
        return view('books/create');
    }

    public function store()
    {
        $data = [
            'Judul' => $this->request->getPost('Judul'),
            'Pengarang' => $this->request->getPost('Pengarang'),
            'Penerbit' => $this->request->getPost('Penerbit'),
            'Tahun_terbit' => $this->request->getPost('Tahun_terbit'),
            'Jumlah_halaman' => $this->request->getPost('Jumlah_halaman'),
            'Kategori' => $this->request->getPost('Kategori'),
            'ISBN' => $this->request->getPost('ISBN'),
            'Status' => $this->request->getPost('Status'),
        ];

        $response = $this->postApi($this->apiUrl, $data);
        
        if ($response) {
            return redirect()->to('/books')->with('success', 'Buku berhasil ditambahkan');
        }
        
        return redirect()->back()->with('error', 'Gagal menambahkan buku');
    }

    public function edit($id)
    {
        $book = $this->fetchApi($this->apiUrl . '/' . $id);
        
        if (!$book) {
            return redirect()->to('/books')->with('error', 'Buku tidak ditemukan');
        }
        
        return view('books/edit', ['book' => $book]);
    }

    public function update($id)
    {
        $data = [
            'Judul' => $this->request->getPost('Judul'),
            'Pengarang' => $this->request->getPost('Pengarang'),
            'Penerbit' => $this->request->getPost('Penerbit'),
            'Tahun_terbit' => $this->request->getPost('Tahun_terbit'),
            'Jumlah_halaman' => $this->request->getPost('Jumlah_halaman'),
            'Kategori' => $this->request->getPost('Kategori'),
            'ISBN' => $this->request->getPost('ISBN'),
            'Status' => $this->request->getPost('Status'),
        ];

        $response = $this->putApi($this->apiUrl . '/' . $id, $data);
        
        if ($response) {
            return redirect()->to('/books')->with('success', 'Buku berhasil diupdate');
        }
        
        return redirect()->back()->with('error', 'Gagal mengupdate buku');
    }

    public function delete($id)
    {
        $response = $this->deleteApi($this->apiUrl . '/' . $id);
        
        if ($response) {
            return redirect()->to('/books')->with('success', 'Buku berhasil dihapus');
        }
        
        return redirect()->back()->with('error', 'Gagal menghapus buku');
    }

    // Helper Methods untuk API Call
    private function fetchApi($url)
    {
        $client = \Config\Services::curlrequest();
        
        try {
            $response = $client->get($url, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json'
                ],
                'http_errors' => false
            ]);
            
            $statusCode = $response->getStatusCode();
            
            if ($statusCode == 200) {
                return json_decode($response->getBody(), true);
            }
            
            log_message('error', 'API Fetch Error: Status ' . $statusCode);
            return null;
        } catch (\Exception $e) {
            log_message('error', 'API Fetch Error: ' . $e->getMessage());
            return null;
        }
    }

    private function postApi($url, $data)
    {
        $client = \Config\Services::curlrequest();
        
        try {
            $response = $client->post($url, [
                'json' => $data,
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json'
                ],
                'http_errors' => false
            ]);
            
            $statusCode = $response->getStatusCode();
            
            if ($statusCode == 200 || $statusCode == 201) {
                return json_decode($response->getBody(), true);
            }
            
            log_message('error', 'API Post Error: Status ' . $statusCode . ' Response: ' . $response->getBody());
            return null;
        } catch (\Exception $e) {
            log_message('error', 'API Post Error: ' . $e->getMessage());
            return null;
        }
    }

    private function putApi($url, $data)
    {
        $client = \Config\Services::curlrequest();
        
        try {
            $response = $client->request('PUT', $url, [
                'json' => $data,
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json'
                ],
                'http_errors' => false
            ]);
            
            $statusCode = $response->getStatusCode();
            
            if ($statusCode == 200) {
                return json_decode($response->getBody(), true);
            }
            
            log_message('error', 'API Put Error: Status ' . $statusCode . ' Response: ' . $response->getBody());
            return null;
        } catch (\Exception $e) {
            log_message('error', 'API Put Error: ' . $e->getMessage());
            return null;
        }
    }

    private function deleteApi($url)
    {
        $client = \Config\Services::curlrequest();
        
        try {
            $response = $client->delete($url, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json'
                ],
                'http_errors' => false
            ]);
            
            $statusCode = $response->getStatusCode();
            
            if ($statusCode == 200 || $statusCode == 204) {
                return true;
            }
            
            log_message('error', 'API Delete Error: Status ' . $statusCode);
            return null;
        } catch (\Exception $e) {
            log_message('error', 'API Delete Error: ' . $e->getMessage());
            return null;
        }
    }
}
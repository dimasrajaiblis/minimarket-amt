<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Products extends BaseController
{
    public function index()
    {
        $model = new ProductModel();
        $products = $model->orderBy('name')->findAll();

        if (session('role') !== 'owner') {
            foreach ($products as &$product) {
                unset($product['capital_price']);
            }
            unset($product);
        }

        return view('products/index', [
            'products' => $products
        ]);
    }

    public function new()
    {
        return view('products/form', [
            'product' => null
        ]);
    }

    public function create()
    {
        return $this->saveProduct();
    }

    public function edit($id)
    {
        $product = (new ProductModel())->find($id);

        if (!$product) {
            return redirect()->to('/products')
                ->with('error', 'Barang tidak ditemukan.');
        }

        return view('products/form', [
            'product' => $product
        ]);
    }

    public function update($id)
    {
        return $this->saveProduct($id);
    }

    private function saveProduct($id = null)
    {
        $rules = [
            'code' => 'required|max_length[50]',
            'name' => 'required|max_length[150]',
            'stock' => 'required|integer|greater_than_equal_to[0]',
            'selling_price' => 'required|decimal|greater_than[0]',
            'capital_price' => 'required|decimal|greater_than_equal_to[0]',
            'expired_at' => 'permit_empty|valid_date[Y-m-d]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $expiredAt = $this->request->getPost('expired_at');

        if ($expiredAt !== null && $expiredAt !== '') {
            $date = \DateTime::createFromFormat('!Y-m-d', $expiredAt);

            if (!$date || $date->format('Y-m-d') !== $expiredAt) {
                return redirect()->back()
                    ->withInput()
                    ->with('errors', [
                        'expired_at' => 'Format tanggal kedaluwarsa tidak valid.'
                    ]);
            }

            $expiredAt = $date->format('Y-m-d');
        } else {
            $expiredAt = null;
        }

        $data = [
            'code' => trim($this->request->getPost('code')),
            'name' => trim($this->request->getPost('name')),
            'stock' => (int) $this->request->getPost('stock'),
            'expired_at' => $expiredAt,
            'selling_price' => $this->request->getPost('selling_price'),
            'capital_price' => $this->request->getPost('capital_price'),
        ];

        $model = new ProductModel();

        if ($id) {
            $model->update($id, $data);
        } else {
            $model->insert($data);
        }

        return redirect()->to('/products')
            ->with('success', 'Data barang berhasil disimpan.');
    }

    public function delete($id)
    {
        (new ProductModel())->delete($id);

        return redirect()->to('/products')
            ->with('success', 'Barang berhasil dihapus.');
    }
}

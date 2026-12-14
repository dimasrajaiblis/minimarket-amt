<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\SaleModel;
use App\Models\SaleItemModel;
use Throwable;

class Transactions extends BaseController
{
    public function index()
    {
        $sales = (new SaleModel())
            ->orderBy('id', 'DESC')
            ->findAll(100);

        return view('transactions/index', [
            'sales' => $sales,
        ]);
    }

    public function new()
    {
        $products = (new ProductModel())
            ->where('stock >', 0)
            ->orderBy('name', 'ASC')
            ->findAll();

        return view('transactions/new', [
            'products' => $products,
        ]);
    }

    public function save()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/login');
        }

        $items = $this->request->getPost('items');

        if (!is_array($items) || empty($items)) {
            return redirect()->back()
                ->with('error', 'Pilih minimal satu barang.');
        }

        $db = db_connect();
        $productModel = new ProductModel();
        $saleModel = new SaleModel();
        $saleItemModel = new SaleItemModel();

        $prepared = [];
        $totalCents = 0;

        foreach ($items as $productId => $quantity) {
            if (!ctype_digit((string) $productId) || (int) $productId < 1) {
                return redirect()->back()
                    ->with('error', 'Data barang tidak valid.');
            }

            if (!ctype_digit((string) $quantity)) {
                return redirect()->back()
                    ->with('error', 'Jumlah barang harus berupa bilangan bulat.');
            }

            $quantity = (int) $quantity;

            if ($quantity === 0) {
                continue;
            }

            if ($quantity < 0) {
                return redirect()->back()
                    ->with('error', 'Jumlah barang tidak boleh negatif.');
            }

            $product = $productModel->find((int) $productId);

            if (!$product) {
                return redirect()->back()
                    ->with('error', 'Barang tidak ditemukan.');
            }

            $priceCents = (int) round((float) $product['selling_price'] * 100);
            $subtotalCents = $priceCents * $quantity;

            $totalCents += $subtotalCents;

            $prepared[] = [
                'product' => $product,
                'quantity' => $quantity,
                'price_cents' => $priceCents,
                'subtotal_cents' => $subtotalCents,
            ];
        }

        if (empty($prepared)) {
            return redirect()->back()
                ->with('error', 'Masukkan jumlah barang minimal satu.');
        }

        $db->transBegin();

        try {
            $invoice = 'INV-' . date('YmdHis') . '-' . random_int(1000, 9999);

            $saleId = $saleModel->insert([
                'invoice' => $invoice,
                'user_id' => session()->get('user_id'),
                'total' => number_format($totalCents / 100, 2, '.', ''),
                'created_at' => date('Y-m-d H:i:s'),
            ], true);

            if (!$saleId) {
                throw new \RuntimeException('Gagal menyimpan transaksi.');
            }

            foreach ($prepared as $line) {
                $product = $line['product'];
                $quantity = $line['quantity'];

                // Kurangi stok hanya jika stok masih mencukupi.
                $db->table('products')
                    ->set('stock', 'stock - ' . $quantity, false)
                    ->where('id', $product['id'])
                    ->where('stock >=', $quantity)
                    ->update();

                if ($db->affectedRows() !== 1) {
                    throw new \RuntimeException(
                        'Stok ' . $product['name'] . ' tidak mencukupi.'
                    );
                }

                $saved = $saleItemModel->insert([
                    'sale_id' => $saleId,
                    'product_id' => $product['id'],
                    'product_name' => $product['name'],
                    'qty' => $quantity,
                    'price' => number_format($line['price_cents'] / 100, 2, '.', ''),
                    'capital_price' => $product['capital_price'],
                    'subtotal' => number_format($line['subtotal_cents'] / 100, 2, '.', ''),
                ]);

                if (!$saved) {
                    throw new \RuntimeException('Gagal menyimpan detail transaksi.');
                }
            }

            if (!$db->transStatus()) {
                throw new \RuntimeException('Transaksi database gagal.');
            }

            $db->transCommit();

            return redirect()->to('/transactions/receipt/' . $saleId);

        } catch (Throwable $e) {
            $db->transRollback();

            log_message('error', 'Transaksi gagal: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }

    public function receipt($id)
    {
        $sale = (new SaleModel())->find($id);

        if (!$sale) {
            return redirect()->to('/transactions')
                ->with('error', 'Transaksi tidak ditemukan.');
        }

        $items = (new SaleItemModel())
            ->where('sale_id', $id)
            ->findAll();

        return view('transactions/receipt', [
            'sale' => $sale,
            'items' => $items,
        ]);
    }
}

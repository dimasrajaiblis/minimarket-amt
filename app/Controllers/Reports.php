<?php

namespace App\Controllers;

use DateTime;

class Reports extends BaseController
{
    public function index()
    {
        $today = date('Y-m-d');
        $firstDay = date('Y-m-01');

        $from = $this->request->getGet('from') ?: $firstDay;
        $to = $this->request->getGet('to') ?: $today;

        // Validasi format tanggal.
        $fromDate = DateTime::createFromFormat('!Y-m-d', $from);
        $toDate = DateTime::createFromFormat('!Y-m-d', $to);

        if (
            !$fromDate ||
            !$toDate ||
            $fromDate->format('Y-m-d') !== $from ||
            $toDate->format('Y-m-d') !== $to
        ) {
            return redirect()->to('/reports')
                ->with('error', 'Format tanggal laporan tidak valid.');
        }

        if ($from > $to) {
            return redirect()->to('/reports')
                ->with('error', 'Tanggal awal tidak boleh melewati tanggal akhir.');
        }

        $db = db_connect();

        // Ambil transaksi beserta modal dan keuntungan per invoice.
        $sales = $db->table('sales s')
            ->select('
                s.id,
                s.invoice,
                s.created_at,
                s.total,
                COALESCE(SUM(si.capital_price * si.qty), 0) AS modal,
                s.total - COALESCE(SUM(si.capital_price * si.qty), 0) AS profit
            ')
            ->join('sale_items si', 'si.sale_id = s.id', 'left')
            ->where('s.created_at >=', $from . ' 00:00:00')
            ->where('s.created_at <=', $to . ' 23:59:59')
            ->groupBy('s.id, s.invoice, s.created_at, s.total')
            ->orderBy('s.created_at', 'DESC')
            ->get()
            ->getResultArray();

        // Hitung ringkasan laporan.
        $omzet = 0;
        $modal = 0;
        $profit = 0;

        foreach ($sales as $sale) {
            $omzet += (float) $sale['total'];
            $modal += (float) $sale['modal'];
            $profit += (float) $sale['profit'];
        }

        return view('reports/index', [
            'sales' => $sales,
            'from' => $from,
            'to' => $to,
            'omzet' => $omzet,
            'modal' => $modal,
            'profit' => $profit,
            'totalTransactions' => count($sales),
        ]);
    }
}

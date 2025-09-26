<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TrPenjualan;
use Illuminate\Http\Request;

class TrPenjualanController extends Controller
{
    public function index(Request $request)
    {
        $hilangBarangs = TrPenjualan::orderByDesc('pjl_id');

        if (!empty($request->pjl_id)) {
            $hilangBarangs = $hilangBarangs->where('pjl_id', 'LIKE', '%' . $request->pjl_id . '%');
        }

        if (!empty($request->pjl_tanggal)) {
            $hilangBarangs = $hilangBarangs->where('pjl_tanggal', 'LIKE', '%' . $request->pjl_tanggal . '%');
        }

        if (!empty($request->pjl_gud_id)) {
            $hilangBarangs = $hilangBarangs->where('pjl_gud_id', 'LIKE', '%' . $request->pjl_gud_id . '%');
        }

        if (!empty($request->pjl_cus_id)) {
            $hilangBarangs = $hilangBarangs->where('pjl_cus_id', 'LIKE', '%' . $request->pjl_cus_id . '%');
        }
        if (!empty($request->pjl_cus_is_member)) {
            $hilangBarangs = $hilangBarangs->where('pjl_cus_is_member', 'LIKE', '%' . $request->pjl_cus_is_member . '%');
        }
        if (!empty($request->pjl_catatan)) {
            $hilangBarangs = $hilangBarangs->where('pjl_catatan', 'LIKE', '%' . $request->pjl_catatan . '%');
        }

        if (!empty($request->pjl_void)) {
            $hilangBarangs = $hilangBarangs->where('pjl_void', 'LIKE', '%' . $request->pjl_void . '%');
        }
        if (!empty($request->pjl_create_user)) {
            $hilangBarangs = $hilangBarangs->where('pjl_create_user', 'LIKE', '%' . $request->pjl_create_user . '%');
        }

        $hilangBarangs = $hilangBarangs->paginate(25);

        return Http::jsonSuccess('List Penjualan retrieved', ['penjualans' => $hilangBarangs]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateRequest $request)
    {
        $data = $request->validated();

        try {
            // map detail to qty for stock checking purpose
            $detailToQtyMap = [];
            foreach ($data['details'] as $detail) {
                $detailToQtyMap[$detail['dhil_prd_id']] = $detail['dhil_qty'];
            }

            // check stock
            foreach (
                MsStok::where('stk_gud_id', $data['hil_gud_id'])
                    ->whereIn('stk_prd_id', Arr::map($data['details'], function ($detail) {
                        return $detail['dhil_prd_id'];
                    }))
                    ->cursor() as $stok
            ) {
                if ($stok->stk_qty - $detailToQtyMap[$stok->stk_prd_id] < 0) {
                    return Http::jsonError('Stok produk: ' . $stok->stk_prd_id . ' tidak mencukupi', NULL);
                }
            }

            $trData = Arr::except($data, 'details');
            $totalBiaya = collect($data['details'])->sum(function ($detail) {
                return $detail['dhil_biaya'] * $detail['dhil_qty'];
            });
            Arr::set($trData, 'hil_total_biaya', $totalBiaya);

            $tr = TrHilangBarang::create($trData);
            $tr->details()->saveMany(
                Arr::map($data['details'], function ($detail) {
                    return new DtHilangBarang($detail);
                })
            );

            // reduce current stock
            CalculateStok::reduceFromHilangBarang($data['hil_gud_id'], $tr->hil_id);

            return Http::jsonSuccess('Transaksi berhasil disimpan', ['hilang_barang' => $tr]);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return Http::jsonError('Internal server error', NULL);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $tr = TrHilangBarang::with([
                'details' => function ($query) {
                    $query->select(['dt_hilang_barang.*', 'ms_produk.prd_nama AS dhil_prd_nama'])->leftJoin('ms_produk', 'ms_produk.prd_id', 'dt_hilang_barang.dhil_prd_id');
                }
            ])->find($id);
            if (empty($tr)) {
                return Http::jsonError('Transaksi tidak ditemukan', NULL, JsonResponse::HTTP_NOT_FOUND);
            }
            return Http::jsonSuccess('Transaksi berhasil diambil', ['hilang_barang' => $tr]);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return Http::jsonError('Internal server error', NULL);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

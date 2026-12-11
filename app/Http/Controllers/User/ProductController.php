<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Operator;
use App\Models\Product;
use App\Models\Promo;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Helper to detect operator from Indonesian phone number prefixes
     */
    public static function getOperatorFromPrefix(string $phone): ?string
    {
        $clean = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($clean, '628')) {
            $clean = '08' . substr($clean, 3);
        }

        $prefix = substr($clean, 0, 4);

        $telkomsel = ['0811', '0812', '0813', '0821', '0822', '0823', '0852', '0853'];
        $byu = ['0851'];
        $indosat = ['0814', '0815', '0816', '0855', '0856', '0857', '0858'];
        $xl = ['0817', '0818', '0819', '0859', '0877', '0878'];
        $tri = ['0895', '0896', '0897', '0898', '0899'];
        $smartfren = ['0881', '0882', '0883', '0884', '0885', '0886', '0887', '0888', '0889'];
        $axis = ['0831', '0832', '0833', '0838'];

        if (in_array($prefix, $byu)) return 'by.U';
        if (in_array($prefix, $telkomsel)) return 'Telkomsel';
        if (in_array($prefix, $indosat)) return 'IM3 Indosat';
        if (in_array($prefix, $xl)) return 'XL';
        if (in_array($prefix, $tri)) return 'Tri';
        if (in_array($prefix, $smartfren)) return 'Smartfren';
        if (in_array($prefix, $axis)) return 'AXIS';

        return null;
    }

    /**
     * API for live operator detection on phone input
     */
    public function detectOperator(Request $request)
    {
        $phone = $request->query('phone', '');
        $opName = self::getOperatorFromPrefix($phone);

        if ($opName) {
            $operator = Operator::where('operator_name', $opName)
                ->where('status', 'active')
                ->first();

            if ($operator) {
                return response()->json([
                    'found' => true,
                    'operator_id' => $operator->id,
                    'operator_name' => $operator->operator_name,
                    'logo' => $operator->logo,
                ]);
            }
        }

        return response()->json(['found' => false]);
    }

    /**
     * Pulsa Purchase View
     */
    public function indexPulsa(Request $request)
    {
        $operators = Operator::where('status', 'active')->get();
        $category = Category::where('category_name', 'Pulsa')->first();

        $selectedOperatorId = $request->query('operator_id', $operators->first()?->id);
        $selectedOperator = $operators->firstWhere('id', $selectedOperatorId) ?? $operators->first();

        $products = Product::where('category_id', $category?->id)
            ->where('status', 'active')
            ->when($selectedOperatorId, function($q) use ($selectedOperatorId) {
                $q->where('operator_id', $selectedOperatorId);
            })
            ->orderBy('price', 'asc')
            ->get();

        $promos = Promo::where('status', 'active')
            ->where('end_date', '>=', now())
            ->get();

        return view('user.products.pulsa', compact(
            'operators',
            'products',
            'selectedOperatorId',
            'selectedOperator',
            'promos'
        ));
    }

    /**
     * Internet Package Purchase View
     */
    public function indexInternet(Request $request)
    {
        $operators = Operator::where('status', 'active')->get();
        $category = Category::where('category_name', 'Paket Internet')->first();

        $selectedOperatorId = $request->query('operator_id', $operators->first()?->id);

        $products = Product::where('category_id', $category?->id)
            ->where('status', 'active')
            ->when($selectedOperatorId, function($q) use ($selectedOperatorId) {
                $q->where('operator_id', $selectedOperatorId);
            })
            ->orderBy('price', 'asc')
            ->get();

        $promos = Promo::where('status', 'active')
            ->where('end_date', '>=', now())
            ->get();

        return view('user.products.internet', compact(
            'operators',
            'products',
            'selectedOperatorId',
            'promos'
        ));
    }

    /**
     * Validate Promo Code
     */
    public function checkPromo(Request $request)
    {
        $request->validate([
            'promo_code' => 'required|string',
            'product_id' => 'required|exists:products,id',
        ]);

        $product = Product::findOrFail($request->product_id);
        $promo = Promo::where('promo_code', strtoupper(trim($request->promo_code)))->first();

        if (!$promo) {
            return response()->json([
                'success' => false,
                'message' => 'Kode promo tidak ditemukan.',
            ], 404);
        }

        if (!$promo->isValid()) {
            return response()->json([
                'success' => false,
                'message' => 'Kode promo sudah kedaluwarsa atau tidak aktif.',
            ], 422);
        }

        $discount = $promo->calculateDiscount((float)$product->price);
        $finalPrice = max(0, (float)$product->price - $discount);

        return response()->json([
            'success' => true,
            'message' => "Promo '{$promo->promo_name}' berhasil diterapkan!",
            'discount' => $discount,
            'original_price' => (float)$product->price,
            'final_price' => $finalPrice,
            'promo_code' => $promo->promo_code,
        ]);
    }
}

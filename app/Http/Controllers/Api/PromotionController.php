<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DiscountResource;
use App\Models\Discount;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;


class PromotionController extends Controller
{
    use ApiResponseTrait;

    public function banners(Request $request)
    {
        $limit = (int) $request->input('limit', 5);

        $banners = Discount::active()
            ->whereNotNull('banner_image')
            ->where('is_public', true)
            ->orderByDesc('priority')
            ->limit($limit)
            ->get();

        return $this->successResponse(
            DiscountResource::collection($banners)
        );
    }

    public function deals(Request $request)
    {
        $limit = (int) $request->input('limit', 6);

        $deals = Discount::active()
            ->where('is_public', true)
            ->with(['freeProduct.featuredImage'])
            ->orderByDesc('priority')
            ->orderByDesc('starts_at')
            ->limit($limit)
            ->get();

        return $this->successResponse(
            DiscountResource::collection($deals)
        );
    }

    public function productDiscounts(Request $request, int $product)
    {
        $quantity = (int) $request->input('quantity', 1);

        $discounts = Discount::active()
            ->applicableToProduct($product)
            ->get();

        return $this->successResponse(
            DiscountResource::collection($discounts)
        );
    }
}

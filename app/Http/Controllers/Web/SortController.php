<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\SortService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SortController extends Controller
{
    public function __construct(
        private SortService $sortService
    ) {}

    /**
     * Сортировка товара/категории
     */
    public function sort(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:product,category',
            'id' => 'required|integer',
            'new_order' => 'required|integer|min:0',
            'new_category_id' => 'nullable|integer|exists:categories,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Validation failed',
                'messages' => $validator->errors()
            ], 422);
        }

        $result = $this->sortService->sortItem(
            $request->input('type'),
            $request->input('id'),
            $request->input('new_order'),
            $request->input('new_category_id')
        );

        if (!$result) {
            return response()->json([
                'error' => 'Item not found'
            ], 404);
        }

        return response()->json([
            'message' => 'Successfully sorted/moved',
            'data' => $result
        ]);
    }
}

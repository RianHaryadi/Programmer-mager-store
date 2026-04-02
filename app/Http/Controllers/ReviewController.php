<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'nullable|exists:products,id',
            'service_request_id' => 'nullable|exists:service_requests,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        if (empty($validated['product_id']) && empty($validated['service_request_id'])) {
            return back()->with('error', 'Produk atau Jasa harus diisi.');
        }

        // Check for existing review
        $existing = Review::where('user_id', auth()->id())
            ->when(!empty($validated['product_id']), function ($q) use ($validated) {
            return $q->where('product_id', $validated['product_id']);
        })
            ->when(!empty($validated['service_request_id']), function ($q) use ($validated) {
            return $q->where('service_request_id', $validated['service_request_id']);
        })
            ->exists();

        if ($existing) {
            return back()->with('error', 'Anda sudah memberikan ulasan untuk ini sebelumnya.');
        }

        $validated['user_id'] = auth()->id();
        $validated['is_approved'] = true; // Auto-approve for now

        Review::create($validated);

        // Update product average rating
        if (!empty($validated['product_id'])) {
            $product = \App\Models\Product::find($validated['product_id']);
            $avg = $product->reviews()->avg('rating');
            $product->update([
                'average_rating' => $avg,
                'review_count' => $product->reviews()->count(),
            ]);
        }

        return back()->with('success', 'Ulasan berhasil dikirim. Terima kasih!');
    }
}

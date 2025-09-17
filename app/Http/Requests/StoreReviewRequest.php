<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000'
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $user = auth()->user();
            $productId = $this->product_id;

            // Check if user has already reviewed this product
            $existingReview = \App\Models\Review::where('user_id', $user->id)
                ->where('product_id', $productId)
                ->first();

            if ($existingReview) {
                $validator->errors()->add('product_id', 'You have already reviewed this product');
            }

            // Check if user has purchased this product
            $hasPurchased = \App\Models\Order::whereHas('orderItems', function ($query) use ($productId) {
                    $query->where('product_id', $productId);
                })
                ->where('user_id', $user->id)
                ->exists();

            if (!$hasPurchased) {
                $validator->errors()->add('product_id', 'You can only review products you have purchased');
            }
        });
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'product_id.required' => 'Product ID is required',
            'product_id.exists' => 'Selected product does not exist',
            'rating.required' => 'Rating is required',
            'rating.integer' => 'Rating must be an integer',
            'rating.min' => 'Rating must be at least 1',
            'rating.max' => 'Rating cannot be more than 5',
            'comment.max' => 'Comment cannot exceed 1000 characters',
        ];
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function index()
    {
        $addresses = auth()->user()->addresses()->latest()->get();
        return response()->json([
            'success' => true,
            'data' => $addresses
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'province' => 'required|string',
            'city' => 'required|string',
            'address' => 'required|string',
            'postal_code' => 'required|string|size:10',
            'recipient_name' => 'required|string',
            'recipient_phone' => 'required|string|iran_mobile', // اگر laravel-iranian-validation داری
            'is_default' => 'sometimes|boolean'
        ]);

        // اگر این آدرس پیش‌فرض بود، بقیه رو غیرپیش‌فرض کن
        if ($request->boolean('is_default')) {
            auth()->user()->addresses()->update(['is_default' => false]);
        }

        $address = auth()->user()->addresses()->create($data);

        return response()->json([
            'success' => true,
            'message' => 'آدرس با موفقیت اضافه شد',
            'data' => $address
        ], 201);
    }

    public function show(Address $address)
    {
        $this->authorizeAddress($address);
        return response()->json(['success' => true, 'data' => $address]);
    }

    public function update(Request $request, Address $address)
    {
        $this->authorizeAddress($address);

        $data = $request->validate([
            'title' => 'sometimes|required|string',
            'province' => 'sometimes|required|string',
            'city' => 'sometimes|required|string',
            'address' => 'sometimes|required|string',
            'postal_code' => 'sometimes|required|string|size:10',
            'recipient_name' => 'sometimes|required|string',
            'recipient_phone' => 'sometimes|required|string',
            'is_default' => 'sometimes|boolean'
        ]);

        if ($request->boolean('is_default')) {
            auth()->user()->addresses()->update(['is_default' => false]);
        }

        $address->update($data);

        return response()->json([
            'success' => true,
            'message' => 'آدرس بروز شد',
            'data' => $address
        ]);
    }

    public function destroy(Address $address)
    {
        $this->authorizeAddress($address);
        $address->delete();

        return response()->json(['success' => true, 'message' => 'آدرس حذف شد']);
    }

    // متد کمکی برای چک کردن مالکیت آدرس
    protected function authorizeAddress(Address $address)
    {
        if ($address->user_id !== auth()->id()) {
            abort(403, 'دسترسی ممنوع');
        }
    }
}

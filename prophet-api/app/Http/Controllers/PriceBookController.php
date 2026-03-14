<?php
namespace App\Http\Controllers;
use App\Models\PriceBook;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Exception;

class PriceBookController extends Controller
{
    public function getPriceBook(Request $request)
    {
        try {
            $services = Service::where('user_id', auth()->id())->get();

            return response()->json([
                'success' => true,
                'message' => 'Price book list fetched successfully!',
                'data'    => $services
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Internal Server Error! Something went wrong.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function addService(Request $request)
    {
        try {
            $request->validate([
                'name'     => 'required|string',
                'category' => 'required|string',
                'price'    => 'required|numeric',
            ]);

            $service = Service::create([
                'user_id'      => auth()->id(),
                'service_name' => $request->name,
                'category'     => $request->category,
                'price'        => $request->price,
            ]);

            return response()->json(['success' => true, 'message' => 'Service added!', 'data' => $service], 201);

        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Exception;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        try {
            $user = $request->user();
            $team = $user->teams()->first();

            if (!$team) {
                return response()->json([
                    'success' => false,
                    'message' => 'No team found. Please join a team first.'
                ], 404);
            }

            $services = Service::where('team_id', $team->id)->get();
            
            return response()->json([
                'success' => true,
                'data' => $services
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching services.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

   public function store(Request $request)
{
    try {
        $user = $request->user();
                $team = \App\Models\Team::where('owner_id', $user->id)->first() 
                ?? $user->teams()->first();

        if (!$team) {
            return response()->json([
                'success' => false,
                'message' => 'You must belong to a team to add services. Please create a team first.',
                'user_id' => $user->id
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'service_name' => 'required|string',
            'price' => 'required|numeric'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        $service = Service::create([
            'service_name' => $request->service_name,
            'price' => $request->price,
            'team_id' => $team->id
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Service added successfully!',
            'team_name' => $team->team_name, 
            'data' => $service
        ], 201);

    } catch (Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Something went wrong.',
            'error' => $e->getMessage()
        ], 500);
    }
}}
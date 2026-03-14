<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Exception;

class TeamController extends Controller
{
    public function createTeam(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'team_name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $user = $request->user();

        $team = Team::create([
            'team_name'        => $request->team_name,
            'team_code'        => strtoupper(substr(md5(uniqid()), 0, 6)),
            'owner_id'         => $user->id,
            'business_address' => $request->business_address ?? null,
            'employee_count'   => $request->employee_count   ?? null,
            'plan_type'        => $request->plan_type        ?? 'Standard Plan',
        ]);
        DB::table('team_user')->insertOrIgnore([
            'user_id'    => $user->id,
            'team_id'    => $team->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Team created successfully!',
            'team'    => $team
        ], 201);
    }

    public function joinTeam(Request $request)
    {
        try {
            $team = Team::where('team_code', strtoupper($request->team_code))->first();

            if (!$team) {
                return response()->json([
                    'success' => false,
                    'message' => 'Team not found. Please check the code.'
                ], 404);
            }

            $userId = $request->user()->id;
            $alreadyMember = DB::table('team_user')
                ->where('user_id', $userId)
                ->where('team_id', $team->id)
                ->exists();

            if ($alreadyMember) {
                return response()->json([
                    'success' => false,
                    'message' => 'This user is already a member of this team.'
                ], 409);
            }

            $inserted = DB::table('team_user')->insert([
                'user_id'    => $userId,
                'team_id'    => $team->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => $inserted,
                'message' => $inserted ? 'Successfully joined the team!' : 'Failed to join.',
            ], 200);

        } catch (Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    public function getMyTeam(Request $request)
    {
        try {
            $user = $request->user();
            $team = Team::where('owner_id', $user->id)->first();
            if (!$team) {
                $teamId = DB::table('team_user')
                    ->where('user_id', $user->id)
                    ->value('team_id');
                if ($teamId) {
                    $team = Team::find($teamId);
                }
            }

            if (!$team) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not part of any team yet.',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Team details fetched successfully!',
                'data'    => [
                    'team_name'        => $team->team_name,
                    'team_code'        => $team->team_code,
                    'business_address' => $team->business_address,
                    'employee_count'   => $team->employee_count,
                    'plan'             => $team->plan_type,
                ]
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching team data!',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
    public function getTeamMembers(Request $request)
    {
        try {
            $user = $request->user();
            $team = Team::where('owner_id', $user->id)->first();
            if (!$team) {
                $teamId = DB::table('team_user')
                    ->where('user_id', $user->id)
                    ->value('team_id');
                if ($teamId) {
                    $team = Team::find($teamId);
                }
            }

            if (!$team) {
                return response()->json([
                    'success' => false,
                    'message' => 'No team found for this user.'
                ], 404);
            }
            $members = DB::table('team_user')
                ->join('users', 'team_user.user_id', '=', 'users.id')
                ->where('team_user.team_id', $team->id)
                ->select(
                    'users.id',
                    'users.full_name',
                    'users.email',
                    'team_user.created_at as joined_at'
                )
                ->get();

            return response()->json([
                'success'   => true,
                'team_name' => $team->team_name,
                'members'   => $members
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch team members.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function removeMember(Request $request, $userId)
    {
        try {
            $admin = $request->user();
            $team  = Team::where('owner_id', $admin->id)->first();

            if (!$team) {
                return response()->json([
                    'success' => false,
                    'message' => 'Team not found.'
                ], 404);
            }

            DB::table('team_user')
                ->where('team_id', $team->id)
                ->where('user_id', $userId)
                ->delete();

            return response()->json([
                'success' => true,
                'message' => 'Member removed successfully.'
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error removing member.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
    public function updateTeam(Request $request)
    {
        try {
            $user = $request->user();
            $team = Team::where('owner_id', $user->id)->first();

            if (!$team) {
                return response()->json([
                    'success' => false,
                    'message' => 'Team not found or you are not the owner.'
                ], 404);
            }

            $team->update([
                'team_name'        => $request->team_name        ?? $team->team_name,
                'business_address' => $request->business_address ?? $team->business_address,
                'employee_count'   => $request->employee_count   ?? $team->employee_count,
                'plan_type'        => $request->plan_type        ?? $team->plan_type,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Team updated successfully!',
                'team'    => $team->fresh()
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating team.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
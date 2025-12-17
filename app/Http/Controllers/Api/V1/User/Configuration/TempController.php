<?php

namespace App\Http\Controllers\Api\V1\User\Configuration;


use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class TempController extends Controller
{
    public function __construct()
    {
        abort_if(app()->environment("production"), 404);
    }

    public function removeUser(Request $request)
    {
        $request->validate(["email" => "required"]);
        try {
            User::where("email", $request->email)->forceDelete();
            return response()->json(["message" => "Success"]);
        }catch (\Exception $exception) {
            return response()->json(["message" => $exception->getMessage()], 500);
        }
    }
}

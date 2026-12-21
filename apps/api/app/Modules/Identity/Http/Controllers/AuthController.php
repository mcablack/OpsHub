<?php

namespace App\Modules\Identity\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Identity\Http\Requests\LoginRequest;
use App\Modules\Identity\Http\Requests\RegisterCompanyRequest;
use App\Modules\Identity\Http\Resources\UserResource;
use App\Modules\Identity\Models\Company;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /** Cria a empresa e o primeiro usuário (admin) numa única transação. */
    public function register(RegisterCompanyRequest $request): JsonResponse
    {
        $user = DB::transaction(function () use ($request) {
            $company = Company::create([
                'name' => $request->input('company.name'),
                'slug' => Str::slug($request->input('company.name')).'-'.Str::lower(Str::random(4)),
            ]);

            return User::create([
                'name' => $request->input('user.name'),
                'email' => $request->input('user.email'),
                'password' => $request->input('user.password'),
                'company_id' => $company->id,
            ]);
        });

        return $this->tokenResponse($user, 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::where('email', $request->string('email'))->first();

        if (! $user || ! Hash::check($request->string('password'), $user->password)) {
            throw ValidationException::withMessages(['email' => __('auth.failed')]);
        }

        return $this->tokenResponse($user);
    }

    public function me(Request $request): UserResource
    {
        return new UserResource($request->user()->load('company'));
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Sessão encerrada.']);
    }

    private function tokenResponse(User $user, int $status = 200): JsonResponse
    {
        return response()->json([
            'access_token' => $user->createToken('spa')->plainTextToken,
            'token_type' => 'Bearer',
            'user' => new UserResource($user->load('company')),
        ], $status);
    }
}

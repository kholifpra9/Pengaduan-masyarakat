<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Masyarakat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class ApiAuthController extends Controller
{
    public function apiLogin(Request $request)
    {
        // Validate incoming data
        $request->validate([
            'identifier' => 'required|string',
            'password'   => 'required|string',
        ]);

        $identifier = trim((string) $request->input('identifier'));

        try {
            // Identify user by email or NIK
            if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
                $user = User::with('masyarakat')->where('email', $identifier)->firstOrFail();
            } else {
                $mas = Masyarakat::with('user')->where('nik', $identifier)->firstOrFail();
                $user = $mas->user;
            }

            // Check if the password matches
            if (! Hash::check($request->password, $user->password)) {
                return response()->json([
                    'message' => 'The provided credentials are incorrect.',
                ], 401);
            }

            // Generate the token
            $token = $user->createToken('api-token')->plainTextToken;

            // Return user and token data
            return response()->json([
                'message' => 'Login berhasil',
                'token'   => $token,
                'user'    => [
                    'id'    => $user->id,
                    'name'  => $user->name,
                    'email' => $user->email,
                    'no_telp' => $user->no_telp,
                    'roles' => $user->getRoleNames(),
                ],
                'masyarakat' => $user->masyarakat ? [
                    'id'            => $user->masyarakat->id,
                    'nik'           => $user->masyarakat->nik,
                    'nama'          => $user->masyarakat->nama,
                    'alamat'        => $user->masyarakat->alamat,
                    'tgl_lahir'     => $user->masyarakat->tgl_lahir,
                    'jenis_kelamin' => $user->masyarakat->jenis_kelamin,
                    'pekerjaan'     => $user->masyarakat->pekerjaan,
                ] : null,
            ], 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // Catch ModelNotFoundException if no user or masyarakat is found
            return response()->json([
                'message' => 'User or Masyarakat not found.',
            ], 404);
        } catch (\Exception $e) {
            // Catch any other exception and return 500 error
            // Log error message for debugging
            Log::error('Login Error: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred: ' . $e->getMessage(),
            ], 500);
        }
    }



    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            // users
            'name'                  => 'required|string|max:60',
            'email'                 => 'required|email|unique:users,email',
            'password'              => 'required|string|min:6',
            'no_telp'               => 'required|string|max:12',

            // masyarakats
            'nik'                   => 'required|string|size:16|unique:masyarakats,nik',
            'alamat'                => 'required|string',
            'tgl_lahir'             => 'required|date',
            'jenis_kelamin'         => 'required|in:laki-laki,perempuan',
            'pekerjaan'             => 'required|string|max:100',
        ], [
            'nik.size'              => 'NIK harus 16 digit.',
            'nik.unique'            => 'NIK sudah terdaftar.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Buat user
        $user = User::create([
            'name'     => $request->input('name'),
            'email'    => $request->input('email'),
            'password' => Hash::make($request->input('password')),
            'no_telp'  => $request->input('no_telp'),
        ]);

        // Assign role "masyarakat"
        if (method_exists($user, 'assignRole')) {
            $user->assignRole('masyarakat');
        }

        // Buat profil masyarakat
        $mas = Masyarakat::create([
            'user_id'       => $user->id,
            'nik'           => $request->input('nik'),
            'nama'          => $request->input('name'),
            'alamat'        => $request->input('alamat'),
            'tgl_lahir'     => \Illuminate\Support\Carbon::parse($request->input('tgl_lahir'))->format('Y-m-d'),
            'jenis_kelamin' => $request->input('jenis_kelamin'),
            'pekerjaan'     => $request->input('pekerjaan'),
        ]);

        // Token
        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'message'    => 'Registrasi berhasil',
            'token'      => $token,
            'user'       => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'no_telp' => $user->no_telp,
                'roles' => $user->getRoleNames(),
            ],
            'masyarakat' => [
                'id'            => $mas->id,
                'nik'           => $mas->nik,
                'nama'          => $mas->nama,
                'alamat'        => $mas->alamat,
                'tgl_lahir'     => $mas->tgl_lahir,
                'jenis_kelamin' => $mas->jenis_kelamin,
                'pekerjaan'     => $mas->pekerjaan,
            ],
        ], 201);
    }
}

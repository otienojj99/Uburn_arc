<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\ApiResponseTrait;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Laravel\Passkeys\Actions\DeletePasskey;
use Laravel\Passkeys\Actions\GenerateRegistrationOptions;
use Laravel\Passkeys\Actions\GenerateVerificationOptions;
use Laravel\Passkeys\Actions\StorePasskey;
use Laravel\Passkeys\Actions\VerifyPasskey;
use Laravel\Passkeys\Contracts\PasskeyUser;
use Laravel\Passkeys\Http\Requests\PasskeyRegistrationRequest;
use Laravel\Passkeys\Http\Requests\PasskeyVerificationRequest;
use Laravel\Passkeys\Passkey;
use Laravel\Passkeys\Support\WebAuthn;
use RuntimeException;

class PasskeyController extends Controller
{
    use ApiResponseTrait;

    public function authenticationOptions(Request $request, GenerateVerificationOptions $generate): JsonResponse
    {
        $options = $generate();
        $request->session()->put('passkey.verification_options', WebAuthn::toJson($options));

        return response()->json([
            'options' => WebAuthn::toBrowserArray($options),
        ]);
    }

    public function authenticate(PasskeyVerificationRequest $request, VerifyPasskey $verify): JsonResponse
    {
        $passkey = $verify($request->credential(), $request->verificationOptions());
        $user = $passkey->user;

        if (! $user instanceof User) {
            return $this->errorResponse('Invalid passkey.', 401);
        }

        if (! $user->is_active || ! in_array($user->role, ['super_admin', 'admin1', 'admin2'], true)) {
            return $this->errorResponse('Access denied.', 403);
        }

        $user->tokens()->delete();
        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->successResponse([
            'user'  => new \App\Http\Resources\UserResource($user),
            'token' => $token,
        ], 'Passkey authentication successful.');
    }

    public function index(Request $request): JsonResponse
    {
        return $this->successResponse($this->passkeyUser($request)->passkeys);
    }

    public function registrationOptions(Request $request, GenerateRegistrationOptions $generate): JsonResponse
    {
        $options = $generate($this->passkeyUser($request));
        $request->session()->put('passkey.registration_options', WebAuthn::toJson($options));

        return response()->json([
            'options' => WebAuthn::toBrowserArray($options),
        ]);
    }

    public function register(PasskeyRegistrationRequest $request, StorePasskey $store): JsonResponse
    {
        $store(
            $this->passkeyUser($request),
            $request->string('name')->toString(),
            $request->credential(),
            $request->registrationOptions(),
        );

        return $this->successResponse(null, 'Passkey registered.', 201);
    }

    public function destroy(Request $request, string $id, DeletePasskey $delete): JsonResponse
    {
        $user = $this->passkeyUser($request);
        $passkey = $user->passkeys()->findOrFail($id);

        if (! $passkey instanceof Passkey) {
            throw new RuntimeException('Unexpected passkey model returned from the user relation.');
        }

        $delete($user, $passkey);

        return $this->successResponse(null, 'Passkey deleted.');
    }

    private function passkeyUser(Request $request): PasskeyUser
    {
        $user = $request->user();

        if (! $user) {
            throw new AuthenticationException;
        }

        if (! $user instanceof PasskeyUser) {
            throw new RuntimeException('User model must implement the PasskeyUser contract.');
        }

        return $user;
    }
}

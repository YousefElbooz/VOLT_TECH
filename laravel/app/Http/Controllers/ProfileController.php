<?php

namespace App\Http\Controllers;

use App\Services\ProfileService;
use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Http\Requests\Profile\UpdatePasswordRequest;

class ProfileController extends Controller
{
    protected $profileService;

    public function __construct(ProfileService $profileService)
    {
        $this->profileService = $profileService;
    }

    public function index()
    {
        $data = $this->profileService->getProfileData(auth()->user());
        return view('profile', $data);
    }

    public function updateInfo(UpdateProfileRequest $request)
    {
        $this->profileService->updateProfileInfo(auth()->user(), $request->validated());
        return redirect()->back()->with('success', 'PROFILE INFORMATION UPDATED SUCCESSFULLY!');
    }

    public function updatePassword(UpdatePasswordRequest $request)
    {
        $success = $this->profileService->updatePassword(
            auth()->user(),
            $request->input('current_password'),
            $request->input('password')
        );

        if (!$success) {
            return redirect()->back()->withErrors(['current_password' => 'CURRENT PASSWORD IS INCORRECT.']);
        }

        return redirect()->back()->with('success', 'PASSWORD CHANGED SUCCESSFULLY!');
    }
}

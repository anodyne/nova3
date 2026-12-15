<?php

declare(strict_types=1);

namespace Nova\Users\Actions;

use Illuminate\Support\Facades\DB;
use Nova\Forms\Actions\SyncFormSubmissionResponses;
use Nova\Forms\Actions\UpdateFormSubmission;
use Nova\Foundation\Actions\Action;
use Nova\Users\Models\User;
use Nova\Users\Requests\UpdateUserRequest;

class UpdateUserManager extends Action
{
    public function handle(User $user, UpdateUserRequest $request): User
    {
        return DB::transaction(function () use ($user, $request) {
            $user = UpdateUser::run($user, $request->getUserData());

            if (filled($request->assigned_characters)) {
                $user = SyncUserCharacters::run($user, $request->getUserCharactersData());
            }

            // The roles field always submits an empty entry, so an empty selection clears every role
            if ($request->has('assigned_roles')) {
                $user = SyncUserRoles::run($user, $request->getUserRolesData());
            }

            UploadUserAvatar::run($user, $request->image_path);

            $this->updateFormSubmission($user, $request->input('userBio', []));

            return $user->refresh();
        });
    }

    /** @param array<string, mixed>|null $data */
    protected function updateFormSubmission(User $user, ?array $data = []): void
    {
        $submission = UpdateFormSubmission::run($user->userFormSubmission);

        SyncFormSubmissionResponses::run($submission, $data);
    }
}

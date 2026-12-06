<?php

namespace App\Services;

use App\Models\Project;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Crypt;
use Throwable;
use RuntimeException;

class ProjectReportLinkService
{
    /**
     * Return the future Director report URL.
     *
     * In secure mode the token is validated by its keyed HMAC fingerprint and
     * retained encrypted at rest so authorized notification workflows can reuse it.
     */
    public function currentUrl(Project $project): string
    {
        if (! config('project-reporting.secure_url')) {
            return url(trim(config('project-reporting.url_prefix'), '/').'/'.$project->slug);
        }

        $link = $project->accessLink;

        if (! $link || ! $link->is_active || ($link->expires_at && $link->expires_at->isPast())) {
            return '';
        }

        if (! $link->token_encrypted) {
            return '';
        }

        try {
            $token = Crypt::decryptString($link->token_encrypted);
            return url(trim(config('project-reporting.url_prefix'), '/').'/'.$token);
        } catch (Throwable) {
            return '';
        }
    }

    public function rotate(Project $project): array
    {
        $token = Str::random((int) config('project-reporting.token.length', 64));
        $hash = $this->fingerprint($token);

        $project->accessLink()->updateOrCreate(
            ['project_id' => $project->id],
            [
                'token_hash' => $hash,
                'token_encrypted' => Crypt::encryptString($token),
                'expires_at' => config('project-reporting.token.expires')
                    ? now()->addDays((int) config('project-reporting.token.expires'))
                    : null,
                'is_active' => true,
            ]
        );

        $url = url(trim(config('project-reporting.url_prefix'), '/').'/'.$token);

        return ['token' => $token, 'url' => $url];
    }

    public function fingerprint(string $token): string
    {
        $key = (string) config('app.key');

        if ($key === '') {
            throw new RuntimeException('APP_KEY must be configured before generating secure report links.');
        }

        return hash_hmac('sha256', $token, $key);
    }
}

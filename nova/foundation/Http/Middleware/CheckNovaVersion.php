<?php

declare(strict_types=1);

namespace Nova\Foundation\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Nova\Foundation\Enums\CacheKeys;
use Nova\Foundation\Nova;
use Nova\Foundation\Values\LatestVersion;
use Symfony\Component\HttpFoundation\Response;

class CheckNovaVersion
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request):Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Nova::isInstalled()) {
            Cache::flexible(CacheKeys::LatestVersion->value, [86_400, 129_600], function (): LatestVersion {
                // TODO: remove this for the 3.0 release
                $latestVersion = Http::baseUrl(config('services.anodyne.api.base-url'))
                    ->get(config('services.anodyne.api.latest-version'))
                    ->json();

                if (str(data_get($latestVersion, 'version'))->startsWith('3')) {
                    return LatestVersion::fromAnodyne($latestVersion);
                }

                $githubVersion = Http::baseUrl(config('services.github.api.base-url'))
                    ->withHeader('X-GitHub-Api-Version', config('services.github.api.version'))
                    ->withUrlParameters(['id' => 'anodyne/nova3'])
                    ->get(config('services.github.api.all-releases'))
                    ->collect()
                    ->first();

                return LatestVersion::fromGithub($githubVersion);
            });

            Cache::flexible(CacheKeys::NextVersion->value, [86_400, 129_600], function (): ?LatestVersion {
                $nextVersion = Http::baseUrl(config('services.anodyne.api.base-url'))
                    ->get(config('services.anodyne.api.next-version'))
                    ->json();

                if (is_null($nextVersion)) {
                    return null;
                }

                return LatestVersion::fromAnodyne($nextVersion);
            });

            Cache::flexible(CacheKeys::UpdateAvailable->value, [86_400, 129_600], function () {
                $latestVersion = Cache::get(CacheKeys::LatestVersion->value);

                if (version_compare(Nova::filesVersion(), $latestVersion->version, '<')) {
                    return $latestVersion->severity;
                }

                return null;
            });

            Cache::flexible(CacheKeys::UpdateUpcoming->value, [86_400, 129_600], function () {
                $nextVersion = Cache::get(CacheKeys::NextVersion->value);

                if (is_null($nextVersion)) {
                    return null;
                }

                if (version_compare(Nova::filesVersion(), $nextVersion->version, '<')) {
                    return $nextVersion->severity;
                }

                return null;
            });
        }

        return $next($request);
    }
}

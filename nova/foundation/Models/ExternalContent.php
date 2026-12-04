<?php

declare(strict_types=1);

namespace Nova\Foundation\Models;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Nova\Foundation\Enums\CacheKeys;

/**
 * @mixin IdeHelperExternalContent
 */
class ExternalContent extends Model
{
    protected $table = 'external_content';

    protected $fillable = ['key', 'value'];

    public static function syncFromAnodyne(): void
    {
        $content = Http::baseUrl(config('services.anodyne.api.base-url'))
            ->get(config('services.anodyne.external.content'));

        if ($content->ok()) {
            foreach ($content->collect('content') as $key => $value) {
                ExternalContent::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value]
                );
            }

            Cache::forget(CacheKeys::ExternalContent->value);
        }
    }
}

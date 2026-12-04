<?php

declare(strict_types=1);

namespace Nova\Addons\Data;

use Bag\Bag;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Nova\Addons\Enums\AddonRepositoryType;

/**
 * @method static static from(?AddonRepositoryType $type, ?string $id)
 *
 * @phpstan-method static static from(mixed ...$values)
 */
readonly class AddonRepository extends Bag
{
    public function __construct(
        public ?AddonRepositoryType $type,
        public ?string $id
    ) {}

    public function endpoint(): ?Response
    {
        if ($this->type === AddonRepositoryType::Anodyne) {
            return Http::baseUrl(config('services.anodyne.api.base-url'))
                ->withUrlParameters(['id' => $this->id])
                ->get(config('services.anodyne.api.addon-version-check'));
        }

        if ($this->type === AddonRepositoryType::Github) {
            return Http::baseUrl(config('services.github.api.base-url'))
                ->withHeader(
                    'X-GitHub-Api-Version',
                    config('services.github.api.version'),
                )
                ->withUrlParameters(['id' => $this->id])
                ->get(config('services.github.api.latest-release'));
        }

        return null;
    }

    public function endpointData(): mixed
    {
        if ($this->type === AddonRepositoryType::Anodyne) {
            return $this->endpoint()->json();
        }

        if ($this->type === AddonRepositoryType::Github) {
            $json = $this->endpoint()->json();

            $repo = Http::withHeader('X-GitHub-Api-Version', config('services.github.version'))
                ->get('https://api.github.com/repos/'.$this->id);

            return [
                'name' => $repo->json('name'),
                'version' => data_get($json, 'tag_name'),
                'id' => $this->id,
                'url' => data_get($json, 'html_url'),
            ];
        }

        return null;
    }
}

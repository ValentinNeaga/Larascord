<?php

namespace Jakyeru\Larascord\Tests\Unit;

use Jakyeru\Larascord\Tests\TestCase;
use Jakyeru\Larascord\Types\Guild;

class GuildTest extends TestCase
{
    protected function guild(array $overrides = []): Guild
    {
        return new Guild((object) array_merge([
            'id' => '81384788765712384',
            'name' => 'Guild',
            'icon' => null,
            'owner' => false,
            'features' => [],
        ], $overrides));
    }

    public function test_it_reads_the_legacy_permission_fields()
    {
        $guild = $this->guild(['permissions' => 104189632, 'permissions_new' => '110917634608832']);

        $this->assertSame(104189632, $guild->permissions);
        $this->assertSame('110917634608832', $guild->permissions_new);
    }

    public function test_it_reads_the_permissions_string_sent_by_newer_api_versions()
    {
        $guild = $this->guild(['permissions' => '110917634608832']);

        $this->assertSame(110917634608832, $guild->permissions);
        $this->assertSame('110917634608832', $guild->permissions_new);
    }
}

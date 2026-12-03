<?php

namespace Jakyeru\Larascord\Types;

class Guild
{
    /*
     * The guild id.
     */
    public string $id;

    /*
     * The guild name.
     */
    public string $name;

    /*
     * The guild icon hash.
     */
    public ?string $icon;

    /*
     * Whether the user is the owner of the guild.
     */
    public bool $owner;

    /**
     * The permissions of the user in the guild.
     *
     * @deprecated Use $permissions_new instead. It holds the same value as a string.
     */
    public int $permissions;

    /*
     * The guild features.
     */
    public array $features;

    /*
     * The permissions of the user in the guild, as a string.
     * Newer API versions only send "permissions", which is used when "permissions_new" is missing.
     */
    public string $permissions_new;

    /*
    * The approximate count of members in the guild.
    */
    public ?int $approximate_member_count;

    /*
    * The approximate count of active members in the guild.
    */
    public ?int $approximate_presence_count;

    /*
     * Guild constructor.
     */
    public function __construct(object $data)
    {
        $this->id = $data->id;
        $this->name = $data->name;
        $this->icon = $data->icon;
        $this->owner = $data->owner;
        $this->permissions = (int) $data->permissions;
        $this->features = $data->features;
        $this->permissions_new = (string) ($data->permissions_new ?? $data->permissions);
        $this->approximate_member_count = $data->approximate_member_count ?? null;
        $this->approximate_presence_count = $data->approximate_presence_count ?? null;
    }
}

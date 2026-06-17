<?php

namespace Uiaciel\Showcase\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model representing showcase-specific settings/sites.
 * Uses a dedicated database connection to avoid interfering with the main SuryaCMS settings.
 */
class ShowcaseSetting extends Model
{
    // Table name for showcase settings/sites
    protected $table = 'showcase_settings';

    // Allow mass-assignment for all relevant columns
    protected $guarded = [];

    // Use the showcase-specific connection defined in config/showcase.php
    protected $connection = null;

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        // Resolve connection lazily to allow config publishing
        $this->setConnection(config('showcase.connection'));
    }
}

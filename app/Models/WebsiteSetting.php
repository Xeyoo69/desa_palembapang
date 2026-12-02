<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['site_name', 'tagline', 'description', 'address', 'email', 'phone', 'logo', 'favicon', 'hero_image', 'social_links', 'footer_text'])]
class WebsiteSetting extends Model
{
    //
}

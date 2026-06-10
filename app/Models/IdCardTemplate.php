<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IdCardTemplate extends TenantModel
{
    use SoftDeletes;

    protected $fillable = [
        'branch_id',
        'name',
        'holder_type',
        'orientation',
        'card_bg_color',
        'header_text_color',
        'body_text_color',
        'accent_color',
        'background_image',
        'logo_image',
        'signature_image',
        'show_photo',
        'show_name',
        'show_class_section',
        'show_roll_no',
        'show_dob',
        'show_blood_group',
        'show_contact',
        'show_admission_no',
        'show_qr_code',
        'show_barcode',
        'show_validity',
        'validity_text',
        'footer_title',
        'footer_address',
        'footer_phone',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'show_photo'         => 'boolean',
        'show_name'          => 'boolean',
        'show_class_section' => 'boolean',
        'show_roll_no'       => 'boolean',
        'show_dob'           => 'boolean',
        'show_blood_group'   => 'boolean',
        'show_contact'       => 'boolean',
        'show_admission_no'  => 'boolean',
        'show_qr_code'       => 'boolean',
        'show_barcode'       => 'boolean',
        'show_validity'      => 'boolean',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function generatedCards(): HasMany
    {
        return $this->hasMany(GeneratedIdCard::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    use HasFactory;

    /** Care option the parent wants (stored in the "programme" column). */
    public const PROGRAMMES = [
        'full_day' => 'Full day',
        'half_day' => 'Half day (morning)',
        'not_sure' => 'Not sure yet',
    ];

    public const START_TERMS = [
        'opening' => 'As soon as you open',
        'mid_2027' => 'Mid 2027',
        'jan_2028' => 'January 2028',
        'just_looking' => 'Just looking for now',
    ];

    public const STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'visited' => 'Visited',
        'booked' => 'Booked',
        'not_interested' => 'Not interested',
    ];

    protected $fillable = [
        'parent_name', 'phone', 'email', 'child_name', 'child_dob',
        'programme', 'start_term', 'message', 'status', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'child_dob' => 'date',
        ];
    }

    /** Child's age in years and months, e.g. "3 years 4 months". */
    public function childAge(): string
    {
        $diff = $this->child_dob->diff(now());

        return trim(
            ($diff->y ? $diff->y.' '.str('year')->plural($diff->y).' ' : '')
            .$diff->m.' '.str('month')->plural($diff->m)
        );
    }
}

<?php

namespace Modules\QrVerification\Models;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class QrVerification extends BaseModel
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'qrverifications';

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\QrVerification\database\factories\QrVerificationFactory::new();
    }
}

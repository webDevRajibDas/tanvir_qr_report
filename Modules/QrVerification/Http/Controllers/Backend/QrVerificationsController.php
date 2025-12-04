<?php

namespace Modules\QrVerification\Http\Controllers\Backend;

use App\Authorizable;
use App\Http\Controllers\Backend\BackendBaseController;

class QrVerificationsController extends BackendBaseController
{
    use Authorizable;

    public function __construct()
    {
        // Page Title
        $this->module_title = 'QrVerifications';

        // module name
        $this->module_name = 'qrverifications';

        // directory path of the module
        $this->module_path = 'qrverification::backend';

        // module icon
        $this->module_icon = 'fa-regular fa-sun';

        // module model name, path
        $this->module_model = "Modules\QrVerification\Models\QrVerification";
    }

}

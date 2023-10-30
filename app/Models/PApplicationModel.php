<?php

namespace App\Models;

use CodeIgniter\Model;

class PApplicationModel extends Model
{
    protected $table      = 'p_application';
    protected $primaryKey = 'pe_id_application';

    protected $useAutoIncrement = true;
    protected $allowedFields = ['pe_business_user_name, ', 'pa_helpdesk_name', 'pe_business_contact', 'pa_helpdesk_contact'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}

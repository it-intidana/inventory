<?php

namespace App\Models;

use CodeIgniter\Model;

class TMeetingRoomModel extends Model
{
    protected $table      = 't_meeting_room';
    protected $primaryKey = 'tmr_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'tmr_nama', 'tmr_lantai', 'tmr_seat', 'tmr_fasilitas', 'tmr_is_booked'
    ];
}

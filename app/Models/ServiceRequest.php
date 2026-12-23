<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ServiceRequest extends Model {
    protected $guarded = ['id'];
    protected $casts = ['email_payload_snapshot' => 'array', 'user_email_sent' => 'boolean', 'admin_email_sent' => 'boolean'];
}

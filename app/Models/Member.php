<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

class Member extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kode_member',
        'nama',
        'email',
        'no_hp',
        'alamat',
        'jenis_kelamin',
        'tanggal_lahir',
        'tanggal_daftar',
        'tanggal_expired',
        'jenis_membership',
        'status',
        'foto',
    ];

    protected $casts = [
        'tanggal_lahir'   => 'date',
        'tanggal_daftar'  => 'date',
        'tanggal_expired' => 'date',
    ];

    /* -----------------------------------------------------------
     | Relationships
     |------------------------------------------------------------*/
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }

    /* -----------------------------------------------------------
     | Scopes — dipakai controller & dashboard agar query rapi
     |------------------------------------------------------------*/
    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', 'aktif');
    }

    public function scopeCari(Builder $query, ?string $keyword): Builder
    {
        return $query->when($keyword, function ($q) use ($keyword) {
            $q->where(function ($sub) use ($keyword) {
                $sub->where('nama', 'ilike', "%{$keyword}%")
                    ->orWhere('kode_member', 'ilike', "%{$keyword}%")
                    ->orWhere('email', 'ilike', "%{$keyword}%")
                    ->orWhere('no_hp', 'ilike', "%{$keyword}%");
            });
        });
    }

    /* -----------------------------------------------------------
     | Accessors
     |------------------------------------------------------------*/
    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'aktif'    => 'bg-emerald-100 text-emerald-700',
            'nonaktif' => 'bg-slate-100 text-slate-600',
            'expired'  => 'bg-red-100 text-red-700',
            default    => 'bg-slate-100 text-slate-600',
        };
    }

    /* -----------------------------------------------------------
     | Boot — auto generate kode_member (menggantikan logic manual
     | yang sebelumnya ada di proses/tambah_member.php)
     |------------------------------------------------------------*/
    protected static function booted(): void
    {
        static::creating(function (Member $member) {
            if (empty($member->kode_member)) {
                $last = static::withTrashed()->latest('id')->first();
                $next = $last ? $last->id + 1 : 1;
                $member->kode_member = 'MBR-' . str_pad((string) $next, 5, '0', STR_PAD_LEFT);
            }
        });
    }
}

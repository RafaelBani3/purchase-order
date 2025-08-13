<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Budget extends Model
{
    use HasFactory;

    protected $table = 'budget';
    protected $primaryKey = 'Kode_Budget_Departement';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'Kode_Budget_Departement',
        'Departement',
        'Budget_Amount',
        'Used_Amount,'
    ];

    public static function boot()
    {
        parent::boot();

        // Event creating untuk generate kode otomatis
        static::creating(function ($budget) {
            $budget->Kode_Budget_Departement = $budget->generateKodeBudget();
        });
    }

    /**
     * Generate kode budget otomatis dengan format BUD/IT/1/24
     */
    public function generateKodeBudget()
    {
        $prefix = 'BUD';
        
        // Ambil singkatan dari departemen (misalnya, IT untuk Information Technology)
        $departemenAbbr = strtoupper(substr($this->Departement, 0, 2));

        // Dapatkan bulan dan tahun saat ini
        $bulan = Carbon::now()->format('n');  // Bulan tanpa leading zero
        $tahun = Carbon::now()->format('y');  // Dua digit terakhir tahun

        // Gabungkan semuanya
        return "{$prefix}/{$departemenAbbr}/{$bulan}/{$tahun}";
    }

    public function karyawan()
    {
        return $this->hasMany(User::class, 'Budget_ID');
    }
}

<?php

namespace App\Models;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table = 'datakaryawan';
    protected $primaryKey = 'Kode_Karyawan';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = true; 

    protected $fillable = [
        'Kode_Karyawan',       
        'Nama_Karyawan',       
        'Email_Karyawan',     
        'Password',       
        'Company',     
        'Alamat',              
        'No_Telepon',          
        'Tanggal_Lahir',
        'Jenis_Kelamin',       
        'Departement',          
        'Jabatan',            
        'Tanggal_Masuk',       
        'Status_Karyawan',     
        'Role',                
    ];
   
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    public static function boot()
    {
        parent::boot();

        // Event creating untuk generate kode karyawan otomatis
        static::creating(function ($user) {
            $user->Kode_Karyawan = $user->generateKodeKaryawan();
        });
    }

    /**
     * Generate kode karyawan otomatis dengan format Departemen/TahunMasuk/Increment
     */
    public static function generateKodeKaryawan()
    {
        // Hitung jumlah karyawan yang ada
        $latestKode = self::orderBy('Kode_Karyawan', 'desc')->first();

        $increment = 1;

        if ($latestKode) {
            // Ambil increment terakhir, lalu tambah 1
            $lastIncrement = (int)substr($latestKode->Kode_Karyawan, -4); // Ambil 4 digit terakhir
            $increment = $lastIncrement + 1;
        }

        // Format increment menjadi empat digit dengan padding nol (misalnya, 0001)
        $incrementPadded = str_pad($increment, 4, '0', STR_PAD_LEFT);

       return "DK-{$incrementPadded}";
    }

    public static function generateKodeBudget($departement)
    {
        // Validasi input
        if (empty($departement)) {
            throw new \InvalidArgumentException("Departement tidak boleh kosong.");
        }
    
        // Format bagian kode
        $prefix = 'BUD';
        $departemenAbbr = strtoupper(substr($departement, 0, 2));
        $bulan = Carbon::now()->format('n');  // Bulan dalam angka (1-12)
        $tahun = Carbon::now()->format('y'); // Tahun dalam 2 digit (misal: 25 untuk 2025)
    
        // Template dasar untuk kode budget
        $baseKodeBudget = "{$prefix}/{$departemenAbbr}/{$bulan}/{$tahun}";
    
        // Cari kode budget yang sudah ada dengan prefix ini
        $lastKodeBudget = DB::table('budget')
            ->where('Kode_Budget_Departement', 'like', "{$baseKodeBudget}%")
            ->orderBy('Kode_Budget_Departement', 'desc')
            ->value('Kode_Budget_Departement');
    
        // Increment jika sudah ada entri dengan format yang sama
        if ($lastKodeBudget) {
            $lastIncrement = intval(substr($lastKodeBudget, strrpos($lastKodeBudget, '/') + 1));
            $newIncrement = $lastIncrement + 1;
        } else {
            $newIncrement = 1; // Jika belum ada, mulai dari 1
        }
    
        // Tambahkan nomor increment ke kode
        $kodeBudget = "{$baseKodeBudget}/{$newIncrement}";
    
        return $kodeBudget;
    }
    
    public function vendor()
    {
        return $this->hasOne(Vendor::class, 'Kode_Vendor', 'Kode_Vendor');
    }

}

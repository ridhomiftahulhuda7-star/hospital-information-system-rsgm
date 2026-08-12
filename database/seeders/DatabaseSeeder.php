<?php
declare(strict_types=1);
namespace Database\Seeders;
use App\Models\{Bed,Building,Doctor,FacilityCatalog,Floor,Nurse,Patient,Room,Specialty,User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin=User::updateOrCreate(['email'=>'admin@his.test'],['name'=>'Administrator HIS','password'=>Hash::make('password'),'role'=>'admin','is_active'=>true]);
        User::updateOrCreate(['email'=>'staff@his.test'],['name'=>'Staff Rumah Sakit','password'=>Hash::make('password'),'role'=>'staff','is_active'=>true]);
        $specialty=Specialty::updateOrCreate(['code'=>'UMUM'],['name'=>'Dokter Umum','is_active'=>true]);
        $doctor=Doctor::updateOrCreate(['employee_number'=>'D0001'],['specialty_id'=>$specialty->id,'name'=>'dr. Andi Pratama','sip_number'=>'SIP-DEMO-001','sip_valid_until'=>now()->addYears(2),'phone'=>'081234567890','email'=>'andi@his.test','status'=>'active']);
        $doctor->schedules()->updateOrCreate(['day_of_week'=>1,'start_time'=>'08:00'],['end_time'=>'12:00','quota'=>20,'is_active'=>true]);
        Nurse::updateOrCreate(['employee_number'=>'N0001'],['name'=>'Siti Rahma, S.Kep','registration_number'=>'STR-DEMO-001','phone'=>'081200000001','status'=>'active']);
        Patient::updateOrCreate(['medical_record_number'=>'RM-DEMO-001'],['national_id'=>'3200000000000001','name'=>'Budi Santoso','gender'=>'male','birth_date'=>'1989-05-12','blood_type'=>'O','phone'=>'081211112222','address'=>'Alamat pasien demo','allergies'=>'Penisilin','status'=>'active']);
        $building=Building::updateOrCreate(['code'=>'G-A'],['name'=>'Gedung Utama','description'=>'Gedung pelayanan utama','is_active'=>true]);
        $floor=Floor::updateOrCreate(['building_id'=>$building->id,'code'=>'L1'],['name'=>'Lantai 1','level_number'=>1,'is_active'=>true]);
        $room=Room::updateOrCreate(['code'=>'VIP-101'],['floor_id'=>$floor->id,'name'=>'Kamar VIP 101','room_type'=>'ward','class'=>'VIP','daily_rate'=>750000,'status'=>'active']);
        foreach(['A','B'] as $code) Bed::updateOrCreate(['code'=>'VIP-101-'.$code],['room_id'=>$room->id,'name'=>'Bed '.$code,'status'=>'available']);
        foreach([['TV','Televisi','bi-tv'],['AC','Air Conditioner','bi-snow'],['BATH','Kamar Mandi','bi-droplet'],['OXY','Oksigen','bi-lungs'],['MON','Monitor Pasien','bi-activity'],['CHAIR','Kursi Penunggu','bi-person-wheelchair'],['CAB','Lemari','bi-archive']] as [$code,$name,$icon]) FacilityCatalog::updateOrCreate(['code'=>$code],['name'=>$name,'icon'=>$icon,'is_active'=>true]);
    }
}

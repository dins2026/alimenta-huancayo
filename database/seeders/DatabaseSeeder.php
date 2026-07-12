<?php

namespace Database\Seeders;

use App\Models\Donation;
use App\Models\Donor;
use App\Models\FoodRequest;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void {
        $this->call(CategorySeeder::class);
        User::firstOrCreate(['email'=>'admin@alimentahuancayo.pe'],['name'=>'Administrador del Sistema','password'=>Hash::make('password'),'phone'=>'999111222','role'=>'admin','active'=>true]);
        $donorUser=User::firstOrCreate(['email'=>'donante@alimentahuancayo.pe'],['name'=>'Restaurante El Mantaro','password'=>Hash::make('password'),'phone'=>'964123456','role'=>'donor','active'=>true]);
        Donor::firstOrCreate(['user_id'=>$donorUser->id],['type'=>'restaurante','business_name'=>'Restaurante El Mantaro','address'=>'Av. Real 1250','district'=>'Huancayo','description'=>'Restaurante local comprometido con la comunidad.']);
        $orgUser=User::firstOrCreate(['email'=>'organizacion@alimentahuancayo.pe'],['name'=>'Comedor Popular San José','password'=>Hash::make('password'),'phone'=>'986123456','role'=>'organization','active'=>true]);
        $organization=Organization::firstOrCreate(['user_id'=>$orgUser->id],['name'=>'Comedor Popular San José','ruc'=>'20123456789','address'=>'Jr. Ancash 450','district'=>'El Tambo','phone'=>'986123456','beneficiaries'=>65,'description'=>'Atención a familias vulnerables.','verified'=>true]);
        Donation::factory()->count(8)->create(['donor_id'=>$donorUser->id]);
        $donation=Donation::where('donor_id',$donorUser->id)->first(); if($donation) FoodRequest::firstOrCreate(['donation_id'=>$donation->id,'organization_id'=>$organization->id],['message'=>'Solicitamos apoyo para nuestras familias beneficiarias.','requested_quantity'=>5,'status'=>'pending']);
    }
}
